<?php
	session_start();
	include_once('../include/db_connection.php');

	if(isset($_GET['id'])){
		$sql = "DELETE FROM hostel WHERE id = '".$_GET['id']."'";



		if (mysqli_query($dbcon,$sql)) {
			$sqlx = "DELETE FROM rooms WHERE hostel = '".$_GET['name']."'";
			mysqli_query($dbcon,$sqlx);
			echo "<script>window.open('rooms.php?msg=success','_self')</script>";
		}
		else{
			echo "<script>window.open('rooms.php?msg=error','_self')</script>";
		}
	}
?>

 