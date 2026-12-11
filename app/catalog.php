<h1>Каталог товаров</h1>
<p class='admin'><a href='/admin'>админка</a></p>
<p>Товаров в <a href='/basket'>корзине</a>: <?= count(Basket::$items) - 1 ?></p>
<table>
<tr>
	<th>Название</th>
	<th>Автор</th>
	<th>Год издания</th>
	<th>Цена, руб.</th>
	<th>В корзину</th>
</tr>
<?php foreach (Eshop::getItemsFromCatalog() as $tovar): ?>
<tr>
    <td><?= htmlspecialchars($tovar->title) ?></td>
    <td><?= htmlspecialchars($tovar->author) ?></td>
    <td><?= $tovar->pubyear ?></td>
    <td><?= $tovar->price ?></td>
    <td><a href='/add_item_to_basket?id=<?= $tovar->id ?>'>Купить</a></td>
</tr>
<?php endforeach; ?>
</table>