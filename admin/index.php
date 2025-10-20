<?php 
session_start();
include '../include/server.php';
// if (!isset($_SESSION['regno'])) {
//     header('Location: ../');
// }
$sql = "SELECT COUNT(id) AS total FROM students";
$run = mysqli_query($dbcon,$sql);
$row = mysqli_fetch_assoc($run);
$total = $row['total'];

$sqlx = "SELECT COUNT(id) AS total FROM hostel";
$runx = mysqli_query($dbcon,$sqlx);
$rowx = mysqli_fetch_assoc($runx);
$totalx = $rowx['total'];

$sqlxy = "SELECT COUNT(id) AS total FROM rooms";
$runxy = mysqli_query($dbcon,$sqlxy);
$rowxy = mysqli_fetch_assoc($runxy);
$totalxy = $rowxy['total'];

$sqlxyz = "SELECT SUM(slots) AS total FROM rooms";
$runxyz = mysqli_query($dbcon,$sqlxyz);
$rowxyz = mysqli_fetch_assoc($runxyz);
$totalxyz = $rowxyz['total'];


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
                   <h4 class="greeting">Hi Hostel Manager</h4>
                   <p>Manage all hostel activities here easy using the App.</p>
                    
                    <div class="row">
                        <div class="col-6">
                            <div class="box-1">
                                <h5>Students</h5>
                                <h2><?php echo $total; ?></h2>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="box-2">
                                <h5>Hostel</h5>
                                <h2><?php echo $totalx; ?></h2>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="box-3">
                                <h5>Rooms</h5>
                                <h2><?php echo $totalxy; ?></h2>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="box-4">
                                <h5>Free Slots</h5>
                                <h2><?php echo $totalxyz; ?></h2>
                            </div>
                        </div>
                    </div>

                  
                   <div>
                       <!-- <img src="../img/beatm.gif"> -->
                   </div>
                </div>
            </div> 

            <div class="card" style="margin-top: 20px;">
                            <div class="card-header border-0 pb-0 d-sm-flex d-block" style="background-color: #153097;color: #fff;">
                                <div>
                                    <h4 class="card-title">Hostel Analysis</h4>
                                    <!-- <small class="mb-0">Diagnose Analysis from results</small> -->
                                </div>
                                
                            </div>
                            <div class="card-body revenue-chart px-3">
                                    
                                <div id="chartBar"></div>
                            </div>
                        </div>
        </div>
    </section>


  <div class="nav shadow-lg">
  <div onclick="home()" class="nav-item active">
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
<script src="chart.js/Chart.bundle.min.js"></script>
<script src="apexchart/apexchart.js"></script> 
<!-- Chart piety plugin files -->
<script src="peity/jquery.peity.min.js"></script>
<script type="text/javascript">
    
    (function($) {
    /* "use strict" */


 var dzChartlist = function(){
    
    var screenWidth = $(window).width();
        
    
    var chartBar = function(){
        
        var options = {
              series: [
                {
                    name: 'Analysis',
                    data: [
                        <?php 
                    $sql = "SELECT * FROM rooms ORDER BY id DESC";
                    $run = mysqli_query($dbcon,$sql);
                    while($row = mysqli_fetch_assoc($run)){

                        echo $row['slots'].",";
                    }

               
                 ?>
                        ],
                    //radius: 12,   
                }, 
                
                
            ],
                chart: {
                type: 'area',
                height: 200,
                
                toolbar: {
                    show: false,
                },
                
            },
            plotOptions: {
              bar: {
                horizontal: false,
                columnWidth: '55%',
                endingShape: 'rounded'
              },
            },
            colors:['#153097'],
            dataLabels: {
              enabled: true,
            },
            markers: {
        shape: "circle",
        },
        
        
            legend: {
                show: true,
                fontSize: '12px',
                
                labels: {
                    colors: '#000000',
                    
                },
                position: 'top',
                horizontalAlign: 'left',    
                markers: {
                    width: 19,
                    height: 19,
                    strokeWidth: 0,
                    strokeColor: '#fff',
                    fillColors: undefined,
                    radius: 4,
                    offsetX: -5,
                    offsetY: -5 
                }
            },
            stroke: {
              show: true,
              width: 4,
              colors:['#2f4cdd', '#b519ec'],
            },
            
            grid: {
                borderColor: '#eee',
            },
            xaxis: {
                
              categories: [
                <?php 
                    $sql = "SELECT * FROM rooms ORDER BY id DESC";
                    $run = mysqli_query($dbcon,$sql);
                    while($row = mysqli_fetch_assoc($run)){

                        echo "'".$row['name']."',";
                    }

               
                 ?>
                ],
              labels: {
                style: {
                    colors: '#3e4954',
                    fontSize: '13px',
                    fontWeight: 100,
                    cssClass: 'apexcharts-xaxis-label',
                },
              },
              crosshairs: {
              show: false,
              }
            },
            yaxis: {
                labels: {
               style: {
                  colors: '#3e4954',
                  fontSize: '13px',
                   fontFamily: 'Bold',
                  cssClass: 'apexcharts-xaxis-label',
              },
              },
            },
            fill: {
              opacity: 1
            },
            tooltip: {
              y: {
                formatter: function (val) {
                  return "" + val + " Reports"
                }
              }
            }
            };

            var chartBar1 = new ApexCharts(document.querySelector("#chartBar"), options);
            chartBar1.render();
    }
    
    
    
    
    /* Function ============ */
        return {
            init:function(){
            },
            
            
            load:function(){  
                chartBar();
                
            },
            
            resize:function(){
                
            }
        }
    
    }();

    jQuery(document).ready(function(){
    });
        
    jQuery(window).on('load',function(){
        setTimeout(function(){
            dzChartlist.load();
        }, 1000); 
        
    });

    jQuery(window).on('resize',function(){
        
        
    });     

})(jQuery);
</script>
</body>
</html>