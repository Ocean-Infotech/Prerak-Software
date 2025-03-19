<?php
include('root/config.php');
if ($_SESSION['aid'] != "" && $_SESSION['c_id'] != "") {
    ?>
    <script type="text/javascript">
        document.location.href = 'dashboard';
    </script>
    <?php
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta http-equiv="Content-Type" content="text/php; charset=UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="">
  <meta name="keywords" content="">
  <meta name="author" content="">
  <title> <?php echo $page_nm; ?></title>
  <link rel="shortcut icon" href="assets/images/favicon.png" type="image/x-icon">

  <?php include "include/css.php"; ?>
</head>

<body>
  <!-- login page start-->
  <div class="container-fluid">
    <div class="row">
      <div class="col-xl-5"><img class="bg-img-cover bg-center" src="assets/images/login/3.png" alt="looginpage"></div>
      <div class="col-xl-7 p-0">
        <div class="login-card login-dark login-bg">
          <div>
            <div class="login-main">
              <form class="theme-form needs-validation custom-input" novalidate name="frm" id="frm">
                <div> <a class="logo text-start" href="index.php"><img class="img-fluid for-light" src="assets/images/logo/logo.svg" style="width: 150px;" alt="looginpage"><img class="img-fluid for-dark" src="assets/images/logo/logo.svg" alt="looginpage"></a></div>
                <h4>Sign in to account</h4>
                <!-- <p>Enter your email & password to login</p> -->
                <div class=" form-group">
                  <label class="col-form-label">Email Address</label>
                  <input class="form-control" type="email" name="inputUsername" id="inputUsername" placeholder="Enter Your Email" required>
                </div>
                <div class="form-group">
                  <label class="col-form-label">Password</label>
                  <div class="form-input position-relative">
                    <input class="form-control" type="password" id="inputPass" name="login[password]" placeholder="Enter Your Password" required>
                    <div class="show-hide"><span class="show"></span></div>
                  </div>
                </div>
                <div class="form-group mb-0">
                  <div class="text-end mt-3">
                    <button class="btn btn-primary btn-block w-100" type="button" id="login-btn">Sign in</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- latest jquery-->
  <?php include "include/js.php"; ?>

  <?php include "include/extrajs.php"; ?>

  <?php include "include/msg.php"; ?>

  <!-- Plugin used-->

  <script>
    $(document).ready(function() {
      $("#login-btn").click(function() {
        var loginUname = $("#inputUsername").val();
        var loginPassword = $("#inputPass").val();
        if (loginUname == '') {
          alert("Please Enter Username!");
          $("#inputUsername").focus();
          return false;
        }
        if (loginPassword == '') {
          alert("Please Enter Password!");
          $("#inputPass").focus();
          return false;
        }
        $.ajax({
          type: "POST",
          url: "ajax.php",
          data: {
            action: "login",
            loginUname: loginUname,
            loginPassword: loginPassword
          },
          success: function(data) {
            if (data == "success") {
              document.location.href = 'dashboard';
            } else if (data == "not active") {
              alert('Your account is not approved. Please contact administrator for that.');
            } else if (data == "not found1") {
              alert('not found');
            } else {
              alert('Wrong Username OR Password!');
            }
          },
          error: function() {
            alert('Error while contacting server, please try again');
          }
        });
      });
    });
  </script>
</body>


</php>