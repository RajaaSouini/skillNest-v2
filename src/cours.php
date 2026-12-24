<?php 
require_once __DIR__ . '/config/database.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0 ;

$stmt = $pdo->prepare("SELECT c.titre_course , c.description_course , c.formateur ,c.niveau , c.langue , c.duree , c.prix , c.note , cat.nom_categorie
                        FROM courses c
                        inner join categories cat on c.categorie_id = cat.id_categorie
                        where c.id_course = ? and c.statut = 'publie'");

$stmt->execute([$id]);
$course = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Skillnest-V2</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    <p><a href="index.php">Retour au cours</a></p>
    <?php if($course): ?>
        <h1><?= htmlspecialchars($course['titre_course']) ?></h1>
        <p>Catégorie : <?= htmlspecialchars($course['nom_categorie']) ?></p>
        <p><?= htmlspecialchars($course['description_course']) ?></p>
        <p>Formateur : <?= htmlspecialchars($course['formateur']) ?></p>
        <p>Niveau : <?= htmlspecialchars($course['niveau']) ?> . Langue <?= htmlspecialchars($course['langue']) ?></p>
        <p>Durée : <?= htmlspecialchars($course['duree']) ?> h . Prix <?= htmlspecialchars($course['prix']) ?> DH</p>
    <?php else: ?>
        <p>Cours introuvable</p>
    <?php endif; ?>
</body>
</html>