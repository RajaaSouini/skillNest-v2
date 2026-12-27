<?php
session_start();
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: /connexion.php');
    exit;
}

$categories = $pdo->query("SELECT id_categorie, nom_categorie FROM categories ORDER BY nom_categorie")->fetchAll(PDO::FETCH_ASSOC);

$erreurs = [];
$succes = isset($_GET['ok']);
$v = [
    'titre' => '', 'description' => '', 'formateur' => '',
    'niveau' => 'debutant', 'langue' => 'fr', 'duree' => '',
    'categorie' => 0, 'prix' => '0', 'statut' => 'brouillon',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $v['titre'] = trim($_POST['titre'] ?? '');
    $v['description'] = trim($_POST['description'] ?? '');
    $v['formateur'] = trim($_POST['formateur'] ?? '');
    $v['niveau'] = $_POST['niveau'] ?? 'debutant';
    $v['langue'] = $_POST['langue'] ?? 'fr';
    $v['duree'] = trim($_POST['duree'] ?? '');
    $v['categorie'] = (int) ($_POST['categorie'] ?? 0);
    $v['prix'] = str_replace(',', '.', trim($_POST['prix'] ?? '0'));
    $v['statut'] = $_POST['statut'] ?? 'brouillon';

    $datePublication = $v['statut'] === 'publie' ? date('Y-m-d') : null;

    try {
        $stmt = $pdo->prepare("INSERT INTO courses (titre_course, description_course, formateur, niveau, langue, duree, categorie_id, prix, statut, date_publication)
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $v['titre'], $v['description'], $v['formateur'], $v['niveau'], $v['langue'],
            (int) $v['duree'], $v['categorie'], (float) $v['prix'], $v['statut'], $datePublication,
        ]);
        header('Location: ajouter_cours.php?ok=1');
        exit;
    } catch (PDOException $e) {
        $erreurs[] = "Le cours n'a pas pu être enregistré. Vérifiez les champs.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un cours - Skillnest-V2</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen flex-col bg-slate-950 text-slate-200 antialiased">
    <header class="sticky top-0 z-10 border-b border-white/10 bg-slate-950/80 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6">
            <a href="/index.php" class="text-xl font-extrabold tracking-tight text-white">Skill<span class="text-cyan-400">nest</span></a>
            <?php require_once __DIR__ . '/../includes/nav.php'; ?>
        </div>
    </header>

    <main class="mx-auto w-full max-w-2xl flex-1 px-4 py-12">
        <div class="rounded-3xl bg-slate-900 p-8 shadow-2xl shadow-cyan-500/10 ring-1 ring-white/10">
            <h1 class="bg-gradient-to-r from-cyan-300 to-violet-400 bg-clip-text pb-1 text-3xl font-extrabold tracking-tight text-transparent">Ajouter un cours</h1>

            <?php if (!empty($erreurs)): ?>
                <div class="mt-6 rounded-xl bg-red-500/10 px-4 py-3 ring-1 ring-red-400/40">
                    <?php foreach ($erreurs as $erreur): ?>
                        <p class="text-sm text-red-300"><?= htmlspecialchars($erreur) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($succes): ?>
                <div class="mt-6 rounded-xl bg-emerald-500/10 px-4 py-3 ring-1 ring-emerald-400/40">
                    <p class="text-sm text-emerald-300">Cours ajouté avec succès.</p>
                </div>
            <?php endif; ?>

            <form method="post" class="mt-6 grid gap-5 sm:grid-cols-2">
                <label class="block text-sm font-medium text-slate-300 sm:col-span-2">Titre
                    <input type="text" name="titre" value="<?= htmlspecialchars($v['titre']) ?>"
                           class="mt-2 w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-slate-100 outline-none focus:border-cyan-400 focus:ring-4 focus:ring-cyan-400/20">
                </label>

                <label class="block text-sm font-medium text-slate-300 sm:col-span-2">Description (100 caractères maximum)
                    <textarea name="description" rows="3"
                              class="mt-2 w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-slate-100 outline-none focus:border-cyan-400 focus:ring-4 focus:ring-cyan-400/20"><?= htmlspecialchars($v['description']) ?></textarea>
                </label>

                <label class="block text-sm font-medium text-slate-300">Formateur
                    <input type="text" name="formateur" value="<?= htmlspecialchars($v['formateur']) ?>"
                           class="mt-2 w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-slate-100 outline-none focus:border-cyan-400 focus:ring-4 focus:ring-cyan-400/20">
                </label>

                <label class="block text-sm font-medium text-slate-300">Catégorie
                    <select name="categorie"
                            class="mt-2 w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-slate-100 outline-none focus:border-cyan-400 focus:ring-4 focus:ring-cyan-400/20">
                        <option value="0">Choisir une catégorie</option>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= (int) $c['id_categorie'] ?>" <?= (int) $v['categorie'] === (int) $c['id_categorie'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['nom_categorie']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <label class="block text-sm font-medium text-slate-300">Niveau
                    <select name="niveau"
                            class="mt-2 w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-slate-100 outline-none focus:border-cyan-400 focus:ring-4 focus:ring-cyan-400/20">
                        <option value="debutant" <?= $v['niveau'] === 'debutant' ? 'selected' : '' ?>>Débutant</option>
                        <option value="intermediaire" <?= $v['niveau'] === 'intermediaire' ? 'selected' : '' ?>>Intermédiaire</option>
                        <option value="avance" <?= $v['niveau'] === 'avance' ? 'selected' : '' ?>>Avancé</option>
                    </select>
                </label>

                <label class="block text-sm font-medium text-slate-300">Langue
                    <select name="langue"
                            class="mt-2 w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-slate-100 outline-none focus:border-cyan-400 focus:ring-4 focus:ring-cyan-400/20">
                        <option value="fr" <?= $v['langue'] === 'fr' ? 'selected' : '' ?>>Français</option>
                        <option value="ar" <?= $v['langue'] === 'ar' ? 'selected' : '' ?>>Arabe</option>
                        <option value="en" <?= $v['langue'] === 'en' ? 'selected' : '' ?>>Anglais</option>
                    </select>
                </label>

                <label class="block text-sm font-medium text-slate-300">Durée (en heures)
                    <input type="text" name="duree" value="<?= htmlspecialchars($v['duree']) ?>"
                           class="mt-2 w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-slate-100 outline-none focus:border-cyan-400 focus:ring-4 focus:ring-cyan-400/20">
                </label>

                <label class="block text-sm font-medium text-slate-300">Prix (en DH)
                    <input type="text" name="prix" value="<?= htmlspecialchars($v['prix']) ?>"
                           class="mt-2 w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-slate-100 outline-none focus:border-cyan-400 focus:ring-4 focus:ring-cyan-400/20">
                </label>

                <label class="block text-sm font-medium text-slate-300">Statut
                    <select name="statut"
                            class="mt-2 w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-slate-100 outline-none focus:border-cyan-400 focus:ring-4 focus:ring-cyan-400/20">
                        <option value="brouillon" <?= $v['statut'] === 'brouillon' ? 'selected' : '' ?>>Brouillon</option>
                        <option value="publie" <?= $v['statut'] === 'publie' ? 'selected' : '' ?>>Publié</option>
                    </select>
                </label>

                <div class="sm:col-span-2">
                    <button type="submit" class="w-full rounded-xl bg-cyan-400 px-6 py-3 font-semibold text-slate-950 transition hover:bg-cyan-300 active:scale-95">Ajouter le cours</button>
                </div>
            </form>
        </div>
    </main>

    <footer class="border-t border-white/10 py-8 text-center text-sm text-slate-400">
        &copy; 2026 Skillnest. Tous droits réservés.
    </footer>
</body>
</html>