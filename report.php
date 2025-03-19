<?php
include('root/config.php');

    $ManageStudentqry1 = "SELECT * FROM tbl_role_permissions WHERE role_id='" . $_SESSION['role_id'] . "' AND module_key='report'";
    $menuresultreu1 = $ai_db->aiGetQueryObj($ManageStudentqry1);


    if (is_array($menuresultreu1) && count($menuresultreu1) > 0) {
        if ($menuresultreu1[0]->can_read == "1") {
            $page_nm = "Reports ";
            $pageUrl = "report.php";

            if ($_GET['mode'] != '') {
                $id = (int) $_REQUEST['id'];
            } else {

                if (isset($_SESSION['c_id'])) {
                    $quotation_query = "SELECT * FROM tbl_sales_invoice  WHERE status='Completed' AND com_id='" . $_SESSION['c_id'] . "'   ORDER BY id ASC";
                } else {
                    $quotation_query = "SELECT * FROM tbl_sales_invoice ORDER BY id ASC";
                }
                $result_qq = $ai_db->aiGetQueryObj($quotation_query);
            }

            $quotation = "SELECT * FROM tbl_sales_invoice ORDER BY id DESC";
            $result = $ai_db->aiGetQueryObj($quotation);

            $quotation_id = $result[0]->id;
            $quotation_no = str_pad($quotation_id + 1, 3, 0, STR_PAD_LEFT);
            $number = 'QS-' . $quotation_no;
            $validation = "data-parsley-required='true'";


            $quotation_order = "SELECT * FROM tbl_sales_invoice ORDER BY id DESC";
            $result_order = $ai_db->aiGetQueryObj($quotation_order);

            $order_id = $result_order[0]->id;
            $order_no = str_pad($order_id + 1, 3, 0, STR_PAD_LEFT);
            $number_on = 'ON-' . $order_no;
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
                                                        <input type="hidden" name="db_party_name" id="db_party_name"
                                                            value="<?= $row[0]->party_name ?>">
                                                        <!-- Je Company nu login hoy e company avi joia -->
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
                                                            <label for="Company name" class="col-form-label">Person Name</label>
                                                            <select class="form-control" id="parsion_id" name="parsion_id" required="">
                                                                <option value="">Select Person</option>
                                                                <?php
                                                                $qry_per = "SELECT * FROM tbl_person_name   ORDER BY id ASC";
                                                                $result_per = $ai_db->aiGetQueryObj($qry_per);
                                                                foreach ($result_per as $row_per) {
                                                                ?>
                                                                    <option value="<?php echo $row_per->id; ?>" <?php if ($row[0]->com_id == $row_per->id) {
                                                                                                                    echo "selected";
                                                                                                                } ?>>
                                                                        <?php echo $row_per->person_name; ?></option>
                                                                <?php
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <label for="party_name" class="col-form-label">Party Name</label>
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
                                                                    type="text" required readonly value="<?php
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
                                                                    required readonly value="<?php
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
                                                                            <td><input type="number" class="form-control sales_price"
                                                                                    name="rate[]" readonly></td>
                                                                            <td><input type="number" class="form-control quantity"
                                                                                    name="quantity[]" value="1" placeholder="Qty"></td>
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
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <div class="table-responsive custom-scrollbar ">
                                                    <table class="table table-striped table-hover table-bordered" id="dataTable">
                                                        <thead class="thead-dark">
                                                            <tr>
                                                                <th></th>
                                                                <th><input type="text" class="form-control" id="searchParty" placeholder="Search by Party Name..." onkeyup="searchFunction()"></th>
                                                                <th></th>
                                                                <th>
                                                                    <div class="d-flex align-items-center">
                                                                        <label for="startDate" class="font-weight-bold mr-2">From:</label>
                                                                        <input type="date" class="form-control mr-3" id="startDate" style="width: 40%;" onchange="searchFunction()">

                                                                        <label for="endDate" class="font-weight-bold mr-2">To:</label>
                                                                        <input type="date" class="form-control" id="endDate" style="width: 40%;" onchange="searchFunction()">
                                                                    </div>
                                                                </th>



                                                            </tr>
                                                            <tr>
                                                                <th>Sr</th>
                                                                <th>Party Name</th>
                                                                <th>Grand Total</th>
                                                                <th>Date</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="tableBody">
                                                            <?php
                                                            $counter = 1;
                                                            if (COUNT($result_qq) > 0) {
                                                                foreach ($result_qq as $row) {
                                                                    $grandTotal = floatval(str_replace('₹', '', $row->grand_total)); // Remove ₹ and convert to number
                                                            ?>
                                                                    <tr>
                                                                        <td><?php echo $counter++; ?></td>
                                                                        <td class="party-name"><?php echo $ai_core->aiGetValue(DB_PREFIX . "clients", "party_name", "id", $row->party_name); ?></td>
                                                                        <td class="grand-total" data-value="<?php echo $grandTotal; ?>">
                                                                            ₹<?php echo $grandTotal; ?>
                                                                        </td>
                                                                        <td class="invoice-date"><?php echo $row->date; ?></td>
                                                                    </tr>
                                                                <?php
                                                                }
                                                            } else {
                                                                ?>
                                                                <tr>
                                                                    <td colspan="4" class="text-center">No Records Found</td>
                                                                </tr>
                                                            <?php } ?>
                                                        </tbody>
                                                    </table>

                                                    <!-- Display total sum -->
                                                    <div class="text-right mt-2">
                                                        <strong> Grand Total: ₹<span id="totalSum">0.00</span></strong>
                                                    </div>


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
                                            let finalGrandTotal = totalAmount + cgstTotal + sgstTotal +
                                                roundOff;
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
                        let inputParty = document.getElementById("searchParty").value.toUpperCase();
                        let startDate = document.getElementById("startDate").value;
                        let endDate = document.getElementById("endDate").value;
                        let table = document.getElementById("tableBody");
                        let tr = table.getElementsByTagName("tr");
                        let totalSum = 0;

                        for (let i = 0; i < tr.length; i++) {
                            let tdParty = tr[i].getElementsByClassName("party-name")[0];
                            let tdDate = tr[i].getElementsByClassName("invoice-date")[0];
                            let tdTotal = tr[i].getElementsByClassName("grand-total")[0];

                            if (tdParty && tdDate && tdTotal) {
                                let txtValueParty = tdParty.textContent || tdParty.innerText;
                                let txtValueDate = tdDate.textContent || tdDate.innerText;
                                let grandTotalValue = parseFloat(tdTotal.getAttribute("data-value")) || 0;

                                let rowDate = new Date(txtValueDate);
                                let start = startDate ? new Date(startDate) : null;
                                let end = endDate ? new Date(endDate) : null;

                                let dateMatch = true;
                                if (start && end) {
                                    dateMatch = rowDate >= start && rowDate <= end;
                                } else if (start) {
                                    dateMatch = rowDate >= start;
                                } else if (end) {
                                    dateMatch = rowDate <= end;
                                }

                                if (
                                    (txtValueParty.toUpperCase().indexOf(inputParty) > -1 || inputParty === "") &&
                                    dateMatch
                                ) {
                                    tr[i].style.display = "";
                                    totalSum += grandTotalValue;
                                } else {
                                    tr[i].style.display = "none";
                                }
                            }
                        }

                        document.getElementById("totalSum").innerText = totalSum.toFixed(2);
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