<?php
require_once __DIR__ . "/../Model/Organizer.php";
require_once __DIR__ . "/../Model/Matchs.php";
require_once __DIR__ . "/../Model/Categorie.php";
require_once __DIR__ . '/../Core/Middleware.php';



class OrganizerController {


    public function orgDashboard(){

        Middleware::allow('organizer');

        require_once __DIR__ . "/../Views/organizer/index.php";
    }

    public function matches(){

        Middleware::allow('organizer');
        $matchs = Organizer::findMatchByOrganizer(3);

        // var_dump($matchs);

        require_once __DIR__ . "/../Views/organizer/matches.php";
    }

   public function create() {

    Middleware::allow('organizer');

    session_start();

    $title = trim($_POST['title']);
    $location = trim($_POST['location']);
    $match_date = trim($_POST['match_date']);
    $team1_name = trim($_POST['team1_name']);
    $team2_name = trim($_POST['team2_name']);
    $duration = (int)($_POST['duration'] ?? 90);
    $total_seats = (int)($_POST['total_seats'] ?? 0);
    $organizer_id = 3;

    if (!$title || !$location || !$match_date || !$team1_name || !$team2_name) {
        $_SESSION['error'] = "All fields are required";
        header("Location: /BuyMatch/organizer");
        exit();
    }

    // Handle file uploads
    $uploadDir = __DIR__ . '/../Uploads/';
    $team1_logo = null;
    $team2_logo = null;

    if (!empty($_FILES['team1_logo']['name'])) {
        $team1_logo = time() . '_team1_' . basename($_FILES['team1_logo']['name']);
        move_uploaded_file($_FILES['team1_logo']['tmp_name'], $uploadDir . $team1_logo);
    }

    if (!empty($_FILES['team2_logo']['name'])) {
        $team2_logo = time() . '_team2_' . basename($_FILES['team2_logo']['name']);
        move_uploaded_file($_FILES['team2_logo']['tmp_name'], $uploadDir . $team2_logo);
    }

    // Save match
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare("
        INSERT INTO matches 
        (title, location, match_date, organizer_id, team1_name, team1_logo, team2_name, team2_logo, duration, total_seats)
        VALUES
        (:title, :location, :match_date, :organizer_id, :team1_name, :team1_logo, :team2_name, :team2_logo, :duration, :total_seats)
    ");
    $stmt->execute([
        ':title' => $title,
        ':location' => $location,
        ':match_date' => $match_date,
        ':organizer_id' => $organizer_id,
        ':team1_name' => $team1_name,
        ':team1_logo' => $team1_logo,
        ':team2_name' => $team2_name,
        ':team2_logo' => $team2_logo,
        ':duration' => $duration,
        ':total_seats' => $total_seats
    ]);

    $match_id = $pdo->lastInsertId();

    // Save categories
    if (!empty($_POST['categories'])) {
        foreach ($_POST['categories'] as $cat) {
            if (!empty($cat['name']) && !empty($cat['price'])) {
                $category = new Categorie(
                    $match_id,
                    $cat['name'],
                    (float)$cat['price']
                );
                $category->save();
            }
        }
    }

    header("Location: /BuyMatch/organizer");
    exit();
}



    public function update() {

        Middleware::allow('organizer');

        session_start();
        $errors = [];

        $match_id     = (int)($_POST['match_id'] ?? 0);
        $title        = trim($_POST['title']);
        $location     = trim($_POST['location']);
        $match_date   = trim($_POST['match_date']);
        $team1_name   = trim($_POST['team1_name']);
        $team2_name   = trim($_POST['team2_name']);
        $duration     = (int)($_POST['duration'] ?? 90);
        $total_seats  = (int)($_POST['total_seats'] ?? 0);
        $organizer_id =$_SESSION['user_id']; 


        

        if (!$match_id || !$title || !$location || !$match_date || !$team1_name || !$team2_name) {
            $_SESSION['error'] = "All fields are required";
            header("Location: /BuyMatch/organizer/matches");
            exit();
        }

        $pdo = Database::getConnection();
        $uploadDir = __DIR__ . '/../Uploads/';

        // Fetch old logos
        $stmt = $pdo->prepare("SELECT team1_logo, team2_logo FROM matches WHERE id = :id");
        $stmt->execute([':id' => $match_id]);
        $oldLogos = $stmt->fetch(PDO::FETCH_ASSOC);

        $team1_logo = $oldLogos['team1_logo'];
        $team2_logo = $oldLogos['team2_logo'];



        // Handle new uploads
        if (!empty($_FILES['team1_logo']['name'])) {
            $fileName = time() . '_team1_' . basename($_FILES['team1_logo']['name']);
            if (move_uploaded_file($_FILES['team1_logo']['tmp_name'], $uploadDir . $fileName)) {
                $team1_logo = $fileName;
            } else {
                $errors[] = 'Failed to upload Team 1 logo';
            }
        }

        if (!empty($_FILES['team2_logo']['name'])) {
            $fileName = time() . '_team2_' . basename($_FILES['team2_logo']['name']);
            if (move_uploaded_file($_FILES['team2_logo']['tmp_name'], $uploadDir . $fileName)) {
                $team2_logo = $fileName;
            } else {
                $errors[] = 'Failed to upload Team 2 logo';
            }
        }

        if (!empty($errors)) {
            $_SESSION['error'] = implode(', ', $errors);
            header("Location: /BuyMatch/organizer/matches");
            exit();
        }

        // Update match
        $success = Matchs::update(
            $match_id,
            $title,
            $location,
            $match_date,
            $team1_name,
            $team1_logo,
            $team2_name,
            $team2_logo,
            $duration,
            $total_seats,
            $organizer_id
        );

        var_dump($success);

        if (!$success) {
            $_SESSION['error'] = "Failed to update match. Please try again.";
            header("Location: /BuyMatch/organizer/matches");
            exit();
        }

        // Update categories
        Categorie::deleteByMatch($match_id);

        if (!empty($_POST['categories'])) {
            foreach ($_POST['categories'] as $cat) {
                if (!empty($cat['name']) && !empty($cat['price'])) {
                    $category = new Categorie(
                        $match_id,
                        $cat['name'],
                        (float)$cat['price']
                    );
                    $category->save();
                }
            }
        }

        $_SESSION['success'] = "Match updated successfully.";
        header("Location: /BuyMatch/organizer/matches");
        exit();
}



public function delete()
{

    Middleware::allow('organizer');
    
    session_start();
    $matchId = (int) ($_POST['matchId'] ?? 0);

    if ($matchId <= 0) {
        $_SESSION['error'] = "Invalid match ID.";
        header("Location: /BuyMatch/organizer/matches");
        exit();
    }

    $pdo = Database::getConnection();

    // Fetch match to get team logos
    $stmt = $pdo->prepare("SELECT team1_logo, team2_logo FROM matches WHERE id = :id");
    $stmt->execute([':id' => $matchId]);
    $match = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($match) {
        $uploadDir = __DIR__ . '/../Uploads/';

        // Delete team logos from server if they exist
        if (!empty($match['team1_logo']) && file_exists($uploadDir . $match['team1_logo'])) {
            unlink($uploadDir . $match['team1_logo']);
        }
        if (!empty($match['team2_logo']) && file_exists($uploadDir . $match['team2_logo'])) {
            unlink($uploadDir . $match['team2_logo']);
        }

        // Delete associated categories
        Categorie::deleteByMatch($matchId);

        // Delete match
        Matchs::delete($matchId);

        $_SESSION['success'] = "Match deleted successfully.";
    } else {
        $_SESSION['error'] = "Match not found.";
    }

    header("Location: /BuyMatch/organizer/matches");
    exit();
}



}