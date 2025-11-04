<?php
/*Install Midtrans PHP Library (https://github.com/Midtrans-php)
composer require midtrans/midtrans-php

Alternatively, if you are not using **Composer**, you can downlod midtrans-php library
(https://github.com/Midtrans-php/archive/master.zip), and then require
the file manually.

require_once dirname(__FILE__) . '/pathoproject/Midtrans.php'; */

require_once dirname(__FILE__) . '/midtrans-php-master/Midtrans.php';


//SAMPLE REQUEST START HERE

// Set your merchant server key
\Midtrans\Confiq::$serverkey = 'SB-Mid-server-bRQ0SYSsxObN2RbhXB26jutg';
// Set to Development/sandbox Environment (default). Set to true for production Environment (accept real transaction).
\Midtrans\Confiq::$isProduction = false;
// Set sanitization on (default)
\Midtrans\Config::$isSanitized = true;
// Set 3DS transaction for credit card to true
\Midtrans\Config::$is3ds = true;

$params = array(
    'transaction_details' => array(
        'order_id' => rand(),
        'gross_amount' => $_POST['total'],
    ),
    'item_details' => json_decode($_POST['items'], true),
    'customer_details' => array(
        'first_name' => $_POST['name'],
        'email' =>  $_POST['email'],
        'phone' =>  $_POST['phone'],
    ),
);

$snapToken = \Midtrans\Snap::getSnapToken($params);
echo $snapToken;
