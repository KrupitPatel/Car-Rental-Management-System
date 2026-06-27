<?php
include('msn_ranuja_con.php');

$id = $_GET['id'];

$query="DELETE FROM `msn_ranuja` WHERE id = '$id' ";
$data=mysqli_query($conn,$query);

if($data)
    {
        echo"
        <script>
        alert('Booking Deleted')
        window.location.href='msn_ranuja_booked.php';
        </script>
            ";
    }

    

    else
    {
        echo"
        <script>
        alert('Failed To Delete')
        window.location.href='msn_ranuja_booked.php';
        </script>
            ";
    }
?>