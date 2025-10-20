<?php
session_start();
include 'include/db_connection.php';
$regno = $_POST['regno'];
$name = $_POST['name'];
$gsm = $_POST['gsm'];
$dept = $_POST['dept'];
$level = $_POST['level'];
$pword = $_POST['pword'];
$gender = $_POST['gender'];



      $sql = "INSERT INTO students (regno, name, gsm, dept,  level, pword,gender) VALUES ('$regno','$name','$gsm','$dept','$level','$pword','$gender')";
          $logrun = mysqli_query($dbcon,$sql);
          if ($logrun) {

              $_SESSION['regno']=$regno;
              echo "success";
            }
        
          else{
             echo mysqli_error($dbcon);
          }
          


?>