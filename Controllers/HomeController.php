<?php

require_once __DIR__ . "/../Model/Matchs.php";
require_once __DIR__ . '/../Core/Middleware.php';

class HomeController {
    public function home() {
        require_once __DIR__ . "/../Views/client/index.php";
    }

    public function matches() {
        $matchs = Matchs::getAll();

        require_once __DIR__ . "/../Views/client/matches.php";

    }


    //detail page 
    public function show(int $id) {

        Middleware::auth();

        $match = Matchs::getMatch($id);

        if (!$match) {
            http_response_code(404);
            echo "Match not found";
            return;
        }

        $categories = Matchs::getMatchCategories($id);

        require_once __DIR__ . '/../Views/client/match-details.php';
    }

}