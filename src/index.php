<?php
session_start();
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skillnest-V2</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="mx-auto grid min-h-screen max-w-6xl grid-cols-1 content-start gap-6 bg-slate-950 px-4 py-10 text-slate-200 sm:grid-cols-2 lg:grid-cols-3">
    <header class="col-span-full flex items-center justify-between rounded-2xl bg-slate-900 px-6 py-4 shadow-sm ring-1 ring-white/10">
        <a href="?" class="text-xl font-extrabold tracking-tight text-white">Skill<span class="text-cyan-400">nest</span></a>
        <nav class="flex items-center gap-5">
            <a href="index.php" class="text-sm font-semibold text-slate-300 transition hover:text-cyan-300">Nos cours</a>
            <a href="connexion.php" class="text-sm font-semibold text-slate-300 transition hover:text-cyan-300">Connexion</a>
            <a href="inscription.php" class="rounded-xl bg-cyan-400 px-4 py-2 text-sm font-semibold text-slate-950 transition hover:bg-cyan-300">Créer un compte</a>
        </nav>
    </header>
    <section class="col-span-full rounded-3xl bg-gradient-to-br from-slate-900 via-slate-900 to-cyan-950 px-6 py-20 text-center ring-1 ring-white/10 sm:px-12 sm:py-28">
        <p class="text-sm font-semibold uppercase tracking-widest text-cyan-400">Plateforme de formation en ligne</p>
        <h2 class="mx-auto mt-4 max-w-3xl text-4xl font-extrabold leading-tight text-white sm:text-6xl">Apprenez de nouvelles compétences avec Skillnest</h2>
        <p class="mx-auto mt-6 max-w-2xl text-lg leading-relaxed text-slate-300">Skillnest rassemble des cours dans plusieurs catégories, animés par des formateurs. Choisissez un sujet, consultez le programme et progressez à votre rythme.</p>
        <a href="#cours" class="mt-8 inline-block rounded-xl bg-cyan-400 px-8 py-3 font-semibold text-slate-950 transition hover:bg-cyan-300">Découvrir les cours</a>
    </section>

    <h1 id="cours" class="col-span-full text-center text-4xl font-extrabold tracking-tight  bg-gradient-to-r from-cyan-300 to-violet-400 bg-clip-text pb-1 text-transparent">Nos cours</h1>
    <form action="" method="get" class="col-span-full mx-auto flex w-full max-w-xl flex-col gap-3 rounded-2xl bg-slate-900 p-4 shadow-md ring-1 ring-white/10 sm:flex-row">
        <select name="categorie" id="" class="flex-1 cursor-pointer rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm outline-none focus:border-cyan-400 focus:ring-4 focus:ring-cyan-400/20">
            <option value="0">Toutes les catégories</option>
            <?php
            foreach($categories as $categ):
            ?>
            <option value="<?= (int) $categ['id_categorie'] ?>" <?= $cat === (int) $categ['id_categorie'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($categ['nom_categorie']) ?>
            </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="rounded-xl bg-cyan-400 px-6 py-2.5 text-sm font-semibold text-slate-950 transition hover:bg-cyan-300 active:scale-95">Filtrer</button>
    </form>
    <?php foreach($courses as $course): ?>
        <div class="flex flex-col gap-3 rounded-2xl bg-slate-900 p-6 shadow-sm ring-1 ring-white/10 transition hover:-translate-y-1 hover:shadow-xl hover:shadow-cyan-500/20 hover:ring-cyan-400/60">
            <h3 class="text-lg font-bold leading-snug">
                <a href="cours.php?id=<?= (int) $course['id_course'] ?>" class="text-white transition hover:text-cyan-300">
                    <?= htmlspecialchars($course['titre_course']) ?>
                </a>
            </h3>
            <p class="text-sm text-slate-400"><?= htmlspecialchars($course['formateur']) ?> , <?= htmlspecialchars($course['prix']) ?> DH </p>
            <p class="mt-auto self-start rounded-full bg-cyan-400/10 px-3 py-1 text-xs font-semibold text-cyan-300">Categorie du cours :<?= htmlspecialchars($course['nom_categorie']) ?></p>
        </div>
    <?php endforeach; ?>

    <?php
    if(empty($courses)) :?>
    <p class="col-span-full rounded-2xl border-2 border-dashed border-slate-700 bg-slate-900 py-12 text-center text-slate-400">Aucun cours dans cette catégorie</p>
    <?php endif; ?>

    <section class="col-span-full mt-10">
        <h2 class="text-center text-3xl font-extrabold text-white">Pourquoi Skillnest ?</h2>
        <div class="mt-8 grid gap-6 sm:grid-cols-3">
            <div class="rounded-2xl bg-slate-900 p-6 ring-1 ring-white/10">
                <h3 class="text-lg font-bold text-cyan-300">Des cours variés</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-400">Parcourez les catégories et trouvez la formation qui correspond à votre objectif.</p>
            </div>
            <div class="rounded-2xl bg-slate-900 p-6 ring-1 ring-white/10">
                <h3 class="text-lg font-bold text-cyan-300">Des formateurs</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-400">Chaque cours est présenté avec son formateur, son niveau et sa langue.</p>
            </div>
            <div class="rounded-2xl bg-slate-900 p-6 ring-1 ring-white/10">
                <h3 class="text-lg font-bold text-cyan-300">Des informations claires</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-400">La durée et le prix sont affichés sur la page de chaque cours.</p>
            </div>
        </div>
    </section>

    <footer class="col-span-full mt-6 border-t border-white/10 pt-6 text-center text-sm text-slate-400">
        &copy; 2026 Skillnest. Tous droits réservés.
    </footer>
</body>
<?php if (isset($_SESSION['user_id'])): ?>
    <p class="col-span-full text-cyan-300">Connecté : <?= htmlspecialchars($_SESSION['nom']) ?> (<?= htmlspecialchars($_SESSION['role']) ?>)</p>
<?php endif; ?>
</html>