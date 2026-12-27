<?php
session_start();
require_once __DIR__ . '/config/database.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0 ;

$stmt = $pdo->prepare("SELECT c.titre_course , c.description_course , c.formateur ,c.niveau , c.langue , c.duree , c.prix , c.note , cat.nom_categorie
                        FROM courses c
                        inner join categories cat on c.categorie_id = cat.id_categorie
                        where c.id_course = ? and c.statut = 'publie'");

$stmt->execute([$id]);
$course = $stmt->fetch(PDO::FETCH_ASSOC);

$lessons = [];
if($course){
    $stmt = $pdo->prepare("SELECT position_lesson , titre_lesson , duration_minutes
            from lessons where id_cour = ? order by position_lesson");
    $stmt->execute([$id]);
    $lessons = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$message = '';
$typeMessage = '';
$peutSinscrire = isset($_SESSION['user_id']) && $_SESSION['role'] === 'apprenant';

if($course && $peutSinscrire && $_SERVER['REQUEST_METHOD'] === 'POST'){
    $stmt = $pdo->prepare("SELECT 1 from enrollments where id_user = ? and id_cours = ?");
    $stmt->execute([$_SESSION['user_id'] , $id]);

    if($stmt ->fetch()){
        $message = 'vous etes deja inscrit à ce cours';
        $typeMessage = 'erreur';
    }else{
        $stmt = $pdo->prepare("INSERT INTO enrollments (id_user, id_cours) VALUES (?, ?)");
        $stmt->execute([$_SESSION['user_id'] , $id]);
        $message = 'inscription reussite';
        $typeMessage = 'succes';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skillnest-V2</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen flex-col bg-slate-950 text-slate-200 antialiased">
    <header class="sticky top-0 z-10 border-b border-white/10 bg-slate-950/80 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6">
            <a href="index.php" class="text-xl font-extrabold tracking-tight text-white">Skill<span class="text-cyan-400">nest</span></a>
            <?php require_once __DIR__ . '/includes/nav.php'; ?>
        </div>
    </header>

    <?php if($course): ?>
        <!-- Bannière du cours -->
        <section class="border-b border-white/10 bg-gradient-to-br from-slate-900 via-slate-900 to-cyan-950">
            <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 sm:py-20">
                <a href="index.php" class="text-sm font-semibold text-cyan-400 hover:underline">&larr; Retour au cours</a>
                <p class="mt-8 inline-block rounded-full bg-cyan-400/10 px-3 py-1 text-xs font-semibold text-cyan-300 ring-1 ring-cyan-400/30"><?= htmlspecialchars($course['nom_categorie']) ?></p>
                <h1 class="mt-4 max-w-3xl text-4xl font-extrabold leading-tight tracking-tight text-white sm:text-5xl"><?= htmlspecialchars($course['titre_course']) ?></h1>
                <p class="mt-6 flex items-center gap-3 text-slate-300">
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-cyan-400 to-violet-500 font-bold text-slate-950"><?= htmlspecialchars(mb_strtoupper(mb_substr($course['formateur'], 0, 1))) ?></span>
                    <span>Par <strong class="text-white"><?= htmlspecialchars($course['formateur']) ?></strong></span>
                </p>
            </div>
        </section>

        <main class="mx-auto grid w-full max-w-6xl items-start gap-8 px-4 py-12 sm:px-6 lg:grid-cols-3">
            <!-- Colonne principale -->
            <div class="space-y-10 lg:col-span-2">
                <section>
                    <h2 class="text-2xl font-bold text-white">À propos du cours</h2>
                    <p class="mt-4 leading-8 text-slate-300"><?= nl2br(htmlspecialchars($course['description_course'])) ?></p>
                </section>

                <section>
                    <div class="flex items-end justify-between">
                        <h2 class="text-2xl font-bold text-white">Leçons du cours</h2>
                        <span class="text-sm text-slate-400"><?= count($lessons) ?> leçon(s)</span>
                    </div>

                    <?php if (!empty($lessons)): ?>
                        <ol class="mt-5 divide-y divide-white/10 overflow-hidden rounded-2xl bg-slate-900 ring-1 ring-white/10">
                            <?php foreach ($lessons as $lesson): ?>
                                <li class="flex items-center gap-4 px-5 py-4 transition hover:bg-white/5">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-cyan-400/10 text-sm font-bold text-cyan-300"><?= (int) $lesson['position_lesson'] ?></span>
                                    <span class="flex-1 font-medium text-slate-200"><?= htmlspecialchars($lesson['titre_lesson']) ?></span>
                                    <span class="whitespace-nowrap text-sm text-slate-400"><?= (int) $lesson['duration_minutes'] ?> min</span>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    <?php else: ?>
                        <p class="mt-5 rounded-2xl border-2 border-dashed border-slate-700 py-10 text-center text-slate-400">Aucune leçon pour ce cours.</p>
                    <?php endif; ?>
                </section>
            </div>

            <!-- Carte d'informations -->
            <aside class="order-first rounded-3xl bg-slate-900 p-6 shadow-2xl shadow-cyan-500/10 ring-1 ring-white/10 lg:sticky lg:top-24 lg:order-none">
                <p class="text-sm text-slate-400">Prix du cours</p>
                <p class="mt-1 text-4xl font-extrabold text-white"><?= htmlspecialchars($course['prix']) ?> <span class="text-lg text-cyan-400">DH</span></p>

                <?php if ($message !== ''): ?>
                    <div class="mt-4 rounded-xl px-4 py-3 text-sm ring-1 <?= $typeMessage === 'succes' ? 'bg-emerald-500/10 text-emerald-300 ring-emerald-400/40' : 'bg-amber-500/10 text-amber-300 ring-amber-400/40' ?>">
                        <?= htmlspecialchars($message) ?>
                    </div>
                <?php endif; ?>

                <?php if ($peutSinscrire): ?>
                    <form method="post" class="mt-4">
                        <button type="submit" class="w-full rounded-xl bg-cyan-400 px-6 py-3 font-semibold text-slate-950 transition hover:bg-cyan-300 active:scale-95">S'inscrire à ce cours</button>
                    </form>
                <?php elseif (!isset($_SESSION['user_id'])): ?>
                    <a href="connexion.php" class="mt-4 block rounded-xl bg-cyan-400 px-6 py-3 text-center font-semibold text-slate-950 transition hover:bg-cyan-300">Se connecter pour s'inscrire</a>
                <?php endif; ?>
                
                <dl class="mt-6 divide-y divide-white/10 border-t border-white/10 text-sm">
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-slate-400">Niveau</dt>
                        <dd class="font-semibold text-white"><?= htmlspecialchars($course['niveau']) ?></dd>
                    </div>
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-slate-400">Langue</dt>
                        <dd class="font-semibold text-white"><?= htmlspecialchars($course['langue']) ?></dd>
                    </div>
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-slate-400">Durée</dt>
                        <dd class="font-semibold text-white"><?= htmlspecialchars($course['duree']) ?> h</dd>
                    </div>
                    <?php if($course['note'] !== null): ?>
                        <div class="flex justify-between gap-4 py-3">
                            <dt class="text-slate-400">Note</dt>
                            <dd class="font-semibold text-amber-300">&#9733; <?= htmlspecialchars($course['note']) ?></dd>
                        </div>
                    <?php endif; ?>
                </dl>
            </aside>
        </main>
    <?php else: ?>
        <main class="mx-auto w-full max-w-3xl px-4 py-20 text-center">
            <p class="rounded-2xl border-2 border-dashed border-slate-700 bg-slate-900 py-16 text-slate-400">Cours introuvable</p>
            <a href="index.php" class="mt-6 inline-block rounded-xl bg-cyan-400 px-6 py-3 font-semibold text-slate-950 transition hover:bg-cyan-300">Retour au cours</a>
        </main>
    <?php endif; ?>

    <footer class="mt-auto border-t border-white/10 py-8 text-center text-sm text-slate-400">
        &copy; 2026 Skillnest. Tous droits réservés.
    </footer>
</body>
</html>