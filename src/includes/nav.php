<nav class="flex items-center gap-5">
    <a href="/index.php" class="text-sm font-semibold text-slate-300 transition hover:text-cyan-300">Nos cours</a>

    <?php if (isset($_SESSION['user_id'])): ?>
        <?php if (($_SESSION['role'] ?? '') === 'apprenant'): ?>
            <a href="/mes_cours.php" class="text-sm font-semibold text-slate-300 transition hover:text-cyan-300">Mes cours</a>
        <?php endif; ?>
        <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
            <a href="/admin/ajouter_cours.php" class="text-sm font-semibold text-slate-300 transition hover:text-cyan-300">Ajouter un cours</a>
        <?php endif; ?>
        <span class="text-sm text-slate-400">Bonjour <?= htmlspecialchars($_SESSION['nom'] ?? '') ?></span>
        <a href="/deconnexion.php" class="rounded-xl bg-cyan-400 px-4 py-2 text-sm font-semibold text-slate-950 transition hover:bg-cyan-300">Déconnexion</a>
    <?php else: ?>
        <a href="/connexion.php" class="text-sm font-semibold text-slate-300 transition hover:text-cyan-300">Connexion</a>
        <a href="/inscription.php" class="rounded-xl bg-cyan-400 px-4 py-2 text-sm font-semibold text-slate-950 transition hover:bg-cyan-300">Créer un compte</a>
    <?php endif; ?>
</nav>