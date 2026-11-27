<header class="site-header">
    <div class="container header-inner">
        <a href="/pantry" class="brand"><strong>FoodSaver</strong></a>
        <nav aria-label="Main navigation">
            <ul class="nav-list">
                <li><a href="/">Home</a></li>
                <?php if (!empty($isLoggedIn)): ?>
                    <li><a href="/pantry">Pantry</a></li>
                    <li><a href="/pantry/add">Add product</a></li>
                    <li><a href="/history">History</a></li>
                    <li class="nav-user">
                        <span class="text-muted">
                            <?= htmlspecialchars((string) ($currentUserName ?? ''), ENT_QUOTES, 'UTF-8') ?>
                            (<?= htmlspecialchars((string) ($currentUserRole ?? 'user'), ENT_QUOTES, 'UTF-8') ?>)
                        </span>
                    </li>
                    <li>
                        <form method="post" action="/logout" class="nav-logout-form">
                            <input
                                type="hidden"
                                name="csrfToken"
                                value="<?= htmlspecialchars((string) ($csrfToken ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                            >
                            <button type="submit" class="btn-secondary">Log out</button>
                        </form>
                    </li>
                <?php else: ?>
                    <li><a href="/login">Log in</a></li>
                    <li><a href="/register">Register</a></li>
                <?php endif; ?>
                <li>
                    <button
                        class="theme-toggle"
                        type="button"
                        aria-label="Włącz ciemny motyw"
                        aria-pressed="false"
                        title="Zmień motyw"
                    >
                        <i class="fa-solid fa-moon" aria-hidden="true"></i>
                    </button>
                </li>
            </ul>
        </nav>
    </div>
</header>
