<?php

require_once "classes/User.php";

// if (!isset($_SESSION['user_id'])) {

//     header("Location: login.php");

//     exit();

// }

if (session_status() == PHP_SESSION_NONE) {

    session_start();
}

$isLoggedIn = isset($_SESSION['user_id']);


$user = new User();

$userData = null;

if (isset($_SESSION['user_id'])) {

    $userData = $user->getUserById($_SESSION['user_id']);

}

?>


<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar" id="sidebar">

    <div class="sidebar-header">

        <h2>Eloc Stores</h2>

        <button
            type="button"
            class="close-btn"
            onclick="toggleSidebar()">
            ×
        </button>

    </div>


    <?php if ($currentPage == 'dashboard.php') { ?>

        <div class="sidebar-profile">

            <img
                src="uploads/<?php echo htmlspecialchars($userData['profile_pic']); ?>"
                alt="Profile Picture"
            >

            <h3>
                <?php echo htmlspecialchars($userData['username']); ?>
            </h3>

            <h3>
                <?php echo htmlspecialchars($userData['email']); ?>
            </h3>

            <p>Welcome back</p>

        </div>

    <?php } ?>


    <div class="sidebar-menu">

        
        <?php if ($isLoggedIn) { ?>

        <a href="dashboard.php">
            <i class="fas fa-tachometer-alt"></i>
            Dashboard
        </a>

    <?php } else { ?>

        <a href="index.php">
            <i class="fas fa-home"></i>
            Home
        </a>

    <?php } ?>


    <!-- Available to everyone -->

    <a href="products.php">
        <i class="fas fa-box"></i>
        Products
    </a>

    <a href="my_products.php">
        <i class="fas fa-shopping-cart"></i>
        My Products
    </a>


    <!-- Available to logged-in users only -->

    <?php if ($isLoggedIn) { ?>

        <a href="order_history.php">
            <i class="fas fa-history"></i>
            Order History
        </a>

        <a href="profile.php">
            <i class="fas fa-user"></i>
            Profile
        </a>

        <a href="logout.php">
            <i class="fas fa-sign-out-alt"></i>
            Logout
        </a>

    <?php } else { ?>

        <!-- Available to guests only -->

        <a href="login.php">
            <i class="fas fa-sign-in-alt"></i>
            Login
        </a>

        <a href="register.php">
            <i class="fas fa-user-plus"></i>
            Register
        </a>

    <?php } ?>


    </div>

</div>


<!-- Open Sidebar Button -->

<button
    type="button"
    class="open-btn"
    id="openBtn"
    onclick="toggleSidebar()">

    ☰

</button>

    