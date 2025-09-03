<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Candidats - CRUD MySQL</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-size: 2.5em;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }
        
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .stat-value {
            font-size: 2em;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 0.9em;
            opacity: 0.9;
        }
        
        .form-container {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
            border: 2px solid #e9ecef;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 15px;
        }
        
        input, select, button {
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        input:focus, select:focus {
            border-color: #667eea;
            outline: none;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .btn {
            cursor: pointer;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .btn-primary {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            border: none;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-success, .btn-danger, .btn-warning {
            padding: 8px 15px;
            font-size: 12px;
            border: none;
            border-radius: 5px;
        }
        
        .btn-success {
            background: linear-gradient(45deg, #28a745, #20c997);
            color: white;
        }
        
        .btn-danger {
            background: linear-gradient(45deg, #dc3545, #e83e8c);
            color: white;
        }
        
        .btn-warning {
            background: linear-gradient(45deg, #ffc107, #fd7e14);
            color: #212529;
        }
        
        .controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        th {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        tr:hover {
            background: #f8f9fa;
            transition: background 0.3s ease;
        }
        
        .note {
            font-weight: bold;
            padding: 5px 10px;
            border-radius: 20px;
            color: white;
            text-align: center;
        }
        
        .note-excellent { background: #28a745; }
        .note-bon { background: #17a2b8; }
        .note-moyen { background: #ffc107; color: #212529; }
        .note-faible { background: #dc3545; }
        
        .actions {
            display: flex;
            gap: 5px;
        }
        
        .message {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: bold;
        }
        
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        
        .date {
            font-size: 0.9em;
            color: #666;
        }
        
        @media (max-width: 768px) {
            .container { padding: 15px; }
            .form-row { grid-template-columns: 1fr; }
            .controls { flex-direction: column; align-items: stretch; }
            table { font-size: 14px; }
            th, td { padding: 10px; }
            .stats-container { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🎯 Gestion des Candidats - MySQL</h1>
        
        <?php
        // Inclusion de la configuration
        require_once 'etudiant.php';
        
        // Initialisation
        try {
            $database = new Database();
            $candidatManager = new CandidatManager($database);
        } catch (Exception $e) {
            die("<div class='message error'>Erreur de connexion à la base de données : " . $e->getMessage() . "</div>");
        }
        
        $message = '';
        $messageType = '';
        
        // Traitement des actions CRUD
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            
            try {
                switch($action) {
                    case 'create':
                        // Validation
                        $email = $_POST['email'];
                        if ($candidatManager->emailExists($email)) {
                            $message = "❌ Cet email existe déjà !";
                            $messageType = 'error';
                            break;
                        }
                        
                        $data = [
                            'nom' => trim($_POST['nom']),
                            'prenom' => trim($_POST['prenom']),
                            'email' => trim($_POST['email']),
                            'note' => (int)$_POST['note'],
                            'poste' => trim($_POST['poste'])
                        ];
                        
                        if ($candidatManager->createCandidat($data)) {
                            $message = "✅ Candidat ajouté avec succès !";
                            $messageType = 'success';
                        } else {
                            $message = "❌ Erreur lors de l'ajout du candidat.";
                            $messageType = 'error';
                        }
                        break;
                        
                    case 'update':
                        $id = (int)$_POST['id'];
                        $email = $_POST['email'];
                        
                        // Vérifier si l'email existe pour un autre candidat
                        if ($candidatManager->emailExists($email, $id)) {
                            $message = "❌ Cet email est déjà utilisé par un autre candidat !";
                            $messageType = 'error';
                            break;
                        }
                        
                        $data = [
                            'nom' => trim($_POST['nom']),
                            'prenom' => trim($_POST['prenom']),
                            'email' => trim($_POST['email']),
                            'note' => (int)$_POST['note'],
                            'poste' => trim($_POST['poste'])
                        ];
                        
                        if ($candidatManager->updateCandidat($id, $data)) {
                            $message = "✅ Candidat modifié avec succès !";
                            $messageType = 'success';
                        } else {
                            $message = "❌ Erreur lors de la modification du candidat.";
                            $messageType = 'error';
                        }
                        break;
                        
                    case 'delete':
                        $id = (int)$_POST['id'];
                        
                        if ($candidatManager->deleteCandidat($id)) {
                            $message = "✅ Candidat supprimé avec succès !";
                            $messageType = 'success';
                        } else {
                            $message = "❌ Erreur lors de la suppression du candidat.";
                            $messageType = 'error';
                        }
                        break;
                }
            } catch (Exception $e) {
                $message = "❌ Erreur : " . $e->getMessage();
                $messageType = 'error';
            }
        }
        
        // Récupération des statistiques
        $stats = $candidatManager->getStatistics();
        
        // Récupération des candidats
        $sortBy = $_GET['sort'] ?? 'id';
        $sortOrder = $_GET['order'] ?? 'ASC';
        
        $candidats = $candidatManager->getAllCandidats($sortBy, strtoupper($sortOrder));
        
        // Candidat à éditer
        $editCandidat = null;
        if (isset($_GET['edit'])) {
            $editCandidat = $candidatManager->getCandidatById((int)$_GET['edit']);
        }
        ?>
        
        <!-- Statistiques -->
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-value"><?= $stats['total_candidats'] ?></div>
                <div class="stat-label">Total Candidats</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= number_format($stats['note_moyenne'], 1) ?></div>
                <div class="stat-label">Note Moyenne</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= $stats['excellents'] ?></div>
                <div class="stat-label">Excellents (≥16)</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= $stats['bons'] ?></div>
                <div class="stat-label">Bons (12-15)</div>
            </div>
        </div>
        
        <?php if($message): ?>
            <div class="message <?= $messageType ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>
        
        <!-- Formulaire d'ajout/modification -->
        <div class="form-container">
            <h2><?= $editCandidat ? '✏️ Modifier le candidat' : '➕ Ajouter un nouveau candidat' ?></h2>
            <form method="POST">
                <input type="hidden" name="action" value="<?= $editCandidat ? 'update' : 'create' ?>">
                <?php if($editCandidat): ?>
                    <input type="hidden" name="id" value="<?= $editCandidat['id'] ?>">
                <?php endif; ?>
                
                <div class="form-row">
                    <input type="text" name="nom" placeholder="Nom" required 
                           value="<?= $editCandidat ? htmlspecialchars($editCandidat['nom']) : '' ?>">
                    <input type="text" name="prenom" placeholder="Prénom" required 
                           value="<?= $editCandidat ? htmlspecialchars($editCandidat['prenom']) : '' ?>">
                    <input type="email" name="email" placeholder="Email" required 
                           value="<?= $editCandidat ? htmlspecialchars($editCandidat['email']) : '' ?>">
                </div>
                
                <div class="form-row">
                    <input type="number" name="note" placeholder="Note (0-20)" min="0" max="20" required 
                           value="<?= $editCandidat ? $editCandidat['note'] : '' ?>">
                    <input type="text" name="poste" placeholder="Poste" required 
                           value="<?= $editCandidat ? htmlspecialchars($editCandidat['poste']) : '' ?>">
                    <button type="submit" class="btn btn-primary">
                        <?= $editCandidat ? '💾 Modifier' : '➕ Ajouter' ?>
                    </button>
                </div>
            </form>
            
            <?php if($editCandidat): ?>
                <a href="?" style="display: inline-block; margin-top: 10px; color: #666; text-decoration: none;">
                    ❌ Annuler la modification
                </a>
            <?php endif; ?>
        </div>
        
        <!-- Contrôles de tri -->
        <div class="controls">
            <h2>📋 Liste des candidats (<?= count($candidats) ?>)</h2>
            <div>
                <select onchange="window.location.href='?sort=' + this.value + '&order=' + document.getElementById('order').value">
                    <option value="id" <?= $sortBy === 'id' ? 'selected' : '' ?>>Trier par ID</option>
                    <option value="nom" <?= $sortBy === 'nom' ? 'selected' : '' ?>>Trier par Nom</option>
                    <option value="note" <?= $sortBy === 'note' ? 'selected' : '' ?>>Trier par Note</option>
                    <option value="date_creation" <?= $sortBy === 'date_creation' ? 'selected' : '' ?>>Trier par Date</option>
                </select>
                
                <select id="order" onchange="window.location.href='?sort=' + document.querySelector('select').value + '&order=' + this.value">
                    <option value="ASC" <?= $sortOrder === 'ASC' ? 'selected' : '' ?>>Croissant</option>
                    <option value="DESC" <?= $sortOrder === 'DESC' ? 'selected' : '' ?>>Décroissant</option>
                </select>
            </div>
        </div>
        
        <!-- Tableau des candidats -->
        <?php if(!empty($candidats)): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Note</th>
                        <th>Poste</th>
                        <th>Date Création</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($candidats as $candidat): ?>
                        <tr>
                            <td><?= $candidat['id'] ?></td>
                            <td><?= htmlspecialchars($candidat['nom']) ?></td>
                            <td><?= htmlspecialchars($candidat['prenom']) ?></td>
                            <td><?= htmlspecialchars($candidat['email']) ?></td>
                            <td>
                                <?php
                                $note = $candidat['note'];
                                $class = '';
                                if($note >= 16) $class = 'note-excellent';
                                elseif($note >= 12) $class = 'note-bon';
                                elseif($note >= 8) $class = 'note-moyen';
                                else $class = 'note-faible';
                                ?>
                                <span class="note <?= $class ?>"><?= $note ?>/20</span>
                            </td>
                            <td><?= htmlspecialchars($candidat['poste']) ?></td>
                            <td class="date">
                                <?= date('d/m/Y H:i', strtotime($candidat['date_creation'])) ?>
                            </td>
                            <td class="actions">
                                <a href="?edit=<?= $candidat['id'] ?>" class="btn btn-warning">✏️</a>
                                <form method="POST" style="display: inline;" 
                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce candidat ?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $candidat['id'] ?>">
                                    <button type="submit" class="btn btn-danger">🗑️</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div style="text-align: center; padding: 40px; color: #666; font-size: 18px;">
                📭 Aucun candidat trouvé. Commencez par en ajouter un !
            </div>
        <?php endif; ?>
    </div>
</body>
</html>