<?php
include('root/config.php');

$ManageStudentqry1 = "SELECT * FROM tbl_role_permissions_black WHERE role_id='" . $_SESSION['role_id'] . "' AND module_key='clients'";
$menuresultreu1 = $ai_db->aiGetQueryObj($ManageStudentqry1);


if (is_array($menuresultreu1) && count($menuresultreu1) > 0) {
    if ($menuresultreu1[0]->can_read == "1") {
        $page_nm = "Clients";
        $pageUrl = "clients.php";


        if ($_GET['mode'] != '') {

            $id = (int) $_REQUEST['id'];

            if (isset($_POST['btn_submit'])) {

                $com_id = $_POST['com_id'];
                $party_name = $_POST['party_name'];
                $address = $_POST['address'];
                $city = $_POST['city'];
                $pincode = $_POST['pincode'];
                $mobile_no = $_POST['mobile_no'];
                $email = $_POST['email'];
                $gst_in_no = $_POST['gst_in_no'];
                $party_status = $_POST['party_status'];
                $status = "Active";


                if ($_POST['id'] == '' && $_POST['mode'] == 'add') {
                    $query = "INSERT INTO tbl_clients_black SET 
                    com_id='" . $com_id . "',
                    party_name='" . $party_name . "',
                    address='" . $address . "',
                    city='" . $city . "',
                    pincode='" . $pincode . "',
                    mobile_no='" . $mobile_no . "',
                    email='" . $email . "',
        
                    gst_in_no='" . $gst_in_no . "',
                    party_status='" . $party_status . "',
                    status='" . $status . "'";

                    $ai_db->aiQuery($query);
                    $ai_core->aiGoPage($pageUrl . "?msg=1");
                }
            }

            if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {
                $update_query = "UPDATE tbl_clients_black SET 
                com_id='" . $com_id . "',
                party_name='" . $party_name . "',
                address='" . $address . "',
                city='" . $city . "',
                pincode='" . $pincode . "',
                mobile_no='" . $mobile_no . "',
                email='" . $email . "',
                gst_in_no='" . $gst_in_no . "',
                party_status='" . $party_status . "',
                status='" . $status . "' WHERE id=" . $id;

                $ai_db->aiQuery($update_query);
                $ai_core->aiGoPage($pageUrl . "?msg=2");
            }

            // delete record
            if ($_GET['mode'] == 'delete' && $id != '') {
                $qry_del_su = "DELETE from tbl_clients_black WHERE id=" . $id;
                $ai_db->aiQuery($qry_del_su);

                $ai_core->aiGoPage($pageUrl . "?msg=3");
            }
            // get data for edit
            if ($id != '') {
                $qry = "SELECT * FROM tbl_clients_black WHERE id=" . $id;
                $row = $ai_db->aiGetQueryObj($qry);
            }
        } else {
            if ($_SESSION['c_id'] != "") {
                $qry = "SELECT * FROM tbl_clients_black WHERE com_id='" . $_SESSION['c_id'] . "'   ORDER BY id ASC";
            } else {
                $qry = "SELECT * FROM tbl_clients_black ORDER BY id ASC";
            }
            $result = $ai_db->aiGetQueryObj($qry);
        }

        $ManageStudentqry2 = "SELECT * FROM tbl_role_permissions_black WHERE role_id='" . $_SESSION['role_id'] . "' AND module_key='clients'";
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
                                                        value="<?= htmlspecialchars($_REQUEST['mode']) ?>" />
                                                    <input type="hidden" name="id" id="id"
                                                        value="<?= htmlspecialchars($_REQUEST['id']) ?>" />

                                                    <!-- <div class="col-md-3">
                                                        <label for="com_id" class="col-form-label">Company Name <span
                                                                class="text-danger">*</span></label>
                                                        <select class="form-control" id="com_id" name="com_id"
                                                            data-parsley-required="true" <?php if ($_REQUEST['mode'] == "view") { ?>
                                                            disabled <?php } ?> required>
                                                            <option value="">Select Company</option>
                                                            <?php
                                                            $qrys = "SELECT * FROM " . DB_PREFIX . "company_black WHERE status = 'active' ORDER BY id ASC";
                                                            $rows = $ai_db->aiGetQueryObj($qrys);
                                                            foreach ($rows as $mcrow) {
                                                            ?>
                                                                <option <?php if ($row[0]->com_id == $mcrow->id) { ?> selected
                                                                    <?php } ?> value="<?php echo $mcrow->id; ?>">
                                                                    <?php echo $mcrow->company_name; ?>
                                                                </option>
                                                            <?php } ?>
                                                        </select>

                                                        <div class="invalid-feedback">Please select a company.</div>
                                                    </div> -->
                                                    <div class="col-md-3">
                                                        <div class="mb-3">
                                                            <label for="com_id" class="col-form-label">Company Name <span
                                                                    class="text-danger">*</span></label>
                                                            <?php
                                                            if (isset($_SESSION['c_id'])) {
                                                                $qry_branch = "SELECT * FROM tbl_company_black WHERE id='" . $_SESSION['c_id'] . "' ORDER BY id ASC";
                                                            } elseif (isset($_SESSION['em_id'])) {
                                                                $qry_branch = "SELECT * FROM tbl_company_black WHERE id='" . $_SESSION['emp_com'] . "' ORDER BY id ASC";
                                                            } elseif (isset($_SESSION['aid'])) {
                                                                // Admin can view all companies
                                                                $qry_branch = "SELECT * FROM tbl_company_black ORDER BY id ASC";
                                                            } else {
                                                                $qry_branch = "SELECT * FROM tbl_company_black ORDER BY id ASC";
                                                            }

                                                            $result = $ai_db->aiGetQueryObj($qry_branch);

                                                            $selectedid = isset($_SESSION['c_id'])
                                                                ? $_SESSION['c_id']
                                                                : (isset($_SESSION['emp_com']) ? $_SESSION['emp_com'] : null);

                                                            // Set disabled attribute conditionally (not disabled for admin)
                                                            $dropdown_disabled = isset($_SESSION['emp_com']) && !isset($_SESSION['aid']) ? 'disabled' : '';
                                                            ?>

                                                            <select class="form-control" id="com_id" name="com_id" <?php echo $dropdown_disabled; ?>>
                                                                <option value="">Select company</option>
                                                                <?php
                                                                foreach ($result as $row_company) {
                                                                    $selected = ($row_company->id == $selectedid) ? 'selected' : '';
                                                                    echo '<option value="' . $row_company->id . '" ' . $selected . '>' . $row_company->company_name . '</option>';
                                                                }
                                                                ?>
                                                            </select>

                                                            <input type="hidden" id="com_id" name="com_id" value="<?php echo $selectedid; ?>">

                                                        </div>
                                                    </div>


                                                    <div class="col-md-3">
                                                        <label for="party_name" class="col-form-label">Client Name <span
                                                                class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" id="party_name" name="party_name"
                                                            value="<?= htmlspecialchars($row[0]->party_name) ?>"
                                                            placeholder="Enter Your Client Name" required>
                                                        <div class="invalid-feedback">Please enter a client name.</div>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <label for="address" class="col-form-label">Address <span
                                                                class="text-danger">*</span></label>
                                                        <textarea class="form-control" id="address" name="address" rows="1"
                                                            placeholder="Enter Address"
                                                            required><?= htmlspecialchars($row[0]->address) ?></textarea>
                                                        <div class="invalid-feedback">Please enter an address.</div>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <label class="col-form-label">Pincode <span
                                                                class="text-danger">*</span></label>
                                                        <input class="form-control" id="pincode" name="pincode" type="text"
                                                            maxlength="6" value="<?php echo $row[0]->pincode; ?>" required
                                                            onchange="fetchLocation(this.value)" placeholder="Enter Pincode No">
                                                        <div class="invalid-feedback">Please enter a valid pincode.</div>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <label class="col-form-label">City <span
                                                                class="text-danger">*</span></label>
                                                        <input class="form-control" id="city" name="city" type="text" required
                                                            readonly placeholder="Enter City" value="<?php echo $row[0]->city; ?>">
                                                        <div class="invalid-feedback">City will be auto-filled based on Pincode.
                                                        </div>
                                                    </div>

                                                    <input class="form-control" id="state" name="state" type="hidden" required
                                                        readonly placeholder="Enter State" value="<?php echo $row[0]->state; ?>">

                                                    <div class="col-md-3">
                                                        <label class="col-form-label">Phone No <span
                                                                class="text-danger">*</span></label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <select class="form-control" id="countrycode" name="countrycode"
                                                                    data-parsley-required="true">
                                                                    <option value="+91">🇮🇳 +91</option>
                                                                </select>
                                                            </div>
                                                            <input type="tel" class="form-control" id="mobile_no" name="mobile_no"
                                                                placeholder="Enter Mobile Number" maxlength="10" pattern="[0-9]{10}"
                                                                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);"
                                                                value="<?php echo $row[0]->mobile_no; ?>" required>
                                                            <div class="invalid-feedback">Please enter a valid 10-digit phone
                                                                number.</div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <label for="email" class="col-form-label">E-mail Address <span
                                                                class="text-danger">*</span></label>
                                                        <input type="email" class="form-control" id="email" name="email"
                                                            value="<?= htmlspecialchars($row[0]->email) ?>"
                                                            placeholder="Enter E-mail Address" required>
                                                        <div class="invalid-feedback">Please enter a valid email address.</div>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <label for="party_status" class="col-form-label">Party Status <span
                                                                class="text-danger">*</span></label>
                                                        <select class="form-control" id="party_status" name="party_status" required>
                                                            <option value="">-- Select Party Status --</option>
                                                            <option value="Sell"
                                                                <?= isset($row[0]->party_status) && $row[0]->party_status == "Sell" ? "selected" : "" ?>>
                                                                Sell</option>
                                                            <option value="Buy"
                                                                <?= isset($row[0]->party_status) && $row[0]->party_status == "Buy" ? "selected" : "" ?>>
                                                                Buy</option>
                                                        </select>
                                                        <div class="invalid-feedback">Please select a party status.</div>
                                                    </div>

                                                    <div class="col-md-12 d-flex justify-content-end mt-3">
                                                        <button type="submit" name="btn_submit" id="btn_submit"
                                                            class="btn btn-primary me-2" onclick="validatePasswords(event)">
                                                            Submit
                                                        </button>
                                                        <a href="<?= htmlspecialchars(ADMIN_URL . $pageUrl) ?>"
                                                            class="btn btn-warning">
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
                                                    <i class="fa fa-table"></i> List of <?php echo $page_nm; ?>
                                                </p>
                                                <a href="<?php echo ADMIN_URL . $pageUrl . '?mode=add'; ?>"
                                                    class="btn btn-success btn-sm" title="Add New">
                                                    <i class="fa-solid fa-plus"></i>
                                                </a>
                                                <!-- <?php
                                                        if ($add_status == 1) {
                                                            if ($_REQUEST['mode'] != 'add') { ?>
                                                        <a href="<?php echo ADMIN_URL . $pageUrl . '?mode=add'; ?>"
                                                            class="btn btn-success btn-sm" title="Add New">
                                                            <i class="fa-solid fa-plus"></i>
                                                        </a>
                                                <?php }
                                                        } ?> -->
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive custom-scrollbar">
                                                <table class="table table-striped table-hover table-bordered " id="example">
                                                    <thead class="thead-dark">
                                                        <tr>
                                                            <th>Sr No</th>
                                                            <th>Company Name</th>
                                                            <th>Client Name</th>
                                                            <th>E-mail</th>
                                                            <th>Phone</th>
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
                                                                    <td><?php echo $ai_core->aiGetValue(DB_PREFIX . "company_black", "company_name", "id", $row->com_id); ?>
                                                                    </td>
                                                                    <td><?php echo $row->party_name; ?></td>
                                                                    <td><?php echo $row->email; ?></td>
                                                                    <td><?php echo $row->mobile_no; ?></td>
                                                                    <td>
                                                                        <a href="<?php echo $pageUrl . '?mode=edit&id=' . $row->id; ?>"
                                                                            class="btn btn-primary btn-sm" title="Edit">
                                                                            <i class="fa-solid fa-pencil"></i>
                                                                        </a>
                                                                        <a href="<?php echo $pageUrl . '?mode=delete&id=' . $row->id; ?>"
                                                                            class="btn btn-danger btn-sm delete_check" title="Delete">
                                                                            <i class="fa-solid fa-trash"></i>
                                                                        </a>
                                                                    </td>
                                                                </tr>
                                                            <?php
                                                            }
                                                        } else {
                                                            ?>
                                                            <tr>
                                                                <td colspan="7" class="text-center">No Records Found</td>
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




            <style>
                .dataTables_filter {
                    margin: 50px -35px 0px 0px;
                }
            </style>

        </body>

        </html>
<?php
    } else {
        $ai_core->aiGoPage("dashboard.php");
    }
}

?>