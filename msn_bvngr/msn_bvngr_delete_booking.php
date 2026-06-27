<?php
include('msn_bvngr_con.php');

$id = $_GET['id'];

$query="DELETE FROM `msn_bvngr` WHERE id = '$id' ";
$data=mysqli_query($conn,$query);

if($data)
    {
        echo"
        <script>
        alert('Booking Deleted')
        window.location.href='msn_bvngr_booked.php';
        </script>
            ";
    }

    

    else
    {
        echo"
        <script>
        alert('Failed To Delete')
        window.location.href='msn_bvngr_booked.php';
        </script>
            ";
    }
?>