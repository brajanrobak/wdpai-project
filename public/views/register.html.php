<?php require __DIR__ . '/partials/header.html.php'; ?>
    <main class="container page-content">
        <section class="product-card" aria-labelledby="register-heading">
            <h1 id="register-heading">Create an account</h1>
            <p class="text-muted">Start tracking your pantry and stop wasting food.</p>

            <?php if (($errors ?? []) !== []): ?>
                <div class="form-errors" role="alert">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="/register" method="post" data-validate="register" novalidate>
                <input
                    type="hidden"
                    name="csrfToken"
                    value="<?= htmlspecialchars((string) ($csrfToken ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                >
                <p>
                    <label for="name">Full name</label><br>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="<?= htmlspecialchars((string) ($form['name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        required
                        autocomplete="name"
                    >
                </p>
                <p>
                    <label for="email">Email address</label><br>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?= htmlspecialchars((string) ($form['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        required
                        autocomplete="email"
                    >
                </p>
                <p>
                    <label for="password">Password (min. 8 characters)</label><br>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        minlength="8"
                        autocomplete="new-password"
                    >
                </p>
                <p>
                    <label for="passwordConfirmation">Confirm password</label><br>
                    <input
                        type="password"
                        id="passwordConfirmation"
                        name="passwordConfirmation"
                        required
                        minlength="8"
                        autocomplete="new-password"
                    >
                </p>
                <p>
                    <button type="submit">Register</button>
                </p>
            </form>

            <p class="text-muted">
                Already have an account? <a href="/login">Log in</a>
            </p>
        </section>
    </main>
<?php require __DIR__ . '/partials/footer.html.php'; ?>
