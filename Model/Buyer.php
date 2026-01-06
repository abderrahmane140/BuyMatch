<?php


require_once __DIR__ . "/../Core/Databae.php";
require_once __DIR__ . "/../Model/User.php";



class Buyer extends User{

    public function __construct
    (
        string $name,
        string $email,
        string $password,
        string $role,
        bool $is_active,
        ?string $phone = null,
        ?string $profile_photo = null
    )
    {
        return parent::__construct($name, $email, $password, 'buyer', $is_active, $phone, $profile_photo);
    }




    public function save(PDO $pdo) : bool {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, phone, profile_photo) 
        VALUES (:name, :email, :password, :role, :phone, :profile_photo)");


        return $stmt->execute([
            ':name'=> $this->name,
            ':email'=> $this->email,
            ':password'=> $this->password,
            ':role' => $this->role,
            ':phone'=> $this->phone,
            ':profile_photo'=> $this->profile_photo,
        ]);
    }


    public static function getBuyers() {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM users where role = 'buyer'");
        $stmt->execute();
        return $stmt->fetchAll();
    }




}
