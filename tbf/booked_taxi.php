<html>
    <head>
        <title>BOOKED_TAXI </title>
        <link rel="wbsite icon" type="png" href="dcs.png">
        <style>
            body{
                background:#0080ff;
            }

            table{
                background:white;
            }
            .update,.delete{
                background-color:green;
                color:white;
                border:0;
                outline:none;
                border-radius:5px;
                height:22px;
                width: 70px;
                font-weight:bold;
                cursor: pointer;

            }
            .delete{
                background-color:red;
            }
        </style>
    </head>
</html>


<?php
include("tbf_connection.php"); 
error_reporting(0);

$query ="SELECT * FROM `taxi_booking_form`";
$data  = mysqli_query($conn, $query);

$total =mysqli_num_rows($data);




if($total != 0)
    {
        ?>
        <h2 align="center"><mark>All Taxi Booking</mark></h2>
        <table border="5px" cellspacing="7" align="center">
            <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Phone_Number</th>
            <th>E-mail</th>
            <th>Date</th>
            <th>Time</th>
            <th>Trip_Type</th>
            <th>Car_Type</th>
            <th>Pick_Up_Location</th>
            <th>Drop_Location</th>
            <th>Payment_Method</th>
            <th>Operations</th>
            </tr>
        

        <?php
        while($result=mysqli_fetch_assoc($data))
        {
         echo
        "<tr>
            <td>".$result['id']."</td>
            <td>".$result['name']."</td>
            <td>".$result['phone_number']."</td>
            <td>".$result['email']."</td>
            <td>".$result['date']."</td>
            <td>".$result['time']."</td>
            <td>".$result['trip_type']."</td>
            <td>".$result['car_type']."</td>
            <td>".$result['pick_up_location']."</td>
            <td>".$result['drop_location']."</td>
            <td>".$result['payment_method']."</td>

            <td><a href='update_booking.php?id=$result[id]'>
            <input type='submit' value='Update' class='update'
            </a>

            <a href='delete_booking.php?id=$result[id]'>
            <input type='submit' value='delete' class='delete'
            onclick = 'return checkdelete()'
            </a></td>
        </tr>";
        }
    }
else
    {
        echo"Table Does not have records";
    }
?>
</table>

<script>
    function checkdelete()
    {
        return confirm('Are You shure To Want To Delete This Booking ?');
    }
</script>
