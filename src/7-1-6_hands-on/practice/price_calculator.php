<?php
$product_name = "ノートパソコン";
$price = 80000;
$quantity = 2;
$tax_tate = 0.1;

$subtoal = $price * $quantity;
$tax_amount = $subtoal * $tax_tate;
$total = $subtoal + $tax_amount;
?>
<p>商品名: <?php echo $product_name; ?><br>
単価: <?php echo $price; ?>円<br>
数量: <?php echo $quantity; ?>個<br>
小計: <?php echo $subtoal; ?>円<br>
税額: <?php echo $tax_amount; ?>円<br>
合計: <?php echo $total; ?>円</p>

