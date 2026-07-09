<?php
require_once __DIR__ . '/../config/database.php';

class LeadModel {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    /**
     * Save a lead to the database
     * @param array $data
     * @return bool|int Returns insert ID if successful, false otherwise
     */
    public function save($data) {
        if (!$this->db) {
            return false;
        }

        try {
            $sql = "INSERT INTO leads (nombre, empresa, cargo, ciudad, telefono, correo, camas, mensaje, tipo_solicitud) 
                    VALUES (:nombre, :empresa, :cargo, :ciudad, :telefono, :correo, :camas, :mensaje, :tipo_solicitud)";
            
            $stmt = $this->db->prepare($sql);
            
            // Bind parameters
            $stmt->bindParam(':nombre', $data['nombre'], PDO::PARAM_STR);
            $stmt->bindParam(':empresa', $data['empresa'], PDO::PARAM_STR);
            $stmt->bindParam(':cargo', $data['cargo'], PDO::PARAM_STR);
            $stmt->bindParam(':ciudad', $data['ciudad'], PDO::PARAM_STR);
            $stmt->bindParam(':telefono', $data['telefono'], PDO::PARAM_STR);
            $stmt->bindParam(':correo', $data['correo'], PDO::PARAM_STR);
            $stmt->bindParam(':camas', $data['camas'], PDO::PARAM_INT);
            $stmt->bindParam(':mensaje', $data['mensaje'], PDO::PARAM_STR);
            $stmt->bindValue(':tipo_solicitud', $data['tipo_solicitud'] ?? 'contacto', PDO::PARAM_STR);
            
            if ($stmt->execute()) {
                return $this->db->lastInsertId();
            }
            return false;
        } catch (PDOException $e) {
            error_log("Error saving lead: " . $e->getMessage());
            return false;
        }
    }
}
