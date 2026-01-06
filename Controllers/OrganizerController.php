<?php
require_once __DIR__ . "/../Model/Organizer.php";
require_once __DIR__ . "/../Model/Matchs.php";


class OrganizerController {


    public function orgDashboard(){
        require_once __DIR__ . "/../Views/organizer/index.php";
    }

    public function matches(){
        $matchs = Organizer::findMatchByOrganizer(3);



        require_once __DIR__ . "/../Views/organizer/matches.php";
    }

    public function create() {

        session_start();
        $error = [];

        $title = trim($_POST['title']);
        $location = trim($_POST['location']);
        $match_date = trim($_POST['match_date']);
        $organizer_id = 3; //$_SESSION['user_id']

 
        if (!$title || !$location || !$match_date) {
            $_SESSION['error'] = "All fields are required";
            header("Location: /BuyMatch/organizer/create");
            exit();
        }

        Matchs::save(
            $title,
            $location,
            $match_date,
            $organizer_id
        );
        
        header("Location: /BuyMatch/organizer");
        exit();
    }

    public function update() {
         session_start();
        $error = [];

        $title = trim($_POST['title']);
        $location = trim($_POST['location']);
        $match_date = trim($_POST['match_date']);
        $organizer_id = 3; //$_SESSION['user_id']
        $match_id = $_POST['match_id'];

        if (!$title || !$location || !$match_date) {
            $_SESSION['error'] = "All fields are required";
            header("Location: /BuyMatch/organizer/create");
            exit();
        }

        Matchs::update(
            $match_id,
            $title,
            $location,
            $match_date,
            $organizer_id
        );

        header("Location: /BuyMatch/organizer/matches");
        exit();

    }


    public function delete()
    {
        $matchId = (int) ($_POST['matchId'] ?? 0);


        if ($matchId <= 0) {
            header("Location: /BuyMatch/organizer/matches");
            exit();
        }

        Matchs::delete($matchId);

        header("Location: /BuyMatch/organizer/matches");
        exit();
    }




}