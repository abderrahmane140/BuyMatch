<?php

require_once __DIR__ . "/../Core/Databae.php";


abstract class User {
    protected int $id;
    protected string $name;
    protected string $email;
    protected string $password;
    protected string $role;
    protected bool $is_active;
    protected ?string $profile_photo;
    protected ?string $phone;


    public function __construct
    (
        string $name,
        string $email,
        string $password,
        bool $is_active,
        string $role,
        ?string $phone,
        ?string $profile_photo

    )
    {

        $this->name = $name;
        $this->email= $email;
        $this->password = $password;
        $this->role = $role;
        $this->is_active = $is_active;
        $this->phone = $phone;
        $this->profile_photo = $profile_photo;
    }


    abstract public function save(PDO $pdo) : bool;


    public function getName() {
        return $this->name;
    }

    public function getEmail(){
        return $this->email;
    }


    public static function findByEmail($email) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public static function findById($id) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }


    public static function activete(int $is_active,int $user_id) : bool{
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("UPDATE users SET is_active = :is_active WHERE id = :user_id");
        return $stmt->execute([':is_active' => $is_active, ':user_id'=> $user_id]);
    }
}