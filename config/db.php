<?php
declare(strict_types=1);
class Database
{
    
    private PDO $pdo;
    public function __construct(
        public string $host = "127.0.0.1",
        public string $port = "3306",
        public string $dbname = "veillehub",
        public string $username = "root",
        public string $password = "root",
    ){
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            $this->host,
            $this->port,
            $this->dbname
        );
        $this->$pdo =  new PDO($dsn,$this-> username,$this->password,
         [ PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, 
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
    );
    } 
    public function getConnection():PDO {
        return $this-> $pdo;
    }
}
