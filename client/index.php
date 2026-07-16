
<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/style.css">
    <script src="../jquery/jquery-3.7.1.min.js"></script>
</head>
<body>
    <div class="client-headr">
        <h1 align="center">Frontend</h1>
        <h1 align="center">ETEC CENTER</h1>
        <h2 align="center">Welcome to Product Management System of ETEC Center</h2>
    </div>
    <h2> <?php if(isset($_SESSION['user_id'])){
        echo "Hello, "; echo $_SESSION['user_name']; 
    }
        ?>
    </h2>

    <div style="text-align:center; margin-top:16px;">
        <?php
        if(!isset($_SESSION['user_id'])){
            ?>
            <a href="../login.php" class="btn btn-primary"><button>Login</button></a>
            <?php
        }else{
            ?>
            <button id="logoutBtn" class="btn btn-secondary" style="margin-left:8px;">Logout</button>
        <?php
        }
        ?>
        
    </div>

        <div class="category-grid" id="categoryGrid"></div>
</div>

</body>
<script>
    $('#logoutBtn').on('click', function () {
    $.ajax({
        url: '../api/auth_handler.php',
        method: 'POST',
        dataType: 'json',
        data: { action: 'logout' },
        success: function () {
            window.location.href = '../login.php';
        }
    });
});

$.ajax({
    url: '../api/category/get.php',
    method: 'GET',
    dataType: 'json',
    success: function (res) {
        const $grid = $('#categoryGrid');
        if (!res.success || res.data.length === 0) {
            $grid.html('<p style="text-align:center; color:#999;">No category found</p>');
            return;
        }
        $.each(res.data, function (i, cat) {
            $grid.append(
                '<div class="category-card"><h3>' + cat.name + '</h3><p>' +
                (cat.description ?? '') + '</p></div>'
            );
        });
    }
});
</script>
</html>