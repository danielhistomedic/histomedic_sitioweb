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

        // 1. CSRF Token Verification
        $csrfToken = $_POST['csrf_token'] ?? null;
        if (empty($csrfToken) || $csrfToken !== ($_SESSION['csrf_token'] ?? '')) {
            echo json_encode(['success' => false, 'message' => 'Error de seguridad: Petición inválida o expirada. Por favor, recargue la página.']);
            return;
        }

        // 2. Honeypot Spam Bot Verification
        $honeypot = $_POST['website'] ?? null;
        if (!empty($honeypot)) {
            // Silently drop spam submissions but return fake success to prevent bot retry
            echo json_encode([
                'success' => true, 
                'message' => '¡Muchas gracias! Su solicitud ha sido registrada correctamente. Un asesor de HistoMedic se comunicará con usted a la brevedad.'
            ]);
            return;
        }

        // Capture input (Raw, since we use parameterized queries with PDO)
        $nombre = $_POST['nombre'] ?? null;
        $empresa = $_POST['empresa'] ?? null;
        $cargo = $_POST['cargo'] ?? null;
        $ciudad = $_POST['ciudad'] ?? null;
        $telefono = $_POST['telefono'] ?? null;
        $correo = filter_var($_POST['correo'] ?? null, FILTER_VALIDATE_EMAIL);
        $camas = filter_var($_POST['camas'] ?? null, FILTER_VALIDATE_INT);
        $mensaje = $_POST['mensaje'] ?? null;
        $tipo_solicitud = $_POST['tipo_solicitud'] ?? 'contacto';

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
            'nombre' => trim($nombre ?? ''),
            'empresa' => trim($empresa ?? ''),
            'cargo' => trim($cargo ?? ''),
            'ciudad' => trim($ciudad ?? ''),
            'telefono' => trim($telefono ?? ''),
            'correo' => trim($correo ?? ''),
            'camas' => (int)$camas,
            'mensaje' => trim($mensaje ?? ''),
            'tipo_solicitud' => trim($tipo_solicitud ?? '')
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
