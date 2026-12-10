<section class="page-block">
    <h1>Каталог товаров</h1>

    <form method="GET" action="/catalog" class="filter-bar">
        <div class="filter-group">
            <label for="category">Категория:</label>
            <select name="category" id="category">
                <option value="">Все категории</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= $category->getId() ?>" <?= $selectedCategory === $category->getId() ? 'selected' : '' ?>>
                        <?= $this->escape($category->getName()) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="filter-group">
            <label for="sort">Сортировка:</label>
            <select name="sort" id="sort">
                <option value="name" <?= $currentSort === 'name' ? 'selected' : '' ?>>По названию (А–Я)</option>
                <option value="price" <?= $currentSort === 'price' ? 'selected' : '' ?>>Сначала дешевле</option>
                <option value="price_desc" <?= $currentSort === 'price_desc' ? 'selected' : '' ?>>Сначала дороже</option>
            </select>
        </div>

        <button type="submit" class="btn">Применить</button>
        <?php if ($selectedCategory !== null || $currentSort !== 'name'): ?>
            <a href="/catalog" class="btn btn-secondary">Сбросить</a>
        <?php endif; ?>
    </form>

    <p class="results-count">Найдено товаров: <strong><?= count($products) ?></strong></p>

    <?php if (empty($products)): ?>
        <div class="empty-state">
            <p>По выбранным параметрам товары не найдены.</p>
            <a href="/catalog" class="btn">Показать все товары</a>
        </div>
    <?php else: ?>
        <div class="cards-grid">
            <?php foreach ($products as $product): ?>
                <article class="card product-card">
                    <span class="badge"><?= $this->escape($product->getCategoryName()) ?></span>
                    <h3>
                        <a href="/catalog/<?= $product->getId() ?>" class="product-link">
                            <?= $this->escape($product->getName()) ?>
                        </a>
                    </h3>
                    <p class="price"><?= $this->escape($product->getFormattedPrice()) ?></p>
                    <p class="status <?= $product->isInStock() ? 'in-stock' : 'out-of-stock' ?>">
                        <?= $product->isInStock() ? 'В наличии (' . $product->getStock() . ' шт.)' : 'Нет в наличии' ?>
                    </p>
                    <a href="/catalog/<?= $product->getId() ?>" class="btn btn-outline">Подробнее</a>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
