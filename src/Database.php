<?php

class Database
{

    private $host;

    private $dbname;

    private $username;

    private $password;

    private $pdo;
    private static $schemaInitialized = false;


    public function __construct(){

    $config =require __DIR__ . '/../config/database.php';

        $this->host=$config['host'];
        $this->dbname=$config['dbname'];
        $this->username=$config['username'];
        $this->password=$config['password'];
        $this->connect();
    }

private function connect(){
try{

    $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";
    $this->pdo = new PDO($dsn, $this->username, $this->password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    if (!self::$schemaInitialized) {
        $this->initSchema();
        self::$schemaInitialized = true;
    }

}catch(PDOException $e){
    echo  $e->getMessage();
}

}

private function initSchema(){
    $statements = [
        "CREATE TABLE IF NOT EXISTS USERS (
            ID INT AUTO_INCREMENT PRIMARY KEY,
            roles ENUM('traveler', 'host', 'admin') NOT NULL DEFAULT 'traveler',
            name VARCHAR(100) NOT NULL,
            lastname VARCHAR(100) NOT NULL,
            email VARCHAR(255) NOT NULL UNIQUE,
            passwd VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        "CREATE TABLE IF NOT EXISTS Rental (
            rental_id INT AUTO_INCREMENT PRIMARY KEY,
            host_id INT NOT NULL,
            title VARCHAR(255) NOT NULL,
            rental_description TEXT,
            addrees VARCHAR(255),
            city VARCHAR(100),
            pricepernight INT NOT NULL,
            image_name VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (host_id) REFERENCES USERS(ID) ON DELETE CASCADE
        )",
        "CREATE TABLE IF NOT EXISTS RESERVATION (
            ID_RESERVATION INT AUTO_INCREMENT PRIMARY KEY,
            rental_id INT NOT NULL,
            user_id INT NOT NULL,
            DATE_DEBUT DATETIME NOT NULL,
            DATE_FIN DATETIME NOT NULL,
            total_price DECIMAL(10, 2) NOT NULL,
            status ENUM('confirmed', 'canceled', 'pending') NOT NULL DEFAULT 'confirmed',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (rental_id) REFERENCES Rental(rental_id) ON DELETE CASCADE,
            FOREIGN KEY (user_id) REFERENCES USERS(ID) ON DELETE CASCADE
        )",
        "CREATE TABLE IF NOT EXISTS reviews (
            id INT AUTO_INCREMENT PRIMARY KEY,
            rental_id INT NOT NULL,
            user_id INT NOT NULL,
            rating INT NOT NULL,
            comment TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (rental_id) REFERENCES Rental(rental_id) ON DELETE CASCADE,
            FOREIGN KEY (user_id) REFERENCES USERS(ID) ON DELETE CASCADE
        )",
        "CREATE TABLE IF NOT EXISTS favorites (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            rental_id INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY unique_favorite (user_id, rental_id),
            FOREIGN KEY (user_id) REFERENCES USERS(ID) ON DELETE CASCADE,
            FOREIGN KEY (rental_id) REFERENCES Rental(rental_id) ON DELETE CASCADE
        )",
    ];

    foreach ($statements as $sql) {
        $this->pdo->exec($sql);
    }
}

public function getconnection(){
    return $this->pdo;
}



}
