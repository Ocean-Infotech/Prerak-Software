<?php
include('root/config.php');

$ManageStudentqry1 = "SELECT * FROM tbl_role_permissions WHERE role_id='" . $_SESSION['role_id'] . "' AND module_key='company'";
$menuresultreu1 = $ai_db->aiGetQueryObj($ManageStudentqry1);


if (is_array($menuresultreu1) && count($menuresultreu1) > 0) {
    if ($menuresultreu1[0]->can_read == "1") {
        $page_nm = "Company";
        $pageUrl = "company.php";
        $msgurl = "company.php?mode=add";
        $imageUrl = "assets/company_logo/";


        if ($_GET['mode'] != '') {

            $id = (int) $_REQUEST['id'];

            if (isset($_POST['btn_submit'])) {

                $gstin = $_POST['gstin'];
                $company_name = $_POST['company_name'];
                $image = $_POST['image'];
                $role_id = $_POST['role_id'];
                $owner_name = $_POST['owner_name'];
                $email = $_POST['email'];
                $phone = $_POST['phone'];
                $address1 = $_POST['address1'];
                $pincode = $_POST['pincode'];
                $city = $_POST['city'];
                $state = $_POST['state'];
                $cm_password = $_POST['cm_password'];
                $password = md5($_POST['password']);
                $image_path = $ai_core->aiUpload($_FILES['cover_image'], $imageUrl, 'image', $_POST['old_file_name']);


                $status = "Active";

                if ($_POST['mode'] == 'add') {
                    $check_query = "SELECT * FROM tbl_company WHERE email = '$email' OR phone = '$phone'";
                    $check_result = $ai_db->aiGetQueryObj($check_query);
                    if (count($check_result) > 0) {
                        $ai_core->aiGoPage($msgurl . "?msg=4");
                        exit;
                    }
                }

                if ($_POST['id'] == '' && $_POST['mode'] == 'add') {
                    $query = "INSERT INTO tbl_company SET 
                        gstin='" . $gstin . "',
                        company_name='" . $company_name . "',
                          image='" . $image_path . "',
                          role_id='" . $role_id . "',
                        owner_name='" . $owner_name . "',
                        email='" . $email . "',
                        phone='" . $phone . "',
                        address1='" . $address1 . "',
                        pincode='" . $pincode . "',
                        city='" . $city . "',
                        state='" . $state . "',
                        cm_password='" . $cm_password . "',
                        password='" . $password . "',
                        status='" . $status . "'";

                    $count_query = "SELECT COUNT(*) AS company_count FROM tbl_company";
                    $count_result = $ai_db->aiGetQueryObj($count_query);

                    if ($count_result[0]->company_count >= 3) {
                        $ai_core->aiGoPage($pageUrl . "?msg=5");
                    }

                    $ai_db->aiQuery($query);
                    $ai_core->aiGoPage($pageUrl . "?msg=1");
                }
            }

            if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {
                $update_query = "UPDATE tbl_company SET 
                    gstin='" . $gstin . "',
                    company_name='" . $company_name . "',
                      image='" . $image_path . "',
                      role_id='" . $role_id . "', 
                    owner_name='" . $owner_name . "',
                    email='" . $email . "',
                    phone='" . $phone . "',
                    address1='" . $address1 . "',
                    pincode='" . $pincode . "',
                    city='" . $city . "',
                    state='" . $state . "',
                    cm_password='" . $cm_password . "',
                    password='" . $password . "',
                    status='" . $status . "' WHERE id=" . $id;

                $ai_db->aiQuery($update_query);
                $ai_core->aiGoPage($pageUrl . "?msg=2");
            }

            // delete record
            if ($_GET['mode'] == 'delete' && $id != '') {
                $image_name = $ai_core->aiGetValue("tbl_company", 'image', 'id', $id);
                $ai_core->aiDelete($imageUrl . $image_name);
                $qry_del_su = "DELETE from tbl_company WHERE id=" . $id;
                $ai_db->aiQuery($qry_del_su);

                $ai_core->aiGoPage($pageUrl . "?msg=3");
            }

            if ($_GET['id'] != '' && $_GET['mode'] == 'Active') {
                $editqry2 = "UPDATE tbl_company SET 
                        status='Active'
                        WHERE id=" . $id;

                $ai_db->aiQuery($editqry2);
                $ai_core->aiGoPage($pageUrl . "?msg=2");
            }
            // recored status deactive to active update code 
            if ($_GET['id'] != '' && $_GET['mode'] == 'Deactive') {
                $editqry2 = "UPDATE tbl_company SET 
                        status='Deactive'
                        WHERE id=" . $id;

                $ai_db->aiQuery($editqry2);
                $ai_core->aiGoPage($pageUrl . "?msg=2");
            }
            // get data for edit
            if ($id != '') {
                $qry = "SELECT * FROM tbl_company WHERE id=" . $id;
                $row = $ai_db->aiGetQueryObj($qry);
            }
        } else {
            // select all record
            $qry = "SELECT * FROM tbl_company ORDER BY id ASC";
            $result = $ai_db->aiGetQueryObj($qry);
        }

        $ManageStudentqry2 = "SELECT * FROM tbl_role_permissions WHERE role_id='" . $_SESSION['role_id'] . "' AND module_key='company'";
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
                                                        <label class="col-sm-12 col-form-label">GSTIN </label>
                                                        <input class="form-control" id="gstin" name="gstin" type="text"
                                                            value="<?php echo $row[0]->gstin; ?>" placeholder="Enter GSTIN"
                                                            maxlength="15" style="text-transform: uppercase;"
                                                            oninput="validateGSTIN()">
                                                        <small id="gstin-error" class="text-danger" style="display: none;">Please
                                                            enter a valid GSTIN in the format: XXLLLLL0000X0X.</small>
                                                        <div class="invalid-feedback">GSTIN is required.</div>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <label class="col-sm-12 col-form-label">Your Company Name <span
                                                                class="text-danger">*</span></label>
                                                        <input class="form-control" id="company_name" name="company_name"
                                                            type="text" required value="<?php echo $row[0]->company_name; ?>"
                                                            placeholder="Enter Your Company Name">
                                                        <div class="invalid-feedback">Company name is required.</div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label for="cover_image" class="col-sm-12 col-form-label">Company Logo  <span class="text-danger">Logo Size = 102x40 px</span> </label>
                                                        <div class="col-sm-10">
                                                            <input type="file" class="form-control" name="cover_image" id="cover_image" <?php if ($_GET['mode'] == 'add') echo 'data-parsley-required="false"'; ?> />
                                                            <?php if (!empty($row[0]->image)) { ?>
                                                                <img src="<?php echo htmlspecialchars($imageUrl . $row[0]->image); ?>" width="200" />
                                                            <?php } ?>
                                                            <input type="hidden" name="old_file_name" id="old_file_name" value="<?php echo htmlspecialchars($row[0]->image); ?>" />
                                                        </div>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <label for="role_id" class="col-form-label">Company Role <span
                                                                class="text-danger">*</span></label>
                                                        <select class="form-control" id="role_id" name="role_id"
                                                            data-parsley-required="true" <?php if ($_REQUEST['mode'] == "view") { ?>
                                                            disabled <?php } ?> required>
                                                            <option value="">Select Role</option>
                                                            <?php
                                                            $qrys = "SELECT * FROM tbl_user_roles  ORDER BY id ASC";
                                                            $rows = $ai_db->aiGetQueryObj($qrys);
                                                            foreach ($rows as $mcrow) {
                                                            ?>
                                                                <option <?php if ($row[0]->role_id == $mcrow->id) { ?> selected
                                                                    <?php } ?> value="<?php echo $mcrow->id; ?>">
                                                                    <?php echo $mcrow->role_name; ?>
                                                                </option>
                                                            <?php } ?>
                                                        </select>

                                                        <div class="invalid-feedback">Please select a company.</div>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <label class="col-sm-12 col-form-label">Full Name <span
                                                                class="text-danger">*</span></label>
                                                        <input class="form-control" id="owner_name" name="owner_name" type="text"
                                                            required value="<?php echo $row[0]->owner_name; ?>"
                                                            placeholder="Enter Full Name">
                                                        <div class="invalid-feedback">Full name is required.</div>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <label class="col-sm-12 col-form-label">E-mail Address <span
                                                                class="text-danger">*</span></label>
                                                        <input class="form-control" id="email" name="email" type="email" required
                                                            value="<?php echo $row[0]->email; ?>"
                                                            placeholder="Enter E-mail Address">
                                                        <div class="invalid-feedback">Valid email is required.</div>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <label class="col-form-label">Phone No <span
                                                                class="text-danger">*</span></label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <select class="form-control" id="countrycode" name="countrycode"
                                                                    required>
                                                                    <option value="+91">🇮🇳 +91</option>
                                                                </select>
                                                            </div>
                                                            <input type="number" class="form-control" id="phone" name="phone"
                                                                placeholder="Enter Mobile Number" maxlength="10"
                                                                oninput="validatePhoneNumber(this)"
                                                                value="<?php echo $row[0]->phone; ?>" required>
                                                            <div class="invalid-feedback">Valid phone number is required.</div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <label class="col-sm-12 col-form-label">Address <span
                                                                class="text-danger">*</span></label>
                                                        <textarea class="form-control" id="address1" name="address1" rows="1"
                                                            required
                                                            placeholder="Enter Address"><?php echo $row[0]->address1; ?></textarea>
                                                        <div class="invalid-feedback">Address is required.</div>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <label class="col-sm-12 col-form-label">Pincode <span
                                                                class="text-danger">*</span></label>
                                                        <input class="form-control" id="pincode" name="pincode" type="number"
                                                            maxlength="6" required value="<?php echo $row[0]->pincode; ?>"
                                                            onchange="fetchLocation(this.value)" placeholder="Enter Pincode No">
                                                        <small id="pincode-error" class="text-danger" style="display: none;">Please
                                                            enter a valid pincode.</small>
                                                        <div class="invalid-feedback">Please enter a valid pincode.</div>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <label class="col-sm-12 col-form-label">City <span
                                                                class="text-danger">*</span></label>
                                                        <input class="form-control" id="city" name="city" type="text" required
                                                            readonly placeholder="Enter City" value="<?php echo $row[0]->city; ?>">
                                                        <div class="invalid-feedback">City is required.</div>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <label class="col-sm-12 col-form-label">State <span
                                                                class="text-danger">*</span></label>
                                                        <input class="form-control" id="state" name="state" type="text" required
                                                            readonly placeholder="Enter State"
                                                            value="<?php echo $row[0]->state; ?>">
                                                        <div class="invalid-feedback">State is required.</div>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <label class="col-sm-12 col-form-label">Password <span
                                                                class="text-danger">*</span></label>
                                                        <input class="form-control" type="password" id="password" name="password"
                                                            placeholder="Enter Your Password" required
                                                            value="<?php echo $row[0]->cm_password; ?>">
                                                        <div class="show-hide">
                                                            <span class="show"
                                                                onclick="togglePasswordVisibility('password')"></span>
                                                        </div>
                                                        <div class="invalid-feedback">Password is required.</div>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <label class="col-sm-12 col-form-label">Confirm Password <span
                                                                class="text-danger">*</span></label>
                                                        <input class="form-control" type="password" id="cm_password"
                                                            name="cm_password" placeholder="Enter Confirm Password" required
                                                            value="<?php echo $row[0]->cm_password; ?>">
                                                        <div class="show-hide">
                                                            <span class="show"
                                                                onclick="togglePasswordVisibility('cm_password')"></span>
                                                        </div>
                                                        <small id="password-error" class="text-danger"
                                                            style="display: none;">Passwords do not match.</small>
                                                        <div class="invalid-feedback">Confirm password is required.</div>
                                                    </div>

                                                    <div class="form-group row mt-3">
                                                        <div class="col-12 d-flex justify-content-end">
                                                            <button type="submit" name="btn_submit" id="btn_submit"
                                                                class="btn btn-primary me-2" onclick="validatePasswords(event)">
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
                            <?php } else {
                            ?>
                                <div class="col-sm-12">
                                    <div class="card">
                                        <div class="card-header pb-0 card-no-border">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <p>
                                                    <i class="fa fa-table"></i> List of Company
                                                </p>
                                                <?php if ($add_status == 1) {
                                                    $totalRecords = 3;
                                                    if ($_REQUEST['mode'] != 'add' && COUNT($result) <  $totalRecords) {
                                                ?>
                                                        <a href="<?php echo ADMIN_URL . $pageUrl . '?mode=add'; ?>"
                                                            class="btn btn-success btn-sm" title="Add New">
                                                            <i class="fa-solid fa-plus"></i>
                                                        </a>
                                                <?php }
                                                }
                                                ?>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive custom-scrollbar">
                                                <table class="table table-striped table-hover table-bordered" id="company-list">
                                                    <thead class="thead-dark">
                                                        <tr>
                                                            <th>Sr No</th>
                                                            <th>Company Name</th>
                                                            <th>Owner Name</th>
                                                            <th>E-mail</th>
                                                            <th>Phone</th>
                                                            <?php if ($edit_status == 1) { ?>
                                                                <th>Status</th>
                                                            <?php } ?>
                                                            <th>Last Update</th>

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
                                                                    <td><?php echo $row->company_name; ?></td>
                                                                    <td><?php echo $row->owner_name; ?></td>
                                                                    <td><?php echo $row->email; ?></td>
                                                                    <td><?php echo $row->phone; ?></td>
                                                                    <td><?php
                                                                        if ($edit_status == 1) {
                                                                            if ($row->status == 'Active') {
                                                                        ?>
                                                                                <a href="<?php echo $pageUrl . "?mode=Deactive&id=" . $row->id . ""; ?>"
                                                                                    class="btn btn-raised btn-danger square btn-min-width mr-1 mb-1">Deactive</a>
                                                                            <?php } else { ?>
                                                                                <a href="<?php echo $pageUrl . "?mode=Active&id=" . $row->id . ""; ?>"
                                                                                    class="btn btn-raised btn-success square btn-min-width mr-1 mb-1">Active</a>
                                                                        <?php }
                                                                        } ?>
                                                                    </td>
                                                                    <td><?php echo date("d-m-Y g:i A", strtotime($row->last_update)); ?>
                                                                    </td>

                                                                    <td>

                                                                        <!-- Action Buttons -->
                                                                        <div class="">
                                                                            <?php  if ($edit_status == 1) { ?>
                                                                            <a href="<?php echo $pageUrl . '?mode=edit&id=' . $row->id; ?>"
                                                                                class="btn btn-primary btn-sm" title="Edit">
                                                                                <i class="fa-solid fa-pencil"></i>
                                                                            </a>
                                                                            <?php }
                                                                            if($delete_status == 1){
                                                                            ?>
                                                                            <!--<a href="<?php //echo $pageUrl . '?mode=delete&id=' . $row->id; ?>"-->
                                                                            <!--    class="btn btn-danger btn-sm delete_check" title="Delete">-->
                                                                            <!--    <i class="fa-solid fa-trash"></i>-->
                                                                            <!--</a>-->
                                                                            <?php } ?>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            <?php
                                                            }
                                                        } else {
                                                            ?>
                                                            <tr>
                                                                <td colspan="8" class="text-center">No Records Found</td>
                                                            </tr>
                                                        <?php } ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                            <?php } ?>
                        </div>
                    </div>
                    <!-- footer start-->
                    <?php include "include/footer.php"; ?>
                </div>
            </div>
            <?php include "include/js.php"; ?>

            <?php include "include/extrajs.php"; ?>

            <?php include "include/msg.php"; ?>

            <script>
                function togglePasswordVisibility(id) {
                    var passwordField = document.getElementById(id);
                    var passwordFieldType = passwordField.type;
                    var eyeIcon = document.querySelector(`#${id} + .show-hide .show i`);

                    if (passwordFieldType === "password") {
                        passwordField.type = "text";
                        eyeIcon.classList.remove('fa-eye');
                        eyeIcon.classList.add('fa-eye-slash');
                    } else {
                        passwordField.type = "password";
                        eyeIcon.classList.remove('fa-eye-slash');
                        eyeIcon.classList.add('fa-eye');
                    }
                }
            </script>

        </body>

        </html>
<?php
    } else {

        $ai_core->aiGoPage("dashboard.php");
    }
}



?>