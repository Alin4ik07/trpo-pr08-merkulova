<section class="page-block product-detail">
    <nav class="breadcrumbs">
        <a href="/catalog">&larr; Назад в каталог</a>
    </nav>

    <div class="product-detail-card">
        <span class="badge"><?= $this->escape($product->getCategoryName()) ?></span>
        <h1><?= $this->escape($product->getName()) ?></h1>

        <p class="detail-price"><?= $this->escape($product->getFormattedPrice()) ?></p>

        <p class="status <?= $product->isInStock() ? 'in-stock' : 'out-of-stock' ?>">
            <?php if ($product->isInStock()): ?>
                В наличии: <strong><?= $product->getStock() ?> шт.</strong>
            <?php else: ?>
                Нет в наличии
            <?php endif; ?>
        </p>

        <div class="detail-meta">
            <p><strong>Артикул (ID):</strong> #<?= $product->getId() ?></p>
            <p><strong>Категория:</strong> <?= $this->escape($product->getCategoryName()) ?></p>
        </div>

        <a href="/catalog?category=<?= $product->getCategoryId() ?>" class="btn btn-secondary">
            Все товары категории «<?= $this->escape($product->getCategoryName()) ?>»
        </a>
    </div>
</section>
