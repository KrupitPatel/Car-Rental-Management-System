<?php include("tbf_connection.php"); ?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Taxi Booking Form</title>
	<link rel="wbsite icon" type="png" href="dcs.png">
	<link rel="stylesheet" type="text/css" href="tbf_form.css">
</head>
<body>
	<div class="container">
		<form action="#" method="POST" name="">
		<div class="title">
			CAR  Booking  Form
		</div>
		<div class="form">
			
			<div class="input_field">
				<label>Name</label>
				<input type="text" class="input" name="name" required >
			</div>

			<div class="input_field">
				<label>Phone Number</label>
				<input type="tel" class="input" name="phone" required>
			</div>

			<div class="input_field">
				<label>Email Address</label>
				<input type="email" class="input" name="email" required>
			</div>

			<div class="input_field">
				<label>Date </label>
				<input type="date" class="input" name="date" required>
			</div>
			<div class="input_field">
				<label>Time</label>
				<input type="Time" class="input" name="time" required>
			</div>

			<div class="input_field">
				<label >Trip Type </label>
				<div class="custom_selectbox">
				<select name="trip_type" required>
					<option value="">Select Trip Type</option>
					<option value="oneway">One Way</option>
					<option value="round_trip">Round Trip</option>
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
				<label>Pick-up Location</label>
				<input type="text" class="input" name="pick_up_location" required>
			</div>

			<div class="input_field">
				<label>Drop Location</label>
				<input type="text" class="input" name="drop_location" required>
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
				<input type="submit" value="Book Taxi" class="btn" name="register">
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
 	$phone_number     = $_POST['phone'];
 	$email            = $_POST['email'];
 	$date             = $_POST['date'];
 	$time             = $_POST['time'];
 	$trip_type        = $_POST['trip_type'];
 	$car_type         = $_POST['car_type'];
 	$pick_up_location = $_POST['pick_up_location'];
 	$drop_location    = $_POST['drop_location'];
 	$payment_method   = $_POST['payment_method'];

	
	$query = "INSERT INTO taxi_booking_form (name,phone_number,email,date,time,trip_type,car_type,pick_up_location,drop_location,payment_method) VALUES('$name', '$phone_number', '$email','$date','$time', '$trip_type', '$car_type', '$pick_up_location', '$drop_location', '$payment_method') ";
 	$data =mysqli_query($conn,$query);
 		if($data)
 		
		{
			echo "
			<script>
				alert('Booking  Successful');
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