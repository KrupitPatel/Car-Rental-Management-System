<?php
include('msn_ujn_con.php');

$id = $_GET['id'];

$query="DELETE FROM `msn_ujn` WHERE id = '$id' ";
$data=mysqli_query($conn,$query);

if($data)
    {
        echo"
        <script>
        alert('Booking Deleted')
        window.location.href='msn_ujn_booked.php';
        </script>
            ";
    }

    

    else
    {
        echo"
        <script>
        alert('Failed To Delete')
        window.location.href='msn_ujn_booked.php';
        </script>
            ";
    }
?>