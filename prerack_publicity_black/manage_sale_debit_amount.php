<?php
include('root/config.php');
// error_reporting(E_ALL);

$page_nm = "Sals Debit Amount";
$pageUrl = "manage_sale_debit_amount.php";

if ($_GET['mode'] != '') {

    $id = (int) $_REQUEST['id'];

    if (isset($_POST['btn_submit'])) {
        $com_id = $_POST['com_id'];
        $party_name = $_POST['party_name'];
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
        $gst_rate = $_POST['gst_rate'];
        $quantity = $_POST['quantity'];
        $net_amount = $_POST['net_amount'];
        $grand_total = $_POST['grand_total'];
        $status = "Active";


        if ($_POST['id'] == '' && $_POST['mode'] == 'add') {
            $query = "INSERT INTO tbl_quotation_black SET 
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

                $query_pro = "INSERT INTO tbl_quotation_product_black SET 
                party_id = '" . $last_id . "',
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
        $update_query = "UPDATE tbl_quotation_black SET 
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

        $delete_products_query = "DELETE FROM tbl_quotation_product_black WHERE party_id = '" . $id . "'";
        $ai_db->aiQuery($delete_products_query);

        // Insert updated product details
        for ($i = 0; $i < count($description); $i++) {
            $desc = $description[$i];
            $hsn = $hsn_code[$i];
            $rate_val = $rate[$i];
            $gst_rate = $gst_rate[$i];
            $qty = $quantity[$i];
            $net_amt = $net_amount[$i];


            $insert_product_query = "INSERT INTO tbl_quotation_product_black SET 
            party_id = '" . $id . "',
            description = '" . $desc . "',
            hsn_code = '" . $hsn . "',
            rate = '" . $rate_val . "',
            gst_rate = '" . $gst_rate . "',
            quantity = '" . $qty . "',
            net_amount = '" . $net_amt . "'";

            $ai_db->aiQuery($insert_product_query);
        }

        // Redirect after success
        $ai_core->aiGoPage($pageUrl . "?msg=2");
    }


    // delete record
    if ($_GET['mode'] == 'delete' && $id != '') {
        $qry_del_su = "DELETE from tbl_quotation_black WHERE id=" . $id;
        $ai_db->aiQuery($qry_del_su);

        $qry_procut_del = "DELETE from tbl_quotation_product_black WHERE id=" . $id;
        $ai_db->aiQuery($qry_procut_del);

        $ai_core->aiGoPage($pageUrl . "?msg=3");
    }

    if ($_GET['id'] != '' && $_GET['mode'] == 'Active') {
        $editqry2 = "UPDATE tbl_quotation_black SET 
            status='Active'
            WHERE id=" . $id;

        $ai_db->aiQuery($editqry2);
        $ai_core->aiGoPage($pageUrl . "?msg=2");
    }
    // recored status deactive to active update code 
    if ($_GET['id'] != '' && $_GET['mode'] == 'Deactive') {
        $editqry2 = "UPDATE tbl_quotation_black SET 
            status='Deactive'
            WHERE id=" . $id;

        $ai_db->aiQuery($editqry2);
        $ai_core->aiGoPage($pageUrl . "?msg=2");
    }
    // get data for edit
    if ($id != '') {
        $qry = "SELECT * FROM tbl_quotation_black WHERE id=" . $id;
        $row = $ai_db->aiGetQueryObj($qry);
    }
} else {
    // select all record
    $qry = "SELECT * FROM tbl_quotation_black ORDER BY id ASC";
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
                                                <select class="form-control" id="com_id" name="com_id">
                                                    <option value="">Select company</option>
                                                    <?php
                                                    $qry_branch = "SELECT * FROM tbl_company_black ORDER BY id ASC";
                                                    $result_branch = $ai_db->aiGetQueryObj($qry_branch);
                                                    foreach ($result_branch as $row_company) {
                                                    ?>
                                                        <option value="<?php echo $row_company->id; ?>" <?php if ($row[0]->com_id == $row_company->id) {
                                                                                                            echo "selected";
                                                                                                        } ?>><?php echo $row_company->company_name; ?></option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>

                                            <div class="col-md-3">
                                                <label for="party_name" class="col-form-label">Party Name</label>
                                                <select class="form-control" id="party_name" name="party_name">
                                                    <option value="">Select Party Name</option>
                                                </select>
                                            </div>


                                            <div class="col-md-3">
                                                <label class="col-sm-12 col-form-label">Sale Total</label>
                                                <input class="form-control" id="sale_total" name="sale_total" type="text"
                                                    placeholder="Enter Sale Total">
                                                <small id="gstin-error" class="text-danger" style="display: none;">
                                                </small>
                                            </div>

                                            <div class="col-md-3">
                                                <label for="current_date" class="col-form-label">Select Date</label>
                                                <input class="form-control" id="current_date" name="current_date" type="date" required="">
                                                <div class="invalid-feedback">Please select a valid date.</div>
                                            </div>


                                            <div class="col-md-4">
                                                <label class="col-sm-12 col-form-label">Debit Amount</label>
                                                <input class="form-control" id="debit_amount" name="debit_amount" type="text"
                                                    placeholder="Enter Debit">
                                                <small id="gstin-error" class="text-danger" style="display: none;">
                                                </small>
                                            </div>


                                            <div class="col-md-4">
                                                <label class="col-sm-12 col-form-label">Pending Amount</label>
                                                <input class="form-control" id="pending_amount" name="pending_amount" type="text"
                                                    placeholder="Enter Pending Amount" required="">
                                                <small id="gstin-error" class="text-danger" style="display: none;">
                                                </small>
                                            </div>



                                            <div class="col-md-4">
                                                <label for="rca" class="col-form-label">Cash/Bank</label>
                                                <select class="form-control" id="Cash_Bank" name="Cash_Bank" required="">
                                                    <option value="">Select Cash/Bank</option>
                                                    <option value="Cash"
                                                        <?php echo isset($row[0]->Cash_Bank) && $row[0]->Cash_Bank == "Cash" ? 'selected' : ''; ?>>
                                                        Cash</option>
                                                    <option value="Bank"
                                                        <?php echo isset($row[0]->Cash_Bank) && $row[0]->Cash_Bank == "Bank" ? 'selected' : ''; ?>>
                                                        Bank</option>
                                                </select>
                                                <div class="invalid-feedback">Please enter a valid Cash/Bank.</div>
                                            </div>


                                            <div class="col-sm-12 py-3">
                                                <label for="due_date" class="col-form-label">Terms and Conditions</label>
                                                <textarea name="terms_conditions" id="terms_conditions" class="form-control"></textarea>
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
                                                    <th>Totle Amount</th>
                                                    <th>Debit Amount </th>
                                                    <th>Pending Amount</th>
                                                    <th>Date</th>
                                                    <th>Type</th>
                                                    <th>Remark</th>
                                                    <th>Last Update</th>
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
                                                            <td><?php echo $row->quotation_no; ?></td>
                                                            <td><?php echo $row->quotation_no; ?></td>
                                                            <td><?php echo $row->quotation_no; ?></td>
                                                            <td><?php echo $row->quotation_no; ?></td>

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


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <?php include "include/js.php"; ?>

    <?php include "include/extrajs.php"; ?>

    <?php include "include/msg.php"; ?>
    <script>
        $(document).ready(function() {
            var today = new Date();
            var formattedDate = today.toISOString().split('T')[0]; // Formats as YYYY-MM-DD
            $('#current_date').val(formattedDate);
        });
    </script>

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
                                        '<option value="' + party.id + '">' + party.party_name + '</option>'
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

            if ($('#com_id').val() !== "") {
                $("#com_id").trigger("change");
            }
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