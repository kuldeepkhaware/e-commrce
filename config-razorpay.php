<?php

require_once __DIR__ . '/vendor/autoload.php';

use Razorpay\Api\Api;

$keyId = "rzp_test_T8CECj7QjW2upE";
$keySecret = "B1YMDD3K2ZyzB6CTOX50CzNS";

$api = new Api($keyId, $keySecret);