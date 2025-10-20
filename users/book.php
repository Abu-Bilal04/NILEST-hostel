<?php
	session_start();
	include_once('../include/db_connection.php');

	$id = $_GET['id'];
	$regno = $_GET['regno'];
	$hostel = $_GET['hostel'];
	$price = $_GET['price'];

	$sql = "SELECT * FROM students WHERE regno = '$regno' LIMIT 1";
    $run = mysqli_query($dbcon,$sql);
    $row = mysqli_fetch_assoc($run);
    if ($row['status']!=="") {
    	echo "<script>window.open('rooms.php?name=".$hostel."&msg=error01','_self')</script>";
    }else{
    	$sqlx = "SELECT * FROM rooms WHERE id = '$id' LIMIT 1";
	    $runx = mysqli_query($dbcon,$sqlx);
	    $rowx = mysqli_fetch_assoc($runx);
	    $name = $rowx['name'];
	    if ($rowx['slots']=="0") {
	    	echo "<script>window.open('rooms.php?name=".$hostel."&msg=error02','_self')</script>";
	    }else{
	    	$sqlxy = "UPDATE rooms SET slots = slots - 1 WHERE id = '$id' LIMIT 1";
		    $runxy = mysqli_query($dbcon,$sqlxy);
		    $sqlxyz = "UPDATE students SET status = 'Booked' WHERE regno = '$regno' LIMIT 1";
		    $runxyz = mysqli_query($dbcon,$sqlxyz);

		    $sqlxyza = "INSERT INTO booking (hostel, room, regno, paid) VALUES ('$hostel','$name','$regno','1')";
		    if (mysqli_query($dbcon,$sqlxyza)) {
		    	echo "<script>window.open('rooms.php?name=".$hostel."&msg=success','_self')</script>";
		    }


	    }
    }
	
?>

 