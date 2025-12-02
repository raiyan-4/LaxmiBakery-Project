<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if (isset($_POST['login'])) {
    $adminuser = $_POST['username'];
    $password = md5($_POST['password']);
    $query = mysqli_query($con, "select ID from tbladmin where  UserName='$adminuser' && Password='$password' ");
    $ret = mysqli_fetch_array($query);
    if ($ret > 0) {
        $_SESSION['fosaid'] = $ret['ID'];
        echo "<script type='text/javascript'> document.location ='dashboard.php'; </script>";
    } else {
        echo "<script>alert('Invalid Details');</script>";
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Laxmi Bakery | Admin Login</title>

    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="font-awesome/css/font-awesome.css" rel="stylesheet">

    <link href="css/animate.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap');

    body.gray-bg {
        background: linear-gradient(135deg, #1c1e21, #2f4050);
        font-family: 'Open Sans', sans-serif;
        margin: 0;
        padding: 0;
    }

    .loginColumns {
        max-width: 1000px;
        margin: 5% auto;
        padding: 40px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.03);
        border-radius: 15px;
    }

    .loginColumns h2 {
        color: #ffffff;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .loginColumns p {
        color: #d1d1d1;
    }

    .ibox-content {
        background: #ffffff;
        padding: 35px;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        width: 100%;
        max-width: 400px;
    }

    .ibox-content h3 {
        margin-bottom: 25px;
        font-weight: 600;
        color: #2f4050;
    }

    .form-control {
        height: 45px;
        border-radius: 6px;
        border: 1px solid #ccc;
        margin-bottom: 20px;
        padding-left: 15px;
        font-size: 14px;
    }

    .btn-primary {
        background-color: #1ab394;
        border-color: #1ab394;
        padding: 12px;
        font-size: 16px;
        font-weight: 600;
        border-radius: 6px;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #18a689;
        border-color: #169c7b;
    }

    .text-center a {
        color: #1ab394;
        font-size: 14px;
        text-decoration: none;
    }

    .text-center a:hover {
        text-decoration: underline;
    }

    .fa-home {
        margin-top: 15px;
        color: #1ab394;
    }

    .loginColumns img.logo {
        margin-bottom: 25px;
        max-width: 200px;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
    }

    @media (max-width: 768px) {
        .loginColumns {
            flex-direction: column;
            padding: 20px;
        }

        .ibox-content {
            max-width: 100%;
            margin-top: 20px;
        }
    }
</style>


</head>

<body class="gray-bg">

<div class="loginColumns animated fadeInDown">
    <div class="col-md-6 text-center">
        <!-- Logo -->
        <img src="../img/laxmi_bakery.jpg" alt="Laxmi Bakery Logo" class="logo" />
        <h2>Welcome to Laxmi Bakery</h2>
        <p>Admin Panel Access</p>
    </div>

    <div class="col-md-6">
        <div class="ibox-content">
            <h2 class="text-center">Admin Login</h2>

            <form class="m-t" method="post" name="login">
                <input type="text" class="form-control" placeholder="Username" name="username" required>
                <input type="password" class="form-control" placeholder="Password" name="password" required>
                <button type="submit" class="btn btn-primary block full-width m-b" name="login">Login</button>

                <p class="text-center"><a href="forgot-password.php">Forgot password?</a></p>
                <div class="text-center">
                    <i class="fa fa-home fa-2x"></i><br>
                    <a href="../index.php">Back to Home</a>
                </div>
            </form>
        </div>
    </div>
</div>
        <hr />
    </div>

    <?php include_once('includes/footer.php'); ?>
</body>


</html>