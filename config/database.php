<?php
/**
 * Database Connection Configuration
 */
class Database {
    private static $host = '127.0.0.1';
    private static $port = '1865';
    private static $db = 'histomedic';
    private static $user = 'root';
    private static $pass = 'Bhytmd2cKb*5';
    private static $conn = null;

    /**
     * Get PDO Connection
     * @return PDO|null
     */
    public static function getConnection() {
        if (self::$conn === null) {
            try {
                $dsn = "mysql:host=" . self::$host . ";port=" . self::$port . ";dbname=" . self::$db . ";charset=utf8";
                $options = [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ];
                self::$conn = new PDO($dsn, self::$user, self::$pass, $options);
            } catch (PDOException $e) {
                // In production, we log this and show a generic error message
                error_log("Database connection error: " . $e->getMessage());
                return null;
            }
        }
        return self::$conn;
    }
}
