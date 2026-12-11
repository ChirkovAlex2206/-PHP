<h1>Поступившие заказы:</h1>
<a href='/admin'>Назад в админку</a>
<hr>
<?php foreach (Eshop::getOrders() as $zakaz): ?>
<h2>Заказ номер: <?= $zakaz->order_id ?></h2>
<p><b>Заказчик</b>: <?= htmlspecialchars($zakaz->customer) ?></p>
<p><b>Email</b>: <?= htmlspecialchars($zakaz->email) ?></p>
<p><b>Телефон</b>: <?= htmlspecialchars($zakaz->phone) ?></p>
<p><b>Адрес доставки</b>: <?= htmlspecialchars($zakaz->address) ?></p>
<p><b>Дата размещения заказа</b>: <?= $zakaz->created ?></p>

<h3>Купленные товары:</h3>
<table>
<tr>
	<th>N п/п</th>
	<th>Название</th>
	<th>Автор</th>
	<th>Год издания</th>
	<th>Цена, руб.</th>
	<th>Количество</th>
</tr>
<?php 
$summa_zakaza = 0;
$nomer = 1;
$tovary_zakaza = Eshop::getOrderedItems($zakaz->order_id);
foreach ($tovary_zakaza as $pozitsiya): 
    $summa_zakaza += $pozitsiya['price'] * $pozitsiya['quantity'];
?>
<tr>
    <td><?= $nomer++ ?></td>
    <td><?= htmlspecialchars($pozitsiya['title']) ?></td>
    <td><?= htmlspecialchars($pozitsiya['author']) ?></td>
    <td><?= $pozitsiya['pubyear'] ?></td>
    <td><?= $pozitsiya['price'] ?></td>
    <td><?= $pozitsiya['quantity'] ?></td>
</tr>
<?php endforeach; ?>
</table>
<p>Всего товаров в заказе на сумму: <?= $summa_zakaza ?> руб.</p>
<hr>
<?php endforeach; ?>