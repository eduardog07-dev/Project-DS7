# Informe de Auditoría de Seguridad — MovieMatch DS7

**Proyecto:** Project-DS7 (PHP MVC + MySQL, XAMPP)
**Rama auditada:** DEV (`a7a8bd4`)
**Fecha:** 2026-07-08
**Alcance:** Revisión de código fuente (SAST manual) del webroot: enrutador, controladores, modelos, vistas, helpers, webservices y configuración de despliegue.

---

## 1. Resumen ejecutivo

El proyecto parte de una **base de seguridad sólida**: usa consultas preparadas en el 100% de las
sentencias SQL, escapa toda la salida en las vistas con `htmlspecialchars`, implementa CSRF por token
en todos los formularios, endurece las cookies de sesión, aplica una CSP estricta, tiene rate-limiting
con bloqueo temporal de cuenta y regenera el ID de sesión en el login.

La auditoría **no encontró** SQL Injection, XSS almacenado/reflejado, ni fallos de autorización en el
código actual. Las falencias detectadas son de **defensa en profundidad y configuración**, con una de
severidad media (enumeración de usuarios) y otra relevante de configuración (credenciales de BD).
Todas las de aplicación directa fueron **corregidas** en esta intervención.

| # | Hallazgo | Severidad | Estado |
|---|----------|-----------|--------|
| H-1 | Enumeración de usuarios en el login | Media | ✅ Corregido |
| H-2 | Credenciales de BD en código y en el repo (root sin contraseña) | Media | ✅ Mitigado (externalizado) |
| H-3 | Cuenta admin por defecto sembrada en `database.sql` | Media | ⚠️ Requiere acción manual |
| H-4 | Fuga potencial de errores (`display_errors`) | Baja | ✅ Corregido |
| H-5 | `.htaccess` sin defensa en profundidad (dotfiles, headers de respaldo, HSTS) | Baja | ✅ Corregido |
| H-6 | Truncado de texto por bytes (multibyte) | Baja | ✅ Corregido |
| H-7 | Ausencia de `.gitignore` (riesgo de subir secretos) | Info | ✅ Corregido |
| H-8 | Control de acceso solo server-side reciente (ver sección IDOR) | Info | ✅ Ya cubierto en DEV |

---

## 2. Hallazgos detallados

### H-1 · Enumeración de usuarios en el login — Media
**Ubicación:** `controlador/AuthController.php` → `rechazarLogin()`
**Problema:** Ante un correo **inexistente** se devolvía el mensaje genérico, pero ante un correo
**válido con contraseña incorrecta** se añadía `"Intentos restantes: N"`. Esa diferencia permitía a un
atacante distinguir qué correos están registrados (OWASP A07 — Identification & Authentication Failures).
**Corrección aplicada:** Todos los casos de credenciales inválidas devuelven ahora el **mismo mensaje
genérico**, sin revelar intentos restantes. Se conserva el retardo aleatorio (anti-timing) y el mensaje
de bloqueo tras agotar los intentos (feedback legítimo del rate-limiting).

### H-2 · Credenciales de BD en el código y versionadas — Media
**Ubicación:** `config/conexion.php` (usuario `root`, contraseña vacía), archivo versionado en git.
**Problema:** Credenciales embebidas en el fuente y subidas al repositorio. El uso de `root` implica que
cualquier compromiso de la app o de la BD otorga control total del servidor MySQL.
**Corrección aplicada:** Las credenciales se movieron a `config/credenciales.php` (ignorado por git),
con **fallback a los valores actuales** para no romper el entorno. Se añadió
`config/credenciales.example.php` como plantilla.
**Acción pendiente del equipo:** crear un usuario MySQL dedicado con contraseña fuerte y privilegios
mínimos (SELECT/INSERT/UPDATE/DELETE sobre `peliculas_ds7`) y ponerlo en `credenciales.php`. Además,
purgar del historial de git el `conexion.php` con credenciales si el repo es público.

