<?php
include('root/config.php');
$page_nm = "User Role";
$pageUrl = "user_role.php";

$role_id = $_GET['id'];

// Fetch role details
$query = "SELECT * FROM tbl_user_roles_black WHERE id = '$role_id'";
$result = $ai_db->aiQuery($query);
$role = $result->fetch_assoc();
// print_r($role); die;
// Fetch permissions
$query = "SELECT * FROM tbl_role_permissions_black WHERE role_id = '$role_id'";
$role_result = $ai_db->aiQuery($query);
// print_r($role_result); die;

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
                                <h3><?php echo $page_nm; ?></h3>
                            </div>
                            <div class="col-5 d-none d-xl-block">
                            </div>
                            <div class="">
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
                                    <h5 class="card-title mb-0">Edit <?php echo $page_nm; ?> </h5>
                                    <?php if (@$_REQUEST['mode'] != 'add') {
                                    ?>
                                </div>
                                <div class="card-body">
                                    <form method="POST" action="save_role.php">
                                        <div class="container rounded shadow-sm">
                                            <h1 class="h3 mb-3 text-center">User Role</h1>
                                            <input type="hidden" name="edit_id" value="<?php echo $role['id']; ?>">
                                            <!-- Role Name Input -->
                                            <div class="col-md-4 mb-3">
                                                <label for="role_name" class="form-label">Enter Role
                                                    Name:</label>
                                                <input type="text" class="form-control" id="role_name" name="role_name"
                                                    value="<?php echo $role['role_name']; ?>"
                                                    placeholder="Enter Role Name" required>
                                                <?php if ($selectedRole): ?>
                                                    <input type="hidden" name="role_id"
                                                        value="<?php echo $selectedRole['id']; ?>">
                                                <?php endif; ?>
                                            </div>
                                            <!-- Permissions Table -->
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th>Roles</th>
                                                            <th>Visible</th>
                                                            <th>Add</th>
                                                            <th>Edit</th>
                                                            <th>Delete</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($role_result as $row): ?>
                                                            <?php if ($row['is_main_menu'] == 'Yes') { ?>

                                                                <tr>
                                                                    <td class="fw-semibold"><?php echo $row['module_name']; ?>
                                                                    </td>
                                                                    <?php foreach (['can_read', 'can_create', 'can_update', 'can_delete'] as $perm): ?>
                                                                        <input type="hidden"
                                                                            name="permissions[<?php echo $row['module_key']; ?>][module_name]"
                                                                            value="<?php echo $row['module_name']; ?>" />
                                                                        <input type="hidden"
                                                                            name="permissions[<?php echo $row['module_key']; ?>][is_main_menu]"
                                                                            value="Yes" />

                                                                        <td class="text-center">
                                                                            <input type="hidden"
                                                                                name="permissions[<?php echo $row['module_key']; ?>][<?php echo $perm; ?>]"
                                                                                value="0">
                                                                            <input type="checkbox"
                                                                                name="permissions[<?php echo $row['module_key']; ?>][<?php echo $perm; ?>]"
                                                                                value="1"
                                                                                <?php echo isset($row[$perm]) && $row[$perm] == '1' ? 'checked' : ''; ?>>
                                                                        </td>
                                                                    <?php endforeach; ?>
                                                                </tr>
                                                            <?php } ?>
                                                            <?php if ($row['is_main_menu'] == 'No'): ?>
                                                                <tr class="submenu-row">
                                                                    <td class="ps-4"><?php echo $row['module_name']; ?></td>
                                                                    <?php foreach (['can_read', 'can_create', 'can_update', 'can_delete'] as $perm): ?>
                                                                        <input type="hidden"
                                                                            name="permissions[<?php echo $row['module_key']; ?>][module_name]"
                                                                            value="<?php echo $row['module_name']; ?>">
                                                                        <input type="hidden"
                                                                            name="permissions[<?php echo $row['module_key']; ?>][is_main_menu]"
                                                                            value="No" />
                                                                        <td class="text-center">
                                                                            <input type="hidden"
                                                                                name="permissions[<?php echo $row['module_key']; ?>][<?php echo $perm; ?>]"
                                                                                value="0">
                                                                            <input type="checkbox"
                                                                                name="permissions[<?php echo $row['module_key']; ?>][<?php echo $perm; ?>]"
                                                                                value="1"
                                                                                <?php echo isset($row[$perm]) && $row[$perm] == '1' ? 'checked' : ''; ?>>
                                                                        </td>
                                                                    <?php endforeach; ?>
                                                                </tr>
                                                            <?php endif; ?>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <button type="submit" class="btn btn-primary mt-3 mb-3">
                                                Update Role
                                            </button>
                                        </div>
                                    </form>


                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
                <!-- Complex headers (rowspan and colspan) Ends-->
                </div>
                <!-- Container-fluid Ends-->
            </div>
            <!-- footer start-->
            <?php include "include/footer.php"; ?>
        </div>
    </div>
    <?php include "include/js.php"; ?>

    <?php include "include/extrajs.php"; ?>

    <?php include "include/msg.php"; ?>




    <style>
        .dataTables_filter {
            margin: 50px -35px 0px 0px;
        }
    </style>

</body>

</html>