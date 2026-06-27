
<html lang="en">
<head>
    
    <title>Mehasana ⇋ Dwarka All Bookings</title>
    <link rel="wbsite icon" type="png" href="dcs.png">
    <style>
        body{
            background-color:#0080ff;
            
        }
        table{
            background-color:#fafafa;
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
            div.header{
        font-family:poppins;
        display: flex;
        justify-content:space-between;
        align-items:center;
        padding:0px 60px;
        background-color:#fafafa;
        text-transform: capitalize;
    }

    div.header button{
        background-color:#007bff;
        font-size:16px;
        font-weight:550;
        padding:8px 12px;
        border:2px solid black;
        border-radius:7px;
        cursor: pointer;
    }
    </style>
</head>
<body>
 
</body>

<?php
include('msn_dwk_con.php');
error_reporting(0);

$query =" SELECT * FROM msn_dwk ";
$data  =mysqli_query($conn,$query);

$total =mysqli_num_rows($data);


// echo $total;

if($total !=0)
{
    ?>

        <h2 align="center"><mark>Mehasana ⇋ Dwarka All Bookings</mark></h2>
        <table border="5px" cellspacing="7" align="center">
        <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Phone Number</th>
        <th>E-mail</th>
        <th>Date & Time</th>
        <th>Route Type</th>
        <th>Car Type</th>
        <th>Payment_Method</th>   
        <th>Operations</th>
        </tr>


    <?php
    
    while($result=mysqli_fetch_assoc($data))
    {
       echo"
       <tr>
       <td>".$result['id']."</td>
       <td>".$result['name']."</td>
       <td>".$result['phone_number']."</td>
       <td>".$result['email']."</td>
       <td>".$result['date_time']."</td>
       <td>".$result['route_type']."</td>
       <td>".$result['car_type']."</td>
       <td>".$result['payment_method']."</td>

       <td><a href='msn_dwk_update_booking.php?id=$result[id]'><input type='submit' value='Update' class='update'></a>
       
       <a href='msn_dwk_delete_booking.php?id=$result[id]'><input type='submit' value='Delete' class='delete' onclick='return checkdelete()'></a></td>
      
      
       </tr>
       ";
    }
}

else
{
    echo "table not have record";
}

?>
</table>
<script>
    function checkdelete()
    {
        return confirm('Are You Shure You Want To  Delete This Booking ?');
    }
</script>
</html>