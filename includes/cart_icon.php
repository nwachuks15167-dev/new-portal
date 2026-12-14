<?php

$currentPage = basename($_SERVER['PHP_SELF']);

$excludedPages = [
    "my_products.php",
    "checkout.php",
    "process_order.php",
    "bank_transfer.php",
    "confirm_payment.php",
    "order_success.php",
    "order_history.php"
];

if (in_array($currentPage, $excludedPages)) {

    return;
}

?>

<link rel="stylesheet"
      href="/newportal/includes/cart_icon.css">

<a href="/newportal/my_products.php"
   class="cart-icon"
   title="My Products"
   aria-label="My Products">

    <svg xmlns="http://www.w3.org/2000/svg"
         width="25"
         height="25"
         viewBox="0 0 24 24"
         fill="none"
         stroke="currentColor"
         stroke-width="2"
         stroke-linecap="round"
         stroke-linejoin="round">

        <circle cx="9" cy="21" r="1"></circle>

        <circle cx="20" cy="21" r="1"></circle>

        <path d="M1 1h4l2.68 13.39a2 2 0 0 0
                 2 1.61h9.72a2 2 0 0 0
                 2-1.61L23 6H6"></path>

    </svg>

    <span id="cart-count">0</span>

</a>

<script src="/newportal/includes/cart.js?v=2" defer></script>