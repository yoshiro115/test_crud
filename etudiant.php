<?php
require_once "config.php";

/* Classe pour gérer les candidats
 */
class CandidatManager {
    private $pdo;
    
    public function __construct(Database $database) {
        $this->pdo = $database->getPdo();
    }
    
    /**
     * Récupérer tous les candidats avec tri
     */
    public function getAllCandidats($sortBy = 'id', $sortOrder = 'ASC') {
        $allowedSorts = ['id', 'nom', 'prenom', 'email', 'note', 'poste', 'date_creation'];
        $allowedOrders = ['ASC', 'DESC'];
        
        if (!in_array($sortBy, $allowedSorts)) $sortBy = 'id';
        if (!in_array(strtoupper($sortOrder), $allowedOrders)) $sortOrder = 'ASC';
        
        $sql = "SELECT * FROM candidats ORDER BY {$sortBy} {$sortOrder}";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    /**
     * Récupérer un candidat par ID
     */
    public function getCandidatById($id) {
        $sql = "SELECT * FROM candidats WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        
        return $stmt->fetch();
    }
    
    /**
     * Créer un nouveau candidat
     */
    public function createCandidat($data) {
        $sql = "INSERT INTO candidats (nom, prenom, email, note, poste) 
                VALUES (:nom, :prenom, :email, :note, :poste)";
        
        $stmt = $this->pdo->prepare($sql);
        
        return $stmt->execute([
            'nom' => $data['nom'],
            'prenom' => $data['prenom'],
            'email' => $data['email'],
            'note' => $data['note'],
            'poste' => $data['poste']
        ]);
    }
    
    /**
     * Mettre à jour un candidat
     */
    public function updateCandidat($id, $data) {
        $sql = "UPDATE candidats 
                SET nom = :nom, prenom = :prenom, email = :email, 
                    note = :note, poste = :poste 
                WHERE id = :id";
        
        $stmt = $this->pdo->prepare($sql);
        
        return $stmt->execute([
            'id' => $id,
            'nom' => $data['nom'],
            'prenom' => $data['prenom'],
            'email' => $data['email'],
            'note' => $data['note'],
            'poste' => $data['poste']
        ]);
    }
    
    /**
     * Supprimer un candidat
     */
    public function deleteCandidat($id) {
        $sql = "DELETE FROM candidats WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        
        return $stmt->execute(['id' => $id]);
    }
    
    /**
     * Vérifier si un email existe déjà
     */
    public function emailExists($email, $excludeId = null) {
        $sql = "SELECT COUNT(*) FROM candidats WHERE email = :email";
        $params = ['email' => $email];
        
        if ($excludeId) {
            $sql .= " AND id != :id";
            $params['id'] = $excludeId;
        }
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->fetchColumn() > 0;
    }
    
    /**
     * Obtenir des statistiques
     */
    public function getStatistics() {
        $sql = "SELECT 
                    COUNT(*) as total_candidats,
                    AVG(note) as note_moyenne,
                    MAX(note) as note_max,
                    MIN(note) as note_min,
                    COUNT(CASE WHEN note >= 16 THEN 1 END) as excellents,
                    COUNT(CASE WHEN note BETWEEN 12 AND 15 THEN 1 END) as bons,
                    COUNT(CASE WHEN note BETWEEN 8 AND 11 THEN 1 END) as moyens,
                    COUNT(CASE WHEN note < 8 THEN 1 END) as faibles
                FROM candidats";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        
        return $stmt->fetch();
    }
}
?>