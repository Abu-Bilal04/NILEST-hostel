<?php 
session_start();
include '../include/server.php';
// if (!isset($_SESSION['regno'])) {
//     header('Location: ../');
// }

// $regno = $_SESSION['regno'];
$sql = "SELECT COUNT(id) AS total FROM hostel";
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
    <?php
    if ($_GET['msg']=="error") { ?>
        <script>
       
           swal.fire({
                                    icon : 'error',
                                     type : 'error',
                                     title : '',
                                     text : 'An error occur, try Again',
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
    }


    else{

    }
?>
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div style="border: none;" class="modal-content">
      <div class="modal-header" style="background-color: #153097;color: #fff;">
        <h5 class="modal-title" id="exampleModalLabel">Add New Hostel</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="rooms.php" method="POST" enctype="multipart/form-data">
      <div class="modal-body">
          
            <label>Hostel Name</label>
            <input type="text" name="name" class="form-control" style="border: 1px solid #153097;" placeholder="Enter Hostel Name"  required>
            <br>
             <label>No. of Rooms</label>
            <input type="number" name="rooms" class="form-control" style="border: 1px solid #153097;" placeholder="Enter Number of Rooms"  required>
           <br>
           <label>Gender</label>
           <select class="form-control" name="gender" style="border: 1px solid #153097;">
                <option value="Male">Male</option>
                <option value="Female">Female</option>
           </select>
         
      </div>
      <div class="modal-footer">
        <button  type="button" class="btn btn-secondary" data-dismiss="modal" style="background-color: #333;border: none;border-radius: 0px;"><span class="bi bi-x-circle"></span> Close</button>
        <button name="newhostel" style="background-color: #153097;border: none;border-radius: 0px;" class="btn btn-success"><span class="bi bi-lock"></span> Submit</button>
      </div>
       </form>
    </div>
  </div>
</div>


<div class="modal fade" id="exampleModal2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel2" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div style="border: none;" class="modal-content">
      <div class="modal-header" style="background-color: #153097;color: #fff;">
        <h5 class="modal-title" id="exampleModalLabel">Allocate Hostel Rooms</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="rooms.php" method="POST" enctype="multipart/form-data">
      <div class="modal-body">
          
            <label>Select Hostel</label>
            <select name="hostel" class="form-control" style="border: 1px solid #153097;">
             <?php 

            $sqlx = "SELECT * FROM hostel ORDER BY id DESC";
            $runx = mysqli_query($dbcon,$sqlx);
            if (mysqli_num_rows($runx)>0) {
               
            while($rowx = mysqli_fetch_assoc($runx)){

            ?> 
            <option value="<?php echo $rowx['name'];  ?>"><?php echo $rowx['name'];  ?></option>


        <?php } }else{ echo "<option>No hostel found</option>";  } ?>
    </select>
    <br>
     <label>Room Name</label>
            <input type="text" name="room" class="form-control" style="border: 1px solid #153097;" placeholder="Enter Name of Room"  required>
           <br>
             <label>No. of Students Per Room</label>
            <input type="number" name="spr" class="form-control" style="border: 1px solid #153097;" placeholder="Enter Number of Students"  required>
           <br>
             <label>Room Fee</label>
            <input type="number" name="price" class="form-control" style="border: 1px solid #153097;" placeholder="Enter Room fees"  required>
           
         
      </div>
      <div class="modal-footer">
        <button  type="button" class="btn btn-secondary" data-dismiss="modal" style="background-color: #333;border: none;border-radius: 0px;"><span class="bi bi-x-circle"></span> Close</button>
        <button name="addroom" style="background-color: #153097;border: none;border-radius: 0px;" class="btn btn-primary"><span class="bi bi-lock"></span> Submit</button>
      </div>
       </form>
    </div>
  </div>
</div>
    <section id="dash">
        <div class="container">

            <div class="row">
                <div class="col-md-12">
                   <h4 class="greeting">Hostel Management</h4>
                    
                    <div class="row">
                        <div class="col-12">
                            <div class="box-1">
                                <h5>Total Hostel</h5>
                                <h2><?php echo $tot; ?></h2>
                                <a href="add_hostel.php" data-toggle="modal" data-target="#exampleModal" type="button"><button class="btn btn-warning btn-sm">Add Hostel</button></a>
                                <a href="add_rooms.php" data-toggle="modal" data-target="#exampleModal2" type="button"><button class="btn btn-danger btn-sm">Add Rooms</button></a>
                            </div>
                        </div>
                        
                    </div>

                  
                   <div>
                       <!-- <img src="../img/beatm.gif"> -->
                   </div>
                </div>
            </div>

            <?php 

            $sql = "SELECT * FROM hostel ORDER BY id DESC";
            $run = mysqli_query($dbcon,$sql);
            if (mysqli_num_rows($run)>0) {
               
            while($row = mysqli_fetch_assoc($run)){

              

            ?> 

            <div class="card" style="margin-top: 20px;">
                            <div class="card-header border-0 pb-0 d-sm-flex d-block" style="background-color: #153097;color: #fff;">
                                <div>
                                    <h5 class="card-title"><?php echo $row['name']; ?> <a href="delete.php?id=<?php echo $row['id']; ?>&name=<?php echo $row['name']; ?>"><button class="btn btn-danger btn-sm"><span class="bi bi-trash"></span></button></a></h5>

                                    <!-- <small class="mb-0">Diagnose Analysis from results</small> -->
                                </div>
                                
                            </div>
                            <div class="card-body revenue-chart px-3">
                                <h6 style="color: green;">Gender: <?php echo $row['gender']; ?></h6>
                                <h6>No. of Rooms: <?php echo $row['rooms']; ?></h6>
                                <div class="row">
                                    <?php 

                                      $sqly = "SELECT * FROM rooms WHERE hostel = '".$row['name']."' ORDER BY id DESC";
                                        $runy = mysqli_query($dbcon,$sqly);
                                        if (mysqli_num_rows($runy)>0) {
                                           
                                        while($rowy = mysqli_fetch_assoc($runy)){
                                    ?>
                                    <div class="col-4">
                                        <h6 style="font-weight: 600;color: #153097;">Name</h6>
                                        <p><?php echo $rowy['name']; ?></p>
                                    </div>
                                    <div class="col-4">
                                        <h6 style="font-weight: 600;color: #153097;">Space</h6>
                                        <p><?php echo $rowy['spr']; ?></p>
                                    </div>
                                    <div class="col-4">
                                        <h6 style="font-weight: 600;color: #153097;">Avail.</h6>
                                        <p><?php echo $rowy['slots']; ?></p>
                                    </div>
                                    <?php
                                        } }else{ echo '<div class="col-6"><h6>No room found</h6></div>'; }
                                    ?>
                                </div>
                            </div>
            </div>

        <?php  } }else{ echo "<br><h5>No Hostel found</h5>"; } ?>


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
  <div onclick="rooms()" class="nav-item active">
      <i class="material-icons apartment-icon">
          apartment
      </i>
      <span class="nav-text">Hostel</span>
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