<?php
session_start();
require_once __DIR__ . '/config/database.php';

$erreurs = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $erreurs[] = "L'email et le mot de passe sont obligatoire.";
    }else{
        $stmt = $pdo-> prepare("SELECT id_user,nom_complet,password_hash,role_user from users where email = ?");
        $stmt ->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if($user &&  password_verify($password , $user['password_hash'])){
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id_user'];
            $_SESSION['nom'] = $user['nom_complet'];
            $_SESSION['role'] = $user['role_user'];
            header('Location: index.php');
            exit;
        }else{
            $erreurs[] = 'email ou mot de passe incorrecte';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Skillnest-V2</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen flex-col bg-slate-950 text-slate-200 antialiased">
    <header class="sticky top-0 z-10 border-b border-white/10 bg-slate-950/80 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6">
            <a href="index.php" class="text-xl font-extrabold tracking-tight text-white">Skill<span class="text-cyan-400">nest</span></a>
            <nav class="flex items-center gap-5">
                <a href="index.php" class="text-sm font-semibold text-slate-300 transition hover:text-cyan-300">Nos cours</a>
                <a href="inscription.php" class="rounded-xl bg-cyan-400 px-4 py-2 text-sm font-semibold text-slate-950 transition hover:bg-cyan-300">Créer un compte</a>
                <a href="connexion.php" class="text-sm font-semibold text-slate-300 transition hover:text-cyan-300">Connexion</a>
            </nav>
        </div>
    </header>

    <main class="mx-auto flex w-full max-w-md flex-1 flex-col justify-center px-4 py-12">
        <div class="rounded-3xl bg-slate-900 p-8 shadow-2xl shadow-cyan-500/10 ring-1 ring-white/10">
            <h1 class="bg-gradient-to-r from-cyan-300 to-violet-400 bg-clip-text pb-1 text-3xl font-extrabold tracking-tight text-transparent">Connexion</h1>
            <p class="mt-2 text-sm text-slate-400">Accédez à votre espace apprenant.</p>

            <?php if (!empty($erreurs)): ?>
                <div class="mt-6 rounded-xl bg-red-500/10 px-4 py-3 ring-1 ring-red-400/40">
                    <?php foreach ($erreurs as $erreur): ?>
                        <p class="text-sm text-red-300"><?= htmlspecialchars($erreur) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="post" class="mt-6 flex flex-col gap-5">
                <label class="block text-sm font-medium text-slate-300">Email
                    <input type="text" name="email" value="<?= htmlspecialchars($email) ?>"
                           class="mt-2 w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-slate-100 outline-none focus:border-cyan-400 focus:ring-4 focus:ring-cyan-400/20">
                </label>
                <label class="block text-sm font-medium text-slate-300">Mot de passe
                    <input type="password" name="password"
                           class="mt-2 w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-slate-100 outline-none focus:border-cyan-400 focus:ring-4 focus:ring-cyan-400/20">
                </label>
                <button type="submit" class="rounded-xl bg-cyan-400 px-6 py-3 font-semibold text-slate-950 transition hover:bg-cyan-300 active:scale-95">Se connecter</button>
                <p class="mt-6 text-center text-sm text-slate-400">Pas encore de compte ? <a href="inscription.php" class="font-semibold text-cyan-400 hover:underline">Créer un compte</a></p>
            </form>
        </div>
    </main>

    <footer class="border-t border-white/10 py-8 text-center text-sm text-slate-400">
        &copy; 2026 Skillnest. Tous droits réservés.
    </footer>
</body>
</html>