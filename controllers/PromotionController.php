<?php

class PromotionController {
    const PLANS = [
        'basica' => ['name' => 'Clínica Básica', 'beds' => '1 a 5 camas'],
        'estandar' => ['name' => 'Clínica Estándar', 'beds' => '6 a 10 camas'],
    ];

    public function handleRequest() {
        $plan = $_GET['plan'] ?? '';
        if (!is_string($plan) || !isset(self::PLANS[$plan])) {
            http_response_code(404);
            echo 'Promoción no encontrada.';
            return;
        }

        header('Cache-Control: private, no-store');
        $promotion = self::PLANS[$plan];
        $promotion['url'] = 'index.php?route=promocion&plan=' . $plan;
        $downloadUrl = $promotion['url'] . '&descargar=1';
        $method = $_SERVER['REQUEST_METHOD'];

        if ($method === 'GET' && ($_GET['descargar'] ?? '') === '1') {
            if (empty($_SESSION['promotion_downloads'][$plan])) {
                header('Location: ' . $promotion['url'], true, 303);
                return;
            }
            $this->download($plan);
            return;
        }

        $error = '';
        if ($method === 'POST') {
            if (!is_readable($this->filePath($plan))) {
                http_response_code(503);
                echo 'La cotización no está disponible en este momento.';
                return;
            }

            require_once __DIR__ . '/LeadController.php';
            $input = $_POST;
            $input['mensaje'] = 'Descarga de la promoción 2027 de ' . $promotion['name'] . ' (' . $promotion['beds'] . ').';
            $result = (new LeadController())->registerLead($input, true);
            if (!empty($result['recorded'])) {
                $_SESSION['promotion_downloads'][$plan] = true;
                header('Location: ' . $downloadUrl, true, 303);
                return;
            }

            http_response_code(422);
            $error = $result['success'] ? 'No se pudo registrar su solicitud. Inténtelo de nuevo.' : $result['message'];
        } elseif ($method !== 'GET') {
            header('Allow: GET, POST');
            http_response_code(405);
            return;
        }

        require_once __DIR__ . '/HomeController.php';
        if (!empty($_SESSION['promotion_downloads'][$plan])) {
            $promotion['downloadUrl'] = $downloadUrl;
        }
        (new HomeController())->contacto($promotion, $error, $method === 'POST' ? $_POST : []);
    }

    private function filePath($plan) {
        return __DIR__ . '/../storage/promociones/2027/' . $plan . '.pdf.php';
    }

    private function download($plan) {
        // The PHP wrapper blocks direct web requests and exposes the original PDF offset when included here.
        $promotionFile = $this->filePath($plan);
        $stream = is_readable($promotionFile) ? fopen($promotionFile, 'rb') : false;
        if (!$stream) {
            http_response_code(404);
            echo 'La cotización no está disponible.';
            return;
        }

        $offset = require $promotionFile;
        $fileStat = fstat($stream);
        if (!is_int($offset) || !$fileStat || fseek($stream, $offset) !== 0) {
            fclose($stream);
            http_response_code(503);
            return;
        }

        session_write_close();
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="HistoMedic-promocion-2027-' . $plan . '.pdf"');
        header('Content-Length: ' . ($fileStat['size'] - $offset));
        header('X-Content-Type-Options: nosniff');
        fpassthru($stream);
        fclose($stream);
    }
}
