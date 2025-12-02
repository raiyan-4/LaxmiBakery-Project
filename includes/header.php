<!DOCTYPE html>
<html lang="en">

<head>
    <title>Laxmi Bakery || Home</title>
    <style>
        .navbar-nav {
            display: flex;
            flex-direction: row;
            align-items: center;
            flex-wrap: nowrap;
            /* prevents wrapping to next line */
            gap: 1px;
        }

        .navbar-nav>li {
            display: flex;
            align-items: center;
            white-space: nowrap;
        }

        .navbar-light {
            background-color: #f9f9f9 !important;
            /* Very light background */
        }

        .navbar-nav>li>a {
            padding: 10px 3px;
            line-height: 1.2;
            font-size: 14px;
            position: relative;
            text-decoration: none;
            color: #333;
        }

        .navbar-nav>li>a::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 2px;
            /* This makes the underline sit just below the text */
            width: 100%;
            height: 2px;
            background-color: #ff4d94;
            /* Your pink color */
            transform: scaleX(0);
            transform-origin: right;
            transition: transform 0.3s ease-in-out;
        }

        .navbar-nav>li>a:hover::after {
            transform: scaleX(1);
            transform-origin: left;
        }

        .nav-logo-circle {
            position: absolute;
            top: -5px;
            /* Moves the logo upward so it overlaps the section above */
            left: 53%;
            right: 50%;
            margin-right: 20px;
            margin-left: -22px;
            transform: translateX(-50%);
            height: 162px;
            width: 175px;
            border-radius: 50%;
            border: 4px solid #ff4d00;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
            background-color: #fff;
            padding: 6px;
            z-index: 10;
        }

        .logo-wrapper {
            position: relative;
            height: 75px;
            /* This keeps the header height compact while logo still overlaps */
            margin-bottom: -10px;
            /* Pulls the content upward to remove excess white space */
        }

        .header-container {
            position: relative;
            padding-top: 120px;
            /* Adds space at the top for the overlapping logo */
        }

        .top_header_area {
            padding: 5px 0;
        }

        .main_menu_area {
            padding: 5px 0;
            /* Reduce top and bottom padding */
        }

        .logo-space {
            margin-left: -10px;
            margin-right: 10px;
            /* Increase the value to move it more to the right */
        }

        .about-link {
            margin-right: 10px;
        }
    </style>
</head>

</html>
<header class="main_header_area">
    <div class="top_header_area row m0">
        <div class="container">
            <div class="float-left">
                <?php

                $ret = mysqli_query($con, "select * from tblpage where PageType='contactus' ");
                $cnt = 1;
                while ($row = mysqli_fetch_array($ret)) {

                ?>
                    <a href="tell:+18004567890"><i class="fa fa-phone" aria-hidden="true"></i> + <?php echo $row['MobileNumber']; ?></a>
                    <a href=""><i class="fa fa-envelope-o" aria-hidden="true"></i> <?php echo $row['Email']; ?></a>
            </div><?php } ?>
        <div class="float-right">

            <ul <?php
if (isset($_SESSION['fosuid'])) {
    $userid = $_SESSION['fosuid'];
    $ret1 = mysqli_query($con, "SELECT * FROM tblorders WHERE IsOrderPlaced IS NULL AND UserId='$userid'");
    $num = mysqli_num_rows($ret1);
} else {
    $num = 0; // or handle this case differently
}
?>

                $ret1 = mysqli_query($con, "select * from tblorders where IsOrderPlaced is null && UserId='$userid'");
                $num = mysqli_num_rows($ret1);

                ?>
                <li><a href="cart.php"><i class="lnr lnr-cart">
                            <strong><?php echo $num; ?></strong>
                        </i></a></li>

                <li><a href="search-cake.php"><i class="fa fa-search"></i></a></li>

            </ul>
        </div>
        </div>
    </div>
    <div class="main_menu_area">
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-light bg-light">


                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="my_toggle_menu">
                        <span></span>
                        <span></span>
                        <span></span>
                    </span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav mr-auto">
                        <li class="dropdown submenu active">
                            <a class="dropdown-toggle" href="index.php" role="button" aria-haspopup="true" aria-expanded="false">Home</a>

                        </li>
                        <li><a href="cake.php">Our Cakes</a></li>
                        <li class="dropdown submenu">
                            <a class="dropdown-toggle" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">Cake Category</a>
                            <ul class="dropdown-menu">
                                <?php

                                $ret = mysqli_query($con, "select * from tblcategory");
                                $cnt = 1;
                                while ($row = mysqli_fetch_array($ret)) {

                                ?>
                                    <li><a href="category-details.php?catname=<?php echo $row['CategoryName']; ?>"><?php echo $row['CategoryName']; ?></a></li><?php } ?>

                            </ul>
                        </li>
                        <li class="about-link"><a href="about-us.php">About Us</a></li>
                        <li class="nav-item d-flex align-items-center logo-space">
                            <img src="img/laxmi_bakery.jpg" alt="Laxmi Bakery Logo" class="nav-logo-circle">
                        </li>
                    </ul>
                    <ul class="navbar-nav justify-content-end">
                       <?php if (!isset($_SESSION['fosuid']) || strlen($_SESSION['fosuid']) == 0) { ?>

                            <li><a href="registration.php">Sign up</a></li>
                            <li><a href="login.php">Sign in</a></li>
                            <li><a href="track-order.php">Track Order</a></li><?php } ?>
                        <?php if (isset($_SESSION['fosuid']) && $_SESSION['fosuid'] > 0) { ?>

                            <li class="dropdown submenu myaccount-nav">
                                <a class="dropdown-toggle" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">Account</a>
                                <ul class="dropdown-menu">
                                    <li><a href="profile.php">Profile</a></li>
                                    <li><a href="change-password.php">Change Password</a></li>
                                    <li><a href="logout.php">Logout</a></li>
                                </ul>
                            </li>
                        <?php  ?>
                        <li><a href="cart.php">Cart Page</a></li>
                        <li><a href="my-order.php">My Orders</a></li><?php } ?>

                        <li><a href="contact.php">Contact Us</a></li>
                    </ul>
                </div>
            </nav>
        </div>
    </div>
</header>