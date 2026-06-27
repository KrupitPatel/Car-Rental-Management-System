<?php
session_start();
if(!isset($_SESSION['AdminLoginId']))
{
    header("location:admin_login.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="admin_panel.css">
    <link rel="wbsite icon" type="png" href="dcs.png">
    <title>Admin panel</title>
</head>

<body>

    <div class="header">
    <h1>WELCOME TO ADMIN PANEL - <?php echo $_SESSION ['AdminLoginId'] ?> </h1>
    <form method="POST">
    <button name="logout">LOG-OUT</button>
    </form>
    </div>

    <?php 
    if(isset($_POST['logout']))
    {
        session_destroy();
        header("location:admin_login.php");
    }
    ?>

     <div id="button-container">
     <a href="../all_reg_users.php">
     <button >All <br> Register <br>Users</button>
     </a>
     <a href="../tbf/booked_taxi.php">
     <button >Book <br> By <br>Form</button>
     </a>
     <a href="../msn_dwk/msn_dwk_booked.php">
     <button >Mehsana<br> ⇋<br> Dwarka </button>
     </a>
     <a href="../msn_smnth/msn_smnth_booked.php">
     <button >Mehsana <br>⇋<br> Somnath </button>
     </a>
     <a href="../msn_ujn/msn_ujn_booked.php">
     <button >Mehsana <br>⇋<br> Ujjain </button>
     </a>
     <a href="../msn_bvngr/msn_bvngr_booked.php">
     <button >Mehsana <br>⇋<br> Bhavnagar </button>
     </a>
     <a href="../msn_jnd/msn_jnd_booked.php">
     <button >Mehsana <br>⇋<br> Junagadh </button>
     </a>
     <a href="../msn_ranuja/msn_ranuja_booked.php">
     <button >Mehsana <br>⇋<br> Ranuja </button>
     </a>
    </div>

</body>
</html>