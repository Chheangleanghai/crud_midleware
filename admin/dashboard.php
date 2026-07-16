<?php
require_once __DIR__ . '/../middleware/auth.php';

    AuthMiddleware();
    $active = 'dashboard'
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../public/style.css">
</head>
<body>
    <div class="app">
    <?php
        include __DIR__ . '/include/aside.php';
    ?>
        <main>
            <h1>Dashboard</h1>
        </main>
   </div>
</body>
</html>