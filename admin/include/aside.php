<?php 
    $active = 'dashboard';
?>
<aside>

    <h2>ETEC Dashboard</h2>

    <div class="cart-user">
        <div class="avatar"></div>
        <div class="profile">
            <p><?php echo $_SESSION['user_name']; ?></p>
            <p><?php echo $_SESSION['user_id']; ?></p>
        </div>
    </div>

    <nav>
        <ul>
            <li><a class="<?php ($active == 'dashboard')? 'active' : '' ?>" href="./dashboard.php">Dashboar</a></li>
            <li><a class="<?php ($active == 'category')? 'active' : '' ?>" href="./category.php">Category</a></li>
            <li><a class="<?php ($active == 'products')? 'active' : '' ?>" href="./products.php">Products</a></li>
        </ul>
    </nav>
</aside>