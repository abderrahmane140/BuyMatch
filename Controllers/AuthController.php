<?php
require_once __DIR__ . "/../Model/Buyer.php";
require_once __DIR__ . "/../Model/Organizer.php";
require_once __DIR__ . '/../Core/Middleware.php';



class AuthController {




    public function ShowRegisterForm() {

        Middleware::guest();
        require_once __DIR__ . '/../Views/auth/register.php';
    }


    public function ShowLoginForm() {

        Middleware::guest();

        require_once __DIR__ . '/../Views/auth/login.php';
    }

    public function register() {
        session_start();

        $errors = [];
        $allowedRoles = ['buyer', 'organizer'];

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $role = $_POST['role'] ?? '';
        $phone = $_POST['phone'] ?? null;  
        $profile_photo = null;

        
        if (empty($name) || empty($email) || empty($password) || empty($role)) {
            $errors[] = 'All fields are required!';
        }

        if(!in_array($role, $allowedRoles)) {
            $errors[] = 'Select an allowed Role';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Invalid email format!';
        }

         
        if (!empty($_FILES['photo']['name'])) {
            $uploadDir = __DIR__ . '/../Uploads/';
            $fileName = time() . '_' . basename($_FILES['photo']['name']);
            if (move_uploaded_file($_FILES['photo']['tmp_name'], $uploadDir . $fileName)) {
                $profile_photo = $fileName;   
            } else {
                $errors[] = 'Failed to upload profile photo.';
            }
        }

         
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            header("Location: /BuyMatch/register");
            exit();
        }

            
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

         
        switch($role) {
            case 'buyer':
                $user = new Buyer($name, $email, $hashedPassword, $role, true, $phone, $profile_photo);
                break;
            case 'organizer':
                $user = new Organizer($name, $email, $hashedPassword, $role, true, $phone, $profile_photo);
                break;
            default:
                throw new Exception("Role not allowed");
        }

         
        if ($user->save(Database::getConnection())) {
            $_SESSION['success'] = "Registration successful. Please wait for activation.";
            header("Location: /BuyMatch/login");
            exit();
        }

         
        $_SESSION['errors'][] = "Registration failed!";
        header("Location: /BuyMatch/register");
        exit();
    }


    public function login() {

        session_start();
        $errors = [];


        
        
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);
        
        if (empty($email) || empty($password)) {
                $errors[] = 'Both fields are required!';
            }
            
            
        $user = User::findByEmail($email);
        
        if (!$user || !password_verify($password, $user['password'])) {
                $errors[] = 'Invalid credentials!';
        }
        
           
        if ($user && !$user['is_active']) {
            $errors[] = 'Your account is pending admin approval. Please wait.';
        }
        
        if(!empty($errors)){
            $_SESSION['errors'] = $errors;
            header("Location: /BuyMatch/login");
            exit();
        }
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['email'] = $user['email'];






        switch ($user['role']) {
                case 'admin':
                    header("Location: /BuyMatch/admin");
                    break;

                case 'organizer':
                    header("Location: /BuyMatch/organizer");
                    break;

                case 'buyer':
                    header("Location: /BuyMatch/");
                    break;

                default:
                    session_destroy();
                    die('Invalid role');
        }
        exit();

    }


    public function logout(){
        session_start();
        session_destroy();

        header("Location: /BuyMatch/login");
        exit();
    }

}

?>