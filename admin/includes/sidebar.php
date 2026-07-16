<?php
$active = $active ?? '';
?>
<aside class="sidebar">
    <div class="logo">
        <div class="box">E</div>
        <div>
            <div class="title">ETEC CENTER</div>
            <div class="subtitle">Build your IT</div>
        </div>
    </div>

    <div class="user-card">
        <div class="avatar"><?= strtoupper(substr($_SESSION['user_name'] ?? 'A', 0, 1)) ?></div>
        <div class="info">
            <div><?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin') ?></div>
            <div style="opacity:.7">ID: <?= htmlspecialchars($_SESSION['user_id'] ?? '-') ?></div>
        </div>
    </div>

    <nav>
        <a href="dashboard.php" class="<?= $active === 'home' ? 'active' : '' ?>">
            <span class="icon">Dashboard</span>
        </a>
        <a href="categories.php" class="<?= $active === 'category' ? 'active' : '' ?>">
            <span class="icon">Category</span> 
        </a>
        <a href="products.php" class="<?= $active === 'product' ? 'active' : '' ?>">
            <span class="icon">Product</span> 
        </a>
    </nav>

    <button class="logout-btn" id="logoutBtn">Logout</button>
</aside>

<script>
$('#logoutBtn').on('click', function () {
    if (!confirm('Logout now?')) return;
    $.ajax({
        url: '../api/auth_handler.php',
        method: 'POST',
        data: { action: 'logout' },
        dataType: 'json',
        success: function () {
            window.location.href = '../client/index.php';
        }
    });
});
</script>
