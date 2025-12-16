<?php
require_once __DIR__ . '/../config/Database.php';

class Produit {
    private PDO $db;

    public function __construct() {
        $this->db = (new Database())->getConnection(); 
    }

    public function lesproduits() {
        $sql = "SELECT * FROM produits";
        $req = $this->db->query($sql);
        return $req->fetchAll(PDO::FETCH_ASSOC);
    }

    public function delete($id) {
        $sql = "DELETE FROM produits WHERE id = ?";
        $stmt = $this->db->prepare($sql); 
        return $stmt->execute([$id]);
    }

    public function find($id) {
    $sql = "SELECT * FROM produits WHERE id = ?";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
    }

public function update($id, $nom, $prix, $quantite, $image = null) {
    if ($image) {
        $sql = "UPDATE produits 
                SET nom = :nom, prix = :prix, quantite = :quantite, image = :image
                WHERE id = :id";
        $params = [
            ':nom' => $nom,
            ':prix' => $prix,
            ':quantite' => $quantite,
            ':image' => $image,
            ':id' => $id
        ];
    } else {
        $sql = "UPDATE produits 
                SET nom = :nom, prix = :prix, quantite = :quantite
                WHERE id = :id";
        $params = [
            ':nom' => $nom,
            ':prix' => $prix,
            ':quantite' => $quantite,
            ':id' => $id
        ];
    }

    $stmt = $this->db->prepare($sql);
    return $stmt->execute($params);
}


public function create($nom, $prix, $quantite, $image = null) {
    $sql = "INSERT INTO produits (nom, prix, quantite, image)
            VALUES (:nom, :prix, :quantite, :image)";
    $stmt = $this->db->prepare($sql);
    return $stmt->execute([
        ':nom' => $nom,
        ':prix' => $prix,
        ':quantite' => $quantite,
        ':image' => $image
    ]);
}

}