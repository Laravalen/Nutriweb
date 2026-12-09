<?php
namespace App\Core;
use PDO;
use PDOException;
class Database {
    private static ?PDO $instance = null;
    public static function getConnection(): PDO {
        if (self::$instance === null) {
            $config = require __DIR__ . '/../../config/config.php';
            $dsn = "mysql:host={$config['db_host']};port={$config['db_port']};dbname={$config['db_name']};charset=utf8mb4";
            try {
                self::$instance = new PDO($dsn, $config['db_user'], $config['db_pass'], [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
            } catch (PDOException $e) {
                error_log($e->getMessage());
                http_response_code(500);
                die('<div style="font:16px system-ui;max-width:760px;margin:4rem auto;padding:2rem;background:#fff7ed;border:1px solid #fed7aa;border-radius:16px"><h2>Não foi possível conectar ao banco do GastroMatch</h2><p>Confira as credenciais em <code>config/config.php</code> e execute <code>database/setup-wamp.sql</code> no phpMyAdmin com o usuário administrador.</p><p>Detalhe técnico: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</p></div>');
            }
        }
        return self::$instance;
    }
}
