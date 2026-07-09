<?php
require_once __DIR__ . '/../models/LeadModel.php';

class LeadController {
    
    /**
     * Handles the lead creation requests
     */
    public function handleRequest() {
        // Only accept POST requests
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('HTTP/1.1 405 Method Not Allowed');
            echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
            return;
        }

        // Set response headers
        header('Content-Type: application/json; charset=utf-8');

        // Capture and sanitize input
        $nombre = filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_SPECIAL_CHARS);
        $empresa = filter_input(INPUT_POST, 'empresa', FILTER_SANITIZE_SPECIAL_CHARS);
        $cargo = filter_input(INPUT_POST, 'cargo', FILTER_SANITIZE_SPECIAL_CHARS);
        $ciudad = filter_input(INPUT_POST, 'ciudad', FILTER_SANITIZE_SPECIAL_CHARS);
        $telefono = filter_input(INPUT_POST, 'telefono', FILTER_SANITIZE_SPECIAL_CHARS);
        $correo = filter_input(INPUT_POST, 'correo', FILTER_VALIDATE_EMAIL);
        $camas = filter_input(INPUT_POST, 'camas', FILTER_VALIDATE_INT);
        $mensaje = filter_input(INPUT_POST, 'mensaje', FILTER_SANITIZE_SPECIAL_CHARS);
        $tipo_solicitud = filter_input(INPUT_POST, 'tipo_solicitud', FILTER_SANITIZE_SPECIAL_CHARS) ?? 'contacto';

        // Validations
        $errors = [];
        if (empty($nombre)) $errors[] = "El nombre es obligatorio.";
        if (empty($empresa)) $errors[] = "La empresa es obligatoria.";
        if (empty($cargo)) $errors[] = "El cargo es obligatorio.";
        if (empty($ciudad)) $errors[] = "La ciudad es obligatoria.";
        if (empty($telefono)) $errors[] = "El teléfono es obligatorio.";
        if (!$correo) $errors[] = "Debe ingresar un correo electrónico válido.";
        if ($camas === false || $camas < 0) $errors[] = "El número de camas debe ser un número entero mayor o igual a 0.";
        if (empty($mensaje)) $errors[] = "El mensaje es obligatorio.";

        if (!empty($errors)) {
            echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
            return;
        }

        // Save to Database
        $leadModel = new LeadModel();
        $data = [
            'nombre' => trim($nombre),
            'empresa' => trim($empresa),
            'cargo' => trim($cargo),
            'ciudad' => trim($ciudad),
            'telefono' => trim($telefono),
            'correo' => trim($correo),
            'camas' => (int)$camas,
            'mensaje' => trim($mensaje),
            'tipo_solicitud' => trim($tipo_solicitud)
        ];

        $insertId = $leadModel->save($data);

        if ($insertId) {
            echo json_encode([
                'success' => true, 
                'message' => '¡Muchas gracias! Su solicitud ha sido registrada correctamente. Un asesor de HistoMedic se comunicará con usted a la brevedad.'
            ]);
        } else {
            echo json_encode([
                'success' => false, 
                'message' => 'Lo sentimos, ocurrió un problema al procesar su solicitud. Por favor, inténtelo de nuevo más tarde o contáctenos directamente.'
            ]);
        }
    }
}
