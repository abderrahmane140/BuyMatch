<?php

require_once __DIR__ . "/../Model/Organizer.php";
require_once __DIR__ . "/../Model/Buyer.php";
require_once __DIR__ . "/../Model/Matchs.php";
require_once __DIR__ . "/../Core/Middleware.php";




class AdminController{

    public function dashboard() {

        Middleware::allow('admin');

        require_once __DIR__ . "/../Views/admin/index.php";
    }

    public function organizers() {

        Middleware::allow('admin');


        $organizers = Organizer::getAllOrganizer();

        require_once __DIR__ . "/../Views/admin/orgnizar.php";

    }

    public function users() {

        Middleware::allow('admin');


        $users = Buyer::getBuyers();


        require_once __DIR__ . "/../Views/admin/users.php";

    }


    public function matches() {

        Middleware::allow('admin');

        
        $matches = Matchs::getMatchesAdim();


        require_once __DIR__ . "/../Views/admin/matches.php";

    }

    public function Activete() {

        Middleware::allow('admin');



        $user_id = (int) $_POST['organizer_id'];

        if ($user_id <= 0) {
            header("Location: /BuyMatch/admin/organizers");
            exit();
        }

        $organizer = Organizer::findById($user_id);

        if (!$organizer) {
            header("Location: /BuyMatch/admin/organizers");
            exit();
        }

        $newStatus = $organizer['is_active'] ? 0 : 1;

        Organizer::activete($newStatus, $user_id);
        header("Location: /BuyMatch/admin/organizers");
        exit();

    }

    public function ActiveteUser() {

        Middleware::allow('admin');

        $user_id =  (int) $_POST['user_id'];

        if ($user_id  <= 0) {
            header("Location: /BuyMatch/admin/users");
            exit();
        }

        $user = Buyer::findById($user_id);


        if (!$user) {
            header("Location: /BuyMatch/admin/users");
            exit();
        }

        $newStatus = $user['is_active'] ? 0 : 1;

        Buyer::activete($newStatus, $user_id);
        header("Location: /BuyMatch/admin/users");
        exit();
        

    }

    public function matcheUpdate() {

        Middleware::allow('admin');

        $matchId = (int) $_POST['match_id'];
        $status =(string) $_POST['status'];

        if(Matchs::updateStatus($status, $matchId)) {
            header("Location: /BuyMatch/admin/matches");
            exit();
        }
    }

}
?>