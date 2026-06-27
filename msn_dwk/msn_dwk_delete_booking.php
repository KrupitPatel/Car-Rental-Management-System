<?php
include('msn_dwk_con.php');

$id = $_GET['id'];

$query="DELETE FROM `msn_dwk` WHERE id = '$id' ";
$data=mysqli_query($conn,$query);

if($data)
    {
        echo"
        <script>
        alert('Booking Deleted')
        window.location.href='msn_dwk_booked.php';
        </script>
            ";
    }

    

    else
    {
        echo"
        <script>
        alert('Failed To Delete')
        window.location.href='msn_dwk_booked.php';
        </script>
            ";
    }
?>