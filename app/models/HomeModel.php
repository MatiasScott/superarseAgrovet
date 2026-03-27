<?php

require_once 'Model.php';

class HomeModel extends Model
{

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Registra un nuevo participante.
     * @param string $nombre_completo
     * @param string $email
     * @param string $tipo_entrada
     * @return int|false ID del participante insertado o false si falla.
     */
    public function createParticipant($nombre_completo, $apellido_completo, $email, $tipo_entrada)
    {
        $sql = "INSERT INTO participantes (nombre_completo, apellido_completo, email, tipo_entrada) 
                VALUES (:nombre, :apellido, :email, :tipo)";
        $stmt = $this->db->prepare($sql);

        $stmt->bindParam(':nombre', $nombre_completo);
        $stmt->bindParam(':apellido', $apellido_completo);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':tipo', $tipo_entrada);

        if ($stmt->execute()) {
            // Devuelve el ID del último registro insertado
            return $this->db->lastInsertId();
        }
        return false;
    }

    /**
     * Registra una transacción (pago) asociada a un participante.
     * @param int $participanteId
     * @param float $monto
     * @param string $comprobante_url
     * @param string $estado (PENDIENTE por defecto)
     * @return int|false ID de la transacción insertada o false si falla.
     */
    public function createTransaction($participanteId, $monto, $comprobante_url, $estado = 'PENDIENTE')
    {
        $sql = "INSERT INTO transacciones (participante_id, monto, comprobante_url, estado) 
                VALUES (:p_id, :monto, :url, :estado)";
        $stmt = $this->db->prepare($sql);

        $stmt->bindParam(':p_id', $participanteId, PDO::PARAM_INT);
        $stmt->bindParam(':monto', $monto);
        $stmt->bindParam(':url', $comprobante_url);
        $stmt->bindParam(':estado', $estado);

        if ($stmt->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }
    
    public function getParticipantByEmail($email)
    {
        $sql = "SELECT id FROM participantes WHERE email = :email LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
    
        return $stmt->fetchColumn() ?: false;
    }
    
    public function updateTransactionStatus($clientTxId, $estado, $payphoneId = null)
    {
        // Buscamos la fila donde el clientTxId coincida con lo que guardamos al inicio
        $sql = "UPDATE transacciones 
                SET estado = :estado, 
                    comprobante_url = :payphoneId 
                WHERE comprobante_url = :clientTxId"; 
    
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':estado'   => $estado,
            ':payphoneId' => $payphoneId, // Guardamos el ID real de Payphone como comprobante
            ':clientTxId' => $clientTxId
        ]);
    }

}
