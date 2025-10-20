<!DOCTYPE html>
<html lang="en">

<head>
    <title>NILEST</title>
    <!-- meta tags -->
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="keywords" content="Art Sign Up Form Responsive Widget, Audio and Video players, Login Form Web Template, Flat Pricing Tables, Flat Drop-Downs, Sign-Up Web Templates,
		Flat Web Templates, Login Sign-up Responsive Web Template, Smartphone Compatible Web Template, Free Web Designs for Nokia, Samsung, LG, Sony Ericsson, Motorola Web Design"
    />
    <!-- /meta tags -->
    <!-- custom style sheet -->
    <link href="web/css/style.css" rel="stylesheet" type="text/css" />
    <!-- /custom style sheet -->
    <!-- fontawesome css -->
    <link href="web/css/fontawesome-all.css" rel="stylesheet" />
    <!-- /fontawesome css -->
    <!-- google fonts-->
    <link href="//fonts.googleapis.com/css?family=Raleway:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <!-- /google fonts-->
     <script type="text/javascript" src="js/jquery.min.js"></script>
       <script src="js/sweetalert.js"></script>  
</head>


<body>
   
    <div class=" w3l-login-form">

        <center>
            <img src="img/logo.png" style="width: 20%;border-radius: 10px;">
        </center>
        <h2 style="font-size: 20px;margin-top: 15px;">NILEST Hostel Management System</h2>
        <h2 style="font-size: 20px;line-height: 5px;">Student Login</h2>
        <form id="formadd" name="form1" method="post" enctype="multipart/form-data">


            <div class=" w3l-form-group">
                <label>Reg. Number:</label>
                <div class="group">
                    <i class="fas fa-user"></i>
                    <input type="text" class="form-control" name="regno" placeholder="Reg. Number" required="required" />
                </div>
            </div>
            <div class=" w3l-form-group">
                <label>Password:</label>
                <div class="group">
                    <i class="fas fa-unlock"></i>
                    <input type="password" class="form-control" name="pword" placeholder="Password" required="required" />
                </div>
            </div>
            <!--<div class="forgot">
                <a href="#">Forgot Password?</a>
                <p><input type="checkbox">Remember Me</p>
            </div>-->
            <button type="submit" id="save" name="login-submit">Login</button>
        </form>
          
        <p class=" w3l-register-p">Don't have an account?<a href="signup.php" class="register"> Sign up</a></p>
        <p class=" w3l-register-p">Login as<a href="login-hostel_manager.php" class="register"> Hostel-Manager/Admin</a></p>
    </div>
   
   <script type="text/javascript">
    $(document).ready(function(){

//SIGN UP

 $(document).on('submit','#formadd', function(e){
                e.preventDefault();
                $("#save").attr("disabled", "disabled");
                $("#save").html("Please wait....");
              
             
                    $.ajax({
                        method: "POST",
                        url: "login_script.php",
                        data: $(this).serialize(),
                        success: function(data){
                          
                              if (data=="success") {
                                    window.open('users/','_self');
                              }else{
                                    $("#save").removeAttr("disabled");
                                    $("#save").html("Login");
                                     swal.fire({
                                    icon : 'error',
                                     type : 'error',
                                     title : '',
                                     text : 'Wrong Login Details, try Again',
                                     confirmButtonColor: '#fc3955',
                                 });
                              }
                            }
                        });
               
               
            });


//END OF SIGN UP

  });
     
</script> 

</body>

</html>
