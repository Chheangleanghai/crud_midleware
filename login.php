<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./public/style.css">
    <script src="js/jquery-3.7.1.min.js"></script>
</head>
<body>
    <div class="form-container">
        <form id="form" action="">
            <h2>LogIn</h2>
            <div id="alertBox"></div>
            <div class="input-group">
                <label for="">Email</label>
                <input id="email" type="email" name="email">
            </div>
            <div class="input-group">
                <label for="">Password</label>
                <input id="password" type="password" name="password">
            </div>
            <button type="submit">LogIn</button>
            <p>Don't have an account <a href="register.php">Register</a></p>
        </form>
    </div>
</body>
<script>
    $(document).ready(function(){
        $('#form').submit(function(e){
            e.preventDefault();

            $.ajax({
                    url: 'api/auth-handler.php',
                    method: 'POST',
                    dataType: 'json',
                    data: {
                        action: 'login',
                        email: $('#email').val(),
                        password: $('#password').val()
                    },
                    success: function(res){
                        if(res.success){
                            $('#alertBox').html(`
                                <div class="alert alert-success">${res.message}</div>
                            `)
                            window.location.href = 'client/index.php';
                        }else{
                            $('#alertBox').html(`
                                <div class="alert alert-danger">${res.message}</div>
                            `)
                        }
                    }
            });

        });
    })

</script>
</html>