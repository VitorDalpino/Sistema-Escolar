<?php

class Database {
    private static $host = 'localhost';
    private static $dbname = 'sistema_escolar';
    private static $username = 'root';
    private static $password = '';
    private static $charset = 'utf8mb4';
    
    private static $pdo = null;
    
    public static function getConnection() {
        if (self::$pdo === null) {
            try {
                $dsn = "mysql:host=" . self::$host . ";dbname=" . self::$dbname . ";charset=" . self::$charset;
                
                $options = [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ];
                
                self::$pdo = new PDO($dsn, self::$username, self::$password, $options);
                
            } catch (PDOException $e) {
                error_log("Erro de conexão: " . $e->getMessage());
                throw new PDOException("Erro ao conectar ao banco de dados: " . $e->getMessage());
            }
        }
        
        return self::$pdo;
    }
    
    public static function closeConnection() {
        self::$pdo = null;
    }
}