### H-3 · Cuenta administrador por defecto — Media
**Ubicación:** `database.sql` → usuario `admin@ds7.com` con hash bcrypt conocido (documentado en README).
**Problema:** Si se despliega tal cual, existe un admin con credenciales conocidas públicamente.
**Recomendación:** Cambiar la contraseña del admin tras el primer despliegue, eliminar la cuenta de
prueba `alejandro@test.com`, y no documentar contraseñas reales en el README.

### H-4 · Fuga potencial de errores — Baja
**Problema:** No se fijaba `display_errors`; en XAMPP suele mostrar errores en pantalla, filtrando rutas,
SQL y versiones ante un fallo.
**Corrección aplicada:** Nueva función `configurarEntornoSeguro()` (en `helpers/seguridad.php`) que
desactiva `display_errors`, activa `log_errors` y quita `X-Powered-By`. Se invoca en `index.php` y en
ambos webservices. Para depurar: `define('APP_DEBUG', true);`.

### H-5 · `.htaccess` — defensa en profundidad — Baja
**Corrección aplicada:** Se reforzó el `.htaccess` para: bloquear todos los archivos ocultos
(`.git`, `.env`, `.gitignore`…), ampliar las extensiones sensibles bloqueadas (`.json`, `.lock`, `.yml`,
`.env`, `.conf`…), aplicar cabeceras de seguridad de respaldo también a los estáticos vía `mod_headers`,
enviar HSTS bajo HTTPS y ocultar la firma del servidor. Nota: `.htaccess` depende de Apache con
`AllowOverride All`; el bloqueo por ruta también requiere `mod_rewrite`.

### H-6 · Truncado multibyte — Baja
**Ubicación:** `obtenerTexto()`. Usaba `strlen`/`substr` (bytes), pudiendo partir caracteres UTF-8.
**Corrección aplicada:** Migrado a `mb_strlen`/`mb_substr` con UTF-8.

### H-7 · Ausencia de `.gitignore` — Informativo
**Corrección aplicada:** Añadido `.gitignore` que excluye `config/credenciales.php`, `.env`, logs y
archivos de editor/SO.

---

## 3. Sobre el "IDOR" del dashboard

En la **rama DEV actual el dashboard está protegido correctamente**: `AdminController::__construct()`
llama a `requireAdmin()`, que verifica sesión iniciada **y** `rol === 'admin'` en el **servidor**, y
redirige en caso contrario. Un usuario normal que escriba `index.php?accion=dashboard` es redirigido.

El acceso que lograste corresponde a una **versión/rama anterior** donde el control era solo *visual*:
el menú (`menu.php`, `home.php`) ocultaba los enlaces de admin con `if ($_SESSION['rol']==='admin')`,
pero el **controlador no comprobaba el rol**. Al conocer/adivinar la URL, se saltaba el enlace oculto y
se cargaba el panel. Esto es *Broken Access Control / forced browsing* (OWASP A01), primo del IDOR.

La verificación server-side se introdujo en el commit `d65ab0c` ("Implementado login, registro,
sesiones y roles"). **Acción recomendada:** las ramas de compañeros (`AlejandroA`, `EinerG`,
`ZuliannysT`, `main`) deben recibir este mismo control por merge; de lo contrario siguen expuestas.

**Regla general:** ocultar un enlace en la interfaz NO es control de acceso. Toda acción sensible debe
validar autenticación y autorización en el servidor, en cada petición.

---

## 4. Checklist de acciones manuales pendientes

1. Crear usuario MySQL restringido con contraseña y ponerlo en `config/credenciales.php`.
2. Cambiar la contraseña del admin y borrar cuentas de prueba tras desplegar.
3. Propagar el control `requireAdmin()` a las demás ramas mediante merge.
4. Si el repositorio es público, reescribir el historial para eliminar credenciales previas.
5. Servir el sitio por HTTPS para que HSTS y las cookies `secure` tengan efecto.
