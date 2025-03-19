<?php
include('root/config.php');

$ManageStudentqry1 = "SELECT * FROM tbl_role_permissions WHERE role_id='" . $_SESSION['role_id'] . "' AND module_key='purchase_quotation'";
$menuresultreu1 = $ai_db->aiGetQueryObj($ManageStudentqry1);


if (is_array($menuresultreu1) && count($menuresultreu1) > 0) {
    if ($menuresultreu1[0]->can_read == "1") {
        $page_nm = "Purchase Quotation";
        $pageUrl = "purchase_quotation.php";
        $pageUrl1 = "quotation_pdf";
        
//         ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

        if ($_GET['mode'] != '') {
            $id = (int) $_REQUEST['id'];

            if (isset($_POST['btn_submit'])) {
                $com_id = $_POST['com_id'];
                $vendor_id = $_POST['vendor_id'];
                $address = $_POST['address'];
                $quotation_no = $_POST['quotation_no'];
                $order_no = $_POST['order_no'];
                $date = $_POST['date'];
                $date1 = $_POST['bill_date'];
                $rca_no = $_POST['rca_no'];
                $state = $_POST['state'];
                $gst_in_no = $_POST['gst_in_no'];
                $sgst = $_POST['sgst'];
                $cgst = $_POST['cgst'];
                $total = $_POST['total'];
                $description = $_POST['description'];
                $hsn_code = $_POST['hsn_code'];
                $rate = $_POST['rate'];
                $term_con = $_POST['term_con'];
                // $gst_rate = $_POST['gst_rate'];
                $quantity = $_POST['quantity'];
                $net_amount = $_POST['net_amount'];
                $grand_total = $_POST['grand_total'];
                $status = "Pending";




                if ($_POST['id'] != '' && $_POST['mode'] == 'purchase_order') {
                    $add_qry = "INSERT INTO tbl_purchase_order SET 
                com_id='" . $com_id . "',
                vendor_id='" . $vendor_id . "',
                address='" . $address . "',
                order_no='" . $order_no . "',
                date='" . $date . "',
                rca_no='" . $rca_no . "',
                state='" . $state . "',
                gst_in_no='" . $gst_in_no . "',
                sgst='" . $sgst . "',   
                term_con='" . $term_con . "',   
                cgst='" . $cgst . "',
                total='" . $total . "',
                grand_total='" . $grand_total . "',
                status='" . $status . "'";
                    $ai_db->aiQuery($add_qry);

                    $last_id = $ai_db->aiLastInsert();

                    if ($last_id != "") {
                        $des = isset($_POST['description']) && is_array($_POST['description']) ? $_POST['description'] : [];
                        $count = count($des);


                        for ($i = 0; $i < count($description); $i++) {
                            $desc = $description[$i];
                            $hsn = $hsn_code[$i];
                            $rate_val = $rate[$i];
                            $gst_rate = $_POST['gst_rate'][$i];
                            $qty = $quantity[$i];
                            $net_amt = $net_amount[$i];


                            $query_pro = "INSERT INTO tbl_purchase_order_product SET 
                    vendor_id = '" . $last_id . "',
                    description = '" . $desc . "',
                    hsn_code = '" . $hsn . "',
                    rate = '" . $rate_val . "',
                    gst_rate = '" . $gst_rate . "',
                    quantity = '" . $qty . "',
                    net_amount = '" . $net_amt . "'";

                            $ai_db->aiQuery($query_pro);
                        }

                        $editqry = "UPDATE tbl_purchase_quotation SET status='Created' WHERE id='" . $_POST['id'] . "'";
                        $ai_db->aiQuery($editqry);
                    }

                    $ai_core->aiGoPage($pageUrl . "?msg=6");
                }



                if ($_POST['id'] == '' && $_POST['mode'] == 'add') {
                    $query = "INSERT INTO tbl_purchase_quotation SET 
                com_id='" . $com_id . "',
                vendor_id='" . $vendor_id . "',
                address='" . $address . "',
                quotation_no='" . $quotation_no . "',
                date='" . $date . "',
                rca_no='" . $rca_no . "',
                state='" . $state . "',
                gst_in_no='" . $gst_in_no . "',
                sgst='" . $sgst . "',   
                term_con='" . $term_con . "',   
                cgst='" . $cgst . "',
                total='" . $total . "',
                grand_total='" . $grand_total . "',
                status='" . $status . "'";
                    $ai_db->aiQuery($query);

                    $last_id = $ai_db->aiLastInsert();

                    for ($i = 0; $i < count($description); $i++) {
                        $desc = $description[$i];
                        $hsn = $hsn_code[$i];
                        $rate_val = $rate[$i];
                        $gst_rate = $_POST['gst_rate'][$i];
                        $qty = $quantity[$i];
                        $net_amt = $net_amount[$i];


                        $query_pro = "INSERT INTO tbl_purchase_quotation_product SET 
                    vendor_id = '" . $last_id . "',
                    description = '" . $desc . "',
                    hsn_code = '" . $hsn . "',
                    rate = '" . $rate_val . "',
                    gst_rate = '" . $gst_rate . "',
                    quantity = '" . $qty . "',
                    net_amount = '" . $net_amt . "'";

                        $ai_db->aiQuery($query_pro);
                    }

                    $ai_core->aiGoPage($pageUrl . "?msg=1");
                }
            }


            if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {
                $update_query = "UPDATE tbl_purchase_quotation SET 
            com_id='" . $com_id . "',
            vendor_id='" . $vendor_id . "',
            address='" . $address . "',
            quotation_no='" . $quotation_no . "',
            date='" . $date . "',
            rca_no='" . $rca_no . "',
            state='" . $state . "',
            term_con='" . $term_con . "',   
            gst_in_no='" . $gst_in_no . "',
            sgst='" . $sgst . "',
            cgst='" . $cgst . "',
            total='" . $total . "',
            grand_total='" . $grand_total . "',
            status='" . $status . "' WHERE id=" . $id;
                $ai_db->aiQuery($update_query);



                // Insert updated product details
                for ($i = 0; $i < count($description); $i++) {
                    $desc = $description[$i];
                    $hsn = $hsn_code[$i];
                    $rate_val = $rate[$i];
                    $gst_rate = $_POST['gst_rate'][$i];
                    $qty = $quantity[$i];
                    $net_amt = $net_amount[$i];
                    $new_pro_id = @$_POST['new_pro_id'][$i];

                    if ($new_pro_id == "") {
                        $insert_product_query = "INSERT INTO tbl_purchase_quotation_product SET 
                            vendor_id = '" . $id . "',
                            description = '" . $desc . "',
                            hsn_code = '" . $hsn . "',
                            rate = '" . $rate_val . "',
                            gst_rate = '" . $gst_rate . "',
                            quantity = '" . $qty . "',
                            net_amount = '" . $net_amt . "'";
                        $ai_db->aiQuery($insert_product_query);
                    } else {
                        $pro_query = "UPDATE tbl_purchase_quotation_product SET
                            description = '" . $desc . "',
                            hsn_code = '" . $hsn . "',
                            rate = '" . $rate_val . "',
                            gst_rate = '" . $gst_rate . "',
                            quantity = '" . $qty . "',
                            net_amount = '" . $net_amt . "' where id='" . $new_pro_id . "'";
                        $ai_db->aiQuery($pro_query);
                    }
                }

                // Redirect after success
                $ai_core->aiGoPage($pageUrl . "?msg=2");
            }


            // delete record
            if ($_GET['mode'] == 'delete' && $id != '') {
                $qry_del_su = "DELETE from tbl_purchase_quotation WHERE id=" . $id;
                $ai_db->aiQuery($qry_del_su);

                $qry_procut_del = "DELETE from tbl_purchase_quotation_product WHERE vendor_id=" . $id;
                $ai_db->aiQuery($qry_procut_del);

                $ai_core->aiGoPage($pageUrl . "?msg=3");
            }

            if ($_GET['id'] != '' && $_GET['mode'] == 'Active') {
                $editqry2 = "UPDATE tbl_purchase_quotation SET 
                status='Active'
                WHERE id=" . $id;

                $ai_db->aiQuery($editqry2);
                $ai_core->aiGoPage($pageUrl . "?msg=2");
            }
            // recored status deactive to active update code 
            if ($_GET['id'] != '' && $_GET['mode'] == 'Deactive') {
                $editqry2 = "UPDATE tbl_purchase_quotation SET 
                status='Deactive'
                WHERE id=" . $id;

                $ai_db->aiQuery($editqry2);
                $ai_core->aiGoPage($pageUrl . "?msg=2");
            }
            // get data for edit
            if ($id != '') {
                $qry = "SELECT * FROM tbl_purchase_quotation WHERE id=" . $id;
                $row = $ai_db->aiGetQueryObj($qry);
            }
        } else {
            if (isset($_SESSION['c_id'])) {
                $quotation_query = "SELECT * FROM tbl_purchase_quotation WHERE com_id='" . $_SESSION['c_id'] . "'   ORDER BY id ASC";
            } else {
                $quotation_query = "SELECT * FROM tbl_purchase_quotation ORDER BY id ASC";
            }
            $result_qq = $ai_db->aiGetQueryObj($quotation_query);
        }

        $quotation = "SELECT * FROM tbl_purchase_quotation ORDER BY id DESC";
        $result = $ai_db->aiGetQueryObj($quotation);

        $quotation_id = $result[0]->id;
        $quotation_no = str_pad($quotation_id + 1, 3, 0, STR_PAD_LEFT);
        $number = 'QN-' . $quotation_no;
        $validation = "data-parsley-required='true'";


        // order no create 

        $quotation_order = "SELECT * FROM tbl_purchase_order ORDER BY id DESC";
        $result_order = $ai_db->aiGetQueryObj($quotation_order);

        $order_id = $result_order[0]->id;
        $order_no = str_pad($order_id + 1, 3, 0, STR_PAD_LEFT);
        $number_on = 'ON-' . $order_no;
        $validation = "data-parsley-required='true'";

        $ManageStudentqry2 = "SELECT * FROM tbl_role_permissions WHERE role_id='" . $_SESSION['role_id'] . "' AND module_key='purchase_quotation'";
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

            <style>
                .fixed-width-label {
                    width: 120px;
                    /* Adjust width as needed */
                    text-align: right;
                }
            </style>

            <?php include "include/css.php"; ?>
            
            <script src="<?php ADMIN_URL; ?>ckeditor/ckeditor.js"></script>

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
                                        <?php if($_REQUEST['mode'] == "purchase_order"){ ?>  
                                        <h3>Purchase Order</h3>
                                        <?php }else{ ?>
                                        <h3><?php echo $page_nm; ?></h3>
                                        <?php } ?>
                                    </div>
                                    <div class="col-5 d-none d-xl-block">
                                    </div>
                                    <div class="col-xl-3 col-sm-5 box-col-4">
                                        <ol class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="dashboard">
                                                    <i class="fa-solid fa-house"></i>
                                                </a></li>
                                            <?php if($_REQUEST['mode'] == "purchase_order"){ ?>    
                                            <li class="breadcrumb-item">Purchase Order</li>
                                            <?php }else{ ?>
                                            <li class="breadcrumb-item"><?php echo $page_nm; ?></li>
                                            <?php } ?>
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
                                                    <input type="hidden" name="db_vendor_id" id="db_vendor_id"
                                                        value="<?php echo $row[0]->vendor_id; ?>" />
                                                    <div class="col-md-3">
                                                        <label for="Company name" class="col-form-label">Company Name</label>
                                                        <select class="form-control" name="com_id" id="com_id" required="">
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
                                                        <label for="vendor" class="col-form-label">Vendor Name</label>
                                                        <select class="form-control" id="vendor" name="vendor_id" required="">
                                                            <option value="">Select Vendor Name</option>
                                                        </select>
                                                    </div>
                                                    <?php
                                                    if ($_REQUEST['mode'] != 'purchase_order') {
                                                    ?>
                                                        <div class="col-md-3">
                                                            <label for="quotation_no" class="col-form-label">Quotation No</label>
                                                            <input class="form-control" id="quotation_no" name="quotation_no"
                                                                type="text" required="" readonly value="<?php
                                                                                                        if (isset($row) && isset($row[0]->quotation_no)) {
                                                                                                            echo $row[0]->quotation_no;
                                                                                                        } else {
                                                                                                            echo isset($number) ? $number : '';
                                                                                                        }
                                                                                                        ?>" placeholder="Enter Quotation No">

                                                            <div class="invalid-feedback">Please enter a valid Quotation No.</div>
                                                        </div>

                                                    <?php } elseif ($_REQUEST['mode'] != '') {
                                                    ?>
                                                        <div class="col-md-3">
                                                            <label for="quotation_no" class="col-form-label">Order No</label>
                                                            <input class="form-control" id="order_no" name="order_no" type="text"
                                                                required="" readonly value="<?php
                                                                                            if (isset($row) && isset($row[0]->order_no)) {
                                                                                                echo $row[0]->order_no;
                                                                                            } else {
                                                                                                echo isset($number_on) ? $number_on : '';
                                                                                            }
                                                                                            ?>" placeholder="Enter Quotation No">

                                                            <div class="invalid-feedback">Please enter a valid Quotation No.</div>
                                                        </div>


                                                    <?php } ?>

                                                    <div class="col-md-3">
                                                        <label for="address" class="col-form-label">Address</label>
                                                        <textarea class="form-control" id="address" name="address" rows="1"
                                                            required=""
                                                            placeholder="Enter Address"><?php echo isset($row[0]->address) ? $row[0]->address : ''; ?></textarea>
                                                        <div class="invalid-feedback">Please enter a valid Address.</div>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <label for="state" class="col-form-label">State</label>
                                                        <input type="text" class="form-control" id="state" name="state" required=""
                                                            list="states"
                                                            value="<?php echo isset($row[0]->state) ? $row[0]->state : ''; ?>" />
                                                        <datalist id="states">
                                                            <option value="Gujarat">
                                                        </datalist>
                                                        <div class="invalid-feedback">Please select a valid State.</div>
                                                    </div>



                                                    <div class="col-md-3">
                                                        <label for="rca" class="col-form-label">RCA</label>
                                                        <select class="form-control" id="rca_no" name="rca_no" required="">
                                                            <option value="">Select RCA</option>
                                                            <option value="Yes"
                                                                <?php echo isset($row[0]->rca_no) && $row[0]->rca_no == "Yes" ? 'selected' : ''; ?>>
                                                                Yes</option>
                                                            <option value="No"
                                                                <?php echo !isset($row[0]->rca_no) || $row[0]->rca_no == "No" ? 'selected' : ''; ?>>
                                                                No</option>
                                                        </select>

                                                        <div class="invalid-feedback">Please enter a valid RCA.</div>
                                                    </div>



                                                    <div class="col-md-3">
                                                        <label for="date" class="col-form-label">Date</label>
                                                        <input class="form-control" id="date" name="date" type="date" required=""
                                                            value="<?php echo isset($row[0]->date) ? $row[0]->date : date('Y-m-d'); ?>">
                                                        <div class="invalid-feedback">Please select a valid Date.</div>
                                                    </div>

                                                    <div class="table-responsive custom-scrollbar">
                                                        <table class="table table-bordered">
                                                            <thead>
                                                                <tr>
                                                                    <th>Sr No</th>
                                                                    <th>Description</th>
                                                                    <th>HSN Code</th>
                                                                    <th>Rate</th>
                                                                    <th>Qty</th>
                                                                    <th>GST Rate</th>
                                                                    <th>Net Amount</th>
                                                                    <th>
                                                                        <button type="button"
                                                                            class="btn btn-primary btn-sm addMore">
                                                                            <i class="fa fa-plus" aria-hidden="true"></i>
                                                                        </button>
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                            <?php if ($_REQUEST['mode'] == "add") { ?>
                                                                <tbody id="productTable">
                                                                    <tr>
                                                                        <td>1</td>
                                                                        <td>
                                                                            <select class="description form-control" required="" name="description[]">
                                                                                <option value="">Select Product</option>
                                                                                <?php
                                                                                $qry_product = "SELECT * FROM tbl_product_details ORDER BY id ASC";
                                                                                $result_pro_details = $ai_db->aiGetQueryObj($qry_product);
                                                                                foreach ($result_pro_details as $row_pro) {
                                                                                    echo '<option value="' . $row_pro->id . '">' . $row_pro->product_name . '</option>';
                                                                                }
                                                                                ?>
                                                                            </select>
                                                                        </td>
                                                                        <td><input type="text" class="form-control hsn_code"
                                                                                name="hsn_code[]" readonly></td>
                                                                        <td><input type="number" class="form-control purchase_price"
                                                                                name="rate[]" readonly></td>
                                                                        <td><input type="number" class="form-control quantity"
                                                                                name="quantity[]" value=""  required="" placeholder="Qty"></td>

                                                                        <td>
                                                                            <select class="form-control gst_rate" name="gst_rate[]" required="">
                                                                                <option value="0">0%</option>
                                                                                <option value="5">5%</option>
                                                                                <option value="12">12%</option>
                                                                                <option value="18">18%</option>
                                                                                <option value="28">28%</option>
                                                                            </select>
                                                                        </td>
                                                                        <td><input type="text" class="form-control net_amount"
                                                                              required=""  name="net_amount[]" readonly></td>
                                                                        <td><button type="button" class="btn btn-danger removeRow"><i
                                                                                    class="fa fa-trash"></i></button></td>
                                                                    </tr>
                                                                </tbody>

                                                            <?php } else {  ?>
                                                                <?php
                                                                $qry_pro_tbl = "SELECT * FROM tbl_purchase_quotation_product WHERE vendor_id = " . $id;
                                                                $row_pro_tbl = $ai_db->aiGetQueryObj($qry_pro_tbl);
                                                                ?>

                                                                <tbody id="productTable">
                                                                    <?php 
                                                                    $i = 1;
                                                                    foreach ($row_pro_tbl as $mcrow) { 
                                                                    if($i = 1){
                                                                        $deleteRow = "";
                                                                    }else{
                                                                        $deleteRow = "deleteRow";
                                                                    }
                                                                    ?>
                                                                        <tr>
                                                                            <td><?php echo $i; ?></td>
                                                                            <input type="hidden" class="form-control" name="new_pro_id[]"
                                                                                value="<?php echo htmlspecialchars($mcrow->id); ?>">

                                                                            <td>
                                                                                <select class="description form-control"
                                                                                    name="description[]">
                                                                                    <option value="">Select Product</option>
                                                                                    <?php
                                                                                    $qry_product = "SELECT * FROM tbl_product_details";
                                                                                    $result_pro_details = $ai_db->aiGetQueryObj($qry_product);
                                                                                    foreach ($result_pro_details as $row_pro) {
                                                                                        $selected = ($row_pro->id == $mcrow->description) ? 'selected' : ''; // Set 'selected' if it matches
                                                                                        echo '<option value="' . $row_pro->id . '" ' . $selected . '>' . $row_pro->product_name . '</option>';
                                                                                    }
                                                                                    ?>
                                                                                </select>
                                                                            </td>


                                                                            <td>
                                                                                <input type="text" class="form-control hsn_code " name="hsn_code[]" value="<?php echo htmlspecialchars($mcrow->hsn_code); ?>" placeholder="HSN Code">
                                                                            </td>

                                                                            <td>
                                                                                <input type="number" class="form-control purchase_price" name="rate[]" value="<?php echo htmlspecialchars($mcrow->rate); ?>" placeholder="Rate">
                                                                            </td>

                                                                            <td>
                                                                                <input type="number" class="form-control" name="quantity[]"
                                                                                    value="<?php echo htmlspecialchars($mcrow->quantity); ?>"
                                                                                    placeholder="Qty" required="">
                                                                            </td>

                                                                            <?php
                                                                            $gst_rate = isset($mcrow->gst_rate) ? $mcrow->gst_rate : '';
                                                                            ?>
                                                                            <td>
                                                                                <select class="form-control gst_rate" name="gst_rate[]" required="">
                                                                                    <option value="0"
                                                                                        <?php echo $gst_rate == "0" ? 'selected' : ''; ?>>0%
                                                                                    </option>
                                                                                    <option value="5"
                                                                                        <?php echo $gst_rate == "5" ? 'selected' : ''; ?>>5%
                                                                                    </option>
                                                                                    <option value="12"
                                                                                        <?php echo $gst_rate == "12" ? 'selected' : ''; ?>>
                                                                                        12%</option>
                                                                                    <option value="18"
                                                                                        <?php echo $gst_rate == "18" ? 'selected' : ''; ?>>
                                                                                        18%</option>
                                                                                    <option value="28"
                                                                                        <?php echo $gst_rate == "28" ? 'selected' : ''; ?>>
                                                                                        28%</option>
                                                                                </select>
                                                                            </td>

                                                                            <td>
                                                                                <input type="text" class="form-control net_amount" required=""
                                                                                    value="<?php echo htmlspecialchars($mcrow->net_amount); ?>"
                                                                                    name="net_amount[]" placeholder="Net Amount" readonly>
                                                                            </td>


                                                                            <td class="NoPrint">
                                                                                <button type="button" class="btn btn-sm btn-danger <?= $deleteRow ?>" data-id="<?= $mcrow->id ?>">X</button>
                                                                            </td>
                                                                        </tr>
                                                                    <?php 
                                                                    $i++;
                                                                    } ?>
                                                                </tbody>
                                                            <?php } ?>
                                                        </table>
                                                    </div>
                                                    <div class="col-sm-12 py-3">
                                                        <div class="row">
                                                            <div class="col-sm-7">
                                                                <div class="mb-2 row">
                                                                    <div class="col-sm-9">
                                                                        <label for="due_date" class="col-form-label col-sm-3 ">Term and condition</label>
                                                                        <textarea name="term_con" id="term_con" class="form-control text-right"><?php echo $row[0]->term_con; ?></textarea>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-5">
                                                                <div class="input-group mb-3">
                                                                    <span class="input-group-text fixed-width-label">Amount:</span>
                                                                    <input type="text" id="totalAmount" name="total"
                                                                        class="form-control text-right"
                                                                        value="<?php echo isset($row[0]->total) ? $row[0]->total : ''; ?>"
                                                                        placeholder="₹0.00" readonly>
                                                                </div>

                                                                <div class="input-group mb-3">
                                                                    <span class="input-group-text fixed-width-label">CGST:</span>
                                                                    <input type="text" id="cgst" name="cgst"
                                                                        class="form-control text-right"
                                                                        value="<?php echo isset($row[0]->cgst) ? $row[0]->cgst : ''; ?>"
                                                                        placeholder="₹0.00" readonly>
                                                                </div>

                                                                <div class="input-group mb-3">
                                                                    <span class="input-group-text fixed-width-label">SGST:</span>
                                                                    <input type="text" id="sgst" name="sgst"
                                                                        class="form-control text-right"
                                                                        value="<?php echo isset($row[0]->sgst) ? $row[0]->sgst : ''; ?>"
                                                                        placeholder="₹0.00" readonly>
                                                                </div>

                                                                <div class="input-group mb-3">
                                                                    <span class="input-group-text fixed-width-label">Total:</span>
                                                                    <input type="text" id="Total_gst" name="grand_total"
                                                                        class="form-control text-right font-weight-bold text-success"
                                                                        placeholder="₹0.00"
                                                                        value="<?php echo isset($row[0]->grand_total) ? $row[0]->grand_total : ''; ?>"
                                                                        readonly>
                                                                </div>

                                                                <div class="input-group mb-3" id="roundOffContainer"
                                                                    style="display: none;">
                                                                    <span class="input-group-text fixed-width-label">Round
                                                                        Off:</span>
                                                                    <input type="text" id="roundOffAmount"
                                                                        class="form-control text-right" placeholder="₹0.00"
                                                                        readonly>
                                                                </div>

                                                                <div class="input-group mb-3">
                                                                    <span class="input-group-text fixed-width-label">Grand
                                                                        Total:</span>
                                                                    <input type="text" id="grandTotal" name="grand_total"
                                                                        class="form-control text-right font-weight-bold text-success"
                                                                        placeholder="₹0.00"
                                                                        value="<?php echo isset($row[0]->grand_total) ? $row[0]->grand_total : ''; ?>"
                                                                        readonly>
                                                                </div>
                                                            </div>
                                                        </div>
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
                                                    <i class="fa fa-table"></i><?php echo $page_nm; ?>
                                                </p>
                                                <?php
                                                if($add_status ==1){
                                                if ($_REQUEST['mode'] != 'add') { ?>
                                                    <a href="<?php echo ADMIN_URL . $pageUrl . '?mode=add'; ?>"
                                                        class="btn btn-success btn-sm" title="Add New">
                                                        <i class="fa-solid fa-plus"></i>
                                                    </a>
                                                <?php } } ?>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive custom-scrollbar ">
                                                <table class="table table-striped table-hover table-bordered" id="">
                                                    <thead class="thead-dark">
                                                        <tr>
                                                            <th></th>
                                                            <th><input type="text" class="form-control" id="searchField"
                                                                    placeholder="Search by Vendor Name..."
                                                                    onkeyup="searchFunction()">
                                                            </th>
                                                            <th></th>
                                                            <th></th>
                                                            <th></th>
                                                            <th></th>
                                                        </tr>
                                                        <tr>
                                                            <th>PDF </th>
                                                            <th>Vendor Name </th>
                                                            <th>Quotation No.</th>
                                                            <th>Date </th>
                                                            <th>Grand Total</th>
                                                            <?php if ($edit_status || $delete_status == 1) { ?>
                                                                <th>Status</th>
                                                            <?php } ?>

                                                            <th>Action</th>

                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $counter = 1;

                                                        if (COUNT($result_qq) > 0) {
                                                            foreach ($result_qq as $row) {
                                                        ?>
                                                                <tr>
                                                                    <td>

                                                                        <a download="<?php echo $pageUrl1 . "?mode=pdf&id=" . $row->id . ""; ?>"
                                                                            href="<?php echo $pageUrl1 . "?mode=pdf&id=" . $row->id . ""; ?>"
                                                                            style="font-size:20px;" class="text-secondary text-lg"><i
                                                                                class="fa fa-download"></i></a>
                                                                    </td>
                                                                    <td><?php echo $ai_core->aiGetValue(DB_PREFIX . "vendor", "vendor", "id", $row->vendor_id); ?>
                                                                    </td>
                                                                    <td><?php echo $row->quotation_no; ?></td>
                                                                    <td><?php echo date("d-m-Y", strtotime($row->date)); ?></td>
                                                                    <td><?php echo $row->grand_total; ?></td>
                                                                    <td><?php
                                                                        if ($edit_status == 1) {
                                                                            if ($row->status == 'Pending') {
                                                                        ?>
                                                                                <p class=" btn-raised  btn-sm square btn-min-width mr-1 mb-1">
                                                                                    Pending</p>
                                                                            <?php } else { ?>
                                                                                <p class=" btn-raised  btn-sm square btn-min-width mr-1 mb-1">
                                                                                    Order Generated</p>
                                                                            <?php } ?>
                                                                            <?php
                                                                            if ($row->status != 'Created') {
                                                                            ?>
                                                                                <a href="<?php echo $pageUrl . "?mode=purchase_order&id=" . $row->id . ""; ?>"
                                                                                    class="btn btn-raised btn-success square btn-min-width mr-1 mb-1">Generate
                                                                                    Order</a>
                                                                        <?php }
                                                                        } ?>
                                                                    </td>
                                                                    <td>
                                                                        <?php if ($_SESSION['login_type'] == "USER") {
                                                                            if ($edit_status == '0') { ?>
                                                                                <a href="<?php echo $pageUrl . "?mode=edit&id=" . $row->id . ""; ?>"
                                                                                    class="text-lg text-primary m-1" style="font-size:20px;"><i
                                                                                        class="fa fa-edit"></i></a>
                                                                                <a target="_blank"
                                                                                    href="<?php echo $pageUrl1 . "?mode=pdf&id=" . $row->id . ""; ?>"
                                                                                    class="text-success text-lg m-1" style="font-size:20px;"><i
                                                                                        class="fa fa-file-pdf-o"></i></a>
                                                                            <?php }
                                                                        } else { ?>
                                                                            <a target="_blank"
                                                                                href="<?php echo $pageUrl1 . "?mode=pdf&id=" . $row->id . ""; ?>"
                                                                                class="text-success text-lg m-1" style="font-size:20px;"><i
                                                                                    class="fa fa-file-pdf-o"></i></a>
                                                                            <?php if ($edit_status == 1) { ?>
                                                                                <a href="<?php echo $pageUrl . "?mode=edit&id=" . $row->id . ""; ?>"
                                                                                    class="text-primary text-lg m-1" style="font-size:20px;"><i
                                                                                        class="fa fa-edit"></i></a>
                                                                            <?php }
                                                                            //if ($delete_status == 1) { ?>
                                                                                <!--<a href="<?php //echo $pageUrl . "?mode=delete&id=" . $row->id . ""; ?>"-->
                                                                                <!--    class="delete_check text-danger text-lg m-1"-->
                                                                                <!--    style="font-size:20px;"><i class="fa fa-trash-o"></i></a>-->
                                                                            <?php //}  ?>
                                                                        <?php } ?>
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


            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

            <?php include "include/js.php"; ?>

            <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>


            <?php include "include/extrajs.php"; ?>

            <?php include "include/msg.php"; ?>

            <script>
                $(document).ready(function() {
                    $('.description').select2(); // Activates search functionality
                });
            </script>
            <script>
                // CKEDITOR.replace('term_con');
            </script>
            <script>
                $(document).ready(function() {
                    $('#com_id').change();

                    function updateVendorDropdown(companyId) {
                        $('#vendor').html('<option value="">Select vendor Name</option>'); // Default option

                        if (companyId) {
                            $.ajax({
                                url: 'fetch_parties.php',
                                method: 'POST',
                                data: {
                                    com_id: companyId
                                },
                                dataType: 'json',
                                success: function(response) {
                                    if (response.length > 0) {
                                        response.forEach(function(vendor) {
                                            $('#vendor').append(
                                                '<option value="' + vendor.id + '">' + vendor
                                                .vendor + '</option>'
                                            );
                                        });

                                        // If a previous selection exists, restore it
                                        var preselectedVendor = $('#vendor').data('selected');
                                        if (preselectedVendor) {
                                            $('#vendor').val(preselectedVendor);
                                        }

                                        $('#vendor').val($('#db_vendor_id').val());
                                    }
                                },
                                error: function() {
                                    alert('Failed to fetch vendor names.');
                                }
                            });
                        }
                    }

                    $('#com_id').change(function() {
                        var companyId = $(this).val();
                        updateVendorDropdown(companyId);
                    });

                    // Check if a company is pre-selected and update the dropdown accordingly
                    var preselectedCompany = $('#com_id').val();
                    if (preselectedCompany !== '') {
                        updateVendorDropdown(preselectedCompany);
                    }
                });
            </script>



            <!-- auto complate  -->
            <script>
                $(document).ready(function() {
                    $('#vendor').change(function() {
                        var partyId = $(this).val();

                        if (partyId) {
                            $.ajax({
                                url: 'fetch_parties.php',
                                method: 'POST',
                                data: {
                                    vendor_id: partyId
                                },
                                dataType: 'json',
                                success: function(response) {
                                    if (response) {
                                        $('#address').val(response.address);

                                    }
                                },
                                error: function() {
                                    alert('Failed to fetch party details.');
                                }
                            });
                        } else {
                            // Clear fields if no party is selected
                            $('#address').val('');
                        }
                    });
                });
            </script>


            <script>
                $(document).ready(function() {
                    $(document).on('change', '.description', function() {
                        var productId = $(this).val();
                        var row = $(this).closest('tr'); // Get the current row

                        if (productId) {
                            $.ajax({
                                url: 'fetch_parties.php', // Ensure the correct PHP file is used
                                method: 'POST',
                                data: {
                                    product_id: productId
                                },
                                dataType: 'json',
                                success: function(response) {
                                    if (response) {
                                        row.find('.hsn_code').val(response.hsn_code);
                                        row.find('.purchase_price').val(response.purchase_price);

                                        $('#productTable tr').each(function() {
                                            var rate = parseFloat($(this).find(
                                                'input[name="rate[]"]').val()) || 0;
                                            var quantity = parseFloat($(this).find(
                                                'input[name="quantity[]"]').val()) || 0;
                                            var gstRate = parseFloat($(this).find('.gst_rate')
                                                .val()) || 0;

                                            if (rate > 0 && quantity > 0) {
                                                var netAmount = rate * quantity;
                                                var totalGST = (netAmount * gstRate) / 100;
                                                var cgst = totalGST / 2;
                                                var sgst = totalGST / 2;

                                                $(this).find('input[name="net_amount[]"]').val(
                                                    netAmount.toFixed(2));

                                                totalAmount += netAmount;
                                                cgstTotal += cgst;
                                                sgstTotal += sgst;
                                            }
                                        });

                                        let exactGrandTotal = totalAmount + cgstTotal + sgstTotal;
                                        let roundedGrandTotal = Math.round(exactGrandTotal);
                                        let roundOff = roundedGrandTotal - exactGrandTotal;

                                        $('#totalAmount').val('₹' + totalAmount.toFixed(2));
                                        $('#cgst').val('₹' + cgstTotal.toFixed(2));
                                        $('#sgst').val('₹' + sgstTotal.toFixed(2));
                                        $('#roundOffAmount').val('₹' + roundOff.toFixed(2));

                                        // Show or hide Round Off field dynamically
                                        if (roundOff !== 0) {
                                            $('#roundOffContainer').show();
                                        } else {
                                            $('#roundOffContainer').hide();
                                        }

                                        let gstTotal = totalAmount + cgstTotal + sgstTotal + roundOff;
                                        $('#Total_gst').val('₹' + gstTotal.toFixed(2));

                                        // Final Grand Total calculation with Round Off
                                        let finalGrandTotal = totalAmount + cgstTotal + sgstTotal +
                                            roundOff;
                                        $('#grandTotal').val('₹' + finalGrandTotal.toFixed(2));
                                        let totalAmount = 0;
                                        let cgstTotal = 0;
                                        let sgstTotal = 0;

                                    } else {
                                        row.find('.hsn_code').val('');
                                        row.find('.purchase_price').val('');
                                    }

                                },
                                error: function() {
                                    alert('Failed to fetch product details.');
                                }
                            });
                        } else {
                            row.find('.hsn_code').val('');
                            row.find('.purchase_price').val('');
                        }
                    });
                });
            </script>

            <!-- auto complate script end -->

            <script>
                $(document).ready(function() {
                    var table = $('#example').DataTable({
                        lengthChange: false,
                        buttons: ['copy', 'excel', 'pdf', 'print', 'colvis']
                    });

                    table.buttons().container().appendTo('#example_wrapper .col-md-6:eq(0)');
                });
            </script>
            <script>
                // Event listener for the 'Remove' button
                document.querySelectorAll('.removeRow').forEach(button => {
                    button.addEventListener('click', function() {
                        // Get the row containing the button
                        var row = this.closest('tr');

                        // Get the ID of the row you want to delete
                        var rowId = row.getAttribute('data-id'); // assuming you set a data-id on each row

                        // AJAX request to remove the row from the database
                        fetch('/delete-row', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                },
                                body: JSON.stringify({
                                    id: rowId
                                }),
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    // If the row is successfully deleted, remove it from the table
                                    row.remove();
                                } else {
                                    alert('Failed to remove the row');
                                }
                            })
                            .catch(error => {
                                console.error('Error:', error);
                            });
                    });
                });
            </script>

            <script>
                $(document).on('input', 'input[name="rate[]"], input[name="quantity[]"], .gst_rate', function() {
                    calculateTotals();
                });
                $(document).ready(function() {
                    $('#description').select2(); // Activates search functionality
                });

                $(document).on('click', '.addMore', function() {
                    var rowCount = $('#productTable tr').length + 1;
                    var row = `
        <tr>
            <td>${rowCount}</td>
            <td><select class="description form-control"  id="description" name="description[]">
                <option value="">Select Product</option>
                <?php
                $qry_product = "SELECT * FROM tbl_product_details ORDER BY id ASC";
                $result_pro_details = $ai_db->aiGetQueryObj($qry_product);
                foreach ($result_pro_details as $row_pro) {
                    echo '<option value="' . $row_pro->id . '">' . $row_pro->product_name . '</option>';
                }
                ?>
            </select></td>
            <td><input type="text" class="form-control hsn_code" name="hsn_code[]" placeholder="HSN Code"></td>
                                                                    <td><input type="number" class="form-control purchase_price" name="rate[]" readonly></td>

            <td><input type="number" class="form-control quantity" name="quantity[]" value="" required="" placeholder="Qty"></td>

                                                                    <td>
                                                                        <select class="form-control gst_rate" name="gst_rate[]" required="">
                                                                            <option value="0"
                                                                                <?php echo $gst_rate == "0" ? 'selected' : ''; ?>>0%
                                                                            </option>
                                                                            <option value="5"
                                                                                <?php echo $gst_rate == "5" ? 'selected' : ''; ?>>5%
                                                                            </option>
                                                                            <option value="12"
                                                                                <?php echo $gst_rate == "12" ? 'selected' : ''; ?>>
                                                                                12%</option>
                                                                            <option value="18"
                                                                                <?php echo $gst_rate == "18" ? 'selected' : ''; ?>>
                                                                                18%</option>
                                                                            <option value="28"
                                                                                <?php echo $gst_rate == "28" ? 'selected' : ''; ?>>
                                                                                28%</option>
                                                                        </select>
                                                                    </td>
            <td><input type="text" class="form-control net_amount" name="net_amount[]" placeholder="Net Amount" required="" readonly></td>
                        <td class="NoPrint"><button type="button" class="btn btn-sm btn-danger" onclick="BtnDel(this)">X</button></td>
        </tr>`;
                    $('#productTable').append(row);
                    $('.description').select2();
                    calculateTotals();
                });

                $(document).on('click', '.removeRow', function() {
                    $(this).closest('tr').remove();
                    calculateTotals();
                });

                function calculateTotals() {
                    let totalAmount = 0;
                    let cgstTotal = 0;
                    let sgstTotal = 0;

                    $('#productTable tr').each(function() {
                        var rate = parseFloat($(this).find('input[name="rate[]"]').val()) || 0;
                        var quantity = parseFloat($(this).find('input[name="quantity[]"]').val()) || 0;
                        var gstRate = parseFloat($(this).find('.gst_rate').val()) || 0;

                        if (rate > 0 && quantity > 0) {
                            var netAmount = rate * quantity;
                            var totalGST = (netAmount * gstRate) / 100;
                            var cgst = totalGST / 2;
                            var sgst = totalGST / 2;

                            $(this).find('input[name="net_amount[]"]').val(netAmount.toFixed(2));

                            totalAmount += netAmount;
                            cgstTotal += cgst;
                            sgstTotal += sgst;
                        }
                    });

                    let exactGrandTotal = totalAmount + cgstTotal + sgstTotal;
                    let roundedGrandTotal = Math.round(exactGrandTotal);
                    let roundOff = roundedGrandTotal - exactGrandTotal;

                    // Update values in input fields
                    $('#totalAmount').val('₹' + totalAmount.toFixed(2));
                    $('#cgst').val('₹' + cgstTotal.toFixed(2));
                    $('#sgst').val('₹' + sgstTotal.toFixed(2));
                    $('#roundOffAmount').val('₹' + roundOff.toFixed(2));

                    // Show or hide Round Off field dynamically
                    if (roundOff !== 0) {
                        $('#roundOffContainer').show();
                    } else {
                        $('#roundOffContainer').hide();
                    }

                    let gstTotal = totalAmount + cgstTotal + sgstTotal;
                    $('#Total_gst').val('₹' + gstTotal.toFixed(2));

                    // Final Grand Total calculation with Round Off
                    let finalGrandTotal = totalAmount + cgstTotal + sgstTotal + roundOff;
                    $('#grandTotal').val('₹' + finalGrandTotal.toFixed(2));
                }
            </script>
            <script>
                function searchFunction() {
                    let input = document.getElementById("searchField").value.toLowerCase();
                    let table = document.querySelector("tbody");
                    let rows = table.getElementsByTagName("tr");

                    for (let i = 0; i < rows.length; i++) {
                        let vendorNameCell = rows[i].getElementsByTagName("td")[1]; // 2nd column (Vendor Name)

                        if (vendorNameCell) {
                            let vendorName = vendorNameCell.textContent || vendorNameCell.innerText;

                            if (vendorName.toLowerCase().indexOf(input) > -1) {
                                rows[i].style.display = "";
                            } else {
                                rows[i].style.display = "none";
                            }
                        }
                    }
                }
            </script>
            
            <script>
                $(document).on('click', '.deleteRow', function() {
                    var row = $(this).closest('tr');
                    var productId = $(this).data('id');

                    
                    if (confirm('Are you sure you want to delete this record?')) {
                        $.ajax({
                            url: 'delete_product.php',
                            type: 'POST',
                            data: {
                                id: productId
                            },
                            success: function(response) {
                                if (response.trim() === "success") {
                                    row.remove(); 
                                    calculateTotals();
                                } else {
                                    alert('Failed to delete record: ' + response); // Show error message
                                }
                            },
                            error: function(xhr, status, error) {
                                console.error("AJAX error:", error); // Log AJAX errors
                                alert('Error deleting record.');
                            }
                        });
                    }
                });
            </script>
        </body>

        </html>


<?php
    } else {

        $ai_core->aiGoPage("dashboard.php");
    }
}



?>