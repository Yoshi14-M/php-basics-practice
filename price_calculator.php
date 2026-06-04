<?php
// src\7-1-6_hands-on\practice\price_calculator.php
//変数定義
$product_name = "ノートパソコン";
$price = 80000;
$quantity = 2;
$tax_rate = 0.1;
//計算
$subtotal = $price * $quantity; //小計
$tax_amount = $subtotal * $tax_rate; //消費税額
$total = $subtotal + $tax_amount; //合計
?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>php-basics-practice</title>
</head>

<body>
    <p>商品名：<?php echo $product_name; ?></p><br>
    <p>単価：<?php echo number_format($price); ?></p><br>
    <p>数量：<?php echo number_format($quantity); ?></p><br>
    <p>小計：<?php echo number_format($subtotal); ?></p><br>
    <p>消費税<?php echo "(" . $tax_rate * 100 . "%)：" . number_format($tax_amount); ?></p><br>
    <P><strong>合計金額：<?php echo number_format($total); ?></strong></P>

</body>

</html>