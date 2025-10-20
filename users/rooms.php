<?php 
session_start();
include '../include/server.php';
if (!isset($_SESSION['regno'])) {
    header('Location: ../');
}

$regno = $_SESSION['regno'];
$sql = "SELECT * FROM students WHERE regno = '$regno'";
$run = mysqli_query($dbcon,$sql);
$row = mysqli_fetch_assoc($run);

$name = $row['name'];
$gsm = $row['gsm'];
$dept = $row['dept'];
$level = $row['level'];
$status = $row['status'];
$gender = $row['gender'];

$hostel = $_GET['name'];

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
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
         <?php
    if ($_GET['msg']=="error01") { ?>
        <script>
       
           swal.fire({
                                    icon : 'error',
                                     type : 'error',
                                     title : '',
                                     text : 'You have already booked hostel',
                                     confirmButtonColor: '#153097',
                                 });
       
    </script> 
    <?php }
    elseif ($_GET['msg']=="success") {
      ?>
        <script>
             swal.fire({
              icon : 'success',
                 type : 'success',
                 title : 'Success',
                 text : '',
                 confirmButtonColor: '#153097',
             });
       
    </script>
   
      <?php
    }elseif ($_GET['msg']=="error02") {
      ?>
        <script>
              swal.fire({
                                    icon : 'error',
                                     type : 'error',
                                     title : '',
                                     text : 'All room slots have been occupied',
                                     confirmButtonColor: '#153097',
                                 });
    </script>
   
      <?php


    }else{

    }
?>

    <section id="dash">
        <div class="container">

            <div class="row">
                <div class="col-md-12">
                   <h4 class="greeting">Hi, <?php echo $name; ?></h4>
                    
                    <div class="row">
                        <div class="col-12">
                            <div class="box-1">
                                <h5><?php echo $hostel; ?></h5>
                                
                            </div>
                        </div>
                        
                    </div>

                  
                   <div>
                       <!-- <img src="../img/beatm.gif"> -->
                   </div>
                </div>
            </div>

            <?php 

            $sql = "SELECT * FROM rooms WHERE hostel = '$hostel' ORDER BY id DESC";
            $run = mysqli_query($dbcon,$sql);
            while($row = mysqli_fetch_assoc($run)){

            ?> 

            <div class="card" style="margin-top: 20px;">
                            <div class="card-header border-0 pb-0 d-sm-flex d-block" style="background-color: #153097;color: #fff;">
                                <div>
                                    <h5 class="card-title"><?php echo $row['name']; ?></h5>
                                    <!-- <small class="mb-0">Diagnose Analysis from results</small> -->
                                </div>
                                
                            </div>
                            <div class="card-body revenue-chart px-3">
                                 <div class="row">

                    
                                    <div class="col-4">
                                        <h6 style="font-weight: 600;color: #153097;">Space</h6>
                                        <p><?php echo $row['spr']; ?></p>
                                    </div>
                                    <div class="col-4">
                                        <h6 style="font-weight: 600;color: #153097;">Available</h6>
                                        <p><?php echo $row['slots']; ?></p>
                                    </div>
                                    <div class="col-4">
                                        <h6 style="font-weight: 600;color: #153097;">Fee</h6>
                                        <p>₦<?php echo number_format($row['price']); ?></p>
                                    </div>

                                 </div>
                                 <?php 
                                    if ($status=="Booked") {
                                        ?>  
                                            <button style="border: none;border-radius: 0px;" class="btn btn-danger" disabled><span class="bi bi-arrow-right"></span> Already booked</button>
                                        <?php
                                    }else{
                                        ?>
                                             <a href="pay.php?id=<?php echo $row['id']; ?>&regno=<?php echo $regno; ?>&hostel=<?php echo $hostel; ?>&price=<?php echo $row['price']; ?>"><button style="border: none;border-radius: 0px;" class="btn btn-danger"><span class="bi bi-arrow-right"></span> Book Space</button></a>
                                        <?php
                                    }
                                 ?>
                                
                        </div>
            </div>

        <?php } ?>


        </div>
    </section>


  <div class="nav shadow-lg">
  <div onclick="home()" class="nav-item active">
      <i class="material-icons home-icon">
          home
      </i>
      <span class="nav-text">Home</span>
  </div>
  
  <div onclick="booking()" class="nav-item">
      <i class="material-icons bed-icon">
          bed
      </i>
      <span class="nav-text">Booking</span>
  </div>
  <div onclick="logout()" class="nav-item">
      <i class="material-icons logout-icon">
          logout
      </i>
      <span class="nav-text">Logout</span>
  </div>

</div>


<script type="text/javascript">
   const navItems = document.getElementsByClassName('nav-item');

for (let i = 0; i < navItems.length; i++) {
    navItems[i].addEventListener('click', () => {
        for(let j = 0; j < navItems.length; j++) 
            navItems[j].classList.remove('active');
        
        navItems[i].classList.add('active');
    });
}

function home() {
    window.open('index.php','_self');
}
function students() {
    window.open('students.php','_self');
}
function rooms() {
    window.open('rooms.php','_self');
}
function booking() {
    window.open('booking.php','_self');
}
function logout() {
    window.open('logout.php','_self');
}


     
</script>

</body>
</html>