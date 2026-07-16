<?php
require_once __DIR__ . '/../middleware/auth.php';
requireAuthPage();
$active = 'product';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Product | ETEC Center</title>
<link rel="stylesheet" href="../css/style.css">
<script src="../jquery/jquery-3.7.1.min.js"></script>
</head>
<body>
<div class="app">
    <?php include __DIR__ . '/includes/sidebar.php'; ?>

    <main class="main">
       <h1>Product Page</h1>
    </main>
</div>

</body>
</html>
