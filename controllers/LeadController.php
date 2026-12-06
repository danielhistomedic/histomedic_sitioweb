<?php
require_once __DIR__ . '/../models/LeadModel.php';
require_once __DIR__ . '/../services/DemoMailer.php';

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
        $result = $this->registerLead($_POST);
        unset($result['recorded']);
        echo json_encode($result);
    }

    /** A successful response can also be returned to spam; recorded confirms persistence. */
    public function registerLead(array $input, $isPromotion = false) {
        // 1. CSRF Token Verification
        $csrfToken = $input['csrf_token'] ?? null;
        if (empty($csrfToken) || $csrfToken !== ($_SESSION['csrf_token'] ?? '')) {
            return ['success' => false, 'message' => 'Error de seguridad: Petición inválida o expirada. Por favor, recargue la página.'];
        }

        // 2. Honeypot Spam Bot Verification
        $honeypot = $input['website'] ?? null;
        if (!empty($honeypot)) {
            // Silently drop spam submissions but return fake success to prevent bot retry
            return [
                'success' => true, 
                'message' => '¡Muchas gracias! Su solicitud ha sido registrada correctamente. Un asesor de HistoMedic se comunicará con usted a la brevedad.'
            ];
        }

        $text = static function ($key) use ($input) {
            return isset($input[$key]) && is_string($input[$key]) ? trim($input[$key]) : '';
        };
        $nombre = $text('nombre');
        $empresa = $text('empresa');
        $cargo = $text('cargo');
        $ciudad = $text('ciudad');
        $telefono = $text('telefono');
        $correo = filter_var($text('correo'), FILTER_VALIDATE_EMAIL);
        $camas = filter_var($input['camas'] ?? null, FILTER_VALIDATE_INT);
        $mensaje = $text('mensaje');
        $tipo_solicitud = $isPromotion ? 'promocion_2027' : ($text('tipo_solicitud') ?: 'contacto');
        if (!$isPromotion && $tipo_solicitud === 'promocion_2027') $tipo_solicitud = 'contacto';

        // Validations
        $errors = [];
        if (empty($nombre)) $errors[] = "El nombre es obligatorio.";
        if (empty($empresa)) $errors[] = "La empresa es obligatoria.";
        if (empty($cargo)) $errors[] = "El cargo es obligatorio.";
        if (empty($ciudad)) $errors[] = "La ciudad es obligatoria.";
        if (empty($telefono)) $errors[] = "El teléfono es obligatorio.";
        elseif ($isPromotion && strlen(preg_replace('/\D/', '', $telefono)) < 10) {
            $errors[] = 'Ingrese un teléfono con al menos 10 dígitos.';
        }
        if (!$correo) $errors[] = "Debe ingresar un correo electrónico válido.";
        if ($camas === false || $camas < 0) $errors[] = "El número de camas debe ser un número entero mayor o igual a 0.";
        if (empty($mensaje)) $errors[] = "El mensaje es obligatorio.";

        if (!empty($errors)) {
            return ['success' => false, 'message' => implode(' ', $errors)];
        }

        // Save to Database
        $leadModel = new LeadModel();
        $data = [
            'nombre' => $nombre,
            'empresa' => $empresa,
            'cargo' => $cargo,
            'ciudad' => $ciudad,
            'telefono' => $telefono,
            'correo' => $correo,
            'camas' => (int)$camas,
            'mensaje' => $mensaje,
            'tipo_solicitud' => $tipo_solicitud
        ];

        $insertId = $leadModel->save($data);
        if (!$insertId && $isPromotion) {
            $insertId = $leadModel->savePromotionBackup($data);
        }

        if ($insertId) {
            if (($isPromotion || $data['tipo_solicitud'] === 'demostracion') && !(new DemoMailer())->send($data)) {
                error_log('Error al enviar el correo de notificación para la solicitud ' . $insertId);
                return [
                    'success' => true,
                    'recorded' => true,
                    'message' => 'Su solicitud quedó registrada, pero el correo de notificación no pudo enviarse. Puede contactarnos directamente en contacto@histomedic.mx.'
                ];
            }

            return [
                'success' => true,
                'recorded' => true,
                'message' => '¡Muchas gracias! Su solicitud ha sido registrada correctamente. Un asesor de HistoMedic se comunicará con usted a la brevedad.'
            ];
        }

        return [
            'success' => false,
            'message' => 'Lo sentimos, ocurrió un problema al procesar su solicitud. Por favor, inténtelo de nuevo más tarde o contáctenos directamente.'
        ];
    }
}
