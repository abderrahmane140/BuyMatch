<?php


require_once __DIR__ . "/../Core/Databae.php";


class Admin extends User {


    public function __construct
    (
        int $id,
        string $name,
        string $email,
        string $password,
        bool $is_active,
        string $role,

    )
    {
        return parent::__construct($id, $name, $email, $password, $is_active, 'admin');
    }


    public function save(PDO $pdo) : bool {
        
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role 
        VALUES (:name, :email, :password, :role)");


        return $stmt->execute([
            ':name'=> $this->name,
            ':email'=> $this->email,
            ':password'=> $this->password,
            ':is_active' => $this->is_active,
            ':role' => $this->role
        ]);
    }



}