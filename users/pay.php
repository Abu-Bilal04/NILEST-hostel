<?php 
	session_start();
	include_once('../include/db_connection.php');

	$id = $_GET['id'];
	$regno = $_GET['regno'];
	$hostel = $_GET['hostel'];
	$price = $_GET['price'];
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
	<link rel="stylesheet" type="text/css" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="../bootstrap-icons/bootstrap-icons.css">
    <link href="../css/animate.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="../css/style.css">
    <link rel="stylesheet" href="../dist/css/iziToast.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <script type="text/javascript" src="../js/jquery.min.js"></script>
    <script type="text/javascript" src="../bootstrap/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="../bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../js/sweetalert.js"></script>  
    <script src="../dist/js/iziToast.min.js" type="text/javascript"></script>
    <link href="//fonts.googleapis.com/css?family=Raleway:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
</head>
<body>
<div class="container">
	<div class="row">
	<div class="col-md-3">
		
	</div>
	<div class="col-md-6">
		<br><br><br><br>
		<div style="background-color: #fff;padding: 20px;">
			
			<center>
				<h4>PAYMENT SCREEN</h4>
			</center>
			<br>
			<form id="paymentForm">
			<input type="text" id="email" value="<?php echo $regno; ?>" class="form-control" readonly>
			<br>
			<input type="text" id="amount" value="<?php echo $price; ?>" class="form-control" readonly>
			<br>

			<button class="btn btn-warning btn-block btn-lg" onclick="payWithPaystack()"><span class="fa fa-sign-in-alt"></span>PROCEED TO PAYMENT</button>
			</form>
		</div>
	</div>
	<div class="col-md-3">
		
	</div>
</div>
	</div>
<script type="text/javascript">
	
    const paymentForm = document.getElementById('paymentForm');

paymentForm.addEventListener("submit", payWithPaystack, false);

function payWithPaystack(e) {

  e.preventDefault();

    var amount =  document.getElementById("amount").value;
    var ref = Math.floor((Math.random() * 1000000000) + 1);

  let handler = PaystackPop.setup({

    key: 'pk_live_70d611d5fb8b986918cad69830c79dc42aff04be', // Replace with your public key
    //pk_live_70d611d5fb8b986918cad69830c79dc42aff04be 
    //pk_test_b9deab98fdba3dd1e5dfdc51fa4631ef28e12b30

    email: "jethyjay@gmail.com",
    amount: amount * 100,

   

    onClose: function(){

      alert('Window closed.');

    },

    callback: function(response){
		//alert('Payment Made Successfully');
		window.open('book.php?id=<?php echo $id; ?>&regno=<?php echo $regno; ?>&hostel=<?php echo $hostel; ?>&price=<?php echo $price; ?>','_self');

    }

  });

  handler.openIframe();

}

</script>

<script src="https://js.paystack.co/v1/inline.js"></script> 
</body>
</html>