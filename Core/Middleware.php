<?php

class Middleware
{
    private static function startSession()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Only logged-in users
     */
    public static function auth()
    {
        self::startSession();

        if (!isset($_SESSION['user_id'])) {
            header('Location: /BuyMatch/login');
            exit;
        }
    }

    /**
     * Role-based access
     */
    public static function role($allowedRoles)
    {
        self::startSession();

        if (!isset($_SESSION['role'])) {
            http_response_code(403);
            die('Access denied');
        }

        if (is_string($allowedRoles)) {
            $allowedRoles = [$allowedRoles];
        }

        if (!in_array($_SESSION['role'], $allowedRoles)) {
            header("Location: /BuyMatch");
        }
    }

    /**
     * Auth + Role together
     */
    public static function allow($roles)
    {
        self::auth();
        self::role($roles);
    }


    public static function guest(){
        if(session_status() === PHP_SESSION_NONE) {
                session_start();
        }

        if(isset($_SESSION['user_id']))  {
            switch ($_SESSION['role']) {
                case 'admin' :
                    header("Location: /BuyMatch/admin");
                break;
                case 'organizer' :
                    header("Location: /BuyMatch/organizer");
                break;
                default: 
                    header('location: /BuyMatch/');
            }
            exit;
        }
    }
}
