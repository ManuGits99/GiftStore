<?php
require __DIR__ . '/includes/auth.php';

function productParameter($name)
{
    return isset($_GET[$name]) && is_string($_GET[$name]) ? trim($_GET[$name]) : '';
}

function productParameters($name)
{
    $value = $_GET[$name] ?? array();
    if (is_string($value)) $value = array($value);
    if (!is_array($value)) return array();
    $values = array();
    foreach (array_slice($value, 0, 50) as $item) {
        if (is_string($item) && $item !== '' && strlen($item) <= 120 && $item !== 'all') {
            $values[] = $item;
        }
    }
    return array_values(array_unique($values));
}

$search = substr(productParameter('q'), 0, 120);
$selectedCategories = productParameters('category');
$selectedRecipients = productParameters('recipient');
$occasion = substr(productParameter('occasion'), 0, 80);
$type = substr(productParameter('type'), 0, 80);
$availability = array_values(array_intersect(productParameters('availability'), array('in-stock', 'sold-out')));
$minPrice = productParameter('min_price');
$maxPrice = productParameter('max_price');
if ($minPrice !== '' && (!is_numeric($minPrice) || (float) $minPrice < 0 || (float) $minPrice > 99999999)) $minPrice = '';
if ($maxPrice !== '' && (!is_numeric($maxPrice) || (float) $maxPrice < 0 || (float) $maxPrice > 99999999)) $maxPrice = '';
$sort = productParameter('sort') ?: 'name-asc';
$sortOptions = array(
    'name-asc' => 'p.name ASC, p.id ASC',
    'name-desc' => 'p.name DESC, p.id DESC',
    'price-asc' => 'p.price ASC, p.id ASC',
    'price-desc' => 'p.price DESC, p.id DESC',
    'oldest' => 'p.created_at ASC, p.id ASC',
    'newest' => 'p.created_at DESC, p.id DESC'
);
if (!isset($sortOptions[$sort])) $sort = 'name-asc';
$sortLabels = array(
    'name-asc' => 'Alphabetically, A-Z',
    'name-desc' => 'Alphabetically, Z-A',
    'price-asc' => 'Price, low to high',
    'price-desc' => 'Price, high to low',
    'oldest' => 'Date, old to new',
    'newest' => 'Date, new to old'
);

$database = storeDatabase();
$products = array();
$categories = array();
$recipients = array();
$stockCounts = array('in-stock' => 0, 'sold-out' => 0);
$priceCeiling = 1;
$total = 0;
$databaseError = false;
$page = max(1, min(10000, (int) (productParameter('page') ?: 1)));
$pageSize = 24;

if ($database) {
    try {
        $categories = $database->query('SELECT c.name, c.slug, COUNT(p.id) AS product_count FROM product_categories c JOIN products p ON p.category_id = c.id AND p.is_active = 1 GROUP BY c.id, c.name, c.slug ORDER BY c.name')->fetchAll();
        $recipients = $database->query("SELECT recipient, COUNT(*) AS product_count FROM products WHERE is_active = 1 AND recipient IS NOT NULL AND recipient <> '' GROUP BY recipient ORDER BY recipient")->fetchAll();
        $stats = $database->query('SELECT COALESCE(MAX(price), 0) AS max_price, SUM(stock_quantity > 0) AS in_stock, SUM(stock_quantity = 0) AS sold_out FROM products WHERE is_active = 1')->fetch();
        $priceCeiling = max(1, (int) ceil((float) $stats['max_price']), (int) ceil((float) $minPrice), (int) ceil((float) $maxPrice));
        $stockCounts = array('in-stock' => (int) $stats['in_stock'], 'sold-out' => (int) $stats['sold_out']);
        $conditions = array('p.is_active = 1');
        $parameters = array();
        if ($search !== '') {
            $conditions[] = 'p.name LIKE ?';
            $parameters[] = '%' . addcslashes($search, '%_\\') . '%';
        }
        if ($selectedCategories) {
            $conditions[] = 'c.slug IN (' . implode(',', array_fill(0, count($selectedCategories), '?')) . ')';
            $parameters = array_merge($parameters, $selectedCategories);
        }
        if ($selectedRecipients) {
            $conditions[] = 'p.recipient IN (' . implode(',', array_fill(0, count($selectedRecipients), '?')) . ')';
            $parameters = array_merge($parameters, $selectedRecipients);
        }
        if ($occasion !== '' && $occasion !== 'all') {
            $conditions[] = 'p.occasion = ?';
            $parameters[] = $occasion;
        }
        if ($type !== '' && $type !== 'gift' && $type !== 'occasion') {
            $conditions[] = 'p.gift_type = ?';
            $parameters[] = $type;
        }
        if (count($availability) === 1 && $availability[0] === 'in-stock') $conditions[] = 'p.stock_quantity > 0';
        if (count($availability) === 1 && $availability[0] === 'sold-out') $conditions[] = 'p.stock_quantity = 0';
        if ($minPrice !== '') { $conditions[] = 'p.price >= ?'; $parameters[] = $minPrice; }
        if ($maxPrice !== '') { $conditions[] = 'p.price <= ?'; $parameters[] = $maxPrice; }
        $where = implode(' AND ', $conditions);
        $from = ' FROM products p LEFT JOIN product_categories c ON c.id = p.category_id WHERE ' . $where;
        $statement = $database->prepare('SELECT COUNT(*)' . $from);
        $statement->execute($parameters);
        $total = (int) $statement->fetchColumn();
        $page = min($page, max(1, (int) ceil($total / $pageSize)));
        $offset = ($page - 1) * $pageSize;
        $statement = $database->prepare('SELECT p.id, p.name, p.price, p.compare_price, p.image_path, p.stock_quantity' . $from . ' ORDER BY ' . $sortOptions[$sort] . ' LIMIT ' . $pageSize . ' OFFSET ' . $offset);
        $statement->execute($parameters);
        $products = $statement->fetchAll();
    } catch (PDOException $exception) {
        error_log('Gift Store product listing failed.');
        $databaseError = true;
    }
} else {
    $databaseError = true;
}

