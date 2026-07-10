<?php
/**
 * Database Connection Configuration
 */
class Database {
    private static $conn = null;

    /**
     * Load environment variables from .env file if exists
     */
    private static function loadEnv() {
        $envFile = __DIR__ . '/../.env';
        if (file_exists($envFile)) {
            $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                if (strpos(trim($line), '#') === 0) {
                    continue;
                }
                if (strpos($line, '=') !== false) {
                    list($name, $value) = explode('=', $line, 2);
                    $name = trim($name);
                    $value = trim($value);
                    $value = trim($value, '"\'');
                    
                    if (!array_key_exists($name, $_SERVER) && !array_key_exists($name, $_ENV)) {
                        putenv(sprintf('%s=%s', $name, $value));
                        $_ENV[$name] = $value;
                        $_SERVER[$name] = $value;
                    }
                }
            }
        }
    }

    /**
     * Get PDO Connection
     * @return PDO|null
     */
    public static function getConnection() {
        if (self::$conn === null) {
            self::loadEnv();
            
            $host = getenv('DB_HOST');
            $port = getenv('DB_PORT');
            $db = getenv('DB_NAME');
            $user = getenv('DB_USER');
            $pass = getenv('DB_PASS');

            try {
                $dsn = "mysql:host=" . $host . ";port=" . $port . ";dbname=" . $db . ";charset=utf8";
                $options = [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ];
                self::$conn = new PDO($dsn, $user, $pass, $options);
            } catch (PDOException $e) {
                // In production, we log this and show a generic error message
                error_log("Database connection error: " . $e->getMessage());
                return null;
            }
        }
        return self::$conn;
    }
}
