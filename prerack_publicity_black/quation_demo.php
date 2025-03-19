<?php
include('root/config.php');

// error_reporting(E_ALL);

$page_nm = "Purchase Quotation";
$pageUrl = "purchase_quotation.php";
$pageUrl1 = "quotation_pdf.php";

if ($_GET['mode'] != '') {

    $id = (int) $_REQUEST['id'];

    if (isset($_POST['btn_submit'])) {
        $com_id = $_POST['com_id'];
        $parsion_id = $_POST['parsion_id'];
        $vendor_id = $_POST['vendor_id'];
        $address = $_POST['address'];
        $quotation_no = $_POST['quotation_no'];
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

        $gst_rate = $_POST['gst_rate'];
        $quantity = $_POST['quantity'];
        $net_amount = $_POST['net_amount'];
        $grand_total = $_POST['grand_total'];
        $status = "Active";

        if ($_POST['id'] == '' && $_POST['mode'] == 'add') {
            $query = "INSERT INTO tbl_purchase_quotation SET 
                com_id='" . $com_id . "',
                parsion_id='" . $parsion_id . "',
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
                $gst_rate = $gst_rate[$i];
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


        if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {
            $update_query = "UPDATE tbl_purchase_quotation SET 
            com_id='" . $com_id . "',
            vendor='" . $vendor . "',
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
                $gst_rate = $gst_rate[$i];
                $qty = $quantity[$i];
                $net_amt = $net_amount[$i];
                $new_pro_id = @$_POST['new_pro_id'][$i];

                if ($new_pro_id == "") {
                    $insert_product_query = "INSERT INTO tbl_purchase_quotation_product SET 
                            vendor = '" . $id . "',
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

            $qry_procut_del = "DELETE from tbl_purchase_quotation_product WHERE id=" . $id;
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
    }
} else {

    $quotation_query = "SELECT * FROM tbl_purchase_quotation ORDER BY id DESC";
    $result_qq = $ai_db->aiGetQueryObj($quotation_query);
}

$quotation = "SELECT * FROM tbl_purchase_quotation ORDER BY id DESC";
$result = $ai_db->aiGetQueryObj($quotation);

$quotation_id = $result[0]->id;
$quotation_no = str_pad($quotation_id + 1, 3, 0, STR_PAD_LEFT);
$number = 'QN-' . $quotation_no;
$validation = "data-parsley-required='true'";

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
                                                <select class="form-control" id="com_id" name="com_id">
                                                    <option value="">Select company</option>
                                                    <?php
                                                    $qry_branch = "SELECT * FROM tbl_company ORDER BY id ASC";
                                                    $result_branch = $ai_db->aiGetQueryObj($qry_branch);
                                                    foreach ($result_branch as $row_company) {
                                                    ?>
                                                        <option value="<?php echo $row_company->id; ?>"
                                                            <?php echo ($row[0]->com_id == $row_company->id) ? "selected" : ""; ?>>
                                                            <?php echo $row_company->company_name; ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                            </div>

                                            <div class="col-md-3">
                                                <label for="vendor" class="col-form-label">Vendor Name</label>
                                                <select class="form-control" id="vendor" name="vendor_id">
                                                    <option value="">Select vendor Name</option>
                                                </select>
                                            </div>



                                            <div class="col-md-3">
                                                <label for="quotation_no" class="col-form-label">Quotation No</label>
                                                <input class="form-control" id="quotation_no" name="quotation_no"
                                                    type="text" required readonly value="<?php
                                                                                            if (isset($row) && isset($row[0]->quotation_no)) {
                                                                                                echo $row[0]->quotation_no;
                                                                                            } else {
                                                                                                echo isset($number) ? $number : '';
                                                                                            }
                                                                                            ?>" placeholder="Enter Quotation No">

                                                <div class="invalid-feedback">Please enter a valid Quotation No.</div>
                                            </div>


                                            <div class="col-md-3">
                                                <label for="address" class="col-form-label">Address</label>
                                                <textarea class="form-control address" id="address" name="address" rows="1"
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
                                                            <!-- <th>HSN Code</th> -->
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
                                                                    <select class="description form-control"
                                                                        name="description[]">
                                                                        <option value="">Select Product</option>
                                                                        <?php
                                                                        $qry_product = "SELECT * FROM tbl_product_details_black ORDER BY id ASC";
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
                                                                        name="quantity[]" placeholder="Qty"></td>
                                                                <td>
                                                                    <select class="form-control gst_rate" name="gst_rate[]">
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
                                                        $qry_pro_tbl = "SELECT * FROM tbl_purchase_quotation_product WHERE vendor_id = " . $id;
                                                        $row_pro_tbl = $ai_db->aiGetQueryObj($qry_pro_tbl);
                                                        ?>

                                                        <tbody id="productTable">
                                                            <?php foreach ($row_pro_tbl as $mcrow) { ?>
                                                                <tr>
                                                                    <td>1</td>
                                                                    <input type="hidden" class="form-control" name="new_pro_id[]"
                                                                        value="<?php echo htmlspecialchars($mcrow->id); ?>">

                                                                    <td>
                                                                        <select class="description form-control"
                                                                            name="description[]">
                                                                            <option value="">Select Product</option>
                                                                            <?php
                                                                            $qry_product = "SELECT * FROM tbl_product_details_black ORDER BY id ASC";
                                                                            $result_pro_details = $ai_db->aiGetQueryObj($qry_product);
                                                                            $selected_product_id = isset($selected_product_id) ? $selected_product_id : '';

                                                                            foreach ($result_pro_details as $row_pro) {
                                                                                $selected = ($row_pro->id == $selected_product_id) ? '' : 'selected'; // Set 'selected' if it matches
                                                                                echo '<option value="' . $row_pro->id . '" ' . $selected . '>' . $row_pro->product_name . '</option>';
                                                                            }
                                                                            ?>
                                                                        </select>
                                                                    </td>


                                                                    <td>
                                                                        <input type="text" class="form-control hsn_code "
                                                                            name="hsn_code[]"
                                                                            value="<?php echo htmlspecialchars($mcrow->hsn_code); ?>"
                                                                            placeholder="HSN Code">
                                                                    </td>

                                                                    <td>
                                                                        <input type="number" class="form-control sales_price"
                                                                            name="rate[]"
                                                                            value="<?php echo htmlspecialchars($mcrow->rate); ?>"
                                                                            placeholder="Rate">
                                                                    </td>

                                                                    <td>
                                                                        <input type="number" class="form-control" name="quantity[]"
                                                                            value="<?php echo htmlspecialchars($mcrow->quantity); ?>"
                                                                            placeholder="Qty">
                                                                    </td>

                                                                    <?php
                                                                    $gst_rate = isset($mcrow->gst_rate) ? $mcrow->gst_rate : '';
                                                                    ?>
                                                                    <td>
                                                                        <select class="form-control gst_rate" name="gst_rate[]">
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
                                                                        <input type="text" class="form-control net_amount"
                                                                            value="<?php echo htmlspecialchars($mcrow->net_amount); ?>"
                                                                            name="net_amount[]" placeholder="Net Amount" readonly>
                                                                    </td>

                                                                    <td>
                                                                        <button type="button" class="btn btn-danger removeRow"><i
                                                                                class="fa fa-trash" aria-hidden="true"></i></button>
                                                                    </td>
                                                                </tr>
                                                            <?php } ?>
                                                        </tbody>

                                                    <?php } ?>
                                                </table>
                                            </div>
                                            <div class="col-sm-12 py-3">
                                                <div class="row">
                                                    <div class="col-sm-7">
                                                        <div class="mb-2 row">
                                                            <div class="col-sm-9">
                                                                <label for="due_date" class="col-form-label col-sm-3 ">term
                                                                    and condition</label>
                                                                <textarea name="term_con" id="term_con"
                                                                    class="form-control text-right"><?php echo $row[0]->term_con; ?></textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-5">
                                                        <div class="input-group mb-3">
                                                            <span class="input-group-text">Total Amount:</span>
                                                            <input type="text" id="totalAmount" name="total"
                                                                class="form-control text-right"
                                                                value="<?php echo isset($row[0]->total) ? $row[0]->total : ''; ?>"
                                                                placeholder="₹0.00" readonly>
                                                        </div>
                                                        <div class="input-group mb-3">
                                                            <span class="input-group-text">CGST:</span>
                                                            <input type="text" id="cgst" name="cgst"
                                                                class="form-control text-right"
                                                                value="<?php echo isset($row[0]->cgst) ? $row[0]->cgst : ''; ?>"
                                                                placeholder="₹0.00" readonly>
                                                        </div>
                                                        <div class=" input-group mb-3">
                                                            <span class="input-group-text">SGST:</span>
                                                            <input type="text" id="sgst" name="sgst"
                                                                class="form-control text-right"
                                                                value="<?php echo isset($row[0]->sgst) ? $row[0]->sgst : ''; ?>"
                                                                placeholder="₹0.00" readonly>
                                                        </div>
                                                        <div class="input-group mb-3">
                                                            <span class="input-group-text">Grand Total:</span>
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
                                            <i class="fa fa-table"></i> Products Details
                                        </p>
                                        <?php if ($_REQUEST['mode'] != 'add') { ?>
                                            <a href="<?php echo ADMIN_URL . $pageUrl . '?mode=add'; ?>"
                                                class="btn btn-success btn-sm" title="Add New">
                                                <i class="fa-solid fa-plus"></i>
                                            </a>
                                        <?php } ?>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive custom-scrollbar ">
                                        <table class="table table-striped table-hover table-bordered" id="">
                                            <thead class="thead-dark">
                                                <tr>
                                                    <th>PDF </th>
                                                    <th>Vendor Name </th>
                                                    <th>Quotation</th>
                                                    <th>Date </th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $counter = 1;
                                                if (COUNT($result) > 0) {
                                                    foreach ($result as $row) {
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
                                                            <td><?php echo $row->date; ?></td>
                                                            <td><?php
                                                                if ($row->status == 'Active') {
                                                                ?>
                                                                    <a href="<?php echo $pageUrl . "?mode=Deactive&id=" . $row->id . ""; ?>"
                                                                        class="btn btn-raised btn-danger btn-sm square btn-min-width mr-1 mb-1">Deactive</a>
                                                                <?php } else { ?>
                                                                    <a href="<?php echo $pageUrl . "?mode=Active&id=" . $row->id . ""; ?>"
                                                                        class="btn btn-raised btn-success btn-sm square btn-min-width mr-1 mb-1">Active</a>
                                                                <?php } ?>
                                                                <?php
                                                                if ($row->status != 'Created') {
                                                                ?>
                                                                    <a href="<?php echo $pageUrl . "?mode=purchase_order&id=" . $row->id . ""; ?>"
                                                                        class="btn btn-raised btn-success square btn-min-width mr-1 mb-1">Generate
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
                                                                    <a href="<?php echo $pageUrl . "?mode=edit&id=" . $row->id . ""; ?>"
                                                                        class="text-primary text-lg m-1" style="font-size:20px;"><i
                                                                            class="fa fa-edit"></i></a>
                                                                    <a href="<?php echo $pageUrl . "?mode=delete&id=" . $row->id . ""; ?>"
                                                                        class="delete_check text-danger text-lg m-1"
                                                                        style="font-size:20px;"><i class="fa fa-trash-o"></i></a>
                                                                <?php } ?>
                                                            </td>
                                                        </tr>
                                                    <?php
                                                    }
                                                } else {
                                                    ?>
                                                    <tr>
                                                        <td colspan="6" class="text-center">No Records Found</td>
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
            $('#com_id').change(function() {
                var companyId = $(this).val();
                $('#vendor').html('<option value="">Select vendor Name</option>'); // Reset vendor dropdown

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
                                        '<option value="' + vendor.id + '">' +
                                        vendor.vendor + '</option>'
                                    );
                                });
                            }
                        },
                        error: function() {
                            alert('Failed to fetch vendor names.');
                        }
                    });
                }
            });

            // Trigger change event if company is pre-selected
            if ($('#com_id').val() !== '') {
                $('#com_id').trigger('change');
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

</body>

</html>