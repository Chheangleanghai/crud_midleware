<?php
require_once __DIR__ . '/../middleware/auth.php';
require_once __DIR__ . '/../config/database.php';
requireAuthPage();

$totalCategories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();

$active = 'home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard | ETEC Center</title>
<link rel="stylesheet" href="../css/style.css">
<script src="../jquery/jquery-3.7.1.min.js"></script>
</head>
<body>
<div class="app">
    <?php include __DIR__ . '/includes/sidebar.php'; ?>

    <main class="main">
        <h1>Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?></h1>
        <p class="page-subtitle">Simple admin dashboard</p>

        <div style="display:flex; gap:20px; margin-top:20px;">
            <div class="card" style="flex:1">
                <div style="color:#888; font-size:13px;">Total Category</div>
                <div style="font-size:28px; font-weight:700; margin-top:6px;"><?= $totalCategories ?></div>
            </div>
            <div class="card" style="flex:1">
                <div style="color:#888; font-size:13px;">Total Product</div>
                <div style="font-size:28px; font-weight:700; margin-top:6px;"><?= $totalProducts ?></div>
            </div>
        </div>
    </main>
</div>
</body>
</html>
