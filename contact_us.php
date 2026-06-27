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
    <title>Dwarkesh Car Service</title>
    <link rel="wbsite icon" type="png" href="dcs.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css file/style.css">
  </head>
  <body>
    <nav style= background:#000000;>
      <label class="logo">Dwarkesh Car Service</label>
      <ul>
        <li><a href="home.php">home</a></li>
        
      </ul>
    </nav>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">

    <title>Dwarkesh Car Service</title>
  </head>
<br>
<center>
<div class="container">
  <br>
<h1>Contact</h1>
  <div class="row">
      <div class="col">
          <div class="card">
              <div class="card-body">
              <script src="https://cdn.lordicon.com/ritcuqlt.js"></script>
              <lord-icon
               src="https://cdn.lordicon.com/slduhdil.json"
               trigger="hover"
               style="width:25px;height:25px">
              </lord-icon>
                <h4 class="card-title">Business Address</h4>
                <h5 class="card-text">Mehsana, Gujarat</h5>
                <p class="card-text">Modhera X</p>
                <a href="https://goo.gl/maps/otyEuabmiZdoivb67" class="btn btn-primary">Location</a> 
              </div>
            </div>
      </div>
      <div class="col">
          <div class="card">           
              <div class="card-body">
              <script src="https://cdn.lordicon.com/ritcuqlt.js"></script>
              <lord-icon
              src="https://cdn.lordicon.com/tftaqjwp.json"
              trigger="hover"
              style="width:25px;height:25px">
              </lord-icon>
                <h4 class="card-title">Make a Call</h4>
                <h5 class="card-text">+91 9574370675</h5>
                <p class="card-text">Mon – Sun: 24/7 Available</p>
                <a href="tel:+919574370675" class="btn btn-primary">Call now</a>  
              </div>
            </div>
      </div>
      <div class="col"> 
          <div class="card">
              <div class="card-body">
              <script src="https://cdn.lordicon.com/ritcuqlt.js"></script>
               <lord-icon
                src="https://cdn.lordicon.com/ehfubvwr.json"
                trigger="hover"
                style="width:25px;height:25px"> 
               </lord-icon>
                <h4 class="card-title">Send a Mail</h4>
                <h5 class="card-text">dwarkeshcarservice@gmail.com</h5>
                <p class="card-text">Mon – Sun: 24/7 Available</p>
                <a href="mailto:bhargav19503@gmail.com" class="btn btn-primary">Send mail</a>  
              </div>
            </div>
      </div>
  </div>
  <br>
      </head>
</div>
</center>

  </body>
</html>