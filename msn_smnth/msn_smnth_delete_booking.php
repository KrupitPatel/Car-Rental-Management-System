<?php
include('msn_smnth_con.php');

$id = $_GET['id'];

$query="DELETE FROM `msn_smnth` WHERE id = '$id' ";
$data=mysqli_query($conn,$query);

if($data)
    {
        echo"
        <script>
        alert('Booking Deleted')
        window.location.href='msn_smnth_booked.php';
        </script>
            ";
    }

    

    else
    {
        echo"
        <script>
        alert('Failed To Delete')
        window.location.href='msn_smnth_booked.php';
        </script>
            ";
    }
?>