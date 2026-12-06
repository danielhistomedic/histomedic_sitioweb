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

        $error = '';
        if ($method === 'GET' && ($_GET['descargar'] ?? '') === '1') {
            if (empty($_SESSION['promotion_downloads'][$plan])) {
                header('Location: ' . $promotion['url'], true, 303);
                return;
            }
            if ($this->download($plan)) {
                return;
            }
            http_response_code(503);
            $error = 'La cotización no está disponible en este momento. Inténtelo de nuevo más tarde.';
        }

        if ($method === 'POST') {
            $stream = $this->openPdf($plan);
            if (!$stream) {
                http_response_code(503);
                $error = 'La cotización no está disponible en este momento. Inténtelo de nuevo más tarde.';
            } else {
                fclose($stream);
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
            }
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

    private function openPdf($plan) {
        // Apache denies HTTP access to this directory. PHP reads the physical PDF from disk.
        $file = __DIR__ . '/../config/cotizaciones/2027/' . $plan . '.pdf';
        $stream = is_file($file) && is_readable($file) ? @fopen($file, 'rb') : false;
        if ($stream && fread($stream, 5) === '%PDF-' && rewind($stream)) {
            return $stream;
        }
        if ($stream) {
            fclose($stream);
        }
        error_log('Promotion PDF missing, unreadable or invalid for plan ' . $plan);
        return false;
    }

    private function download($plan) {
        $stream = $this->openPdf($plan);
        if (!$stream) {
            return false;
        }

        session_write_close();
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="HistoMedic-promocion-2027-' . $plan . '.pdf"');
        $fileStat = fstat($stream);
        if ($fileStat !== false) {
            header('Content-Length: ' . $fileStat['size']);
        }
        header('X-Content-Type-Options: nosniff');
        fpassthru($stream);
        fclose($stream);
        return true;
    }
}
