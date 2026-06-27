<?php
include('connection.php');

$id = $_GET['id'];

$query="DELETE FROM `registered_users` WHERE id='$id' ";    
$data = mysqli_query($con,$query);
if($data)
    {
        echo"
        <script>
        alert('User Deleted')
        window.location.href='all_reg_users.php';
        </script>
            ";
    }

    

    else
    {
        echo"
        <script>
        alert('Failed To Delete User')
        window.location.href='all_reg_users.php';
        </script>
            ";
    }
?>