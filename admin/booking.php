<?php 
session_start();
include '../include/server.php';
// if (!isset($_SESSION['regno'])) {
//     header('Location: ../');
// }

// $regno = $_SESSION['regno'];
$sql = "SELECT COUNT(id) AS total FROM booking";
$run = mysqli_query($dbcon,$sql);
$row = mysqli_fetch_assoc($run);
$tot = $row['total'];
// $name = $row['name'];
// $gsm = $row['address'];
// $state = $row['state'];
// $lga = $row['lga'];
// $age = $row['age'];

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
         <script>
          //  iziToast.success({
          //     title: 'Success',
          //     message: 'Meal added to cart!',
          //     position: 'topLeft',
          //      animateInside: true,
          // });
        </script> 
   

    <section id="dash">
        <div class="container">

            <div class="row">
                <div class="col-md-12">
                   <h4 class="greeting">Hostel Booking</h4>
                    
                    <div class="row">
                        <div class="col-12">
                            <div class="box-1">
                                <h5>Total Booking</h5>
                                <h2><?php echo $tot; ?></h2>
                            </div>
                        </div>
                        
                    </div>

                  
                   <div>
                       <!-- <img src="../img/beatm.gif"> -->
                   </div>
                </div>
            </div>

            <?php 

            $sql = "SELECT * FROM booking ORDER BY id DESC";
            $run = mysqli_query($dbcon,$sql);
            if (mysqli_num_rows($run)>0) {
               
            while($row = mysqli_fetch_assoc($run)){

            ?> 

            <div class="card" style="margin-top: 20px;">
                 <?php 

            $sqlx = "SELECT * FROM students WHERE regno = '".$row['regno']."' ORDER BY id DESC";
            $runx = mysqli_query($dbcon,$sqlx);
            while($rowx = mysqli_fetch_assoc($runx)){

            ?> 
                            <div class="card-header border-0 pb-0 d-sm-flex d-block" style="background-color: #153097;color: #fff;">
                                <div>
                                    <h5 class="card-title"><?php echo $rowx['name']; ?></h5>
                                    <!-- <small class="mb-0">Diagnose Analysis from results</small> -->
                                </div>
                                
                            </div>
                            <div class="card-body revenue-chart px-3">
                                 <h6><span style="font-weight: 600;color: green;">Hostel: <?php echo $row['hostel']; ?></span></h6>
                                 <h6><span style="font-weight: 600;color: green;">Room: <?php echo $row['room']; ?></span></h6>
                                <h6>Reg. No: <?php echo $rowx['regno']; ?></h6>
                                <h6>Phone No: <?php echo $rowx['gsm']; ?></h6>
                                <h6>Dept: <?php echo $rowx['dept']; ?></h6>
                                <h6>Level: <?php echo $rowx['level']; ?></h6>

                            </div>
                <?php } ?>            
            </div>

        <?php } }else{ echo "No hostel booked yet"; } ?>


        </div>
    </section>


  <div class="nav shadow-lg">
  <div onclick="home()" class="nav-item">
      <i class="material-icons home-icon">
          home
      </i>
      <span class="nav-text">Home</span>
  </div>
  <div onclick="students()" class="nav-item">
    <i class="material-icons group-icon">
        group
    </i>
    <span class="nav-text">Student</span>
  </div>
  <div onclick="rooms()" class="nav-item">
      <i class="material-icons apartment-icon">
          apartment
      </i>
      <span class="nav-text">Hostel</span>
  </div>
  <div onclick="booking()" class="nav-item active">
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