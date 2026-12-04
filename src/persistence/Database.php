<?php
final class Database
{
    private static ?self $instance = null;
    private PDO $pdo;
    private function __construct()
    {
        $file = dirname(__DIR__, 2) . '/config/database.local.php';
        $c = is_file($file) ? require $file : [];
        foreach (['host'=>'DB_HOST','port'=>'DB_PORT','database'=>'DB_NAME','user'=>'DB_USER','password'=>'DB_PASSWORD'] as $key=>$env) {
            if (getenv($env) !== false) $c[$key] = getenv($env);
        }
        if (empty($c['user']) || empty($c['password'])) throw new RuntimeException('Falta la configuración privada de base de datos.');
        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $c['host'] ?? 'localhost', $c['port'] ?? 3306, $c['database'] ?? 'miraculous_db');
        $this->pdo = new PDO($dsn, $c['user'], $c['password'], [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES=>false]);
    }
    public static function getInstance(): self { return self::$instance ??= new self(); }
    public function connection(): PDO { return $this->pdo; }
}
