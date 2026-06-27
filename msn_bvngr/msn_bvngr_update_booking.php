<?php
include('msn_bvngr_con.php');

$id=$_GET['id'];
$query =" SELECT * FROM msn_bvngr WHERE id= '$id' ";
$data  =mysqli_query($conn,$query);



$result=mysqli_fetch_assoc($data);

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Msn Bhavnagar Update Booking Form</title>
    <link rel="wbsite icon" type="png" href="dcs.png">
	<link rel="stylesheet" type="text/css" href="msn_bvngr_book_form.css">
</head>
<body>
	<div class="container">
		<form action="#" method="POST" name="">
		<div class="title">
			Update Booking MAHESANA ⇋ BHAVNAGAR
		</div>
		<div class="form">
			
			<div class="input_field">
				<label>Name</label>
				<input type="text" class="input" value="<?php echo $result['name'];?>" name="name" required >
			</div>

			<div class="input_field">
				<label>Phone Number</label>
				<input type="tel" class="input" value="<?php echo $result['phone_number'];?>" name="phone_number" required>
			</div>

			<div class="input_field">
				<label>Email Address</label>
				<input type="email" class="input" value="<?php echo $result['email'];?>" name="email" required>
			</div>

			<div class="input_field">
				<label> Date & Time </label>
				<input type="datetime-local" class="input" value="<?php echo $result['date_time'];?>" name="date_time" required >
			</div>


			<div class="input_field">
				<label >Route Type </label>
				<div class="custom_selectbox">
				<select name="route_type" required>
					<option value="">Select Route Type</option>
					<option value="Mehsana_To_Bhavnagar" 
                        <?php
                            if($result['route_type'] == 'Mehsana_To_Bhavnagar')
                            {
                                echo "selected";
                            }
                        ?>
                    >    
                    MAHESANA TO BHAVNAGAR</option>
					<option value="Bhavnagar_to_mehsana"
                    <?php
                            if($result['route_type'] == 'Bhavnagar_to_mehsana')
                            {
                                echo "selected";
                            }
                        ?>
                    >
                    BHAVNAGAR TO MAHESANA </option>
				</select>
			    </div>
			</div> 

			<div class="input_field">
				<label >Car Type</label>
				<div class="custom_selectbox">
				<select name="car_type" required>
					<option value="">Select Car Type</option>
					<option value="Economy or Compact"
                    <?php
                            if($result['car_type'] == 'Economy or Compact')
                            {
                                echo "selected";
                            }
                    ?>
                    >
                    Economy or Compact</option>

					<option value="Sedan"
                    <?php
                            if($result['car_type'] == 'Sedan')
                            {
                                echo "selected";
                            }
                    ?>
                    >
                    Sedan</option>

					<option value="SUV"
                    <?php
                            if($result['car_type'] == 'SUV')
                            {
                                echo "selected";
                            }
                    ?>
                    >
                    SUV</option>

					<option value="Luxury"
                    <?php
                            if($result['car_type'] == 'Luxury')
                            {
                                echo "selected";
                            }
                    ?>
                    >
                    Luxury</option>
                    
					<option value="Hatchback"
                    <?php
                            if($result['car_type'] == 'Hatchback')
                            {
                                echo "selected";
                            }
                    ?>
                    >
                    Hatchback</option>

					<option value="Mini-van"
                    <?php
                            if($result['car_type'] == 'Mini-van')
                            {
                                echo "selected";
                            }
                    ?>
                    >
                    Mini-van</option>

				</select>
			    </div>
			</div>	


			<div class="input_field">
				<label >Payment Method </label>
				<div class="custom_selectbox" >
				<select name="payment_method" required>
					<option value="">Select Payment Method</option>
					<option value="cash"
                    <?php
                            if($result['payment_method'] == 'cash')
                            {
                                echo "selected";
                            }
                    ?>
                    >
                    Cash</option>

					<option value="card" disabled
                    <?php
                            if($result['payment_method'] == 'card')
                            {
                                echo "selected";
                            }
                    ?>
                    >
                    Card</option>
				</select>
			    </div>
			</div>

			<div class="input_field">
				<input type="submit" value="Update Booking" class="btn" name="update">
			</div>

		</div>
	</form>
	</div>
</body>
</html>

<?php
 if($_POST['update'])
 {
 	$name             = $_POST['name'];
 	$phone_number     = $_POST['phone_number'];
 	$email            = $_POST['email'];
 	$date_time        = $_POST['date_time'];
 	$route_type       = $_POST['route_type'];
 	$car_type         = $_POST['car_type'];
 	$payment_method   = $_POST['payment_method'];

    $query ="UPDATE `msn_bvngr` SET name='$name',phone_number='$phone_number',email='$email',date_time='$date_time',route_type='$route_type',car_type='$car_type',payment_method='$payment_method' WHERE id='$id'";
    
    $data =mysqli_query($conn,$query);
 		if($data)
 		
		{
		echo"
            <script>
            alert('Update Successful');
            window.location.href='msn_bvngr_booked.php';
            </script>
                ";
		}
 		else
 		{
			echo"
            <script>
            alert('Failed ');
            </script>
                ";
 		}
	}
	
	
 
?>

