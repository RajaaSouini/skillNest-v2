<?php 
require_once __DIR__ . '/config/database.php';
//on a utiliser query car rien ne vient ici par l user 
$stmt = $pdo->query("SELECT titre_course , formateur , prix FROM courses where statut = 'publie' order by titre_course");
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
//recupere toutes les lignes 
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Skillnest-V2</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    <h1>Nos cours</h1>
    <?php foreach($courses as $course): ?>
        <div>
            <h3><?= htmlspecialchars($course['titre_course']) ?></h3>
            <p><?= htmlspecialchars($course['formateur']) ?> , <?= htmlspecialchars($course['prix']) ?> DH </p>    
        </div>
    <?php endforeach; ?>
</body>
</html>