<?php
include('msn_bvngr_con.php');
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Msn Bvngr Booking Form</title>
	<link rel="wbsite icon" type="png" href="dcs.png">
	<link rel="stylesheet" type="text/css" href="msn_bvngr_book_form.css">
</head>
<body>
	<div class="container">
		<form action="#" method="POST" name="">
		<div class="title">
			Booking for  MAHESANA ⇋ BHAVNAGAR
		</div>
		<div class="form">
			
			<div class="input_field">
				<label>Name</label>
				<input type="text" class="input" name="name" required >
			</div>

			<div class="input_field">
				<label>Phone Number</label>
				<input type="tel" class="input" name="phone_number" required>
			</div>

			<div class="input_field">
				<label>Email Address</label>
				<input type="email" class="input" name="email" required>
			</div>

			<div class="input_field">
				<label> Date & Time </label>
				<input type="datetime-local" class="input" name="date_time" required >
			</div>


			<div class="input_field">
				<label >Route Type </label>
				<div class="custom_selectbox">
				<select name="route_type" required>
					<option value="">Select Route Type</option>
					<option value="Mehsana_To_Bhavnagar">MAHESANA TO BHAVNAGAR</option>
					<option value="Bhavnagar_to_mehsana">BHAVNAGAR TO MAHESANA </option>
				</select>
			    </div>
			</div> 

			<div class="input_field">
				<label >Car Type</label>
				<div class="custom_selectbox">
				<select name="car_type" required>
					<option value="">Select Car Type</option>
					<option value="Economy or Compact">Economy or Compact</option>
					<option value="Sedan">Sedan</option>
					<option value="SUV">SUV</option>
					<option value="Luxury">Luxury</option>
					<option value="Hatchback">Hatchback</option>
					<option value="Mini-van">Mini-van</option>

				</select>
			    </div>
			</div>	


			<div class="input_field">
				<label >Payment Method </label>
				<div class="custom_selectbox" >
				<select name="payment_method" required>
					<option value="">Select Payment Method</option>
					<option value="cash">Cash</option>
					<option value="card" disabled>Card</option>
				</select>
			    </div>
			</div>

			<div class="input_field">
				<input type="submit" value="Book Car" class="btn" name="register">
			</div>

		</div>
	</form>
	</div>
</body>
</html>

<?php
 if($_POST['register'])
 {
 	$name             = $_POST['name'];
 	$phone_number     = $_POST['phone_number'];
 	$email            = $_POST['email'];
 	$date_time        = $_POST['date_time'];
 	$route_type       = $_POST['route_type'];
 	$car_type         = $_POST['car_type'];
 	$payment_method   = $_POST['payment_method'];


	$query = "INSERT INTO `msn_bvngr`(`name`, `phone_number`, `email`, `date_time`, `route_type`, `car_type`, `payment_method`) VALUES ('$name','$phone_number','$email','$date_time','$route_type','$car_type','$payment_method') ";
	$data =mysqli_query($conn,$query);
 		if($data)
 		
		{
		echo"
            <script>
            alert('Booking Successful');
			window.location.href='/tour/home.php';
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

