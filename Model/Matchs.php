<?php

class Matchs {
    private int $Id;
    private string $title;
    private string $location;
    private string $match_date;
    private int $organizer_id;



    public function __construct
    (
        string $title,
        string $location,
        string $match_date,
        string $organizer_id
    )
    {
        $this->title = $title;
        $this->location = $location;
        $this->match_date = $match_date;
        $this->organizer_id = $organizer_id;
    
    }

    public static function save(string $title, string $location, string $match_date, int $organizer_id) : bool {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
        INSERT INTO matches 
        (title, location, match_date, organizer_id)
        VALUES (:title, :location, :match_date, :organizer_id)
        ");

        return $stmt->execute([
            ':title' => $title,
            ':location' => $location,
            ':match_date' => $match_date,
            ':organizer_id' => $organizer_id
        ]);
    }

    public static function update(int $match_id, string $title, string $location, string $match_date, int $organizer_id)  {
    
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
                UPDATE matches
                SET title = :title, location = :location, match_date = :match_date
                WHERE id = :id AND organizer_id = :organizer_id
            ");

            return $stmt->execute([
                ':id' => $match_id,
                ':title' => $title,
                ':location' => $location,
                ':match_date' => $match_date,
                ':organizer_id' => $organizer_id,

            ]);
    }
    
    public static function delete(int $matchId): bool
    {
        $pdo = Database::getConnection();

        $stmt = $pdo->prepare("DELETE FROM matches WHERE id = :id");
        return $stmt->execute([':id' => $matchId]);
    }


    public static function getAll(){

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM matches");
        $stmt->execute();
        return $stmt->fetchAll();
    }


    public static function updateStatus(string $status, int $matchId) : bool {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("UPDATE matches SET status = :status WHERE id = :matchId");
        return $stmt->execute([
            ':status' => $status,
            ':matchId' => $matchId
        ]);

    }

}




?>