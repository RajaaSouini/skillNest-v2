<?php
session_start();
require_once __DIR__ . '/config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'apprenant') {
    header('Location: connexion.php');
    exit;
}

$stmt = $pdo->prepare("SELECT c.id_course, c.titre_course, c.formateur, e.date_inscription, e.progression
                       FROM enrollments e
                       INNER JOIN courses c ON e.id_cours = c.id_course
                       WHERE e.id_user = ?
                       ORDER BY e.date_inscription DESC");
$stmt->execute([$_SESSION['user_id']]);
$mesCours = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes cours - Skillnest-V2</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen flex-col bg-slate-950 text-slate-200 antialiased">
    <header class="sticky top-0 z-10 border-b border-white/10 bg-slate-950/80 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6">
            <a href="index.php" class="text-xl font-extrabold tracking-tight text-white">Skill<span class="text-cyan-400">nest</span></a>
            <?php require_once __DIR__ . '/includes/nav.php'; ?>
        </div>
    </header>

    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-12 sm:px-6">
        <h1 class="bg-gradient-to-r from-cyan-300 to-violet-400 bg-clip-text pb-1 text-3xl font-extrabold tracking-tight text-transparent">Mes cours</h1>

        <?php if (!empty($mesCours)): ?>
            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <?php foreach ($mesCours as $c): ?>
                    <div class="flex flex-col gap-3 rounded-2xl bg-slate-900 p-6 shadow-sm ring-1 ring-white/10">
                        <h3 class="text-lg font-bold leading-snug">
                            <a href="cours.php?id=<?= (int) $c['id_course'] ?>" class="text-white transition hover:text-cyan-300"><?= htmlspecialchars($c['titre_course']) ?></a>
                        </h3>
                        <p class="text-sm text-slate-400"><?= htmlspecialchars($c['formateur']) ?></p>
                        <p class="text-xs text-slate-500">Inscrit le <?= htmlspecialchars(date('d/m/Y', strtotime($c['date_inscription']))) ?></p>

                        <div class="mt-auto">
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-400">Progression</span>
                                <span class="font-semibold text-cyan-300"><?= (int) $c['progression'] ?> %</span>
                            </div>
                            <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-800">
                                <div class="h-full rounded-full bg-gradient-to-r from-cyan-400 to-violet-500" style="width: <?= (int) $c['progression'] ?>%"></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="mt-8 rounded-2xl border-2 border-dashed border-slate-700 bg-slate-900 py-16 text-center">
                <p class="text-slate-400">Vous n'êtes inscrit à aucun cours pour le moment.</p>
                <a href="index.php" class="mt-6 inline-block rounded-xl bg-cyan-400 px-6 py-3 font-semibold text-slate-950 transition hover:bg-cyan-300">Découvrir les cours</a>
            </div>
        <?php endif; ?>
    </main>

    <footer class="border-t border-white/10 py-8 text-center text-sm text-slate-400">
        &copy; 2026 Skillnest. Tous droits réservés.
    </footer>
</body>
</html>