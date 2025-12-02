<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
error_reporting(0);

if (isset($_POST['submit'])) {
    $contactno = $_SESSION['contactno'];
    $email = $_SESSION['email'];
    $password = md5($_POST['newpassword']);

    $query = mysqli_query($con, "update tbladmin set Password='$password'  where  Email='$email' && MobileNumber='$contactno' ");
    if ($query) {
        $msg = "Password successfully changed";
        session_destroy();
    }
}
?>
<!DOCTYPE html>
<html>

<head>



    <title>Laxmi Bakery | Reset Password</title>

    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="font-awesome/css/font-awesome.css" rel="stylesheet">

    <link href="css/animate.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <script type="text/javascript">
        function checkpass() {
            var newPassword = document.changepassword.newpassword.value;
            var confirmPassword = document.changepassword.confirmpassword.value;
            var errorDiv = document.getElementById("error-message");

            if (newPassword != confirmPassword) {
                errorDiv.style.display = "block";
                errorDiv.innerHTML = "New Password and Confirm Password field do not match.";
                return false;
            } else {
                errorDiv.style.display = "none";
            }
            return true;
        }
    </script>
</head>

<body class="gray-bg">

    <div class="loginColumns animated fadeInDown">
        <div class="row">

            <div class="col-md-6">
                <h2 class="font-bold">Laxmi Bakery | Admin Reset Password</h2>


            </div>
            <div class="col-md-6">
                <div class="ibox-content">
                <div id="error-message" class="alert alert-danger text-center" style="display:none;"></div>


                    <form class="m-t" role="form" action="" method="post" name="changepassword" onsubmit="return checkpass();">
                        <div class="form-group">
                            <input class="form-control" type="password" required="" name="newpassword" placeholder="New Password">
                        </div>
                        <div class="form-group">
                            <input class="form-control" type="password" name="confirmpassword" required="" placeholder="Confirm Your Password">
                        </div>
                        <button type="submit" class="btn btn-primary block full-width m-b" name="submit">Reset</button>

                        <div class="form-group row m-t-30 mb-0">
                            <div class="col-12">
                                <a href="index.php" class="text-muted"><i class="fa fa-lock m-r-5"></i> Sign In</a>
                            </div>
                        </div>
                        <?php if (isset($msg)) { ?>
                            <div class="alert alert-success text-center">
                                <?php echo $msg; ?>
                            </div>
                        <?php } ?>



                    </form>

                </div>
            </div>
        </div>
        <hr />

    </div>
    <?php include_once('includes/footer.php'); ?>
</body>

</html>