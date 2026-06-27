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
    <title>Cab Booking</title>
    <link rel="wbsite icon" type="png" href="dcs.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css file/style.css">
  </head>
  <body>
    <nav style=background:#000000;>
    
      <label class="logo">Dwarkesh Car Service</label>
      <ul>
        <li><a href="home.php">home</a></li>
  
      </ul>
    </nav>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">

    <title>cab booking</title>
  </head>
  <body>
<br>
<center>
<div class="container">
  <br>
<h1>Why To Choose Us </h1>
  <div class="row">
      <div class="col">
          <div class="card">
              <div class="card-body">
                <h5 class="card-title">Affordable Rates</h5>
                <p class="card-text">Best Price with excellent service in the Industry.</p>
                <a href="tel:+919574370675" class="btn btn-primary">Book Now</a>
              </div>
            </div>
      </div>
      <div class="col">
          <div class="card">           
              <div class="card-body">
                <h5 class="card-title">On Time Services</h5>
                <p class="card-text">On time Safety Pickup & Drop Service for your valuable time.</p>
                <a href="tel:+919574370675" class="btn btn-primary">Book Now</a>
              </div>
            </div>
      </div>
      <div class="col">
          <div class="card">
              <div class="card-body">
                <h5 class="card-title">Regular Car Maintained</h5>
                <p class="card-text">Frequent Servicing And Inspections To Ensure Safety And Reliability.</p>
                <a href="tel:+919574370675" class="btn btn-primary">Book Now</a>
              </div>
            </div>
      </div>
  </div>
  <br>
  <h5>Minimum per Day KM : 300 KM<br>
      Price Per Km : ₹ 20<br>
      Toll Tax / Parking / State Tax / GST Extra.</h5>
      <br>
      </head>
</div>
</center>
<br> 
<div class="container">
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
 <h5>We are here for your travel needs!<br>
  serving in Ahmedabad and Gandhinagar since so long.<br>
   We are a bunch of young guys who have taken a vow to bringe change in the 
   service provided within the travel industry and take care of every traveller as a part of Dwarkesh family member. 
   We provide safety along with comfort, and we spare no effort for it.
   We take pride in ourselves for fast, courteous and reliable cab services. 
   Dwarkesh Cars has the most comprehensive and excellent travel infrastructure in the travel industry.<h5><br>
   <span class="elementor-icon-list-icon">
   <i aria-hidden="true" class="far fa-check-circle"></i> </span>
   <span class="elementor-icon-list-text">Customer Satisfaction</span><br>
   <span class="elementor-icon-list-icon">
    <br>
   <i aria-hidden="true" class="fas fa-taxi"></i> </span>
   <span class="elementor-icon-list-text">Clean Cars</span><br>
   <br>
   <a href="tel:+919574370675" class="btn btn-primary">Book Now</a>
</div>
</div>
<br>
</div>

  </body>
</html>