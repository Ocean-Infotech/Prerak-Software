<?php
include('root/config.php');
// error_reporting(E_ALL);
// 
$page_nm = "User Roles";
$pageUrl = "user_roles.php";
// $pageUrl1 = "quotation_pdf";

$menu = [
    [
        'key' => 'dashboard',
        'value' => 'Dashboard',
        'submenu' => [
            ['key' => 'dashboardsub', 'value' => 'Dashboardsub']
        ]
    ],
    [
        'key' => 'company',
        'value' => 'Company',
        'submenu' => []
    ],
    [
        'key' => 'clients',
        'value' => 'Client',
        'submenu' => []
    ],
    [
        'key' => 'product',
        'value' => 'Product',
        'submenu' => []
    ],
    [
        'key' => 'master',
        'value' => 'Master',
        'submenu' => [
            ['key' => 'personname', 'value' => 'Person Name'],
            ['key' => 'vendor', 'value' => 'Vendor'],
        ]
    ],
    [
        'key' => 'purchase_mngt',
        'value' => 'Purchase Management',
        'submenu' => [
            ['key' => 'purchase_quotation', 'value' => 'Purchase Quotation'],
            ['key' => 'purchaseorder', 'value' => 'Purchase Order'],
            ['key' => 'purchaseinvoice', 'value' => 'Purchase Invoice'],
           
        ]
    ],
    [
        'key' => 'sales_mngt',
        'value' => 'Sales Management',
        'submenu' => [
            ['key' => 'sales_quotation', 'value' => 'Quotation '],
            ['key' => 'salesorder', 'value' => 'Invoice'],
            ['key' => 'salesinvoice', 'value' => 'Order'],
    
        ]
    ],
    [
        'key' => 'manage_ladger',
        'value' => 'Create Ladger',
        'submenu' => []
    ],
    [
        'key' => 'manage_purchase_debit_amount',
        'value' => 'Cash Voucher',
        'submenu' => []
    ],
    [
        'key' => 'report',
        'value' => 'Report',
        'submenu' => []
    ]
];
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

    <style>
        .fixed-width-label {
            width: 120px;
            /* Adjust width as needed */
            text-align: right;
        }
    </style>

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
                <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Add <?php echo $page_nm; ?> </h5>
                                    <?php if ($_REQUEST['mode'] == 'add') { ?>

                                        <form method="POST" action="save_role.php">
                                            <div class="container rounded shadow-sm">
                                                <h1 class="h3 mb-3 text-center">User Role</h1>

                                                <!-- Alert Box for Errors -->
                                                <div id="errorAlert" class="alert alert-danger d-none mt-3" role="alert"></div>

                                                <!-- Role Name Input -->
                                                <div class="row mb-3 align-items-center">

                                                    <div class="col-md-6">
                                                        <label for="role_name" class="form-label">Enter Role Name:</label>
                                                        <input type="text" class="form-control" id="role_name" name="role_name"
                                                            placeholder="Enter Role Name" required onkeyup="checkRoleName()">
                                                        <small id="roleNameError" class="text-danger"></small>
                                                    </div>
                                                    <div class="col-md-4 d-flex align-items-center">
                                                        <input class="form-check-input me-2" type="checkbox" id="selectAllCreate" name="selectAllCreate">
                                                        <label class="form-check-label" for="selectAllCreate"><strong>Select All Permissions</strong></label>
                                                    </div>
                                                    <?php if ($selectedRole): ?>
                                                        <input type="hidden" name="role_id"
                                                            value="<?php echo $selectedRole['id']; ?>">
                                                    <?php endif; ?>
                                                </div>

                                                <!-- Permissions Table -->
                                                <div class="accordion custom-accordionwithicon custom-accordion-border accordion-border-box accordion-primary"
                                                    id="manageaccount-accordion">
                                                    <?php foreach ($menu as $item): ?>
                                                        <div class="accordion-item">
                                                            <h2 class="accordion-header"
                                                                id="manageaccount-heading-<?php echo $item['key']; ?>">
                                                                <button class="accordion-button theme-btn collapsed"
                                                                    type="button" data-bs-toggle="collapse"
                                                                    data-bs-target="#manageaccount-collapse-<?php echo $item['key']; ?>"
                                                                    aria-expanded="false"
                                                                    aria-controls="manageaccount-collapse-<?php echo $item['key']; ?>">
                                                                    <i class="bi bi-cogs"></i> <?php echo $item['value']; ?>
                                                                </button>
                                                            </h2>

                                                            <div id="manageaccount-collapse-<?php echo $item['key']; ?>"
                                                                class="accordion-collapse collapse"
                                                                aria-labelledby="manageaccount-heading-<?php echo $item['key']; ?>"
                                                                data-bs-parent="#manageaccount-accordion">
                                                                <div class="accordion-body">
                                                                    <ul class="menu list-unstyled">
                                                                        <div class="row align-items-center">
                                                                            <!-- Icon and Item Name -->
                                                                            <div class="col-md-2">
                                                                                <span><?php echo $item['value']; ?></span>
                                                                                <input type="hidden" name="permissions[<?php echo $item['key']; ?>][module_name]" value="<?= $item['value']; ?>" />
                                                                                <input type="hidden" name="permissions[<?php echo $item['key']; ?>][is_main_menu]" value="Yes" />
                                                                            </div>
                                                                            <!-- Checkboxes -->
                                                                            <div class="col-md-8">
                                                                                <div class="row">
                                                                                    <?php foreach (['visible', 'add', 'edit', 'delete'] as $perm): ?>
                                                                                        <div class="col-md-3 mb-2">
                                                                                            <div class="form-check">
                                                                                                <input type="hidden"
                                                                                                    name="permissions[<?php echo $item['key']; ?>][<?php echo $perm; ?>]"
                                                                                                    value="0">
                                                                                                <input class="form-check-input perm-checkbox" type="checkbox"
                                                                                                    name="permissions[<?php echo $item['key']; ?>][<?php echo $perm; ?>]"
                                                                                                    value="1"
                                                                                                    id="perm_<?php echo $item['key'] . '_' . $perm; ?>"
                                                                                                    data-key="<?php echo $item['key']; ?>"
                                                                                                    data-perm="<?php echo $perm; ?>">
                                                                                                <label class="form-check-label ms-1" for="perm_<?php echo $item['key'] . '_' . $perm; ?>">
                                                                                                    <strong><?php echo ucfirst($perm); ?></strong>
                                                                                                </label>
                                                                                            </div>
                                                                                        </div>
                                                                                    <?php endforeach; ?>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                        <?php if (!empty($item['submenu'])): ?>
                                                                            <?php foreach ($item['submenu'] as $submenu): ?>
                                                                                <li class="submenu-item list-unstyled">
                                                                                    <div class="row align-items-center">
                                                                                        <div class="col-md-2">
                                                                                            <label class="submenu-label theme-label">
                                                                                                <?php echo $submenu['value']; ?>
                                                                                                <input type="hidden" name="permissions[<?php echo $submenu['key']; ?>][module_name]" value="<?= $submenu['value']; ?>" />
                                                                                                <input type="hidden" name="permissions[<?php echo $submenu['key']; ?>][is_main_menu]" value="No" />
                                                                                            </label>
                                                                                        </div>
                                                                                        <?php foreach (['visible', 'add', 'edit', 'delete'] as $perm): ?>
                                                                                            <div class="col-md-2">
                                                                                                <div class="form-check form-check-inline">
                                                                                                    <input type="hidden"
                                                                                                        name="permissions[<?php echo $submenu['key']; ?>][<?php echo $perm; ?>]"
                                                                                                        value="0">
                                                                                                    <input class="form-check-input submenu-checkbox" type="checkbox"
                                                                                                        name="permissions[<?php echo $submenu['key']; ?>][<?php echo $perm; ?>]"
                                                                                                        value="1"
                                                                                                        id="perm_<?php echo $submenu['key'] . '_' . $perm; ?>"
                                                                                                        data-parent="<?php echo $item['key']; ?>"
                                                                                                        data-perm="<?php echo $perm; ?>">
                                                                                                    <label class="form-check-label ms-1" for="perm_<?php echo $submenu['key'] . '_' . $perm; ?>">
                                                                                                        <?php echo ucfirst($perm); ?>
                                                                                                    </label>
                                                                                                </div>
                                                                                            </div>
                                                                                        <?php endforeach; ?>
                                                                                    </div>
                                                                                </li>
                                                                            <?php endforeach; ?>
                                                                        <?php endif; ?>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>


                                                <button type="submit" class="  btn btn-primary mb-3 mt-3">
                                                    <?php echo $selectedRole ? 'Update Role' : 'Save Role'; ?>
                                                </button>
                                            </div>
                                        </form>

                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                        <!--end col-->
                    </div>
                    <!-- Complex headers (rowspan and colspan) Ends-->
                </div>
                <!-- Container-fluid Ends-->
            </div>
            <!-- footer start-->
            <?php include "include/footer.php"; ?>
        </div>
    </div>


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <?php include "include/js.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>


    <?php include "include/extrajs.php"; ?>

    <?php include "include/msg.php"; ?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll(".main-menu-visible").forEach(function(mainMenu) {
                mainMenu.addEventListener("change", function() {
                    let menuId = this.getAttribute("data-item-id");
                    let submenus = document.querySelectorAll(
                        `[data-parent-id="main-menu-${menuId}"] .submenu-visible`);

                    submenus.forEach(function(submenu) {
                        submenu.checked = mainMenu.checked;
                    });
                });
            });
        });
    </script>

    <!-- last event validation  -->


    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const form = document.querySelector("form");
            const checkboxes = document.querySelectorAll(".perm-checkbox, .submenu-checkbox");
            const errorAlert = document.getElementById("errorAlert");

            form.addEventListener("submit", function(event) {
                let isChecked = false;

                checkboxes.forEach((checkbox) => {
                    if (checkbox.checked) {
                        isChecked = true;
                    }
                });

                if (!isChecked) {
                    event.preventDefault(); // Prevent form submission
                    errorAlert.textContent = "Please select at least one permission.";
                    errorAlert.classList.remove("d-none");
                } else {
                    errorAlert.classList.add("d-none");
                }
            });
        });
    </script>


    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Master Checkbox to check/uncheck all permissions
            document.getElementById("selectAllCreate").addEventListener("change", function() {
                let isChecked = this.checked;
                document.querySelectorAll('.perm-checkbox, .submenu-checkbox').forEach(function(cb) {
                    cb.checked = isChecked;
                });
            });

            // When a main checkbox is checked, check all submenus of the same type
            document.querySelectorAll(".perm-checkbox").forEach(function(mainCheckbox) {
                mainCheckbox.addEventListener("change", function() {
                    let key = this.dataset.key;
                    let perm = this.dataset.perm;
                    let relatedCheckboxes = document.querySelectorAll(`[data-parent="${key}"][data-perm="${perm}"]`);
                    relatedCheckboxes.forEach(cb => cb.checked = this.checked);
                });
            });

            // If any submenu is unchecked, uncheck the main checkbox of that type
            document.querySelectorAll(".submenu-checkbox").forEach(function(subCheckbox) {
                subCheckbox.addEventListener("change", function() {
                    let parentKey = this.dataset.parent;
                    let perm = this.dataset.perm;
                    let mainCheckbox = document.querySelector(`[data-key="${parentKey}"][data-perm="${perm}"]`);
                    let allSubmenuCheckboxes = document.querySelectorAll(`[data-parent="${parentKey}"][data-perm="${perm}"]`);
                    let allChecked = [...allSubmenuCheckboxes].every(cb => cb.checked);
                    mainCheckbox.checked = allChecked;
                });
            });
        });
    </script>

</body>

</html>