<?php

error_reporting(0);
session_start();
include 'db_connection.php';
$errors = array();
    

   if (isset($_POST['newhostel'])) {
          
          $name = $_POST['name'];
          $rooms = $_POST['rooms'];
          $gender = $_POST['gender'];
         

          $sql = "INSERT INTO hostel (name,rooms,gender) VALUES ('$name','$rooms','$gender')";
          if (mysqli_query($dbcon,$sql)) {
            header('Location: rooms.php?msg=success');
          }else{
            header('Location: rooms.php?msg=error');
          }  

  }

  if (isset($_POST['addroom'])) {
          
          $room = $_POST['room'];
          $hostel = $_POST['hostel'];
          $spr = $_POST['spr'];
          $price = $_POST['price'];

          

          $sql = "INSERT INTO rooms (hostel,name,spr,slots, price) VALUES ('$hostel','$room','$spr','$spr','$price')";
          if (mysqli_query($dbcon,$sql)) {
            header('Location: rooms.php?msg=success');
          }else{
            header('Location: rooms.php?msg=error');
          }  

  }

    
?>
