<?php 
session_start();
if(!isset ( $_SESSION['logged_in'])){
  header("location: index.php");
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Dwarkesh Car service</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css file/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <link rel="wbsite icon" type="png" href="dcs.png">
  </head>
  <style>
        body{
            background-image: url("uploads/wp2.jpg");
            background-repeat: no-repeat;
            height: 850px;
            background-size: cover;
            background-position: center; 
        }   
        </style>
  <body>
    <nav>
      
      <label class="logo">Dwarkesh Car Service</label>
      
      <ul>
        <li><a href="home.php">home</a></li>
        <li><a href="tbf/tbf_form.php">Booking Form</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="contact_us.php">Contact</a></li>
        <li><a href="index.php"  style="color: red;" >Log-Out</a></li>           
      </ul>
    <?php 
    if(isset($_POST['logout']))
    {
        session_destroy();
        header("location:index.php");
    }
    ?>

<div class="container" id="container5">
<h1 class="card-text"> Oneway & Round Trip<br> Services you need!</h1>
<a href="tel:+919574370675" class="btn btn-primary">Book By Call</a>
</div>

<div class="container" id="container6">
<a href="https://wa.me/+919574370675" class="btn btn-primary">Book By Whatsapp</a>
</div>

<div class="container" id="container1">
<br>
<h1>Why To Choose Us </h1>
<center>
  <div class="row">
      <div class="col">
          <div class="card">
              <div class="card-body">
                <h5 class="card-title">Affordable Rates</h5>
                <p class="card-text">Best Price with excellent service in the Industry.</p>
                <a href="tbf/tbf_form.php" class="btn btn-primary">Book Now</a>
              </div>
            </div>
      </div>
      <div class="col">
          <div class="card">           
              <div class="card-body">
                <h5 class="card-title">On Time Services</h5>
                <p class="card-text">On time Safety Pickup & Drop Service for your valuable time.</p>
                <a href="tbf/tbf_form.php" class="btn btn-primary">Book Now</a>
              </div>
            </div>
      </div>
      <div class="col">
          <div class="card">
              <div class="card-body">
                <h5 class="card-title">Regular Car Maintained</h5>
                <p class="card-text">Frequent Servicing And Inspections To Ensure Safety And Reliability.</p>
                <a href="tbf/tbf_form.php" class="btn btn-primary">Book Now</a>
              </div>
            </div>
      </div>
  </div>
  <br>
  <h5>Minimum per Day KM : 300 KM<br>
      Price Per Km: ₹ 20<br>
      Toll Tax / Parking / State Tax / GST Extra.</h5>
      <br>
      </head>
</center>
</div>

<br>
<div class="container" id="container2">
  <br>
<h1>Cars We Have! </h1>
<center>
<div style="width:99%">
<div class="row">
  <div class="col-sm-3">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Sedan</h5>
        <img src="uploads/png2.png" class="card-img-top" alt="...">
        <p class="card-text">From ₹ 16 / KM​
          <br>
          24/7 Available Services
          AC & Sanitized Cab
          4 Seats & 2 Bags
         Equivalent Car</p>
        <a href="tbf/tbf_form.php" class="btn btn-primary">Book Now</a>
      </div>
    </div>
  </div>
  <div class="col-sm-3">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">SUV</h5>
        <img src="uploads/png1.png" class="card-img-top" alt="...">
        <p class="card-text">From ₹ 20 / KM​
          <br>
          24/7 Available Services
          AC & Sanitized Cab
          6 Seats & 4 Bags
         Range Rover Car</p>
        <a href="tbf/tbf_form.php" class="btn btn-primary">Book Now</a>
      </div>
    </div>
  </div>
  <div class="col-sm-3">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">SUV Innova</h5>
        <img src="uploads/png3.png" class="card-img-top" alt="...">
        <p class="card-text">From ₹ 18 / KM
          <br>
          24/7 Available Services
          AC & Sanitized Cab
          7 Seats & 4 Bags
          Innova Car</p>
        <a href="tbf/tbf_form.php" class="btn btn-primary">Book Now</a>
      </div>
    </div>
  </div>
  <div class="col-sm-3">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">SUV Scorpio</h5>
        <img src="uploads/png4.png" class="card-img-top" alt="...">
        <p class="card-text">From ₹ 18 / KM​
          <br>
          24/7 Available Services
          AC & Sanitized Cab
          7 Seats & 4 Bags
          Scorpio Car</p>
        <a href="tbf/tbf_form.php" class="btn btn-primary">Book Now</a>
      </div>
    </div>
  </div>
</div>
</div>
<br>
</center>
</div>

<br>
<div class="container" id="container3"> 
  <br>
<h1>Our Favourite Routes!</h1>
<center>
<div style="width:99%">
  <div class="row">
    <div class="col-sm-4">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Mehsana ⇋ Somnath</h5>
          <h6 class="card-title">Oneway Trip</h6>
          <h3 class="card-title">from ₹ 8500</h3>
          <img src="uploads/somnath.jpg" class="card-img-top" alt="...">
          <p class="card-text">Sedan : ₹ 8500<br>
            SUV : ₹ 10,000</p>
          <a href="msn_smnth/msn_smnth_book_form.php" class="btn btn-primary">Book Now</a>
        </div>
      </div>
    </div>
    <div class="col-sm-4">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Mehsana ⇋ Dwarka</h5>
          <h6 class="card-title">Oneway Trip</h6>
          <h3 class="card-title">from ₹ 9500  </h3>
          <img src="uploads/dwarkadhis.jpg" class="card-img-top" alt="...">
          <p class="card-text">Sedan : ₹ 9500<br> 
            SUV : ₹ 11,000</p>
          <a href="msn_dwk/msn_dwk_book_form.php" class="btn btn-primary">Book Now</a>
        </div>
      </div>
    </div>
    <div class="col-sm-4">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Mehsana ⇋ Ranuja</h5>
          <h6 class="card-title">Oneway Trip</h6>
          <h3 class="card-title">from ₹ 11,000</h3>
          <img src="uploads/ramapir.jpg" class="card-img-top" alt="...">
          <p class="card-text">Sedan : ₹ 11,000<br>
            SUV : ₹ 13,000 </p>
          <a href="msn_ranuja/msn_ranuja_book_form.php" class="btn btn-primary">Book Now</a>
        </div>
      </div>
    </div>
  </div>
  </div>
  <br
</center>   
<br>
<center>
<div style="width:99%">
  <div class="row">
    <div class="col-sm-4">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Mehsana ⇋ Junagadh</h5>
          <h6 class="card-title">Oneway Trip</h6>
          <h3 class="card-title">from ₹ 8000</h3>
          <img src="uploads/bhavnath.jpg" class="card-img-top" alt="...">
          <p class="card-text">Sedan : ₹ 8000<br>
            SUV : ₹ 9500</p>
          <a href="msn_jnd/msn_jnd_book_form.php" class="btn btn-primary">Book Now</a>
        </div>
      </div>
    </div>
    <div class="col-sm-4">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Mehsana ⇋  Ujjain</h5>
          <h6 class="card-title">Oneway Trip</h6>
          <h3 class="card-title">from ₹9500 </h3>
          <img src="uploads/ujjain.jpg" class="card-img-top" alt="...">
          <p class="card-text">Sedan : ₹9500<br> 
            SUV : ₹ 11,000</p>
          <a href="msn_ujn/msn_ujn_book_form.php" class="btn btn-primary">Book Now</a>
        </div>
      </div>
    </div>
    <div class="col-sm-4">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Mehsana ⇋ Bhavnagr</h5>
          <h6 class="card-title">Oneway Trip</h6>
          <h3 class="card-title">from ₹ 5000</h3>
          <img src="uploads/bhavnagar.jpg" class="card-img-top" alt="...">
          <p class="card-text">Sedan : ₹ 5000<br>
            SUV : ₹ 7000</p>
          <a href="msn_bvngr/msn_bvngr_book_form.php" class="btn btn-primary">Book Now</a>
        </div>
      </div>
    </div>
  </div>
  <br>
  </center>
  </div>
<br> 
<div class="container" id="container4">
  <br>
<h1>Our Awesome Services!</h1>
<center>
<div style="width:99%">
  <div class="row">
    <div class="col-sm-4">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Perfect cars</h5>
          <style>
            
            </style>
          <h6s class="card-title">Our All Cars Are Serviced Time To Time. <br> With Full Insurence.</h6>
        </div>
      </div>
    </div>
    <div class="col-sm-4">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Outstation Services</h5>
          <h6s class="card-title">Our top in Class Outstation Services provides you to go one place to another.</h6>

        </div>
      </div>
    </div>
    <div class="col-sm-4">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Airport Services</h5>
          <h6s class="card-title">Pickup & Drop Service from Airport can helps you to make your trip easier.</h6>
        </div>
      </div>
    </div>
  </div>
  <br>
  </center>
  </div>
</div>
<br> 
<div class="row">
<div class="col-6">
<img src="uploads/mandir.jpg" class="card-img-top" alt="...">
</div>
<div class="col-6">
<h5>About us<h5>
 <center><h2>We are here for your travel needs!<h2> </center>
 <br>
  <h5>serving in Ahmedabad and Gandhinagar since so long.<br>
   We are a bunch of young guys who have taken a vow to bringe change in the 
   service provided within the travel industry and take care of every traveller as a part of Dwarkesh family member. 
   We provide safety along with comfort, and we spare no effort for it.
   We take pride in ourselves for fast, courteous and reliable cab services. 
   Cab booking has the most comprehensive and excellent travel infrastructure in the travel industry.<h5><br>
   <br>
   <a href="tbf/tbf_form.php" class="btn btn-primary">Book Now</a>
</div>
</div>
</div>

  </body>
</html>

