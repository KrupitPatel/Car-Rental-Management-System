<!DOCTYPE html>
<html lang="en">
<head>
    <title>Registered Users Detail</title>
    <link rel="wbsite icon" type="png" href="dcs.png">
    <style>
        body{
            background-color:#007bff;
        }
        table{
            background-color:white;
        }
        .delete{
            background-color:red;
                color:white;
                border:0;
                outline:none;
                border-radius:5px;
                height:22px;
                width: 70px;
                font-weight:bold;
                cursor: pointer;

        }
    </style>
</head>
<body>
    
</body>
</html>

<?php
include('connection.php');;

$query="SELECT * FROM `registered_users` ";
$data =mysqli_query($con,$query);

$total=mysqli_num_rows($data);


// echo $total;

if($total !=0)
{
    ?>
    <h2 align="center"><mark>All Registered Users</mark></h2>
    <table border="5px" cellspacing="7" align="center">
    <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Username</th>
        <th>Email</th>
        <th>Password</th>
        <th>Operations</th>
    </tr>
   

    <?php
    while($result=mysqli_fetch_assoc($data))
    {
        echo "
        <tr>
                <td>".$result['id']."</td>
                <td>".$result['full_name']."</td>
                <td>".$result['username']."</td>
                <td>".$result['email']."</td>
                <td>".$result['password']."</td>

                <td><a href='delete_reg.php?id=$result[id]'><input type='submit' value='Delete' class='delete' onclick ='return checkdelete()'</a></td>
        </tr>
        ";
    }
    
}

else
{
    echo "not have record";
}

?>
 </table>
 <script>
    function checkdelete()
    {
        return confirm('Are You Shure You Want To  Delete This User ?');
    }
</script>
</html


