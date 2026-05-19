<?php
class Database
{
    private string $host;
    private string $username;
    private string $password;
    private string $database;
    private PDO $connection;

    public function __construct(string $host, string $username, string $password, string $database)
    {
        $this->host = $host;
        $this->username = $username;
        $this->password = $password;
        $this->database = $database;
        $this->connect();
    }

    private function connect(): void
    {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->database};charset=utf8mb4";
            $this->connection = new PDO($dsn, $this->username, $this->password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $exception) {
            if ($exception->getCode() === '1049') {
                $this->createDatabase();
                $this->connect();
                return;
            }
            die('Koneksi database gagal: ' . $exception->getMessage());
        }
    }

    private function createDatabase(): void
    {
        try {
            $dsn = "mysql:host={$this->host};charset=utf8mb4";
            $pdo = new PDO($dsn, $this->username, $this->password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$this->database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
        } catch (PDOException $exception) {
            die('Gagal membuat database: ' . $exception->getMessage());
        }
    }

    public function initializeSchema(): void
    {
        $sqlUsers = "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

        $sqlArtikel = "CREATE TABLE IF NOT EXISTS artikel (
            id INT AUTO_INCREMENT PRIMARY KEY,
            judul VARCHAR(255) NOT NULL,
            penulis VARCHAR(100) NOT NULL,
            kategori VARCHAR(100) NOT NULL,
            tanggal DATE NOT NULL,
            isi TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

        $this->connection->exec($sqlUsers);
        $this->connection->exec($sqlArtikel);

        $stmt = $this->connection->prepare('INSERT IGNORE INTO users (username, password) VALUES (:username, :password)');
        $stmt->execute([
            'username' => 'admin',
            'password' => '12345',
        ]);
    }

    public function getConnection(): PDO
    {
        return $this->connection;
    }
}
