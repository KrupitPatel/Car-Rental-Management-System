<?php
include('tbf_connection.php');

$id =$_GET['id'];

$query="DELETE FROM `taxi_booking_form` WHERE id='$id' ";
$data =mysqli_query($conn,$query);

    if($data)
    {
        echo"
        <script>
        alert('Booking Deleted')
        window.location.href='booked_taxi.php';
        </script>
            ";
    }

    

    else
    {
        echo"
        <script>
        alert('Failed To Delete')
        window.location.href='booked_taxi.php';
        </script>
            ";
    }
?>