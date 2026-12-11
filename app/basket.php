<p>Вернуться в <a href='/catalog'>каталог</a></p>
<h1>Ваша корзина</h1>
<table>
<tr>
	<th>N п/п</th>
	<th>Название</th>
	<th>Автор</th>
	<th>Год издания</th>
	<th>Цена, руб.</th>
	<th>Количество</th>
	<th>Удалить</th>
</tr>
<?php 
$itogovaya_summa = 0;
$nomer = 1;
foreach (Eshop::getItemsFromBasket() as $tovar): 
    $summa_pozitsii = $tovar->price * $tovar->quantity;
    $itogovaya_summa += $summa_pozitsii;
?>
<tr>
    <td><?= $nomer++ ?></td>
    <td><?= htmlspecialchars($tovar->title) ?></td>
    <td><?= htmlspecialchars($tovar->author) ?></td>
    <td><?= $tovar->pubyear ?></td>
    <td><?= $tovar->price ?></td>
    <td><?= $tovar->quantity ?></td>
    <td><a href='/remove_item_from_basket?id=<?= $tovar->id ?>'>Удалить</a></td>
</tr>
<?php endforeach; ?>
</table>

<p>Всего товаров в корзине на сумму: <?= $itogovaya_summa ?> руб.</p>

<div style="text-align:center">
	<input type="button" value="Оформить заказ!"
                      onclick="location.href='/create_order'" />
</div>