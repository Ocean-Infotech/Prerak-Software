<?php
include 'root/config.php';

$page_nm = "Profile";
$pageUrl = "profile.php";



if (isset($_SESSION['aid']) || isset($_SESSION['c_id'])) {
    if (isset($_SESSION['aid'])) {
        $qry = "SELECT * FROM tbl_admin_black WHERE id=" . $_SESSION['aid'];
        $row = $ai_db->aiGetQueryObj($qry);
    } elseif (isset($_SESSION['c_id'])) {
        $qry = "SELECT * FROM tbl_company_black WHERE id=" . $_SESSION['c_id'];
        $row = $ai_db->aiGetQueryObj($qry);
    }

    if (isset($_POST['btn_submit'])) {
        $uname = isset($_POST['uname']) && is_string($_POST['uname']) ? addslashes($_POST['uname']) : '';
        $email = isset($_POST['email']) ? $_POST['email'] : '';
        $old_pass = isset($_POST['old_pass']) ? $_POST['old_pass'] : '';
        $n_passs = isset($_POST['n_passs']) ? md5($_POST['n_passs']) : '';

        // Start building the update query
        if (isset($_SESSION['aid'])) {
            $update_query = "UPDATE tbl_admin_black SET email = '" . $email . "'";
            if (!empty($uname)) {
                $update_query .= ", username='" . $uname . "'";
            }
        } elseif (isset($_SESSION['c_id'])) {
            $update_query = "UPDATE tbl_company_black SET email = '" . $email . "'";
            if (!empty($uname)) {
                $update_query .= ", username='" . $uname . "'";
            }
        }

        if (!empty($old_pass)) {
            $update_query .= ", password='" . $n_passs . "'";
        }

        if (isset($_SESSION['aid'])) {
            $update_query .= " WHERE id='" . $_SESSION['aid'] . "'";
        } elseif (isset($_SESSION['c_id'])) {
            $update_query .= " WHERE id='" . $_SESSION['c_id'] . "'";
        }

        try {
            $ai_db->aiQuery($update_query);
            echo "<script>
                    alert('Your Profile Successfully Updated. Try Using New Credential!');
                    window.location.href = 'logout.php';
                  </script>";
        } catch (mysqli_sql_exception $e) {
            echo "<script>alert('An error occurred: " . $e->getMessage() . "');</script>";
        }
    }
}

