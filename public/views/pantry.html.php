<?php require __DIR__ . '/partials/header.html.php'; ?>
    <main class="container page-content">
        <div class="page-header">
            <div>
                <h1>My pantry</h1>
                <p class="text-muted"><?= (int) $expiringSoon ?> items expiring soon, <?= count($products) ?> items in total.</p>
            </div>
            <a href="/pantry/add" class="btn-primary">+ Add product</a>
        </div>

        <section aria-labelledby="products-heading">
            <h2 id="products-heading">Products (most urgent first)</h2>
            <?php if ($products === []): ?>
                <article class="product-card">
                    <p class="text-muted">Your pantry is empty. Add your first product to start tracking expiration dates.</p>
                </article>
            <?php else: ?>
                <div class="products-grid">
                    <?php foreach ($products as $product): ?>
                        <?php
                            $daysLeft = $product->getDaysLeft();
                            $badgeClass = 'badge-ok';
                            if ($daysLeft <= 1) {
                                $badgeClass = 'badge-danger';
                            } elseif ($daysLeft <= 4) {
                                $badgeClass = 'badge-warning';
                            }

                            if ($daysLeft < 0) {
                                $badgeLabel = 'Expired';
                            } elseif ($daysLeft === 0) {
                                $badgeLabel = 'Expires today';
                            } elseif ($daysLeft === 1) {
                                $badgeLabel = '1 day left';
                            } else {
                                $badgeLabel = $daysLeft . ' days left';
                            }
                        ?>
                        <article class="product-card">
                            <div class="product-card-header">
                                <h3>
                                    <a href="/pantry/<?= (int) $product->getId() ?>">
                                        <?= htmlspecialchars($product->getName(), ENT_QUOTES, 'UTF-8') ?>
                                    </a>
                                </h3>
                                <span class="badge <?= $badgeClass ?>">
                                    <?= htmlspecialchars($badgeLabel, ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </div>
                            <p class="text-muted">
                                <?= htmlspecialchars($product->getCategory(), ENT_QUOTES, 'UTF-8') ?> &bull;
                                <?= htmlspecialchars($product->getLocation(), ENT_QUOTES, 'UTF-8') ?> &bull;
                                Qty: <?= (int) $product->getQuantity() ?>
                            </p>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>
<?php require __DIR__ . '/partials/footer.html.php'; ?>