$pageTitle = 'Products | Gift Store';
require __DIR__ . '/includes/header.php';
?>
<section class="catalog-page" aria-label="Products">
    <form class="catalog-controls" action="products.php" method="get">
        <input type="hidden" name="sort" value="<?php echo escapeStoreText($sort); ?>">
        <?php if ($search !== '') { ?><input type="hidden" name="q" value="<?php echo escapeStoreText($search); ?>"><?php } ?>
        <?php if ($occasion !== '') { ?><input type="hidden" name="occasion" value="<?php echo escapeStoreText($occasion); ?>"><?php } ?>
        <?php if ($type !== '') { ?><input type="hidden" name="type" value="<?php echo escapeStoreText($type); ?>"><?php } ?>
        <button class="catalog-filter-toggle" type="button" aria-expanded="false" aria-controls="filter-drawer">
            <img src="assets/icons/sliders-horizontal.svg" alt=""> Show filters
        </button>
        <dialog id="filter-drawer" class="search-drawer filter-drawer" aria-labelledby="filter-title">
            <div class="filter-drawer__header">
                <h2 id="filter-title">Filters</h2>
                <button class="filter-drawer__close" type="button" aria-label="Close filters">
                    <img src="assets/icons/x.svg" alt="">
                </button>
            </div>
            <div class="filter-drawer__content">
                <details class="filter-group" open>
                    <summary>Price <img src="assets/icons/chevron-down.svg" alt=""></summary>
                    <div class="filter-group__body">
                        <div class="filter-price__sliders">
                            <label class="sr-only" for="price-min-range">Minimum price</label>
                            <input id="price-min-range" type="range" min="0" max="<?php echo $priceCeiling; ?>" value="<?php echo $minPrice !== '' ? escapeStoreText($minPrice) : '0'; ?>" step="1">
                            <label class="sr-only" for="price-max-range">Maximum price</label>
                            <input id="price-max-range" type="range" min="0" max="<?php echo $priceCeiling; ?>" value="<?php echo $maxPrice !== '' ? escapeStoreText($maxPrice) : $priceCeiling; ?>" step="1">
                        </div>
                        <div class="filter-price__fields">
                            <label>₹ <input id="price-min" name="min_price" type="number" min="0" step="0.01" placeholder="0" aria-label="Minimum price" value="<?php echo escapeStoreText($minPrice); ?>"></label>
                            <span>to</span>
                            <label>₹ <input id="price-max" name="max_price" type="number" min="0" step="0.01" placeholder="<?php echo $priceCeiling > 1 ? $priceCeiling : ''; ?>" aria-label="Maximum price" value="<?php echo escapeStoreText($maxPrice); ?>"></label>
                        </div>
                    </div>
                </details>
                <details class="filter-group">
                    <summary>Product type <img src="assets/icons/chevron-down.svg" alt=""></summary>
                    <div class="filter-group__body filter-options">
                        <?php foreach ($categories as $item) { ?>
                            <label><input type="checkbox" name="category[]" value="<?php echo escapeStoreText($item['slug']); ?>" <?php echo in_array($item['slug'], $selectedCategories, true) ? 'checked' : ''; ?>> <?php echo escapeStoreText($item['name']); ?> (<?php echo (int) $item['product_count']; ?>)</label>
                        <?php } ?>
                        <?php if (!$categories) { ?><p>No product types available yet.</p><?php } ?>
                    </div>
                </details>
                <details class="filter-group">
                    <summary>Recipient <img src="assets/icons/chevron-down.svg" alt=""></summary>
                    <div class="filter-group__body filter-options">
                        <?php foreach ($recipients as $item) { ?>
                            <label><input type="checkbox" name="recipient[]" value="<?php echo escapeStoreText($item['recipient']); ?>" <?php echo in_array($item['recipient'], $selectedRecipients, true) ? 'checked' : ''; ?>> <?php echo escapeStoreText(ucfirst($item['recipient'])); ?> (<?php echo (int) $item['product_count']; ?>)</label>
                        <?php } ?>
                        <?php if (!$recipients) { ?><p>No recipients available yet.</p><?php } ?>
                    </div>
                </details>
                <details class="filter-group">
                    <summary>Availability <img src="assets/icons/chevron-down.svg" alt=""></summary>
                    <div class="filter-group__body filter-options">
                        <label><input type="checkbox" name="availability[]" value="in-stock" <?php echo in_array('in-stock', $availability, true) ? 'checked' : ''; ?>> In stock (<?php echo $stockCounts['in-stock']; ?>)</label>
                        <label><input type="checkbox" name="availability[]" value="sold-out" <?php echo in_array('sold-out', $availability, true) ? 'checked' : ''; ?>> Out of stock (<?php echo $stockCounts['sold-out']; ?>)</label>
                    </div>
                </details>
            </div>
            <div class="filter-drawer__footer">
                <button type="submit">View results</button>
            </div>
        </dialog>
        <span class="catalog-count"><?php echo $databaseError ? 'Products unavailable' : $total . ($total === 1 ? ' product' : ' products'); ?></span>
        <details class="catalog-sort">
            <summary>
                <span>Sort by</span>
                <span class="catalog-sort__current"><?php echo escapeStoreText($sortLabels[$sort]); ?></span>
                <img src="assets/icons/chevron-down.svg" alt="">
            </summary>
            <div class="catalog-sort__menu" aria-label="Sort products">
                <button type="button" disabled title="Coming soon">Featured <small>Coming soon</small></button>
                <button type="button" disabled title="Coming soon">Most relevant <small>Coming soon</small></button>
                <button type="button" disabled title="Coming soon">Best selling <small>Coming soon</small></button>
                <?php foreach ($sortLabels as $value => $label) { ?>
                    <button type="submit" name="sort" value="<?php echo escapeStoreText($value); ?>">
                        <?php echo escapeStoreText($label); ?>
                        <?php if ($sort === $value) { ?><span aria-label="Selected">✓</span><?php } ?>
                    </button>
                <?php } ?>
            </div>
        </details>
    </form>

    <?php if ($databaseError) { ?>
        <p class="catalog-empty" role="status">Products are temporarily unavailable. Please check back soon.</p>
    <?php } elseif (!$products) { ?>
        <p class="catalog-empty" role="status">No products found. Please try another search or filter.</p>
    <?php } else { ?>
        <div class="catalog-grid">
            <?php foreach ($products as $product) { ?>
                <article class="catalog-card">
                    <div class="catalog-card__image">
                        <?php if (!empty($product['image_path']) && preg_match('#\Aassets/[a-zA-Z0-9_./-]+\z#', $product['image_path']) && strpos($product['image_path'], '..') === false) { ?>
                            <img src="<?php echo escapeStoreText($product['image_path']); ?>" alt="<?php echo escapeStoreText($product['name']); ?>" loading="lazy">
                        <?php } else { ?>
                            <span class="catalog-card__placeholder">Image coming soon</span>
                        <?php } ?>
                        <?php if ((int) $product['stock_quantity'] === 0) { ?><span class="catalog-card__sold">Sold out</span><?php } ?>
                    </div>
                    <div class="catalog-card__details">
                        <h2><?php echo escapeStoreText($product['name']); ?></h2>
                        <p>₹ <?php echo number_format((float) $product['price'], 2); ?>
                            <?php if ($product['compare_price'] !== null && (float) $product['compare_price'] > (float) $product['price']) { ?>
                                <del>₹ <?php echo number_format((float) $product['compare_price'], 2); ?></del>
                            <?php } ?>
                        </p>
                    </div>
                </article>
            <?php } ?>
        </div>
        <?php if ($total > $pageSize) { ?>
            <nav class="catalog-pagination" aria-label="Product pages">
                <?php $query = $_GET; ?>
                <?php if ($page > 1) { $query['page'] = $page - 1; ?><a href="?<?php echo escapeStoreText(http_build_query($query)); ?>">Previous</a><?php } ?>
                <span>Page <?php echo $page; ?> of <?php echo (int) ceil($total / $pageSize); ?></span>
                <?php if ($page * $pageSize < $total) { $query['page'] = $page + 1; ?><a href="?<?php echo escapeStoreText(http_build_query($query)); ?>">Next</a><?php } ?>
            </nav>
        <?php } ?>
    <?php } ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
