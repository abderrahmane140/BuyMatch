<?php

class Categorie {
    private int $id;
    private int $match_id;
    private string $name;
    private float $price;

    public function __construct(int $match_id, string $name, float $price)
    {
        $this->match_id = $match_id;
        $this->name = $name;
        $this->price = $price;
    }

    public function save(): bool {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            INSERT INTO categories (match_id, name, price)
            VALUES (:match_id, :name, :price)
        ");

        return $stmt->execute([
            ':match_id' => $this->match_id,
            ':name' => $this->name,
            ':price' => $this->price
        ]);
    }

    public static function deleteByMatch(int $match_id): bool {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("DELETE FROM categories WHERE match_id = :match_id");
        return $stmt->execute([':match_id' => $match_id]);
    }

    public static function getByMatch(int $match_id) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM categories WHERE match_id = :match_id");
        $stmt->execute([':match_id' => $match_id]);
        return $stmt->fetchAll();
    }
}
