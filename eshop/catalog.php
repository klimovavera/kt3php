<?php
require_once 'core/init.php';
$title = 'Каталог товаров';
require_once 'app/__header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['item_id'])) {
    Eshop::addItemToBasket($_POST['item_id']);
    header('Location: basket.php');
    exit;
}
?>

<h1>Каталог товаров</h1>

<div class="catalog">
    <?php
    $items = Eshop::getItemsFromCatalog();
    if (iterator_count($items) > 0):
        foreach ($items as $book):
    ?>
    <div class="book-item">
        <h3><?= htmlspecialchars($book->getTitle()) ?></h3>
        <p><strong>Автор:</strong> <?= htmlspecialchars($book->getAuthor()) ?></p>
        <p><strong>Год издания:</strong> <?= $book->getPubyear() ?></p>
        <p><strong>Цена:</strong> <?= number_format($book->getPrice(), 2) ?> руб.</p>
        
        <form method="post">
            <input type="hidden" name="item_id" value="<?= $book->getId() ?>">
            <button type="submit" class="btn">В корзину</button>
        </form>
    </div>
    <?php
        endforeach;
    else:
    ?>
    <p>В каталоге пока нет товаров.</p>
    <?php endif; ?>
</div>

<?php require_once 'app/__footer.php'; ?>