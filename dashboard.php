<?php
include('root/config.php');
// error_reporting(E_ALL);
$ManageStudentqry1 = "SELECT * FROM tbl_role_permissions WHERE role_id='" . $_SESSION['role_id'] . "' AND module_key='company'";
$menuresultreu1 = $ai_db->aiGetQueryObj($ManageStudentqry1);


if (is_array($menuresultreu1) && count($menuresultreu1) > 0) {
    if ($menuresultreu1[0]->can_read == "1") {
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

            <title><?php echo SITE_TITLE; ?> - Dashboard</title>
            <?php include "include/css.php"; ?>
            <style>
                .notification-card {
                    max-height: 190px; /* Adjust height as needed */
                    overflow-y: auto;
                    scrollbar-width: thin; /* For Firefox */
                }
        
                /* For Webkit Browsers (Chrome, Edge, Safari) */
                .notification-card::-webkit-scrollbar {
                    width: 6px;
                }
        
                .notification-card::-webkit-scrollbar-thumb {
                    background-color: #888;
                    border-radius: 4px;
                }
            </style>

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
                                        <h3> Dashboard</h3>
                                    </div>
                                    <div class="col-5 d-none d-xl-block">
                                    </div>
                                    <div class="col-xl-3 col-sm-5 box-col-4">
                                        <ol class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="dashboard">
                                                    <i class="fa-solid fa-house"></i>
                                                </a></li>
                                            <li class="breadcrumb-item">Dashboard</li>
                                            <!-- <li class="breadcrumb-item active">Default</li> -->
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Container-fluid starts-->
                        <div class="container-fluid default-dashboard">
                            <div class="row mt-3">
                                <div class="col-12 col-lg-6 col-xl-4">
                                    <div class="card gradient-orenge">
                                        <div class="card-body">
                                            <h5 class=" mb-0"> ₹20,00,000.00</h5>
                                            <div class="progress my-3" style="height:3px;">
                                                <div class="progress-bar" style="width:100%"></div>
                                            </div>
                                            <p class="mb-0  small-font"> 20 lakhs Sales Limit Per Year </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6 col-xl-4">
                                    <div class="card gradient-orenge">
                                        <div class="card-body">
                                            <h5 class=" mb-0"><?php
                                                                // Initialize count2
                                                                $count2 = 0;
                                                                if(isset($_SESSION['c_id'])){
                                                                    $app_qry3 = "SELECT grand_total FROM tbl_sales_invoice WHERE com_id='".$_SESSION['c_id']."'";   
                                                                }else{
                                                                    $app_qry3 = "SELECT grand_total FROM tbl_sales_invoice";
                                                                }
                                                                $app_row3 = $ai_db->aiGetQueryObj($app_qry3);

                                                                // Check if data exists
                                                                if ($app_row3) {
                                                                    foreach ($app_row3 as $row) {
                                                                        $grand_total = str_replace('₹', '', $row->grand_total);
                                                                        $count2 += (float) $grand_total;
                                                                    }
                                                                }

                                                                function indian_format2($num)
                                                                {
                                                                    return number_format((float)$num, 2, '.', ',');
                                                                }

                                                                $num4 = indian_format2($count2);
                                                                echo "₹" . $num4;
                                                                ?>
                                            </h5>
                                            <div class="progress my-3" style="height:3px;">
                                                <div class="progress-bar" style="width:100%"></div>
                                            </div>
                                            <p class="mb-0  small-font">Total Sales Per Year</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6 col-xl-4">
                                    <div class="card gradient-orange">
                                        <div class="card-body">
                                            <h5 class="mb-0">
                                                <?php
                                                $count2 = 0;
                                                if(isset($_SESSION['c_id'])){
                                                    $app_qry3 = "SELECT grand_total FROM tbl_sales_invoice WHERE com_id='".$_SESSION['c_id']."'";   
                                                }else{
                                                    $app_qry3 = "SELECT grand_total FROM tbl_sales_invoice";
                                                }
                                                    // $app_qry3 = "SELECT grand_total FROM tbl_sales_invoice";
                                                $app_row3 = $ai_db->aiGetQueryObj($app_qry3);

                                                if ($app_row3) {
                                                    foreach ($app_row3 as $row) {
                                                        $count2 += (float) str_replace('₹', '', $row->grand_total);
                                                    }
                                                }

                                                $count2 -= 2000000;

                                                echo "₹" . number_format(abs($count2), 2, '.', ',');
                                                ?>
                                            </h5>
                                            <div class="progress my-3" style="height:3px;">
                                                <div class="progress-bar" style="width:100%"></div>
                                            </div>
                                            <p class="mb-0 small-font">Pending Sales Limit Per Year</p>
                                        </div>

                                    </div>
                                </div>
                                <div class="col-12 col-lg-6 col-xl-6">
                                    <div class="card gradient-orenge">
                                        <div class="card-body">
                                            <h5 class=" mb-0"><?php
                                                                $app_qry5 = "SELECT grand_total FROM tbl_sales_invoice WHERE status='Completed' ";
                                                                $app_row5 = $ai_db->aiGetQueryObj($app_qry5);

                                                                $count5 = 0; // Default value

                                                                if ($app_row5 && isset($app_row5[0]->grand_total)) {
                                                                    $count5 = str_replace('₹', '', $app_row5[0]->grand_total); // Remove ₹ symbol
                                                                    $count5 = (float) $count5; // Convert to float for calculations
                                                                }

                                                                // Function to format numbers in Indian format
                                                                function indian_format3($num)
                                                                {
                                                                    return number_format((float)$num, 2, '.', ',');
                                                                }

                                                                $num5 = indian_format3($count5);
                                                                echo "₹" . $num5; // Add ₹ symbol only while displaying

                                                                ?></h5>
                                            <div class="progress my-3" style="height:3px;">
                                                <div class="progress-bar" style="width:100%"></div>
                                            </div>
                                            <p class="mb-0  small-font">Total Sales Payment Received</p>
                                        </div>
                                    </div>
                                    <div class="card gradient-orenge">
                                        <div class="card-body">
                                            <h5 class=" mb-0"><?php
                                                                // Fetch data from tbl_purchase_invoice
                                                                $app_qry5 = "SELECT grand_total FROM tbl_purchase_invoice WHERE status='Completed' ";
                                                                $app_row5 = $ai_db->aiGetQueryObj($app_qry5);

                                                                $count5 = 0; // Default value

                                                                if ($app_row5 && isset($app_row5[0]->grand_total)) {
                                                                    $count5 = str_replace('₹', '', $app_row5[0]->grand_total); // Remove ₹ symbol
                                                                    $count5 = (float) $count5; // Convert to float for calculations
                                                                }

                                                                // Function to format numbers in Indian format
                                                                function indian_format($num)
                                                                {
                                                                    return number_format((float)$num, 2, '.', ',');
                                                                }

                                                                $num5 = indian_format($count5);
                                                                echo "₹" . $num5; // Add ₹ symbol only while displaying

                                                                ?>


                                            </h5>
                                            <div class="progress my-3" style="height:3px;">
                                                <div class="progress-bar" style="width:100%"></div>
                                            </div>
                                            <p class="mb-0  small-font">Total Purchase Payment Payable</p>
                                        </div>
                                    </div>
                                </div>

                                <!--<div class="col-12 col-lg-6 col-xl-6">-->
                                <!--    <div class="card gradient-orenge">-->
                                <!--        <div class="card-body">-->
                                <!--            <h5 class=" mb-0">1,00,000-->
                                <!--            </h5>-->
                                <!--            <div class="progress my-3" style="height:3px;">-->
                                <!--                <div class="progress-bar" style="width:100%"></div>-->
                                <!--            </div>-->
                                <!--            <p class="mb-0  small-font">Total Purchase Payment Payable</p>-->
                                <!--        </div>-->
                                <!--    </div>-->
                                <!--</div>-->
                                <div class="col-xl-6 col-md-4 box-col-4">
                                    <div class="card">
                                        <div class="card-header d-flex justify-content-between align-items-center">
                                            <h4>All Notifications</h4>
                                        </div>
                                        <div class="card-body pt-0">
                                            <div class="notification-card p-3">
                                                <ul class="list-unstyled">
                                                    <?php
                                                    $current_date = date("Y-m-d");
                                                    
                                                    $prodact_id = [];
                                                    if(isset($_SESSION['c_id'])){
                                                        $noti_qry = "SELECT * FROM tbl_sales_invoice WHERE com_id='".$_SESSION['c_id']."'";    
                                                    }else{
                                                        $noti_qry = "SELECT * FROM tbl_sales_invoice";
                                                    }
                                                    $noti_result = $ai_db->aiGetQueryObj($noti_qry);
                                                    
                                                    foreach($noti_result as $noti_row){
                                                        $prodact_id[] = $noti_row->id;
                                                    }
                                                    
                                                    $prodact_id_count = count($prodact_id);
                                                    for($i = 0; $i < $prodact_id_count; $i++){
                                                        
                                                        $new_prodact_id = $prodact_id[$i];
                                                        
                                                        $noti_prodact_qry = "SELECT * 
                                                        FROM tbl_sales_invoice_product 
                                                        WHERE party_name = '$new_prodact_id' 
                                                        AND period_to BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 5 DAY)";
                                                        $noti_prodact_result = $ai_db->aiGetQueryObj($noti_prodact_qry);
                                                        
                                                        // print_r($noti_prodact_result);
                                                        
                                                        foreach($noti_prodact_result as $noti_prodact_row){
                                                        $party_id = $ai_core->aiGetValue("tbl_sales_invoice","party_name","id",$noti_prodact_row->party_name);
                                                        ?>
                                                        <li class="mb-3 d-flex align-items-center">
                                                            <div>
                                                                <h6 class="mb-2">Party Name :  <small> <?php echo  $ai_core->aiGetValue(DB_PREFIX . "clients", "party_name", "id", $party_id); ?> </small></h6>
                                                                <h6 class="mb-2">Prodacut Name : <small> <?php echo $ai_core->aiGetValue("tbl_product_details", "product_name", "id", $noti_prodact_row->description); ?></small></h6>
                                                                <h6>Period last Date :  <small><?php echo date("d-m-Y", strtotime($noti_prodact_row->period_to)); ?></small></h6>
                                                            </div>
                                                        </li>
                                                    <?php
                                                        }
                                                        
                                                    }
                                                    ?>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6 col-xl-6">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="card-title mb-0">Sales Outstanding</h5>
                                            <div class="row">
                                                <div class="col-sm-5">
                                                    <div class="form-group">
                                                        <label for="input-21" class="col-sm-12 col-form-label">From Date</label>
                                                        <div class="col-sm-12">
                                                            <input type="date" class="form-control" id="from_date"
                                                                name="from_date" value="<?php echo date('Y-m-d'); ?>" />
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group">
                                                        <label for="input-21" class="col-sm-12 col-form-label">To Date</label>
                                                        <div class="col-sm-12">
                                                            <input type="date" class="form-control" id="to_date" name="to_date"
                                                                value="<?php echo date('Y-m-d'); ?>" />
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-sm-2">
                                                    <div class="form-group">
                                                        <label class="col-sm-12 col-form-label"></label>
                                                        <div class="col-sm-12 mt-2">
                                                            <button type="button" name="search" id="search"
                                                                class="btn btn-primary"><i class="fa fa-search"></i></button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row" id="Total_amount">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6 col-xl-6">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="card-title mb-0">Purchase Outstanding</h5>
                                            <div class="row">
                                                <div class="col-sm-5">
                                                    <div class="form-group">
                                                        <label for="input-21" class="col-sm-12 col-form-label">From Date</label>
                                                        <div class="col-sm-12">
                                                            <input type="date" class="form-control" id="from_date_pur"
                                                                name="from_date_pur" value="<?php echo date('Y-m-d'); ?>" />
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group">
                                                        <label for="input-21" class="col-sm-12 col-form-label">To Date</label>
                                                        <div class="col-sm-12">
                                                            <input type="date" class="form-control" id="to_date_pur"
                                                                name="to_date_pur" value="<?php echo date('Y-m-d'); ?>" />
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-sm-2">
                                                    <div class="form-group">
                                                        <label class="col-sm-12 col-form-label"></label>
                                                        <div class="col-sm-12 mt-2">
                                                            <button type="button" name="search_pur" id="search_pur"
                                                                class="btn btn-primary"><i class="fa fa-search"></i></button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row" id="Total_amount_pur">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive custom-scrollbar">
                                    <table class="table table-striped table-hover table-bordered">
                                        <thead class="thead-light">

                                            <tr>
                                                <th>SR No.</th>
                                                <th>Company Name</th>
                                                <th>Invoice No.</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // echo "hiiii"; die;
                                            if (isset($_SESSION['c_id'])) {
                                                $quotation_query = "
                                             SELECT sip.*, si.party_name, si.invoice_no
                                              FROM tbl_sales_invoice_product AS sip
                                              LEFT JOIN tbl_sales_invoice AS si ON sip.party_name = si.party_name  WHERE  si.com_id = '" . $_SESSION['c_id'] . "'  
                                              AND sip.period_to BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)  
                                                          ORDER BY sip.id ASC";


                                                // $result_qq = $ai_db->aiGetQueryObj($quotation_query);

                                            } else {
                                                // Query without company filter
                                                $quotation_query = "
                                            SELECT sip.*, si.party_name, si.invoice_no
                                            FROM tbl_sales_invoice_product AS sip
                                            LEFT JOIN tbl_sales_invoice AS si ON sip.party_name = si.party_name  WHERE  sip.period_to BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)  
                                            ORDER BY sip.id ASC";



                                                // $result_qq = $ai_db->aiGetQueryObj($quotation_query);

                                            }
                                            // echo
                                            // // Fetch results
                                            $result_qq = $ai_db->aiGetQueryObj($quotation_query);

                                            $counter = 1;

                                            if (!empty($result_qq)) {
                                                foreach ($result_qq as $row) {
                                            ?>
                                                    <tr>
                                                        <td><?php echo $counter++;
                                                            ?></td>
                                                        <td>
                                                            <?php
                                                            echo $ai_core->aiGetValue(DB_PREFIX . "clients", "party_name", "id", $row->party_name);
                                                            ?>
                                                        </td>
                                                        <td><?php echo isset($row->invoice_no) ? $row->invoice_no : "N/A";
                                                            ?></td>
                                                        <td><?php echo $row->period_to;
                                                            ?></td>
                                                    </tr>
                                                <?php
                                                }
                                            } else {
                                                ?>
                                                <tr>
                                                    <td colspan="4" class="text-center">No Records Found</td>
                                                </tr>
                                            <?php  }
                                            ?>
                                        </tbody>

                                    </table>
                                </div>
                            </div>
                            <!--End Row-->
                        </div>
                        <!-- Container-fluid Ends-->
                    </div>
                    <!-- footer start-->
                    <?php include "include/footer.php"; ?>
                </div>
            </div>
            <?php include "include/js.php"; ?>
            
            <?php
                $count_total = 0;
                
                $alert_qry = "SELECT * FROM tbl_sales_invoice WHERE com_id='".$_SESSION['c_id']."'";
                $alert_result = $ai_db->aiGetQueryObj($alert_qry);
                
                // Check if data exists
                if ($alert_result) {
                    foreach ($alert_result as $alert_row) {
                        $new_grand_total = str_replace('₹', '', $alert_row->grand_total);
                        $count_total += (float) $new_grand_total;
                    }
                }
                ?>
                
                <script>
                $(document).ready(function() {
                    <?php if ($count_total >= 2000000) { ?>
                        show20lakupNotification();
                        
                        setTimeout(function() {
                            $(".notifyjs-corner").children().last().fadeOut('slow', function() {
                                $(this).remove();
                            });
                        }, 2500);
                    <?php } ?>
                });
                
                function show20lakupNotification() {
                    $.notify(
                        '<i class="fa fa-bell-o"></i><strong> Transaction not available for amounts above 20 lakh!</strong>', {
                            type: "theme",
                            allow_dismiss: true,
                            delay: 5000,
                            showProgressbar: true,
                            timer: 300,
                            animate: {
                                enter: "animated fadeInDown",
                                exit: "animated fadeOutUp",
                            },
                        }
                    );
                }
                </script>
            <script>
                $(document).ready(function() {
                    $('#search').click(function() {
                        var from_date = $('#from_date').val();
                        var to_date = $('#to_date').val();

                        $.ajax({
                            type: "POST",
                            data: {
                                from_date: from_date,
                                to_date: to_date
                            },
                            url: "ajax_amount_search.php",
                            dataType: 'json',
                            success: function(response) {
                                // console.log(response);
                                if(response[0] != "" && response[1] != "" && response[2] != "" && response[3] != "" && response[4] != "" && response[5] != ""){
                                    var pending_amount = response[0] - response[3];
                                    $("#Total_amount").html('<div class="col-sm-12 mb-3">' +
                                    '<p class="mb-0  text-center small-font">From Date :- <b>' +
                                    response[1] + '</b> To Date :- <b>' + response[2] + '</b></p>' +
                                    '</div>' +
                                    '<div class="col-sm-3">' +
                                    '<p class="mb-0  text-center small-font">Total Payment Amt. (With Out GST)</p>' +
                                    '<h5 class="mb-0  text-center"><b>' + response[6] +
                                    '</b></h5>' +
                                    '</div>' +
                                    '<div class="col-sm-3">' +
                                    '<p class="mb-0  text-center small-font">Total Payment Amt. (With GST)</p>' +
                                    '<h5 class="mb-0  text-center"><b>' + response[0] +
                                    '</b></h5>' +
                                    '</div>' +
                                    '<div class="col-sm-3">' +
                                    '<p class="mb-0  text-center small-font">Approved Amt.</p>' +
                                    '<h5 class="mb-0  text-center"><b>' + response[3] +
                                    '</b></h5>' +
                                    '</div>' +
                                    '<div class="col-sm-3">' +
                                    '<p class="mb-0  text-center small-font">Approval Pending Amt.</p>' +
                                    '<h5 class="mb-0  text-center"><b>' + pending_amount +
                                    '</b></h5>' +
                                    '</div>' +
                                    '<div class="col-sm-6 mt-3">' +
                                    '<p class="mb-0  text-center small-font">Total SGST Amt.</p>' +
                                    '<h5 class="mb-0  text-center"><b>' + response[4].toFixed(2) +
                                    '</b></h5>' +
                                    '</div>' +
                                    '<div class="col-sm-6 mt-3">' +
                                    '<p class="mb-0  text-center small-font">Total CGST Amt.</p>' +
                                    '<h5 class="mb-0  text-center"><b>' + response[5].toFixed(2) +
                                    '</b></h5>' +
                                    '</div>');
                                }else{
                                    $("#Total_amount").html('<div class="col-sm-12 mt-5 ">' +
                                    '<h5 class="mb-0  text-center text-danger"><b> No Sales Transaction Between This Two Dates! </b></h5>'+
                                    '</div>');
                                }
                            }
                        });
                    });
                    $('#search_pur').click(function() {
                        var from_date_pur = $('#from_date_pur').val();
                        var to_date_pur = $('#to_date_pur').val();

                        $.ajax({
                            type: "POST",
                            data: {
                                from_date_pur: from_date_pur,
                                to_date_pur: to_date_pur
                            },
                            url: "ajax_amount_search.php",
                            dataType: 'json',
                            success: function(response) {
                                // console.log(response);
                                if(response[0] != "" && response[1] != "" && response[2] != "" && response[3] != "" && response[4] != "" && response[5] != ""){
                                var pending_amount = response[0] - response[3];
                                $("#Total_amount_pur").html(
                                    '<div class="col-sm-12 mb-3">' +
                                    '<p class="mb-0  text-center small-font">From Date :- <b>' +
                                    response[1] + '</b> To Date :- <b>' + response[2] + '</b></p>' +
                                    '</div>' +
                                    '<div class="col-sm-3">' +
                                    '<p class="mb-0  text-center small-font">Total Payment Amt. (With Out GST)</p>' +
                                    '<h5 class="mb-0  text-center"><b>' + response[6] +
                                    '</b></h5>' +
                                    '</div>' +
                                    '<div class="col-sm-3">' +
                                    '<p class="mb-0  text-center small-font">Total Payment Amt. (With GST)</p>' +
                                    '<h5 class="mb-0  text-center"><b>' + response[0] +
                                    '</b></h5>' +
                                    '</div>' +
                                    '<div class="col-sm-3">' +
                                    '<p class="mb-0  text-center small-font">Approved Amt.</p>' +
                                    '<h5 class="mb-0  text-center"><b>' + response[3] +
                                    '</b></h5>' +
                                    '</div>' +
                                    '<div class="col-sm-3">' +
                                    '<p class="mb-0  text-center small-font">Approval Pending Amt.</p>' +
                                    '<h5 class="mb-0  text-center"><b>' + pending_amount +
                                    '</b></h5>' +
                                    '</div>' +
                                    '<div class="col-sm-6 mt-3">' +
                                    '<p class="mb-0  text-center small-font">Total SGST Amt.</p>' +
                                    '<h5 class="mb-0  text-center"><b>' + response[4].toFixed(2) +
                                    '</b></h5>' +
                                    '</div>' +
                                    '<div class="col-sm-6 mt-3">' +
                                    '<p class="mb-0  text-center small-font">Total CGST Amt.</p>' +
                                    '<h5 class="mb-0  text-center"><b>' + response[5].toFixed(2) +
                                    '</b></h5>' +
                                    '</div>');
                                }else{
                                    $("#Total_amount_pur").html('<div class="col-sm-12 mt-5">' +
                                    '<h5 class="mb-0  text-center text-danger"><b> No Purchase Transaction Between This Two Dates! </b></h5>'+
                                    '</div>');
                                }
                            }
                        });
                    })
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