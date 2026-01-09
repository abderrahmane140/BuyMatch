<?php

require_once __DIR__ . "/../Core/Databae.php";


class Matchs {

    private int $id;
    private string $title;
    private string $location;
    private string $match_date;
    private int $organizer_id;

    private string $team1_name;
    private ?string $team1_logo;

    private string $team2_name;
    private ?string $team2_logo;

    private int $duration;
    private int $total_seats;

    public function __construct(
        string $title,
        string $location,
        string $match_date,
        int $organizer_id,
        string $team1_name,
        ?string $team1_logo,
        string $team2_name,
        ?string $team2_logo,
        int $duration = 90,
        int $total_seats = 0
    ) {
        $this->title        = $title;
        $this->location     = $location;
        $this->match_date   = $match_date;
        $this->organizer_id = $organizer_id;

        $this->team1_name   = $team1_name;
        $this->team1_logo   = $team1_logo;
        $this->team2_name   = $team2_name;
        $this->team2_logo   = $team2_logo;

        $this->duration     = $duration;
        $this->total_seats  = $total_seats;
    }

    

    public static function save(
        string $title,
        string $location,
        string $match_date,
        string $team1_name,
        ?string $team1_logo,
        string $team2_name,
        ?string $team2_logo,
        int $duration,
        int $total_seats,
        int $organizer_id
    ): bool {

        $pdo = Database::getConnection();

        $stmt = $pdo->prepare("
            INSERT INTO matches (
                title, location, match_date,
                team1_name, team1_logo,
                team2_name, team2_logo,
                duration, total_seats,
                organizer_id
            )
            VALUES (
                :title, :location, :match_date,
                :team1_name, :team1_logo,
                :team2_name, :team2_logo,
                :duration, :total_seats,
                :organizer_id
            )
        ");

        return $stmt->execute([
            ':title'        => $title,
            ':location'     => $location,
            ':match_date'   => $match_date,
            ':team1_name'   => $team1_name,
            ':team1_logo'   => $team1_logo,
            ':team2_name'   => $team2_name,
            ':team2_logo'   => $team2_logo,
            ':duration'     => $duration,
            ':total_seats'  => $total_seats,
            ':organizer_id' => $organizer_id
        ]);
    }

    
    public static function update(
        int $match_id,
        string $title,
        string $location,
        string $match_date,
        string $team1_name,
        ?string $team1_logo,
        string $team2_name,
        ?string $team2_logo,
        int $duration,
        int $total_seats,
        int $organizer_id
    ): bool {

        $pdo = Database::getConnection();

        $stmt = $pdo->prepare("
            UPDATE matches
            SET 
                title = :title,
                location = :location,
                match_date = :match_date,
                team1_name = :team1_name,
                team1_logo = :team1_logo,
                team2_name = :team2_name,
                team2_logo = :team2_logo,
                duration = :duration,
                total_seats = :total_seats
            WHERE id = :id AND organizer_id = :organizer_id
        ");

        return $stmt->execute([
            ':id'           => $match_id,
            ':title'        => $title,
            ':location'     => $location,
            ':match_date'   => $match_date,
            ':team1_name'   => $team1_name,
            ':team1_logo'   => $team1_logo,
            ':team2_name'   => $team2_name,
            ':team2_logo'   => $team2_logo,
            ':duration'     => $duration,
            ':total_seats'  => $total_seats,
            ':organizer_id' => $organizer_id
        ]);
    }




    public static function delete(int $matchId): bool {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("DELETE FROM matches WHERE id = :id");
        return $stmt->execute([':id' => $matchId]);
    }

    

        public static function getAll(): array {
            $pdo = Database::getConnection();
            $stmt = $pdo->query("
                SELECT m.*, 
                    GROUP_CONCAT(c.name ORDER BY c.id SEPARATOR '|') as category_names,
                    GROUP_CONCAT(c.price ORDER BY c.id SEPARATOR '|') as category_prices
                FROM matches m
                LEFT JOIN categories c ON m.id = c.match_id 
                WHERE m.status = 'approved' 
                GROUP BY m.id
                ORDER BY m.match_date ASC
            ");
            return $stmt->fetchAll();
        }


    public static function updateStatus(string $status, int $matchId): bool {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            UPDATE matches 
            SET status = :status 
            WHERE id = :matchId
        ");

        return $stmt->execute([
            ':status'  => $status,
            ':matchId' => $matchId
        ]);
    }

    public static function getMatchesAdim() {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT * FROM matches ORDER BY match_date ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //for client
    public static function getMatch(int $id) {
        $pdo = Database::getConnection();

        $stmt = $pdo->prepare("
            SELECT *
            FROM matches
            WHERE id = :id
        ");

        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function getMatchCategories(int $matchId) {
        $pdo = Database::getConnection();

        $stmt = $pdo->prepare("
            SELECT id, name, price
            FROM categories
            WHERE match_id = :id
        ");

        $stmt->execute(['id' => $matchId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }




}
