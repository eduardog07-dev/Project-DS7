<?php

class Conexion
{
    private $host;
    private $dbname;
    private $usuario;
    private $password;
    private $charset;

    public function __construct()
    {
        $config = $this->cargarConfiguracion();

        $this->host     = $config['host'];
        $this->dbname   = $config['dbname'];
        $this->usuario  = $config['usuario'];
        $this->password = $config['password'];
        $this->charset  = $config['charset'];
    }

    /**
     * Carga las credenciales desde config/credenciales.php (no versionado).
     * Si el archivo no existe, usa valores por defecto para no romper el
     * entorno de desarrollo. NUNCA se deben dejar credenciales reales aquí.
     */
    private function cargarConfiguracion()
    {
        $defaults = [
            'host'     => 'localhost',
            'dbname'   => 'peliculas_ds7',
            'usuario'  => 'root',
            'password' => '',
            'charset'  => 'utf8mb4',
        ];

        $ruta = __DIR__ . '/credenciales.php';

        if (is_file($ruta)) {
            $config = require $ruta;

            if (is_array($config)) {
                return array_merge($defaults, $config);
            }
        }

        return $defaults;
    }

    public function conectar()
    {
        try {

            $conexion = new PDO(
<<<<<<< HEAD
                "mysql:host={$this->host};dbname={$this->dbname};charset={$this->charset}",
=======
                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4",
>>>>>>> 3835961d6659e568f65b2da3c56127bf5d6d0b85
                $this->usuario,
                $this->password
            );

            $conexion->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            $conexion->setAttribute(
                PDO::ATTR_DEFAULT_FETCH_MODE,
                PDO::FETCH_ASSOC
            );

            $conexion->setAttribute(
                PDO::ATTR_EMULATE_PREPARES,
                false
            );

            return $conexion;

        } catch(PDOException $e) {

            error_log($e->getMessage());

            die("No se pudo conectar con la base de datos.");
        }
    }
}
