<?php 
require_once __DIR__ . '/config/database.php';
$categories = $pdo->query("SELECT id_categorie , nom_categorie FROM categories order by nom_categorie")->fetchAll(PDO::FETCH_ASSOC);
//la categorie choisi dans l url
$cat = isset($_GET['categorie']) ? (int) $_GET['categorie'] : 0;

if($cat > 0){
    $stmt = $pdo->prepare("SELECT c.id_course, c.titre_course , c.formateur , c.prix , cat.nom_categorie 
                    FROM courses c
                    INNER JOIN categories cat ON c.categorie_id = cat.id_categorie 
                    where c.statut = 'publie' and cat.id_categorie = ? order by c.titre_course");
    $stmt->execute([$cat]);
}else{
    $stmt = $pdo->query("SELECT c.id_course ,c.titre_course , c.formateur , c.prix , cat.nom_categorie 
                    FROM courses c
                    INNER JOIN categories cat ON c.categorie_id = cat.id_categorie 
                    where c.statut = 'publie' order by c.titre_course");
}
//on a utiliser query car rien ne vient ici par l user 
// $stmt = $pdo->query("SELECT c.titre_course , c.formateur , c.prix , cat.nom_categorie 
//                     FROM courses c
//                     INNER JOIN categories cat ON c.categorie_id = cat.id_categorie 
//                     where c.statut = 'publie' order by c.titre_course");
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
    <form action="" method="get">
        <select name="categorie" id="">
            <option value="0">Toutes les catégories</option>
            <?php 
            foreach($categories as $categ):
            ?>
            <option value="<?= (int) $categ['id_categorie'] ?>" <?= $cat === (int) $categ['id_categorie'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($categ['nom_categorie']) ?>
            </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Filtrer</button>
    </form>
    <?php foreach($courses as $course): ?>
        <div>
            <h3>
                <a href="cours.php?id=<?= (int) $course['id_course'] ?>">
                    <?= htmlspecialchars($course['titre_course']) ?>
                </a>
            </h3>
            <p><?= htmlspecialchars($course['formateur']) ?> , <?= htmlspecialchars($course['prix']) ?> DH </p>    
            <p>Categorie du cours :<?= htmlspecialchars($course['nom_categorie']) ?></p>
        </div>
    <?php endforeach; ?>

    <?php 
    if(empty($courses)) :?>
    <p>Aucun cours dans cette catégorie</p>
    <?php endif; ?>
</body>
</html>