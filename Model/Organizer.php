<?php


require_once __DIR__ . "/../Core/Databae.php";
require_once __DIR__ . "/../Model/Matchs.php";
require_once __DIR__ . "/../Model/User.php";


class Organizer extends User {


    public function __construct
    (
        string $name,
        string $email,
        string $password,
        bool $is_active,
        string $role,
        ?string $phone = null,
        ?string $profile_photo = null
    )
    {
        return parent::__construct($name, $email, $password, $is_active, 'organizer', $phone, $profile_photo);
    }



    public function save(PDO $pdo) : bool{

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

    public static function findMatchByOrganizer($organizer_id) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM matches WHERE organizer_id = :organizer_id");
        $stmt->execute([':organizer_id' => $organizer_id]);
        return $stmt->fetchAll();
    }

    public static function getAllOrganizer() {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE role = 'organizer'");
        $stmt->execute();
        return $stmt->fetchAll();
    }



}
