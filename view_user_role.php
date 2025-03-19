<?php
include('root/config.php');
$page_nm = "View User Role";
$pageUrl = "view_user_role.php";


include('root/config.php');

// Fetch existing roles
$query = "SELECT * FROM tbl_user_roles";
$result = $ai_db->aiQuery($query);
$roles = [];

while ($row = $result->fetch_assoc()) {
    $roles[] = $row;
}

if ($_GET['mode'] == 'delete' && $_GET['id'] != '') {
    $id = $_GET['id'];
    $qry_del_su = "DELETE from tbl_user_roles WHERE id=" . $id;
    $ai_db->aiQuery($qry_del_su);

    $qry_del_su = "DELETE from tbl_role_permissions WHERE role_id=" . $id;
    $ai_db->aiQuery($qry_del_su);

    $ai_core->aiGoPage("view_user_role.php?msg=3");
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

    <title> <?php echo $page_nm; ?></title>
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
    <div class="tap-top"><i data-feather="chevrons-up"></i></div>
    <!-- tap on tap ends-->
    <div class="page-wrapper compact-wrapper" id="pageWrapper">
        <!-- Page Header Start-->
        <?php include "include/header.php"; ?>
        <!-- Page Header Ends  -->
        <div class="page-body-wrapper">
            <!-- Page Sidebar Start-->
            <?php include "include/menu.php"; ?>
            <!-- Page Sidebar Ends-->
            <div class="page-body">
                <div class="container-fluid">
                    <div class="page-title">
                        <div class="row">
                            <div class="col-xl-4 col-sm-7 box-col-3">
                                <h3><?php echo $page_nm; ?></h3>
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
                 
                        <div class="col-sm-12">
                            <div class="card">
                                <div class="card-header pb-0 card-no-border">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <p>
                                            <i class="fa fa-table"></i> <?php echo "$page_nm" ?>
                                        </p>
                                        <?php if ($_REQUEST['mode'] != 'add') {  ?>
                                            <a href="<?php echo 'user_roles.php?mode=add' ?>" class="btn btn-success m-1"> <i class="fa fa-plus"></i> <span>Add <?php echo $page_nm; ?></span> </a>
                                        <?php } ?>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <h2>User Roles</h2>
                                    <div class="table-responsive custom-scrollbar">
                                    <table class="table table-bordered mt-3">
                                                <thead>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Role Name</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($roles as $index => $role): ?>
                                                        <tr>
                                                            <td><?php echo $index + 1; ?></td>
                                                            <td><?php echo $role['role_name']; ?></td>
                                                            <td>
                                                                <!-- Action Buttons -->
                                                                <div class="">
                                                                    <a href="<?php echo 'edit_user_role.php?mode=edit&id=' . $role['id']; ?>"
                                                                        class="btn btn-primary btn-sm" title="Edit">
                                                                        <i class="fa-solid fa-pencil"></i>
                                                                    </a>
                                                                    <a href="<?php echo $pageUrl . '?mode=delete&id=' . $role['id']; ?>"
                                                                        class="btn btn-danger btn-sm delete_check" title="Delete">
                                                                        <i class="fa-solid fa-trash"></i>
                                                                    </a>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                    </div>
                                </div>
                            </div>

                        </div>

                 </div>
            </div>
            <!-- footer start-->
            <?php include "include/footer.php"; ?>
        </div>
    </div>


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>


    <?php include "include/js.php"; ?>

    <?php include "include/extrajs.php"; ?>

    <?php include "include/msg.php"; ?>
    <script>
        $(document).ready(function() {
            var today = new Date();
            var formattedDate = today.toISOString().split('T')[0]; // Formats as YYYY-MM-DD
            $('#current_date').val(formattedDate);
        });
    </script>

    <!-- auto complate script end -->
    <script type="text/javascript">
        $(document).ready(function() {
            // Send Search Text to the server
            $("#party_name").keyup(function() {
                let searchText = $(this).val();
                // console.log(searchText);
                if (searchText != "") {
                    $.ajax({
                        url: "ajax_cash_voucher.php",
                        method: "post",
                        data: {
                            query: searchText,
                        },
                        success: function(response) {
                            $("#result").html(response);
                        },
                    });
                } else {
                    $("#result").html("");
                }
            });
        });
    </script>

    <script>
        $('.select2').select2();
    </script>

</body>

</html>