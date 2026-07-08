<?php

require_once 'config/conexion.php';

class Usuario
{
    private $conexion;

    public function __construct()
    {
        $db = new Conexion();
        $this->conexion = $db->conectar();
    }

    public function registrar($nombre, $email, $password)
    {
        $sql = "INSERT INTO usuarios
                (nombre, email, password, rol)
                VALUES
                (?, ?, ?, 'usuario')";

        $stmt = $this->conexion->prepare($sql);

        return $stmt->execute([
            $nombre,
            $email,
            $password
        ]);
    }

    public function buscarPorEmail($email)
    {
        $sql = "SELECT *
                FROM usuarios
                WHERE email = ?";

        $stmt = $this->conexion->prepare($sql);

        $stmt->execute([$email]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id)
    {
        $sql = "SELECT *
                FROM usuarios
                WHERE id = ?";

        $stmt = $this->conexion->prepare($sql);

        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function existeEmail($email)
    {
        $sql = "SELECT id
                FROM usuarios
                WHERE email = ?";

        $stmt = $this->conexion->prepare($sql);

        $stmt->execute([$email]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function registrarIntentoFallido(
        $id,
        $intentosActuales,
        $maxIntentos = 5,
        $minutosBloqueo = 15
    )
    {
        $nuevosIntentos = (int) $intentosActuales + 1;
        $bloqueadoHasta = null;

        if ($nuevosIntentos >= $maxIntentos) {
            $bloqueadoHasta = date(
                'Y-m-d H:i:s',
                time() + ($minutosBloqueo * 60)
            );
        }

        $sql = "UPDATE usuarios
                SET
                    intentos_fallidos = ?,
                    bloqueado_hasta = ?
                WHERE id = ?";

        $stmt = $this->conexion->prepare($sql);

        $stmt->execute([
            $nuevosIntentos,
            $bloqueadoHasta,
            $id
        ]);

        return [
            'intentos' => $nuevosIntentos,
            'intentos_restantes' => max(0, $maxIntentos - $nuevosIntentos),
            'bloqueado' => $bloqueadoHasta !== null,
            'bloqueado_hasta' => $bloqueadoHasta
        ];
    }

    public function limpiarIntentosFallidos($id)
    {
        $sql = "UPDATE usuarios
                SET
                    intentos_fallidos = 0,
                    bloqueado_hasta = NULL
                WHERE id = ?";

        $stmt = $this->conexion->prepare($sql);

        return $stmt->execute([$id]);
    }
}
