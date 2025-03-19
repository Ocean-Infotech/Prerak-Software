<?php
include('root/config.php');

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$ManageStudentqry1 = "SELECT * FROM tbl_role_permissions WHERE role_id='" . $_SESSION['role_id'] . "' AND module_key='sales_quotation'";
$menuresultreu1 = $ai_db->aiGetQueryObj($ManageStudentqry1);


if (is_array($menuresultreu1) && count($menuresultreu1) > 0) {
    if ($menuresultreu1[0]->can_read == "1") {
        $page_nm = "Sales Quotation";
        $pageUrl = "sales_quotation.php";
        $pageUrl1 = "sales_quotation_pdf.php";

        if ($_GET['mode'] != '') {
            $id = (int) $_REQUEST['id'];

            if (isset($_POST['btn_submit'])) {
                $com_id = $_POST['com_id'];
                $parsion_id = $_POST['parsion_id'];
                $party_name = $_POST['party_name'];
                $address = $_POST['address'];
                $quotation_no = $_POST['quotation_no'];
                $order_no = $_POST['order_no'];
                $date = $_POST['date'];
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
                $period_to = $_POST['period_to'];
                $period_from = $_POST['period_from'];
                // print_r($period_from); die;
                $duration = $_POST['duration'];

                $gst_rate = $_POST['gst_rate'];
                $quantity = $_POST['quantity'];
                $net_amount = $_POST['net_amount'];
                $grand_total = $_POST['grand_total'];
                $status = "Pending";


                if ($_POST['id'] != '' && $_POST['mode'] == 'sales_order') {
                    $add_qry = "INSERT INTO tbl_seales_order SET 
                com_id='" . $com_id . "',
                parsion_id='" . $parsion_id . "',
                party_name='" . $party_name . "',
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
                            // $period_from = $period_from[$i];
                            // $period_to = $period_to[$i];
                            // $duration = $duration[$i];
                            $rate_val = $rate[$i];
                            // $gst_rate = $gst_rate[$i];
                            $qty = $quantity[$i];
                            $net_amt = $net_amount[$i];


                            $query_pro = "INSERT INTO tbl_sales_order_product SET 
                    party_name = '" . $last_id . "',
                    description = '" . $desc . "',
                    hsn_code = '" . $hsn . "',
                     period_from = '" . $period_from[$i] . "',
                    period_to = '" . $period_to[$i] . "',
                    duration = '" . $duration[$i] . "',
                    rate = '" . $rate_val . "',
                    gst_rate = '" . $gst_rate[$i] . "',
                    quantity = '" . $qty . "',
                    net_amount = '" . $net_amt . "'";

                            $ai_db->aiQuery($query_pro);
                        }

                        $editqry = "UPDATE tbl_sales_quotation SET status='Created' WHERE id='" . $_POST['id'] . "'";
                        $ai_db->aiQuery($editqry);
                    }

                    $ai_core->aiGoPage($pageUrl . "?msg=6");
                }

                if ($_POST['id'] == '' && $_POST['mode'] == 'add') {
                    $currentYear = date('Y');
                    $startDate = "$currentYear-04-01";
                    $endDate = date('Y-m-d', strtotime("$currentYear-03-31 +1 year"));

                    $sumQuery = "SELECT count(*) as total_sum 
                 FROM tbl_sales_quotation 
                 WHERE com_id='" . $_SESSION['c_id'] . "'
                 AND date BETWEEN '$startDate' AND '$endDate'";

                    $result = $ai_db->aiQuery($sumQuery);

                    if ($result) {
                        $row = mysqli_fetch_assoc($result);
                        $totalSum = $row['total_sum'] ?? 0;
                    } else {
                        die("Query Error: " . $ai_db->aiError());
                    }

                    // $grand_total = str_replace('₹', '', $grand_total);
                    $grand_total_new = floatval($grand_total);

                    $newTotal = $totalSum + $grand_total_new;

                    if ($newTotal > 2000000) {
                        $ai_core->aiGoPage($pageUrl . "?msg=8");
                    }



                    $query = "INSERT INTO tbl_sales_quotation SET 
                com_id='" . $com_id . "',
                parsion_id='" . $parsion_id . "',
                party_name='" . $party_name . "',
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
                        // $gst_rate = $gst_rate[$i];
                        $qty = $quantity[$i];
                        $net_amt = $net_amount[$i];


                        $query_pro = "INSERT INTO tbl_sales_quotation_product SET 
                    party_name = '" . $last_id . "',
                    description = '" . $desc . "',
                    hsn_code = '" . $hsn . "',
                    period_from = '" . $period_from[$i] . "',
                    period_to = '" . $period_to[$i] . "',
                    duration = '" . $duration[$i] . "',
                    rate = '" . $rate_val . "',
                    gst_rate = '" . $gst_rate[$i] . "',
                    quantity = '" . $qty . "',
                    net_amount = '" . $net_amt . "'";

                        $ai_db->aiQuery($query_pro);
                    }

                    $ai_core->aiGoPage($pageUrl . "?msg=1");
                }

                if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {

                    $currentYear = date('Y');
                    $startDate = "$currentYear-04-01";
                    $endDate = date('Y-m-d', strtotime("$currentYear-03-31 +1 year"));

                    $sumQuery = "SELECT count(*) as total_sum 
                            FROM tbl_sales_quotation 
                            WHERE com_id='" . $_SESSION['c_id'] . "'
                            AND date BETWEEN '$startDate' AND '$endDate'";

                    $result = $ai_db->aiQuery($sumQuery);

                    if ($result) {
                        $row = mysqli_fetch_assoc($result);
                        $totalSum = $row['total_sum'] ?? 0;
                    } else {
                        die("Query Error: " . $ai_db->aiError());
                    }

                    // $grand_total = str_replace('₹', '', $grand_total);
                    $grand_total_new = floatval($grand_total);

                    $newTotal = $totalSum + $grand_total_new;

                    if ($newTotal > 2000000) {
                        $ai_core->aiGoPage($pageUrl . "?msg=8");
                    }

                    $update_query = "UPDATE tbl_sales_quotation SET 
            com_id='" . $com_id . "',
                            parsion_id='" . $parsion_id . "',

            party_name='" . $party_name . "',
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
                        // $gst_rate = $gst_rate[$i];
                        $qty = $quantity[$i];
                        $net_amt = $net_amount[$i];
                        $new_pro_id = @$_POST['new_pro_id'][$i];

                        if ($new_pro_id == "") {
                            $insert_product_query = "INSERT INTO tbl_sales_quotation_product SET 
                            party_name = '" . $id . "',
                            description = '" . $desc . "',
                            hsn_code = '" . $hsn . "',
                            period_from = '" . $period_from[$i] . "',
                            period_to = '" . $period_to[$i] . "',
                            duration = '" . $duration[$i] . "',
                            rate = '" . $rate_val . "',
                            gst_rate = '" . $gst_rate[$i] . "',
                            quantity = '" . $qty . "',
                            net_amount = '" . $net_amt . "'";
                            $ai_db->aiQuery($insert_product_query);
                        } else {
                            $pro_query = "UPDATE tbl_sales_quotation_product SET
                            description = '" . $desc . "',
                            hsn_code = '" . $hsn . "',
                            period_from = '" . $period_from[$i] . "',
                            period_to = '" . $period_to[$i] . "',
                            duration = '" . $duration[$i] . "',
                            rate = '" . $rate_val . "',
                            gst_rate = '" . $gst_rate[$i] . "',
                            quantity = '" . $qty . "',
                            net_amount = '" . $net_amt . "' where id='" . $new_pro_id . "'";
                            $ai_db->aiQuery($pro_query);
                        }
                    }

                    // Redirect after success
                    $ai_core->aiGoPage($pageUrl . "?msg=2");
                }
            }

            // delete record
            if ($_GET['mode'] == 'delete' && $id != '') {
                $qry_del_su = "DELETE from tbl_sales_quotation WHERE id=" . $id;
                $ai_db->aiQuery($qry_del_su);

                $qry_procut_del = "DELETE from tbl_sales_quotation_product WHERE party_name=" . $id;
                $ai_db->aiQuery($qry_procut_del);

                $ai_core->aiGoPage($pageUrl . "?msg=3");
            }

            if ($_GET['id'] != '' && $_GET['mode'] == 'Active') {
                $editqry2 = "UPDATE tbl_sales_quotation SET 
                status='Active'
                WHERE id=" . $id;

                $ai_db->aiQuery($editqry2);
                $ai_core->aiGoPage($pageUrl . "?msg=2");
            }
            // recored status deactive to active update code 
            if ($_GET['id'] != '' && $_GET['mode'] == 'Deactive') {
                $editqry2 = "UPDATE tbl_sales_quotation SET 
                status='Deactive'
                WHERE id=" . $id;

                $ai_db->aiQuery($editqry2);
                $ai_core->aiGoPage($pageUrl . "?msg=2");
            }
            // get data for edit
            if ($id != '') {
                $qry = "SELECT * FROM tbl_sales_quotation WHERE id=" . $id;
                $row = $ai_db->aiGetQueryObj($qry);
            }
        } else {

            if (isset($_SESSION['c_id'])) {
                $quotation_query = "SELECT * FROM tbl_sales_quotation  WHERE com_id='" . $_SESSION['c_id'] . "'   ORDER BY id ASC";
            } else {
                $quotation_query = "SELECT * FROM tbl_sales_quotation ORDER BY id ASC";
            }
            $result_qq = $ai_db->aiGetQueryObj($quotation_query);
        }

        if(isset($_SESSION['c_id'])){
            $quotation = "SELECT * FROM tbl_sales_quotation WHERE com_id='".$_SESSION['c_id']."' ORDER BY id DESC";
        }else{
            $quotation = "SELECT * FROM tbl_sales_quotation ORDER BY id DESC";
        }
        $result = $ai_db->aiGetQueryObj($quotation);
        $quotation_id = $result[0]->quotation_no;
        if($quotation_id == ""){
            $number = 'QS-001';
        }else{
            $n = 3; // Number of characters to extract from the end
            $lastNCharacters = substr($quotation_id, $n);
            $old_invoice = $lastNCharacters;
            $quotation_no = str_pad($old_invoice + 1, 3, 0, STR_PAD_LEFT);
            $number = 'QS-' . $quotation_no;
        }

        if(isset($_SESSION['c_id'])){
            $invoice = "SELECT * FROM tbl_seales_order WHERE com_id='".$_SESSION['c_id']."' ORDER BY id DESC";    
        }else{
            $invoice = "SELECT * FROM tbl_seales_order ORDER BY id DESC";
        }
        $result_invoce = $ai_db->aiGetQueryObj($invoice);
        $invoice_id = $result_invoce[0]->order_no;
        if($invoice_id == ""){
            $number_on = "ON-001";
        }else{
            $n = 3; // Number of characters to extract from the end
            $lastNCharacters = substr($invoice_id, $n);
            $old_invoice = $lastNCharacters;
            $invoic_no = str_pad($old_invoice + 1, 3,0, STR_PAD_LEFT);
            $number_on = 'ON-'.$invoic_no;
        }

        $ManageStudentqry2 = "SELECT * FROM tbl_role_permissions WHERE role_id='" . $_SESSION['role_id'] . "' AND module_key='sales_quotation'";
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
                                        <?php if($_REQUEST['mode'] == "sales_order"){ ?>  
                                        <h3>Sales Order</h3>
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
                                            <?php if($_REQUEST['mode'] == "sales_order"){ ?>    
                                            <li class="breadcrumb-item">Sales Order</li>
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
                                                    <input type="hidden" name="db_party_name" id="db_party_name"
                                                        value="<?= $row[0]->party_name ?>">
                                                    <input type="hidden" name="db_person_name" id="db_person_name"
                                                        value="<?= $row[0]->parsion_id ?>">



                                                    <!-- Je Company nu login hoy e company avi joia -->
                                                    <div class="col-md-3">
                                                        <label for="Company name" class="col-form-label">Company Name</label>
                                                        <select class="form-control" id="com_id" name="com_id" required="">
                                                            <option value="">Select company</option>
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
                                                        <label for="Company name" class="col-form-label">Person Name</label>
                                                        <select class="form-control" id="parsion_id" name="parsion_id"
                                                            data-parsley-required="true" <?php if ($_REQUEST['mode'] == "view") { ?>
                                                            disabled <?php } ?> required="">
                                                            <option value="">Select Person Name</option>
                                                            <?php
                                                            $qrys = "SELECT * FROM tbl_person_name ORDER BY id ASC";
                                                            $rows = $ai_db->aiGetQueryObj($qrys);
                                                            foreach ($rows as $mcrow) {
                                                            ?>
                                                                <option <?php if ($row[0]->parsion_id == $mcrow->id) { ?> selected
                                                                    <?php } ?> value="<?php echo $mcrow->id; ?>">
                                                                    <?php echo $mcrow->person_name; ?>
                                                                </option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <label for="vendor" class="col-form-label">Party Name</label>
                                                        <select class="form-control" id="party_name" name="party_name" required="">
                                                            <option value="">Select Party Name</option>
                                                        </select>
                                                    </div>

                                                    <?php
                                                    if ($_REQUEST['mode'] != 'sales_order') {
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
                                                                    <?php //if ($_REQUEST['id'] != '' && $_REQUEST['mode'] == 'sales_order') { ?>
                                                                    <th>Period From</th>
                                                                    <th>Period To</th>
                                                                    <th>Duration</th>
                                                                    <?php //} ?>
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
                                                                <tbody class="sales_productTable" id="sales_productTable">
                                                                    <tr>
                                                                        <td>1</td>
                                                                        <td>
                                                                            <select class="description form-control"
                                                                                name="description[]">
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
                                                                        <?php // if (!empty($_REQUEST['id']) && $_REQUEST['mode'] == 'sales_order') { ?>
                                                                            <td>
                                                                                <input class="form-control period_from" id="period_from" name="period_from[]" type="date"
                                                                                    onchange="calculateDuration(this)" required>
                                                                            </td>

                                                                            <td>
                                                                                <input class="form-control period_to" id="period_to" name="period_to[]" type="date"
                                                                                    onchange="calculateDuration(this)" required>
                                                                            </td>

                                                                            <td>
                                                                                <input class="form-control duration" id="duration" name="duration[]" type="number" readonly>
                                                                            </td>
                                                                        <?php // } ?>

                                                                        <td><input type="number" class="form-control sales_price"
                                                                                name="rate[]" readonly></td>
                                                                        <td><input type="number" class="form-control quantity"
                                                                                name="quantity[]" required="" value="" placeholder="Qty"></td>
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
                                                                                name="net_amount[]" readonly></td>
                                                                        <td><button type="button" class="btn btn-danger removeRow"><i
                                                                                    class="fa fa-trash"></i></button></td>
                                                                    </tr>
                                                                </tbody>

                                                            <?php } else {  ?>
                                                                <?php
                                                                // Fetch sales order products for the given party name
                                                                $qry_pro_tbl = "SELECT * FROM tbl_sales_quotation_product WHERE party_name = " . intval($id);
                                                                $row_pro_tbl = $ai_db->aiGetQueryObj($qry_pro_tbl);
                                                                ?>
                                                                <tbody id="sales_productTable">
                                                                    <?php 
                                                                    $i = 1;
                                                                    foreach ($row_pro_tbl as $mcrow) { ?>
                                                                        <tr>
                                                                            <td><?php echo $i; ?></td>
                                                                            <input type="hidden" class="form-control" name="new_pro_id[]" value="<?php echo htmlspecialchars($mcrow->id); ?>">

                                                                            <td>
                                                                                <select class="description form-control" name="description[]" required>
                                                                                    <option value="">Select Product</option>
                                                                                    <?php
                                                                                    // Fetch product details from the database
                                                                                    $qry_product = "SELECT * FROM tbl_product_details ORDER BY id ASC";
                                                                                    $result_pro_details = $ai_db->aiGetQueryObj($qry_product);

                                                                                    foreach ($result_pro_details as $row_pro) {
                                                                                        // Set 'selected' if the product matches the stored product ID
                                                                                        $selected = ($mcrow->description == $row_pro->id) ? 'selected' : '';
                                                                                        echo '<option value="' . htmlspecialchars($row_pro->id) . '" ' . $selected . '>' . htmlspecialchars($row_pro->product_name) . '</option>';
                                                                                    }
                                                                                    ?>
                                                                                </select>
                                                                            </td>

                                                                            <td>
                                                                                <input type="text" class="form-control hsn_code" name="hsn_code[]"
                                                                                    value="<?php echo htmlspecialchars($mcrow->hsn_code); ?>" placeholder="HSN Code" required>
                                                                            </td>
                                                                            <?php
                                                                            //if (!empty($_REQUEST['id']) && $_REQUEST['mode'] == 'sales_order') { ?>
                                                                                <td>
                                                                                    <input class="form-control period_from" id="period_from" name="period_from[]" type="date"
                                                                                    value="<?php echo !empty($mcrow->period_from) ? htmlspecialchars($mcrow->period_from) : date('Y-m-d'); ?>"
                                                                                        onchange="calculateDuration(this)" required>
                                                                                </td>

                                                                                <td>
                                                                                    <input class="form-control period_to" id="period_to" name="period_to[]"   type="date"
                                                                                    value="<?php echo !empty($mcrow->period_to) ? htmlspecialchars($mcrow->period_to) : date('Y-m-d'); ?>"
                                                                                        onchange="calculateDuration(this)" required>
                                                                                </td>

                                                                                <td>
                                                                                    <input class="form-control duration" id="duration" name="duration[]" value="<?php echo htmlspecialchars($mcrow->duration); ?>" type="number" readonly>
                                                                                </td>
                                                                            <?php  //}
                                                                            ?>


                                                                            <td>
                                                                                <input type="number" class="form-control sales_price" name="rate[]"
                                                                                    value="<?php echo htmlspecialchars($mcrow->rate); ?>" placeholder="Rate" required>
                                                                            </td>

                                                                            <td>
                                                                                <input type="number" class="form-control quantity" name="quantity[]"
                                                                                    value="<?php echo htmlspecialchars($mcrow->quantity); ?>" required="" placeholder="Qty" required>
                                                                            </td>

                                                                            <td>
                                                                                <select class="form-control gst_rate" name="gst_rate[]" required="" required>
                                                                                    <?php
                                                                                    $gst_rates = [0, 5, 12, 18, 28];
                                                                                    foreach ($gst_rates as $rate) {
                                                                                        $selected = ($mcrow->gst_rate == $rate) ? 'selected' : '';
                                                                                        echo "<option value=\"$rate\" $selected>$rate%</option>";
                                                                                    }
                                                                                    ?>
                                                                                </select>
                                                                            </td>

                                                                            <td>
                                                                                <input type="text" class="form-control net_amount" name="net_amount[]"
                                                                                    value="<?php echo htmlspecialchars($mcrow->net_amount); ?>" placeholder="Net Amount" readonly>
                                                                            </td>

                                                                            <td>
                                                                                <button type="button" class="btn btn-danger removeRow"><i class="fa fa-trash" aria-hidden="true"></i></button>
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
                                                                        <label for="due_date" class="col-form-label col-sm-3 ">Term
                                                                            and condition</label>
                                                                        <textarea name="term_con" id="term_con"
                                                                            class="form-control text-right"><?php echo $row[0]->term_con; ?></textarea>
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
                                                if ($add_status == 1) {
                                                    if ($_REQUEST['mode'] != 'add') { ?>
                                                        <a href="<?php echo ADMIN_URL . $pageUrl . '?mode=add'; ?>"
                                                            class="btn btn-success btn-sm" title="Add New">
                                                            <i class="fa-solid fa-plus"></i>
                                                        </a>
                                                <?php }
                                                } ?>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive custom-scrollbar ">
                                                <table class="table table-striped table-hover table-bordered" id="">
                                                    <thead class="thead-dark">
                                                        <tr>
                                                            <th></th>
                                                            <th><input type="text" class="form-control" id="searchField"
                                                                    placeholder="Search by Party Name..."
                                                                    onkeyup="searchFunction()"></th>
                                                            <th></th>
                                                            <th></th>
                                                            <th></th>
                                                            <th></th>
                                                            <th></th>
                                                        </tr>
                                                        <tr>
                                                            <th>PDF </th>
                                                            <th>Party Name </th>
                                                            <th>Quotation No.</th>
                                                            <th>Date </th>
                                                            <th>Grand Total </th>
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
                                                                    <td><?php echo $ai_core->aiGetValue(DB_PREFIX . "clients", "party_name", "id", $row->party_name); ?>
                                                                    </td>
                                                                    <td><?php echo $row->quotation_no; ?></td>
                                                                    <td><?php echo date("d-m-Y", strtotime($row->date)); ?></td>
                                                                    <td><?php echo $row->grand_total; ?></td>
                                                                    <td><?php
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
                                                                            <a href="<?php echo $pageUrl . "?mode=sales_order&id=" . $row->id . ""; ?>"
                                                                                class="btn btn-raised btn-success square btn-min-width mr-1 mb-1">Generated
                                                                                Order</a>
                                                                        <?php } ?>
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
                                                                           // if ($delete_status == 1) { ?>
                                                                                <!--<a href="<?php // echo $pageUrl . "?mode=delete&id=" . $row->id . ""; ?>"-->
                                                                                <!--    class="delete_check text-danger text-lg m-1"-->
                                                                                <!--    style="font-size:20px;"><i class="fa fa-trash-o"></i></a>-->
                                                                        <?php //}
                                                                        } ?>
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
                $(document).ready(function() {
                    companyChange();

                    function companyChange() {
                        var companyId = $('#com_id').val();

                        // Clear the Party Name dropdown
                        $('#party_name').html('<option value="">Select Party Name</option>');

                        if (companyId) {
                            console.log(companyId);
                            $.ajax({
                                url: 'fetch_partyname.php',
                                method: 'POST',
                                data: {
                                    com_id: companyId
                                },
                                dataType: 'json',
                                success: function(response) {
                                    if (response.length > 0) {
                                        response.forEach(function(party) {
                                            $('#party_name').append(
                                                '<option value="' + party.id + '">' + party
                                                .party_name + '</option>'
                                            );
                                        });

                                        $("#party_name").val($('#db_party_name').val());
                                    }
                                },
                                error: function() {
                                    alert('Failed to fetch party names.');
                                }
                            });
                        }
                    }

                    $('#com_id').change(function() {
                        companyChange();
                    });

                });
            </script>



            <!-- auto complate  -->
            <script>
                $(document).ready(function() {
                    $('#party_name').change(function() {
                        var partyId = $(this).val();

                        if (partyId) {
                            $.ajax({
                                url: 'fetch_partyname.php',
                                method: 'POST',
                                data: {
                                    party_id: partyId
                                },
                                dataType: 'json',
                                success: function(response) {
                                    if (response) {
                                        $('#gst_in_no').val(response.gst_in_no);
                                        $('#address').val(response.address);

                                    }
                                },
                                error: function() {
                                    alert('Failed to fetch party details.');
                                }
                            });
                        } else {
                            // Clear fields if no party is selected
                            $('#gst_in_no').val('');
                            $('#address').val('');
                            $('#city').val('');
                            $('#mobile_no').val('');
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
                                url: 'fetch_partiessales.php', // Ensure the correct PHP file is used
                                method: 'POST',
                                data: {
                                    product_id: productId
                                },
                                dataType: 'json',
                                success: function(response) {
                                    if (response) {
                                        row.find('.hsn_code').val(response.hsn_code);
                                        row.find('.sales_price').val(response.sales_price);



                                        let totalAmount = 0;
                                        let cgstTotal = 0;
                                        let sgstTotal = 0;

                                        $('#sales_productTable tr').each(function() {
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

                                        let gstTotal = totalAmount + cgstTotal + sgstTotal + roundOff;
                                        $('#Total_gst').val('₹' + gstTotal.toFixed(2));

                                        // Final Grand Total calculation with Round Off
                                        let finalGrandTotal = totalAmount + cgstTotal + sgstTotal + roundOff;
                                        $('#grandTotal').val('₹' + finalGrandTotal.toFixed(2));


                                    } else {
                                        row.find('.hsn_code').val('');
                                        row.find('.sales_price').val('');
                                    }
                                },
                                error: function() {
                                    alert('Failed to fetch product details.');
                                }
                            });
                        } else {
                            row.find('.hsn_code').val('');
                            row.find('.sales_price').val('');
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
                                }), // Send the row ID to the server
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
                function searchFunction() {
                    let input = document.getElementById("searchField").value.toLowerCase();
                    let table = document.querySelector("tbody");
                    let rows = table.getElementsByTagName("tr");

                    for (let i = 0; i < rows.length; i++) {
                        let partyNameCell = rows[i].getElementsByTagName("td")[1]; // 2nd column (Party Name)

                        if (partyNameCell) {
                            let partyName = partyNameCell.textContent || partyNameCell.innerText;

                            if (partyName.toLowerCase().indexOf(input) > -1) {
                                rows[i].style.display = "";
                            } else {
                                rows[i].style.display = "none";
                            }
                        }
                    }
                }
            </script>

            <script>
                $(document).ready(function() {
                    $('#com_id').change(function() {
                        const com_id = $(this).val();
                        // console.log(city_id);
                        if (com_id) {
                            $.ajax({
                                url: 'fetch_person_name.php',
                                method: 'GET',
                                data: {
                                    com_id: com_id
                                },
                                dataType: 'json',
                                success: function(response) {
                                    $('#parsion_id').html(
                                        '<option value="" selected disabled>Select Person Name</option>'
                                    );

                                    if (response.persons && response.persons.length > 0) {
                                        response.persons.forEach(person => {
                                            $('#parsion_id').append(
                                                `<option value="${person.id}">${person.name}</option>`
                                            );
                                        });
                                        $('#parsion_id').prop('disabled', false);
                                    } else {
                                        $('#parsion_id').html(
                                            '<option value="" selected disabled>No Person available</option>'
                                        ).prop('disabled', true);
                                    }
                                },
                                error: function() {
                                    alert('Error fetching person name.');
                                }
                            });
                        } else {
                            $('#parsion_id').html(
                                '<option value="" selected disabled>Select Person Name</option>').prop(
                                'disabled', true);
                        }
                    });
                });
            </script>
            <script>
                function calculateDuration(input) {
                    let row = input.closest('tr');
                    let fromDate = row.querySelector('.period_from').value;
                    let toDate = row.querySelector('.period_to').value;
                    let durationField = row.querySelector('.duration');

                    if (fromDate && toDate) {
                        let startDate = new Date(fromDate);
                        let endDate = new Date(toDate);

                        if (startDate <= endDate) {
                            let difference = Math.ceil((endDate - startDate) / (1000 * 60 * 60 * 24)); // Convert milliseconds to days
                            durationField.value = difference + 1;
                        } else {
                            durationField.value = 0; // Invalid date range
                        }
                    }
                }
            </script>

            <script>
                <?php
                if (!empty($_REQUEST['id']) && $_REQUEST['mode'] == 'sales_order') { ?>
                    $(document).on('click', '.addMore', function() {
                        var rowCount = $('.sales_productTable tr').length + 1;
                        var row = ` <tr>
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
                                                                   
              <td>
                <input class="form-control period_from" id="period_from" name="period_from[]" type="date" required
                    onchange="calculateDuration(this)">
              </td>

              <td>
             <input class="form-control period_to" id="period_to" name="period_to[]" type="date" required
            onchange="calculateDuration(this)">
              </td>
            <td>
                 <input class="form-control duration" name="duration[]" type="number" readonly>
             </td>
              <td><input type="number" class="form-control sales_price" name="rate[]" readonly></td>
            <td><input type="number" class="form-control" name="quantity[]" value="" required="" placeholder="Qty"></td>
            <td>
                <select class="form-control gst_rate" name="gst_rate[]" required="">
                    <option value="0">0%</option>
                    <option value="5">5%</option>
                    <option value="12">12%</option>
                    <option value="18">18%</option>
                    <option value="28">28%</option>
                </select>
            </td>
            <td><input type="text" class="form-control net_amount" name="net_amount[]" placeholder="Net Amount" readonly></td>
            <td><button type="button" class="btn btn-danger removeRow"><i class="fa fa-trash" aria-hidden="true"></i></button></td>
        </tr>
    `;
                        $('#sales_productTable').append(row);
                        $('.description').select2();
                        calculateTotals();
                    });
                <?php } else { ?>
                    $(document).on('click', '.addMore', function() {
                        var rowCount = $('.sales_productTable tr').length + 1;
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
            <td>
                <input class="form-control period_from" id="period_from" name="period_from[]" type="date" required onchange="calculateDuration(this)">
            </td>
            <td>
             <input class="form-control period_to" id="period_to" name="period_to[]" type="date" required onchange="calculateDuration(this)">
            </td>
            <td>
            <input class="form-control duration" name="duration[]" type="number" readonly>
            </td>
              <td><input type="number" class="form-control sales_price" name="rate[]" readonly></td>
            <td><input type="number" class="form-control" name="quantity[]" value="" placeholder="Qty"></td>
            <td>
                <select class="form-control gst_rate" name="gst_rate[]">
                    <option value="0">0%</option>
                    <option value="5">5%</option>
                    <option value="12">12%</option>
                    <option value="18">18%</option>
                    <option value="28">28%</option>
                </select>
            </td>
            <td><input type="text" class="form-control net_amount" name="net_amount[]" placeholder="Net Amount" readonly></td>
            <td><button type="button" class="btn btn-danger removeRow"><i class="fa fa-trash" aria-hidden="true"></i></button></td>
        </tr>
    `;
                        $('#sales_productTable').append(row);
                        $('.description').select2();
                        calculateTotals();
                    });
                <?php } ?>
            </script>
        </body>

        </html>
<?php
    } else {

        $ai_core->aiGoPage("dashboard.php");
    }
}



?>