// Login logic for company
if (!empty($_POST['loginUname']) && !empty($_POST['loginPassword'])) {
    $loginUname = $_POST['loginUname'];
    $loginPassword = md5($_POST['loginPassword']);

    $qry1 = "SELECT * FROM tbl_company_black WHERE email='" . $loginUname . "'";
    $row1 = $ai_db->aiGetQuery($qry1);

    if (count($row1)) {
        foreach ($row1 as $user1) {
            if ($loginPassword == $user1['password']) {
                if ($user1['status'] == 'Active') {
                    $_SESSION['c_id'] = $user1['id'];
                    $_SESSION['login_type'] = "company";
                    $_SESSION['c_email'] = $user1['email'];
                    $data = "success";
                } else {
                    $data = "not active";
                }
            } else {
                $data = "invalid credentials";
            }
        }
    } else {
        $data = "invalid credentials";
    }

    if ($data == "success") {
        echo "<script>alert('Login Successful');</script>";
    } else {
        echo "<script>alert('Login Failed: " . $data . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="">

    <title> <?php echo $page_nm; ?> | Prerak publicity</title>
    <?php include "include/css.php"; ?>

</head>

<body>
    <!-- loader starts-->
    <div class="loader-wrapper">
        <div class="theme-loader">
            <div class="loader-p"></div>
        </div>
    </div>
    <!-- loader ends-->
    <!-- tap on top starts-->
    <div class="tap-top"><i data-feather="chevrons-up"></i></div>
    <!-- tap on tap ends-->
    <!-- page-wrapper Start-->
    <div class="page-wrapper compact-wrapper" id="pageWrapper">
        <!-- Page Header Start-->
        <?php include "include/header.php"; ?>
        <!-- Page Header Ends  -->
        <!-- Page body Start -->
        <div class="page-body-wrapper">
            <!-- Page Sidebar Start-->
            <?php include "include/menu.php"; ?>
            <!-- Page Sidebar Ends-->
            <div class="page-body">
                <div class="container-fluid">
                    <div class="page-title">
                        <div class="row">
                            <div class="col-xl-4 col-sm-7 box-col-3">
                                <h3> <?php echo $page_nm; ?></h3>
                            </div>
                            <div class="col-5 d-none d-xl-block">
                            </div>
                            <div class="col-xl-3 col-sm-5 box-col-4">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="dashboard">
                                            <i class="fa-solid fa-house"></i>
                                        </a></li>
                                    <li class="breadcrumb-item"><?php echo $page_nm; ?></li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Container-fluid starts-->
                <div class="container-fluid default-dashboard">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card height-equal">
                                <div class=" card-header pb-0">
                                    <p>Add <?php echo $page_nm; ?></p>
                                </div>
                                <div class="card-body">
                                    <form class="row g-3 needs-validation custom-input" name="frm" id="frm" method="POST" novalidate="">
                                        <input type="hidden" name="mode" id="mode" value="<?php if ($row[0]->id != "") {
                                                                                                echo "edit";
                                                                                            } else {
                                                                                                echo "add";
                                                                                            } ?>" />
                                        <input type="hidden" name="id" id="id" value="<?php echo $row[0]->id; ?>" />
                                        <div class="col-md-3">
                                            <label class="col-sm-12 col-form-label">Username</label>
                                            <input class="form-control" type="text" name="uname" id="uname" value="<?php echo $row[0]->username; ?>" required="">
                                        </div>

                                        <div class="col-md-3">
                                            <label class="col-sm-12 col-form-label">E-mail </label>
                                            <input class="form-control" id="email" name="email" value="<?php echo $row[0]->email; ?>" type="text" required="">
                                        </div>

                                        <div class="col-md-3">
                                            <label class="col-sm-12 col-form-label">Old Password</label>
                                            <input type="password" class="form-control" id="old_pass" name="old_pass" required="">
                                        </div>

                                        <div class="col-md-3">
                                            <label class="col-sm-12 col-form-label">New Password</label>
                                            <input type="password" class="form-control" id="n_passs" name="n_passs" required="">
                                        </div>

                                        <div class="col-md-3">
                                            <label class="col-sm-12 col-form-label">Confirm Password</label>
                                            <input type="password" class="form-control" id="cn_pass" name="cn_pass" required="">
                                        </div>

                                        <div class="form-group row">
                                            <div class="col-12 d-flex justify-content-end">
                                                <button type="submit" name="btn_submit" id="btn_submit" class=" btn btn-primary me-2">
                                                    Submit
                                                </button>
                                                <a href="<?php echo ADMIN_URL . $pageUrl; ?>" class="btn btn-warning">
                                                    Cancel
                                                </a>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Complex headers (rowspan and colspan) Ends-->
                </div>
                <!-- Container-fluid Ends-->
            </div>
            <!-- footer start-->
            <?php include "include/footer.php"; ?>
        </div>
    </div>
    <?php include "include/js.php"; ?>
    <script>
        $(document).ready(function() {
            $("#old_pass").focusout(function() {
                var old_pass = $("#old_pass").val();
                $.ajax({
                    type: "POST",
                    url: "ajax.php",
                    data: {
                        action: 'check-password',
                        old_pass: old_pass
                    }
                }).done(function(msg) {
                    if (msg == 'fail') {
                        alert('Invalid Old Password Enter Valid Password!');
                        document.getElementById('old_pass').value = "";
                        ocument.getElementById('old_pass').focus();

                    } else {
                        var v1 = document.getElementById("n_passs");
                        v1.setAttribute("required", "required");
                        var v2 = document.getElementById("cn_pass");
                        v2.setAttribute("required", "required");
                    }
                });
            });
            $("#cn_pass").focusout(function() {
                var n_pass = $("#n_passs").val();
                var cn_pass = $("#cn_pass").val();
                if (n_pass != cn_pass) {
                    alert('New Password And Confirm Password Does Not Match Please Enter Correct!');
                    document.getElementById('cn_pass').value = "";
                }
            });
        });
    </script>

</body>

</html>