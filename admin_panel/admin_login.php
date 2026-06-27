<?php
require("connection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin login panel</title>
    <link rel="wbsite icon" type="png" href="dcs.png">
    <link rel="stylesheet" href="admin_login.css">
</head>
<body>
<div class="container">
    <div class="myform">
        <form method="POST">
            <h2>ADMIN LOGIN</h2>
            <input type="text" placeholder="Admin Name" name="AdminName">
            <input type="password" placeholder="Password" name="AdminPassword">
            <button type="submit" name="signin">LOGIN</button>
        </form>
    </div>
    <div class="image">
        <img src="admin.webp" >
    </div>
</div> 
 
<?php
if(isset($_POST['signin']))
{
    $query="SELECT * FROM `admin_login` WHERE `Admin_Name`='$_POST[AdminName]' AND `Admin_Password`='$_POST[AdminPassword]' ";
    $result=mysqli_query($con,$query);
    if(mysqli_num_rows($result)==1)
    {
        session_start();
        $_SESSION['AdminLoginId']=$_POST['AdminName'];
        header("location: admin_panel.php");
    }
    else
    {
        echo"
        <script>
        alert('Incrorect Password');
        </script>
        ";
    }
}
?>

</body>
</html>
<!-- <script src="https://cdn.lordicon.com/ritcuqlt.js"></script>
<lord-icon
    src="https://cdn.lordicon.com/gqqykmqo.json"
    trigger="hover"
    colors="outline:#121331,primary:#646e78,secondary:#ad6836,tertiary:#4faef9,quaternary:#f3c3ba"
    style="width:50px;height:50px">
</lord-icon>
     -->