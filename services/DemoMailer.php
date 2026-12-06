<?php
require_once __DIR__ . '/../config/database.php';

class DemoMailer {
    const RECIPIENT = 'contacto@histomedic.mx';
    const PROMOTION_CC = 'misael@histomedic.mx';

    public function send(array $data): bool {
        $config = $this->loadConfig();
        if (!$config || !function_exists('curl_init')) {
            return false;
        }

        $host = trim($config['chost'] ?? '');
        $port = filter_var($config['cpuerto'], FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 65535],
        ]);
        $username = trim($config['cdireccion'] ?? '');
        $sender = trim($config['ccorreoremitente'] ?? '') ?: $username;
        $password = $config['cclave'];
        if (!filter_var($host, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) || !$port ||
            $username === '' || $password === '' || $password === null ||
            !filter_var($sender, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        $payload = fopen('php://temp', 'w+b');
        if ($payload === false) {
            return false;
        }

        $scheme = $port === 465 ? 'smtps' : 'smtp';
        $smtp = curl_init($scheme . '://' . $host . ':' . $port);
        try {
            if ($smtp === false) {
                return false;
            }

            $isPromotion = ($data['tipo_solicitud'] ?? '') === 'promocion_2027';
            $recipients = ['<' . self::RECIPIENT . '>'];
            if ($isPromotion) {
                $recipients[] = '<' . self::PROMOTION_CC . '>';
            }
            $message = $this->buildMessage($data, $sender, $isPromotion);
            if (fwrite($payload, $message) !== strlen($message) || !rewind($payload)) {
                return false;
            }

            $options = [
                CURLOPT_USERNAME => $username,
                CURLOPT_PASSWORD => $password,
                CURLOPT_USE_SSL => CURLUSESSL_ALL,
                CURLOPT_MAIL_FROM => '<' . $sender . '>',
                CURLOPT_MAIL_RCPT => $recipients,
                CURLOPT_UPLOAD => true,
                CURLOPT_INFILE => $payload,
                CURLOPT_INFILESIZE => strlen($message),
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_TIMEOUT => 15,
                CURLOPT_RETURNTRANSFER => true,
            ];
            $caBundle = ini_get('curl.cainfo');
            if ($caBundle) {
                $options[CURLOPT_CAINFO] = $caBundle;
            }

            if (!curl_setopt_array($smtp, $options)) {
                return false;
            }

            if (curl_exec($smtp) === false) {
                error_log('Error SMTP de solicitud, código cURL ' . curl_errno($smtp));
                return false;
            }

            return curl_getinfo($smtp, CURLINFO_RESPONSE_CODE) === 250;
        } finally {
            if ($smtp !== false) {
                curl_close($smtp);
            }
            fclose($payload);
        }
    }

    private function loadConfig() {
        $db = Database::getConnection();
        if (!$db) {
            return false;
        }

        try {
            // Si hay varias configuraciones activas, usa la de mayor clave.
            $query = $db->query('SELECT chost, cpuerto, cdireccion, cclave, ccorreoremitente
                FROM mirtheda_admin.cat_confserversmtp
                WHERE iActivo = 1 ORDER BY icveconf DESC LIMIT 1');
            return $query->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log('No se pudo consultar la configuración SMTP en mirtheda_admin.cat_confserversmtp.');
            return false;
        }
    }

    private function buildMessage(array $data, string $sender, bool $isPromotion): string {
        $body = implode("\r\n", [
            'Nombre completo: ' . $data['nombre'],
            'Clínica u hospital: ' . $data['empresa'],
            'Cargo: ' . $data['cargo'],
            'Ciudad y estado: ' . $data['ciudad'],
            'Teléfono: ' . $data['telefono'],
            'Correo electrónico: ' . $data['correo'],
            'Número de camas censables: ' . $data['camas'],
            '',
            '¿En qué podemos ayudarle?',
            $data['mensaje'],
        ]);

        $headers = [
            'Date: ' . gmdate('D, d M Y H:i:s O'),
            'From: HistoMedic <' . $sender . '>',
            'To: <' . self::RECIPIENT . '>',
        ];
        if ($isPromotion) {
            $headers[] = 'Cc: <' . self::PROMOTION_CC . '>';
        }

        return implode("\r\n", array_merge($headers, [
            'Reply-To: ' . $data['correo'],
            'Subject: ' . ($isPromotion ? 'Descarga de promocion 2027' : 'Nueva solicitud de demostracion') . ' | HistoMedic',
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'Content-Transfer-Encoding: base64',
            '',
            chunk_split(base64_encode($body)),
        ]));
    }
}
