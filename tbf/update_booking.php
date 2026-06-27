<?php include("tbf_connection.php"); 

$id = $_GET['id'];

$query ="SELECT * FROM `taxi_booking_form` where id= '$id' ";
$data  = mysqli_query($conn, $query);

$total =mysqli_num_rows($data);
$result=mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Update Taxi Booking Form</title>
	<link rel="wbsite icon" type="png" href="dcs.png">
	<link rel="stylesheet" type="text/css" href="tbf_form.css">
</head>
<body>
	<div class="container">
		<form action="#" method="POST" name="">
		<div class="title">
			Update Taxi  Booking  Form
		</div>
		<div class="form">
			
			<div class="input_field">
				<label>Name</label>
				<input type="text" value="<?php echo $result['name']; ?>"
                 class="input" name="name" required >
			</div>

			<div class="input_field">
				<label>Phone Number</label>
				<input type="tel" value="<?php echo $result['phone_number']; ?>"
                class="input" name="phone" required>
			</div>

			<div class="input_field">
				<label>Email Address</label>
				<input type="email" value="<?php echo $result['email']; ?>" 
                 class="input" name="email" required>
			</div>

			<div class="input_field">
				<label>Date </label>
				<input type="date" value="<?php echo $result['date']; ?>"
                class="input" name="date" required>
			</div>

			<div class="input_field">
				<label>Time</label>
				<input type="Time" value="<?php echo $result['time']; ?>"
                class="input" name="time" required>
			</div>

			<div class="input_field">
				<label >Trip Type </label>
				<div class="custom_selectbox">
				<select name="trip_type" required>
					<option value="">Select Trip Type</option>
					<option value="oneway" 
						<?php
							if($result['trip_type'] == 'oneway')
							{
								echo"selected";
							}
						?>
					>One Way</option>
					<option value="round_trip"
							<?php
							if($result['trip_type'] == 'round_trip')
							{
								echo"selected";
							}
							?>
					>Round Trip</option>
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
								echo"selected";
							}
							?>
					>Economy or Compact</option>

					<option value="Sedan"
							<?php
							if($result['car_type'] == 'Sedan')
							{
								echo"selected";
							}
							?>
					>Sedan</option>

					<option value="SUV"
							<?php
							if($result['car_type'] == 'SUV')
							{
								echo"selected";
							}
							?>
					>SUV</option>

					<option value="Luxury"
							<?php
							if($result['car_type'] == 'Luxury')
							{
								echo"selected";
							}
							?>
					>Luxury</option>
							
					<option value="Hatchback"
							<?php
							if($result['car_type'] == 'Hatchback')
							{
								echo"selected";
							}
							?>
					>Hatchback</option>

					<option value="Mini-van"
							<?php
							if($result['car_type'] == 'Mini-van')
							{
								echo"selected";
							}
							?>
					>Mini-van</option>

				</select>
			    </div>
			</div>	

			<div class="input_field">
				<label>Pick-up Location</label>
				<input type="text" value="<?php echo $result['pick_up_location']; ?>"
                class="input" name="pick_up_location" required>
			</div>

			<div class="input_field">
				<label>Drop Location</label>
				<input type="text" value="<?php echo $result['drop_location']; ?>"
                class="input" name="drop_location" required>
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
								echo"selected";
							}
							?>
					>Cash</option>

					<option value="card"
							<?php
							if($result['payment_method'] == 'card')
							{
								echo"selected";
							}
							?>
					>Card</option>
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
 	$phone_number     = $_POST['phone'];
 	$email            = $_POST['email'];
 	$date             = $_POST['date'];
 	$time             = $_POST['time'];
 	$trip_type        = $_POST['trip_type'];
 	$car_type         = $_POST['car_type'];
 	$pick_up_location = $_POST['pick_up_location'];
 	$drop_location    = $_POST['drop_location'];
 	$payment_method   = $_POST['payment_method'];

	
	$query="UPDATE taxi_booking_form SET name='$name',email='$email',phone_number='$phone_number',date='$date',time='$time',trip_type='$trip_type',car_type='$car_type',pick_up_location='$pick_up_location',drop_location='$drop_location',payment_method='$payment_method' WHERE id=$id";
	
	$data =mysqli_query($conn,$query);
 		if($data)
 		
		{
		echo"
            <script>
            alert('Booking Update Successful')
			window.location.href='booked_taxi.php';
            </script>
                ";
		}
 		else
 		{
			echo"
            <script>
            alert('Failed To updte');
            </script>
                ";
 		}
	}
	
?>