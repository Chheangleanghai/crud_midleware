<?php
if(!isset($_SESSION)){
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="../js/jquery-3.7.1.min.js"></script>
</head>
<style>
    
    header{
        justify-content: space-evenly;
        display: flex;
        background-color: dodgerblue;
        color: white;
        padding-block: 20px;
        align-items: center;
        font-family: sans-serif;
    }
    button{
        padding: 5px 10px;
        border-radius: 5px;
        border: none;
        cursor: pointer;
    }
</style>
<body>
    <header>
        <h1>ETEC MIDDLEWARE</h1>
         <h2>hello, <?php if(isset($_SESSION['user_id'])){ echo $_SESSION['user_name']; }?></h2>
         <h2> email: <?php if(isset($_SESSION['user_id'])){ echo $_SESSION['user_email']; }?> </h2>
        <div class="auth">
            <?php
                if(!isset($_SESSION['user_id'])){
             ?>
                    <a href="../login.php"><button>LogIn</button></a>
            <?php
                }else{
            ?>
                <button id="logout">Logout</button>
            <?php
                }
            ?>
        </div>
    </header>
</body>
<script>
    $(document).ready(function(){
        $('#logout').click(function(){
            $.ajax({
                url: '../api/auth-handler.php',
                method: 'POST',
                dataType: 'json',
                data: {
                    action: 'logout'
                },
                success: function(res){

                    if(res.success){
                        window.location.href = `(res.role == 'admin')? '../admin/dashboard.php' : '../index.php' `;
                    }
                    alert(res.message);
                }
            })
        })
    });
</script>
</html>