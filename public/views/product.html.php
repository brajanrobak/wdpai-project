<?php require __DIR__ . '/partials/header.html.php'; ?>
    <main class="container page-content">
        <p><a href="/pantry">&larr; Back to pantry</a></p>

        <?php
            $daysLeft = $product->getDaysLeft();
            $badgeClass = 'badge-ok';
            if ($daysLeft <= 1) {
                $badgeClass = 'badge-danger';
            } elseif ($daysLeft <= 4) {
                $badgeClass = 'badge-warning';
            }

            if ($daysLeft < 0) {
                $expiryText = 'Expired ' . abs($daysLeft) . (abs($daysLeft) === 1 ? ' day' : ' days') . ' ago';
            } elseif ($daysLeft === 0) {
                $expiryText = 'Expires today';
            } elseif ($daysLeft === 1) {
                $expiryText = 'Expires in 1 day';
            } else {
                $expiryText = 'Expires in ' . $daysLeft . ' days';
            }
        ?>

        <article class="product-card">
            <div class="product-card-header">
                <h1><?= htmlspecialchars($product->getName(), ENT_QUOTES, 'UTF-8') ?></h1>
                <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($expiryText, ENT_QUOTES, 'UTF-8') ?></span>
            </div>

            <dl class="detail-list">
                <dt>Category</dt>
                <dd><?= htmlspecialchars($product->getCategory(), ENT_QUOTES, 'UTF-8') ?></dd>
                <dt>Storage location</dt>
                <dd><?= htmlspecialchars($product->getLocation(), ENT_QUOTES, 'UTF-8') ?></dd>
                <dt>Quantity</dt>
                <dd><?= (int) $product->getQuantity() ?></dd>
                <dt>Expiration date</dt>
                <dd>
                    <time datetime="<?= htmlspecialchars($product->getExpirationDate()->format('Y-m-d'), ENT_QUOTES, 'UTF-8') ?>">
                        <?= htmlspecialchars($product->getExpirationDate()->format('Y-m-d'), ENT_QUOTES, 'UTF-8') ?>
                    </time>
                </dd>
                <dt>Status</dt>
                <dd><?= htmlspecialchars(ucfirst($product->getStatus()), ENT_QUOTES, 'UTF-8') ?></dd>
                <?php if ($product->getCreatedAt() !== null): ?>
                    <dt>Date added</dt>
                    <dd>
                        <time datetime="<?= htmlspecialchars($product->getCreatedAt()->format('Y-m-d'), ENT_QUOTES, 'UTF-8') ?>">
                            <?= htmlspecialchars($product->getCreatedAt()->format('Y-m-d'), ENT_QUOTES, 'UTF-8') ?>
                        </time>
                    </dd>
                <?php endif; ?>
            </dl>

            <div class="product-actions">
                <?php if ($product->getStatus() === 'active'): ?>
                    <form action="/pantry/<?= (int) $product->getId() ?>/consume" method="post">
                        <input
                            type="hidden"
                            name="csrfToken"
                            value="<?= htmlspecialchars((string) ($csrfToken ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        >
                        <button type="submit">Mark as consumed</button>
                    </form>
                    <form action="/pantry/<?= (int) $product->getId() ?>/discard" method="post">
                        <input
                            type="hidden"
                            name="csrfToken"
                            value="<?= htmlspecialchars((string) ($csrfToken ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        >
                        <button type="submit" class="btn-secondary">Mark as discarded</button>
                    </form>
                <?php endif; ?>
                <form
                    action="/pantry/<?= (int) $product->getId() ?>/delete"
                    method="post"
                    data-confirm="Are you sure you want to permanently remove this product?"
                >
                    <input
                        type="hidden"
                        name="csrfToken"
                        value="<?= htmlspecialchars((string) ($csrfToken ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                    >
                    <button type="submit" class="btn-danger">Remove item</button>
                </form>
            </div>
        </article>
    </main>
<?php require __DIR__ . '/partials/footer.html.php'; ?>
