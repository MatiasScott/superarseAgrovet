<?php

require_once 'Model.php';

class AdminModel extends Model
{
    public function __construct()
    {
        parent::__construct();
    }

    /* =====================================================
       PARTICIPANTES + TRANSACCIONES
    ===================================================== */

    public function getAllParticipantsWithTransactions()
    {
        $sql = "
            SELECT 
                p.id AS participante_id,
                p.nombre_completo,
                p.apellido_completo,
                p.email,
                p.tipo_entrada,
                p.fecha_registro,
                t.id AS transaccion_id,
                t.monto,
                t.comprobante_url,
                t.estado
            FROM participantes p
            INNER JOIN transacciones t ON p.id = t.participante_id
            ORDER BY p.fecha_registro DESC
        ";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /* =====================================================
       FILTRO POR ESTADO (APROBADO / PENDIENTE / RECHAZADO)
    ===================================================== */

    public function getParticipantsByStatus(string $estado)
    {
        $sql = "
            SELECT 
                p.id AS participante_id,
                p.nombre_completo,
                p.apellido_completo,
                p.email,
                p.tipo_entrada,
                p.fecha_registro,
                t.id AS transaccion_id,
                t.monto,
                t.comprobante_url,
                t.estado
            FROM participantes p
            INNER JOIN transacciones t ON p.id = t.participante_id
            WHERE t.estado = :estado
            ORDER BY p.fecha_registro DESC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':estado', $estado);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* =====================================================
       FILTRO POR ENTRADA (Academico / General / Stand)
    ===================================================== */

    public function getParticipantsByEntrada(string $entrada)
    {
        $sql = "
            SELECT 
                p.id AS participante_id,
                p.nombre_completo,
                p.apellido_completo,
                p.email,
                p.tipo_entrada,
                p.fecha_registro,
                t.id AS transaccion_id,
                t.monto,
                t.comprobante_url,
                t.estado
            FROM participantes p
            INNER JOIN transacciones t ON p.id = t.participante_id
            WHERE p.tipo_entrada = :entrada
            ORDER BY p.fecha_registro DESC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':entrada', $entrada);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* =====================================================
       CONTADORES PARA DASHBOARD
    ===================================================== */

    public function getDashboardCounts()
    {
        $sql = "
            SELECT 
                SUM(t.estado = 'APROBADO')  AS aprobados,
                SUM(t.estado = 'PENDIENTE') AS pendientes,
                SUM(t.estado = 'RECHAZADO') AS rechazados,
                COUNT(*) AS total
            FROM transacciones t
        ";

        return $this->db->query($sql)->fetch(PDO::FETCH_ASSOC);
    }

    /* =====================================================
       CONTADORES PARA DASHBOARD
    ===================================================== */

    public function getDashboardEntradaCounts()
    {
        $sql = "
            SELECT 
                SUM(p.tipo_entrada = 'Academico')  AS academicos,
                SUM(p.tipo_entrada = 'General') AS generales,
                SUM(p.tipo_entrada = 'Stand') AS stands,
                COUNT(*) AS total
            FROM participantes p
        ";

        return $this->db->query($sql)->fetch(PDO::FETCH_ASSOC);
    }

    /* =====================================================
       ACTUALIZAR ESTADO
    ===================================================== */

    public function updateTransactionState(int $transaccionId, string $estado)
    {
        $sql = "UPDATE transacciones SET estado = :estado WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':estado', $estado);
        $stmt->bindParam(':id', $transaccionId, PDO::PARAM_INT);

        return $stmt->execute();
    }

    /* =====================================================
       ELIMINAR TRANSACCIÓN
    ===================================================== */

    public function deleteTransaction(int $transaccionId)
    {
        $sql = "DELETE FROM transacciones WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $transaccionId, PDO::PARAM_INT);

        return $stmt->execute();
    }

    /* =====================================================
       EXPORTAR APROBADOS
    ===================================================== */

    public function getApprovedParticipantsData()
    {
        $sql = "
            SELECT 
                p.nombre_completo,
                p.apellido_completo,
                p.email,
                p.tipo_entrada,
                t.monto
            FROM participantes p
            INNER JOIN transacciones t ON p.id = t.participante_id
            WHERE t.estado = 'APROBADO'
            ORDER BY p.nombre_completo
        ";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /* =====================================================
       AUTENTICACIÓN ADMIN
    ===================================================== */

    public function getUserByUsername(string $usuario)
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM usuarios_admin WHERE usuario = :usuario"
        );
        $stmt->bindParam(':usuario', $usuario);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function verifyUser(string $usuario, string $password)
    {
        $user = $this->getUserByUsername($usuario);
        return $user && password_verify($password, $user['password']);
    }

    /* =====================================================
       OBTENER TRANSACCIÓN POR PARTICIPANTE
    ===================================================== */

    public function getTransactionByParticipantId(int $participanteId)
    {
        $sql = "
            SELECT 
                p.id AS participante_id,
                p.nombre_completo,
                p.apellido_completo,
                p.email,
                p.tipo_entrada,
                t.id AS transaccion_id,
                t.monto,
                t.estado
            FROM participantes p
            INNER JOIN transacciones t ON p.id = t.participante_id
            WHERE p.id = :id
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $participanteId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
