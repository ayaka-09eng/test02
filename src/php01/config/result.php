<?php
$my_name = htmlspecialchars($_POST['name'], ENT_QUOTES);
$order = htmlspecialchars($_POST['order'], ENT_QUOTES);
$quantity = htmlspecialchars($_POST['quantity'], ENT_QUOTES);

echo "私の名前は、" . $my_name . "<br />";
echo "ご希望の商品は、" . $order . "<br />";
echo "注文数は、" . $quantity . "<br />";