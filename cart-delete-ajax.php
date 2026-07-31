<?php
session_start();

$id = $_POST['id'];

foreach($_SESSION['cart_p_id'] as $key => $value) {
    if($value == $id) {
        unset($_SESSION['cart_p_id'][$key]);
        unset($_SESSION['cart_p_name'][$key]);
        unset($_SESSION['cart_p_qty'][$key]);
        unset($_SESSION['cart_p_current_price'][$key]);
        unset($_SESSION['cart_p_featured_photo'][$key]);
    }
}

// reindex array
$_SESSION['cart_p_id'] = array_values($_SESSION['cart_p_id']);
$_SESSION['cart_p_name'] = array_values($_SESSION['cart_p_name']);
$_SESSION['cart_p_qty'] = array_values($_SESSION['cart_p_qty']);
$_SESSION['cart_p_current_price'] = array_values($_SESSION['cart_p_current_price']);
$_SESSION['cart_p_featured_photo'] = array_values($_SESSION['cart_p_featured_photo']);

// calculate new total
$total = 0;
for($i=0;$i<count($_SESSION['cart_p_id']);$i++){
    $total += $_SESSION['cart_p_current_price'][$i] * $_SESSION['cart_p_qty'][$i];
}

echo "₹".number_format($total,2);