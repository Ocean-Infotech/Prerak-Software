<?php
include('root/config.php');
$page_nm = "User Role";
$pageUrl = "user_role.php";

$role_id = $_GET['role_id'];

// Fetch role details
$query = "SELECT * FROM tbl_user_roles_black WHERE id = '$role_id'";
$result = $ai_db->aiQuery($query);
$role = $result->fetch_assoc();

// Fetch permissions
$query = "SELECT * FROM tbl_role_permissions_black WHERE role_id = '$role_id'";
$role_result = $ai_db->aiQuery($query);
?>
<!doctype html>
<html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-image="img-1" data-sidebar-size="lg"
    data-preloader="disable" data-theme="default" data-topbar="light" data-bs-theme="light" data-theme-color="0">

<head>

    <meta charset="utf-8">
    <title>Ocean | <?php echo $page_nm; ?></title>
    <meta name="" content="width=device-width, initial-scale=1.0">
    <meta content="  " name="">
    <meta content="" name="">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- App favicon -->
    <link rel="shortcut icon" href="image/ring.png">

    <!-- Fonts css load -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>

    <link id="fontsLink"
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&amp;display=swap"
        rel="stylesheet">

    <!-- jsvectormap css -->
    <?php include("include/css.php"); ?>
</head>

<body>

    <!-- Begin page -->
    <div id="layout-wrapper">

        <!-- ========== App Menu ========== -->
        <div class="app-menu navbar-menu">
            <!-- LOGO -->
            <div class="navbar-brand-box">
                <?php include("include/logo.php"); ?>
                <button type="button" class="btn btn-sm p-0 fs-3xl header-item float-end btn-vertical-sm-hover"
                    id="vertical-hover">
                    <i class="ri-record-circle-line"></i>
                </button>
                <div class="vertical-menu-btn-wrapper header-item vertical-icon">
                    <button type="button"
                        class="btn btn-sm px-0 fs-xl vertical-menu-btn topnav-hamburger shadow hamburger-icon"
                        id="topnav-hamburger-icon">
                        <i class='bx bx-chevrons-right'></i>
                        <i class='bx bx-chevrons-left'></i>
                    </button>
                </div>
            </div>
            <?php include("include/sidebar.php"); ?>

            <div class="sidebar-background"></div>
        </div>
        <!-- Left Sidebar End -->
        <!-- Vertical Overlay-->
        <div class="vertical-overlay"></div>

        <div class="topbar-wrapper shadow">
            <div class="topbar-wrapper shadow">
                <div class="topbar-wrapper shadow">
                    <header id="page-topbar">
                        <div class="layout-width">
                            <div class="navbar-header">
                                <div class="d-flex">
                                    <!-- LOGO -->
                                    <div class="navbar-brand-box horizontal-logo">
                                        <?php include("include/logo.php"); ?>
                                    </div>
                                    <div class="header-item flex-shrink-0 me-3 vertical-btn-wrapper">
                                        <button type="button"
                                            class="btn btn-sm px-0 fs-xl vertical-menu-btn topnav-hamburger border hamburger-icon"
                                            id="topnav-hamburger-icon">
                                            <i class='bx bx-chevrons-right arrow-right'></i>
                                            <i class='bx bx-chevrons-left arrow-left'></i>
                                        </button>
                                    </div>

                                    <h4 class="mb-sm-0 header-item page-title lh-base"><?php echo $page_nm; ?></h4>
                                </div>
                                <?php include("include/header.php"); ?>
                            </div>
                        </div>
                    </header>
                </div>
            </div>
            <?php include("include/menu.php"); ?>
        </div>

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">
                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>

                                        <li class="breadcrumb-item active"><a
                                                href="javascript: void(0);"><?php echo $page_nm; ?></a></li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">View <?php echo $page_nm; ?> </h5>
                                    <?php if (@$_REQUEST['mode'] != 'add') { ?>

                                    <form method="POST" action="save_role.php">
                                        <div class="container rounded shadow-sm">
                                            <h1 class="h3 mb-3 text-center">User Role</h1>

                                            <!-- Role Name Input -->
                                            <div class="col-md-4 mb-3">
                                                <label for="role_name" class="form-label">Enter Role
                                                    Name:</label>
                                                <input type="text" class="form-control" id="role_name" name="role_name"
                                                    value="<?php echo $role['role_name'] ?? ''; ?>"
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
                                        </div>
                                    </form>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                        <!--end col-->
                    </div>
                    <!--end row-->
                </div>
                <!-- container-fluid -->
            </div>
            <!-- End Page-content -->
            <?php include("include/footer.php"); ?>
        </div>
        <!-- end main content-->
    </div>
    <!-- JAVASCRIPT -->
    <?php include("include/js.php"); ?>
</body>

</html>