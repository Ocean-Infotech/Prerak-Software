<?php
include('root/config.php');
// error_reporting(E_ALL);

$page_nm = "Seals   ";
$pageUrl = "seals.php";

if ($_GET['mode'] != '') {

    $id = (int) $_REQUEST['id'];

    if (isset($_POST['btn_submit'])) {
        $com_id = $_POST['com_id'];
        $party_name = $_POST['party_name'];
        $address = $_POST['address'];
        $Invoic_no = $_POST['Invoic_no'];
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
        $quantity = $_POST['quantity'];
        $net_amount = $_POST['net_amount'];
        $grand_total = $_POST['grand_total'];
        $status = "Active";


        if ($_POST['id'] == '' && $_POST['mode'] == 'add') {
            $query = "INSERT INTO tbl_seals SET 
            com_id='" . $com_id . "',
            party_name='" . $party_name . "',
            address='" . $address . "',
            Invoic_no='" . $Invoic_no . "',
            date='" . $date . "',
            rca_no='" . $rca_no . "',
            state='" . $state . "',
            gst_in_no='" . $gst_in_no . "',
            sgst='" . $sgst . "',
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
                $qty = $quantity[$i];
                $net_amt = $net_amount[$i];

                $query_pro = "INSERT INTO tbl_seals_product SET 
                party_id = '" . $last_id . "',
                description = '" . $desc . "',
                hsn_code = '" . $hsn . "',
                rate = '" . $rate_val . "',
                quantity = '" . $qty . "',
                net_amount = '" . $net_amt . "'";

                $ai_db->aiQuery($query_pro);
            }

            $ai_core->aiGoPage($pageUrl . "?msg=1");
        }
    }


    if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {
        $update_query = "UPDATE tbl_seals SET 
        com_id='" . $com_id . "',
        party_name='" . $party_name . "',
        address='" . $address . "',
        quotation_no='" . $quotation_no . "',
        date='" . $date . "',
        rca_no='" . $rca_no . "',
        state='" . $state . "',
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
                $insert_product_query = "INSERT INTO tbl_seals_product SET 
                        party_id = '" . $id . "',
                        description = '" . $desc . "',
                        hsn_code = '" . $hsn . "',
                        rate = '" . $rate_val . "',
                        gst_rate = '" . $gst_rate . "',
                        quantity = '" . $qty . "',
                        net_amount = '" . $net_amt . "'";
                $ai_db->aiQuery($insert_product_query);
            } else {
                $pro_query = "UPDATE tbl_seals_product SET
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
        $qry_del_su = "DELETE from tbl_seals WHERE id=" . $id;
        $ai_db->aiQuery($qry_del_su);

        $qry_procut_del = "DELETE from tbl_seals_product WHERE id=" . $id;
        $ai_db->aiQuery($qry_procut_del);
        $ai_core->aiGoPage($pageUrl . "?msg=3");
    }

    if ($_GET['id'] != '' && $_GET['mode'] == 'Active') {
        $editqry2 = "UPDATE tbl_seals SET 
            status='Active'
            WHERE id=" . $id;

        $ai_db->aiQuery($editqry2);
        $ai_core->aiGoPage($pageUrl . "?msg=2");
    }
    // recored status deactive to active update code 
    if ($_GET['id'] != '' && $_GET['mode'] == 'Deactive') {
        $editqry2 = "UPDATE tbl_seals SET 
            status='Deactive'
            WHERE id=" . $id;

        $ai_db->aiQuery($editqry2);
        $ai_core->aiGoPage($pageUrl . "?msg=2");
    }
    // get data for edit
    if ($id != '') {
        $qry = "SELECT * FROM tbl_seals WHERE id=" . $id;
        $row = $ai_db->aiGetQueryObj($qry);
    }
} else {
    // select all record
    $qry = "SELECT * FROM tbl_seals ORDER BY id ASC";
    $result = $ai_db->aiGetQueryObj($qry);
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
                                                <select class="form-control" id="com_id" name="com_id"
                                                    <?php echo $dropdown_disabled; ?>>
                                                    <option value="">Select company</option>
                                                    <?php
                                                    $qry_branch = "SELECT * FROM tbl_company ORDER BY id ASC";
                                                    $result_branch = $ai_db->aiGetQueryObj($qry_branch);
                                                    foreach ($result_branch as $row_company) {
                                                        $selected = ($row_company->id == $row[0]->com_id) ? 'selected' : '';
                                                        echo '<option value="' . $row_company->id . '" ' . $selected . '>' . $row_company->company_name . '</option>';
                                                    }
                                                    ?>
                                                </select>
                                            </div>

                                            <div class="col-md-3">
                                                <label for="Party Name " class="col-form-label">Party Name</label>
                                                <select class="form-control" id="party_name" name="party_name"
                                                    <?php echo $dropdown_disabled; ?>>
                                                    <option value="">Select company</option>
                                                    <?php
                                                    $qry_clients = "SELECT * FROM tbl_clients ORDER BY id ASC";
                                                    $result_clients = $ai_db->aiGetQueryObj($qry_clients);
                                                    foreach ($result_clients as $row_clients) {
                                                        $selected = ($row_clients->id == $row[0]->party_name) ? 'selected' : '';
                                                        echo '<option value="' . $row_clients->id . '" ' . $selected . '>' . $row_clients->party_name . '</option>';
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="col-sm-12 col-form-label">GSTIN</label>
                                                <input class="form-control" id="gst_in_no" name="gst_in_no" type="text"
                                                    required value="<?php echo $row[0]->gst_in_no; ?>"
                                                    placeholder="Enter GSTIN" maxlength="15"
                                                    style="text-transform: uppercase;" oninput="validateGSTIN()">
                                                <small id="gstin-error" class="text-danger" style="display: none;">Please
                                                    enter a valid GSTIN in the format: XXLLLLL0000X0X.</small>
                                            </div>

                                            <div class="col-md-3">
                                                <label for="Invoic_no" class="col-form-label">Invoic No</label>
                                                <input class="form-control" id="Invoic_no" name="Invoic_no" type="text"
                                                    required=""
                                                    value="<?php echo isset($row[0]->Invoic_no) ? $row[0]->Invoic_no : ''; ?>"
                                                    placeholder="Enter Invoic No">
                                                <div class="invalid-feedback">Please enter a valid Invoic No.</div>
                                            </div>

                                            <div class="col-md-3">
                                                <label for="address" class="col-form-label">Address</label>
                                                <textarea class="form-control" id="address" name="address" rows="1"
                                                    required=""
                                                    placeholder="Enter Address"><?php echo isset($row[0]->address) ? $row[0]->address : ''; ?></textarea>
                                                <div class="invalid-feedback">Please enter a valid Address.</div>
                                            </div>

                                            <div class="col-md-3">
                                                <label for="state" class="col-form-label">State</label>
                                                <select class="form-control" id="state" name="state" required="">
                                                    <option value="">Select State</option>
                                                    <option value="Andhra Pradesh"
                                                        <?php echo isset($row[0]->state) && $row[0]->state == "Andhra Pradesh" ? 'selected' : ''; ?>>
                                                        Andhra Pradesh</option>
                                                    <option value="Arunachal Pradesh"
                                                        <?php echo isset($row[0]->state) && $row[0]->state == "Arunachal Pradesh" ? 'selected' : ''; ?>>
                                                        Arunachal Pradesh</option>
                                                    <option value="Assam"
                                                        <?php echo isset($row[0]->state) && $row[0]->state == "Assam" ? 'selected' : ''; ?>>
                                                        Assam</option>
                                                    <option value="Bihar"
                                                        <?php echo isset($row[0]->state) && $row[0]->state == "Bihar" ? 'selected' : ''; ?>>
                                                        Bihar</option>
                                                    <option value="Chhattisgarh"
                                                        <?php echo isset($row[0]->state) && $row[0]->state == "Chhattisgarh" ? 'selected' : ''; ?>>
                                                        Chhattisgarh</option>
                                                    <option value="Goa"
                                                        <?php echo isset($row[0]->state) && $row[0]->state == "Goa" ? 'selected' : ''; ?>>
                                                        Goa</option>
                                                    <option value="Gujarat"
                                                        <?php echo isset($row[0]->state) && $row[0]->state == "Gujarat" ? 'selected' : ''; ?>>
                                                        Gujarat</option>
                                                    <option value="Haryana"
                                                        <?php echo isset($row[0]->state) && $row[0]->state == "Haryana" ? 'selected' : ''; ?>>
                                                        Haryana</option>
                                                    <option value="Himachal Pradesh"
                                                        <?php echo isset($row[0]->state) && $row[0]->state == "Himachal Pradesh" ? 'selected' : ''; ?>>
                                                        Himachal Pradesh</option>
                                                    <option value="Jharkhand"
                                                        <?php echo isset($row[0]->state) && $row[0]->state == "Jharkhand" ? 'selected' : ''; ?>>
                                                        Jharkhand</option>
                                                    <option value="Karnataka"
                                                        <?php echo isset($row[0]->state) && $row[0]->state == "Karnataka" ? 'selected' : ''; ?>>
                                                        Karnataka</option>
                                                    <option value="Kerala"
                                                        <?php echo isset($row[0]->state) && $row[0]->state == "Kerala" ? 'selected' : ''; ?>>
                                                        Kerala</option>
                                                    <option value="Madhya Pradesh"
                                                        <?php echo isset($row[0]->state) && $row[0]->state == "Madhya Pradesh" ? 'selected' : ''; ?>>
                                                        Madhya Pradesh</option>
                                                    <option value="Maharashtra"
                                                        <?php echo isset($row[0]->state) && $row[0]->state == "Maharashtra" ? 'selected' : ''; ?>>
                                                        Maharashtra</option>
                                                    <option value="Manipur"
                                                        <?php echo isset($row[0]->state) && $row[0]->state == "Manipur" ? 'selected' : ''; ?>>
                                                        Manipur</option>
                                                    <option value="Meghalaya"
                                                        <?php echo isset($row[0]->state) && $row[0]->state == "Meghalaya" ? 'selected' : ''; ?>>
                                                        Meghalaya</option>
                                                    <option value="Mizoram"
                                                        <?php echo isset($row[0]->state) && $row[0]->state == "Mizoram" ? 'selected' : ''; ?>>
                                                        Mizoram</option>
                                                    <option value="Nagaland"
                                                        <?php echo isset($row[0]->state) && $row[0]->state == "Nagaland" ? 'selected' : ''; ?>>
                                                        Nagaland</option>
                                                    <option value="Odisha"
                                                        <?php echo isset($row[0]->state) && $row[0]->state == "Odisha" ? 'selected' : ''; ?>>
                                                        Odisha</option>
                                                    <option value="Punjab"
                                                        <?php echo isset($row[0]->state) && $row[0]->state == "Punjab" ? 'selected' : ''; ?>>
                                                        Punjab</option>
                                                    <option value="Rajasthan"
                                                        <?php echo isset($row[0]->state) && $row[0]->state == "Rajasthan" ? 'selected' : ''; ?>>
                                                        Rajasthan</option>
                                                    <option value="Sikkim"
                                                        <?php echo isset($row[0]->state) && $row[0]->state == "Sikkim" ? 'selected' : ''; ?>>
                                                        Sikkim</option>
                                                    <option value="Tamil Nadu"
                                                        <?php echo isset($row[0]->state) && $row[0]->state == "Tamil Nadu" ? 'selected' : ''; ?>>
                                                        Tamil Nadu</option>
                                                    <option value="Telangana"
                                                        <?php echo isset($row[0]->state) && $row[0]->state == "Telangana" ? 'selected' : ''; ?>>
                                                        Telangana</option>
                                                    <option value="Tripura"
                                                        <?php echo isset($row[0]->state) && $row[0]->state == "Tripura" ? 'selected' : ''; ?>>
                                                        Tripura</option>
                                                    <option value="Uttar Pradesh"
                                                        <?php echo isset($row[0]->state) && $row[0]->state == "Uttar Pradesh" ? 'selected' : ''; ?>>
                                                        Uttar Pradesh</option>
                                                    <option value="Uttarakhand"
                                                        <?php echo isset($row[0]->state) && $row[0]->state == "Uttarakhand" ? 'selected' : ''; ?>>
                                                        Uttarakhand</option>
                                                    <option value="West Bengal"
                                                        <?php echo isset($row[0]->state) && $row[0]->state == "West Bengal" ? 'selected' : ''; ?>>
                                                        West Bengal</option>
                                                </select>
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
                                                        <?php echo isset($row[0]->rca_no) && $row[0]->rca_no == "No" ? 'selected' : ''; ?>>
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
                                                                    class="btn btn-primary btn-sm addMore"><i
                                                                        class="fa fa-plus" aria-hidden="true"></i></button>
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <?php if ($_REQUEST['mode'] == "add") { ?>
                                                        <tbody id="productTable">
                                                            <tr>
                                                                <td>1</td>
                                                                <td><input type="text" class="form-control" name="description[]"
                                                                        placeholder="Description"></td>
                                                                <td><input type="text" class="form-control" name="hsn_code[]"
                                                                        placeholder="HSN Code"></td>
                                                                <td><input type="number" class="form-control" name="rate[]"
                                                                        placeholder="Rate"></td>
                                                                <td><input type="number" class="form-control" name="quantity[]"
                                                                        placeholder="Qty"></td>
                                                                <td>
                                                                    <select class="form-control gst_rate" name="gst_rate[]">
                                                                        <option value="0"
                                                                            <?php echo isset($row[0]->state) && $row[0]->state == "0" ? 'selected' : ''; ?>>
                                                                            0%</option>
                                                                        <option value="5"
                                                                            <?php echo isset($row[0]->state) && $row[0]->state == "5" ? 'selected' : ''; ?>>
                                                                            5%</option>
                                                                        <option value="12"
                                                                            <?php echo isset($row[0]->state) && $row[0]->state == "12" ? 'selected' : ''; ?>>
                                                                            12%</option>
                                                                        <option value="18"
                                                                            <?php echo isset($row[0]->state) && $row[0]->state == "18" ? 'selected' : ''; ?>>
                                                                            18%</option>
                                                                        <option value="28"
                                                                            <?php echo isset($row[0]->state) && $row[0]->state == "28" ? 'selected' : ''; ?>>
                                                                            28%</option>

                                                                    </select>
                                                                </td>
                                                                <td><input type="text" class="form-control net_amount"
                                                                        name="net_amount[]" placeholder="Net Amount" readonly>
                                                                </td>
                                                                <td>
                                                                    <button type="button" class="btn btn-danger removeRow"><i
                                                                            class="fa fa-trash" aria-hidden="true"></i></button>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    <?php } else {  ?>
                                                        <?php
                                                        $qry_pro_tbl = "SELECT * FROM tbl_seals_product WHERE party_id=" . $id;
                                                        $row_pro_tbl = $ai_db->aiGetQueryObj($qry_pro_tbl);
                                                        ?>
                                                        <tbody id="productTable">
                                                            <?php foreach ($row_pro_tbl as $mcrow) { ?>
                                                                <tr>
                                                                    <td>1</td>
                                                                    <input type="hidden" class="form-control" name="new_pro_id[]"
                                                                        value="<?php echo $mcrow->id; ?>" placeholder="Description">
                                                                    <td><input type="text" class="form-control" name="description[]"
                                                                            value="<?php echo $mcrow->description; ?>"
                                                                            placeholder="Description"></td>
                                                                    <td><input type="text" class="form-control" name="hsn_code[]"
                                                                            value="<?php echo $mcrow->hsn_code; ?>"
                                                                            placeholder="HSN Code"></td>
                                                                    <td><input type="number" class="form-control" name="rate[]"
                                                                            value="<?php echo $mcrow->rate; ?>" placeholder="Rate">
                                                                    </td>
                                                                    <td><input type="number" class="form-control"
                                                                            value="<?php echo $mcrow->quantity; ?>"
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
                                                                            value="<?php echo $mcrow->net_amount; ?>"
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
                                                                <textarea name="" id=""
                                                                    class="form-control text-right"></textarea>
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
                                    <div class="table-responsive custom-scrollbar">
                                        <table class="table table-striped table-hover table-bordered" id="example">
                                            <thead class="thead-dark">
                                                <tr>
                                                    <th>Sr No. </th>
                                                    <th>Party Name </th>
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
                                                            <td><?php echo $counter++; ?></td>
                                                            <td><?php echo $ai_core->aiGetValue(DB_PREFIX . "clients", "party_name", "id", $row->party_name); ?>
                                                            </td>
                                                            <td><?php echo $row->Invoic_no; ?></td>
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
                                                            </td>
                                                            <td>
                                                                <!-- Action Buttons -->
                                                                <div class="">
                                                                    <a href="<?php echo $pageUrl . '?mode=edit&id=' . $row->id; ?>"
                                                                        class="btn btn-primary btn-sm px-2 py-1" title="Edit">
                                                                        <i class="fa-solid fa-pencil"></i>
                                                                    </a>
                                                                    <a href="<?php echo $pageUrl . '?mode=delete&id=' . $row->id; ?>"
                                                                        class="btn btn-danger btn-sm px-2 py-1 delete_check"
                                                                        title="Delete">
                                                                        <i class="fa-solid fa-trash"></i>
                                                                    </a>
                                                                </div>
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
    <?php include "include/js.php"; ?>

    <?php include "include/extrajs.php"; ?>

    <?php include "include/msg.php"; ?>

    <script>
        $(document).ready(function() {
            $('#com_id').change(function() {
                var companyId = $(this).val();

                // Clear the Party Name dropdown
                $('#party_name').html('<option value="">Select Party Name</option>');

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
                                response.forEach(function(party) {
                                    $('#party_name').append(
                                        '<option value="' + party.id + '">' + party
                                        .party_name + '</option>'
                                    );
                                });
                            }
                        },
                        error: function() {
                            alert('Failed to fetch party names.');
                        }
                    });
                }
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
                        url: 'fetch_parties.php',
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
    <!-- auto complate script end -->


</body>

</html>