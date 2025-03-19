<?php
include('root/config.php');

$ManageStudentqry1 = "SELECT * FROM tbl_role_permissions WHERE role_id='" . $_SESSION['role_id'] . "' AND module_key='vendor'";
$menuresultreu1 = $ai_db->aiGetQueryObj($ManageStudentqry1);


if (is_array($menuresultreu1) && count($menuresultreu1) > 0) {
    if ($menuresultreu1[0]->can_read == "1") {
        $page_nm = "Vendor/Supplier";
        $pageUrl = "vendor.php";

        if ($_GET['mode'] != '') {

            $id = (int) $_REQUEST['id'];

            if (isset($_POST['btn_submit'])) {

                $com_id = $_POST['com_id'];
                $vendor = $_POST['vendor'];
                $address = $_POST['address'];
                $mobile = $_POST['mobile'];
                $email = $_POST['email'];
                $status = "Active";

                if ($_POST['mode'] == 'add') {
                    $check_query = "SELECT * FROM tbl_vendor WHERE com_id='".$com_id."' AND  mobile = '$mobile'";
                    $check_result = $ai_db->aiGetQueryObj($check_query);
                    if (count($check_result) > 0) {
                        $ai_core->aiGoPage($msgurl . "?msg=4");
                        exit;
                    }
                }

                if ($_POST['id'] == '' && $_POST['mode'] == 'add') {
                    $query = "INSERT INTO tbl_vendor SET 
                        com_id='" . $com_id . "',
                        vendor='" . $vendor . "',
                        address='" . $address . "',
                        mobile='" . $mobile . "',
                        email='" . $email . "',
                        status='" . $status . "'";
                    $ai_db->aiQuery($query);
                    $ai_core->aiGoPage($pageUrl . "?msg=1");
                }
            }

            if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {
                $update_query = "UPDATE tbl_vendor SET 
                    com_id='" . $com_id . "',
                    vendor='" . $vendor . "',
                    address='" . $address . "',
                    mobile='" . $mobile . "',
                    email='" . $email . "',
                    status='" . $status . "' WHERE id=" . $id;
                $ai_db->aiQuery($update_query);
                $ai_core->aiGoPage($pageUrl . "?msg=2");
            }

            // delete record
            if ($_GET['mode'] == 'delete' && $id != '') {
                $qry_del_su = "DELETE from tbl_vendor WHERE id=" . $id;
                $ai_db->aiQuery($qry_del_su);

                $ai_core->aiGoPage($pageUrl . "?msg=3");
            }

            if ($_GET['id'] != '' && $_GET['mode'] == 'Active') {
                $editqry2 = "UPDATE tbl_vendor SET 
            status='Active'
            WHERE id=" . $id;

                $ai_db->aiQuery($editqry2);
                $ai_core->aiGoPage($pageUrl . "?msg=2");
            }
            // recored status deactive to active update code 
            if ($_GET['id'] != '' && $_GET['mode'] == 'Deactive') {
                $editqry2 = "UPDATE tbl_vendor SET 
            status='Deactive'
            WHERE id=" . $id;

                $ai_db->aiQuery($editqry2);
                $ai_core->aiGoPage($pageUrl . "?msg=2");
            }
            // get data for edit
            if ($id != '') {
                $qry = "SELECT * FROM tbl_vendor WHERE id=" . $id;
                $row = $ai_db->aiGetQueryObj($qry);
            }
        } else {
            if (isset($_SESSION['c_id'])) {
                $qry = "SELECT * FROM tbl_vendor WHERE com_id='" . $_SESSION['c_id'] . "'   ORDER BY id ASC";
            } else {
                $qry = "SELECT * FROM tbl_vendor ORDER BY id ASC";
            }
            $result = $ai_db->aiGetQueryObj($qry);
        }

        $ManageStudentqry2 = "SELECT * FROM tbl_role_permissions WHERE role_id='" . $_SESSION['role_id'] . "' AND module_key='vendor'";
        $menuresultreu2 = $ai_db->aiGetQueryObj($ManageStudentqry2);
        if ($menuresultreu2) {
    
            $add_status = $menuresultreu2[0]->can_create;
            $edit_status = $menuresultreu2[0]->can_update;
            $delete_status = $menuresultreu2[0]->can_delete;
        } else {
            $add_status = "0";
            $edit_status = "0";
            $delete_status = "0";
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
                            <?php if ($_REQUEST['mode'] != '') { ?>
                                <div class="row">
                                    <div class="col-xl-12">
                                        <div class="card height-equal">
                                            <div class=" card-header pb-0">
                                                <p>Add <?php echo $page_nm; ?></p>
                                            </div>
                                            <div class="card-body">
                                                <form class="row g-3 needs-validation custom-input" name="frm" id="frm"
                                                    method="POST" action="" enctype="multipart/form-data" novalidate>
                                                    <input type="hidden" name="mode" id="mode"
                                                        value="<?php echo $_REQUEST['mode']; ?>" />
                                                    <input type="hidden" name="id" id="id" value="<?php echo $_REQUEST['id']; ?>" />

                                                    <div class="col-md-3">
                                                        <label for="Company name" class="col-form-label">Company Name</label>
                                                        <select class="form-control" name="com_id" required="">
                                                            <option value="">Select Company Name</option>
                                                            <?php
                                                            if($_SESSION['c_id'] != ""){
                                                                $qry_company = "SELECT * FROM tbl_company WHERE id='" . $_SESSION['c_id'] . "' ORDER BY id ASC";
                                                            }else{
                                                                $qry_company = "SELECT * FROM tbl_company ORDER BY id ASC";
                                                            }
                                                            $result = $ai_db->aiGetQueryObj($qry_company);
                                                            foreach ($result as $row_company) {
                                                            ?>
                                                                <option value=" <?php echo $row_company->id; ?>" <?php if($row_company->id == $row[0]->com_id){ echo 'selected';} ?> ><?php echo $row_company->company_name . ' (' . $row_company->gstin . ') '; ?> </option>
                                                            <?php 
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <label class="col-sm-12 col-form-label">vendor / suppiler Name</label>
                                                        <input class="form-control" id="vendor" name="vendor" type="text"
                                                            required=""
                                                            value="<?php echo isset($row[0]->vendor) ? $row[0]->vendor : ''; ?>"
                                                            placeholder="Enter vendor / suppiler  Name">
                                                        <div class="invalid-feedback">Please enter a valid vendor / suppiler Name.
                                                        </div>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <label class="col-sm-12 col-form-label">
                                                            Address
                                                        </label>
                                                        <input class="form-control" id="address" name="address" type="text"
                                                            required=""
                                                            value="<?php echo isset($row[0]->address) ? $row[0]->address : ''; ?>"
                                                            placeholder="Enter address">
                                                        <div class="invalid-feedback">Please enter a valid address.</div>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <label class="col-sm-12 col-form-label">
                                                            Mobile No
                                                        </label>
                                                        <input class="form-control" id="mobile" name="mobile" type="number"
                                                            required=""
                                                            value="<?php echo isset($row[0]->mobile) ? $row[0]->mobile : ''; ?>"
                                                            placeholder="Enter mobile">
                                                        <div class="invalid-feedback">Please enter a valid mobile no .</div>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <label class="col-sm-12 col-form-label">
                                                            Email
                                                        </label>
                                                        <input class="form-control" id="email" name="email" type="email" required=""
                                                            value="<?php echo isset($row[0]->email) ? $row[0]->email : ''; ?>"
                                                            placeholder="Enter email">
                                                        <div class="invalid-feedback">Please enter a valid Email .</div>
                                                    </div>

                                                    <div class="col-md-12 d-flex justify-content-end mt-3">
                                                        <button type="submit" name="btn_submit" id="btn_submit"
                                                            class="btn btn-primary me-2">
                                                            Submit
                                                        </button>
                                                        <a href="<?php echo $pageUrl; ?>" class="btn btn-warning">
                                                            Cancel
                                                        </a>
                                                    </div>
                                                </form>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } else {
                            ?>
                                <div class="col-sm-12">
                                    <div class="card">
                                        <div class="card-header pb-0 card-no-border">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <p>
                                                    <i class="fa fa-table"></i> Vendor/Supplier Details
                                                </p>
                                                <?php
                                                 if ($add_status == 1) {

                                                if ($_REQUEST['mode'] != 'add') { ?>
                                                    <a href="<?php echo ADMIN_URL . $pageUrl . '?mode=add'; ?>"
                                                        class="btn btn-success btn-sm" title="Add New">
                                                        <i class="fa-solid fa-plus"></i>
                                                    </a>
                                                <?php } } ?>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive custom-scrollbar">
                                                <table class="table table-striped table-hover table-bordered" id="example">
                                                    <thead class="thead-dark">
                                                        <tr>
                                                            <th>Sr No. </th>
                                                            <th>Vendor Name</th>
                                                            <th>Mobile No</th>
                                                            <?php if ($edit_status || $delete_status == 1) { ?>
                                                                <th>Status</th>
                                                            <?php } ?>        
                                                            <?php if ($edit_status || $delete_status == 1) { ?>
                                                                <th>Action</th>
                                                            <?php } ?>                                                     
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $counter = 1;
                                                        if (COUNT($result) > 0) {
                                                            foreach ($result as $row) {
                                                        ?>
                                                                <tr>
                                                                    <td><?php echo $counter++; ?></td>
                                                                    <td><?php echo $row->vendor; ?></td>
                                                                    <td><?php echo $row->mobile; ?></td>
                                                                    <td><?php
                                                                    if ($edit_status == 1) { 
                                                                        if ($row->status == 'Active') {
                                                                        ?>
                                                                            <a href="<?php echo $pageUrl . "?mode=Deactive&id=" . $row->id . ""; ?>"
                                                                                class="btn btn-raised btn-danger square btn-min-width mr-1 mb-1">Deactive</a>
                                                                        <?php } else { ?>
                                                                            <a href="<?php echo $pageUrl . "?mode=Active&id=" . $row->id . ""; ?>"
                                                                                class="btn btn-raised btn-success square btn-min-width mr-1 mb-1">Active</a>
                                                                        <?php } } ?>
                                                                    </td>
                                                                    <td>
                                                                        <!-- Action Buttons -->
                                                                        <div class="">
                                                                        <?php if ($edit_status == 1) { ?>
                                                                            <a href="<?php echo $pageUrl . '?mode=edit&id=' . $row->id; ?>"
                                                                                class="btn btn-primary btn-sm" title="Edit">
                                                                                <i class="fa-solid fa-pencil"></i>
                                                                            </a>
                                                                            <?php }
                                                                            if ($delete_status == 1) { ?>
                                                                            <a href="<?php echo $pageUrl . '?mode=delete&id=' . $row->id; ?>"
                                                                                class="btn btn-danger btn-sm delete_check" title="Delete">
                                                                                <i class="fa-solid fa-trash"></i>
                                                                            </a>
                                                                            <?php } ?>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            <?php
                                                            }
                                                        } else {
                                                            ?>
                                                            <tr>
                                                                <td colspan="9" class="text-center">No Records Found</td>
                                                            </tr>
                                                        <?php } ?>
                                                    </tbody>
                                                </table>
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

        </body>

        </html>
<?php
    } else {

        $ai_core->aiGoPage("dashboard.php");
    }
}



?>