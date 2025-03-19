<?php
include('root/config.php');

$ManageStudentqry1 = "SELECT * FROM tbl_role_permissions_black WHERE role_id='" . $_SESSION['role_id'] . "' AND module_key='manage_purchase_debit_amount'";
$menuresultreu1 = $ai_db->aiGetQueryObj($ManageStudentqry1);


if (is_array($menuresultreu1) && count($menuresultreu1) > 0) {
    if ($menuresultreu1[0]->can_read == "1") {
        $page_nm = "Cash Voucher";
        $pageUrl = "manage_purchase_debit_amount.php";

        if ($_GET['mode'] != '') {
            $id = (int) $_REQUEST['id'];

            if (isset($_POST['btn_submit'])) {

                if ($_POST['id'] == '' && $_POST['mode'] == 'add') {

                    $total_amount = $_POST['sale_total'];
                    $com_id = $_POST['com_id'];
                    $party_id = $_POST['party_id'];

                    $date = $_POST['date'];
                    // $debit_amount = $_POST['debit_amount'];
                    // $pending_amount = $_POST['pending_amount'];
                    $type = $_POST['type'];
                    $remark = $_POST['remark'];

                    $query = "INSERT INTO tbl_cash_voucher_black SET	   
                        com_id='" . $com_id . "',	   
                        total_amount='" . $total_amount . "',
                        date='" . $date . "',
                        remark='[ " . $remark . " ]'";

                    if ($ai_db->aiQuery($query)) {
                        // echo "success";
                        $ai_core->aiGoPage($pageUrl . "?msg=1");
                    } else {
                        // echo "<script>alert('Data faild');</script>";
                        $ai_core->aiGoPage($pageUrl . "?msg=3");
                    }
                }
            }

            if (isset($_POST['btn_update'])) {

                $party_id = $_POST['party_id'];
                $total_amount = $_POST['sale_total'];
                $com_id = $_POST['com_id'];
                $date = $_POST['date'];
                $debit_amount = $_POST['debit_amount'];
                $pending_amount = $_POST['pending_amount'];
                $type = $_POST['type'];
                $remark = $_POST['remark'];

                $query_edit = "UPDATE tbl_cash_voucher_black SET 	
                        com_id='" . $com_id . "',
                        total_amount='" . $total_amount . "',
                        date='" . $date . "',
                        remark='" . $remark . "' WHERE id=" . $id;

                if ($ai_db->aiQuery($query_edit)) {
                    // echo "success";
                    $ai_core->aiGoPage($pageUrl . "?msg=2");
                } else {
                    // echo "<script>alert('Data faild');</script>";
                    $ai_core->aiGoPage($pageUrl . "?msg=3");
                }
            }

            //delete record
            if ($_GET['mode'] == 'delete' && $id != '') {
                $qry_del_su = "Delete from tbl_cash_voucher_black WHERE id=" . $id;
                $ai_db->aiQuery($qry_del_su);

                $ai_core->aiGoPage($pageUrl . "?msg=4");
            }
            //fetch form data 
            if ($id != '') {
                $qry = "SELECT * FROM tbl_cash_voucher_black WHERE id=" . $id;
                $row = $ai_db->aiGetQueryObj($qry);
            }
        } else {

            if (isset($_SESSION['c_id'])) {
                $qry = "SELECT * FROM tbl_cash_voucher_black WHERE com_id='" . $_SESSION['c_id'] . "'   ORDER BY id ASC";
            } else {
                $qry = "SELECT * FROM tbl_cash_voucher_black ORDER BY id ASC";
            }
            $result = $ai_db->aiGetQueryObj($qry);
        }
        $ManageStudentqry2 = "SELECT * FROM tbl_role_permissions_black WHERE role_id='" . $_SESSION['role_id'] . "' AND module_key='manage_purchase_debit_amount'";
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
                                    <div class="col-12 col-lg-12 col-xl-12">
                                        <div class="card">
                                            <div class="card-header"><?php echo $page_nm; ?></div>
                                            <div class="card-body">
                                                <form name="frm" id="frm" data-parsley-validate method="POST" action=""
                                                    enctype="multipart/form-data">
                                                    <input type="hidden" name="mode" id="mode"
                                                        value="<?php echo $_REQUEST['mode']; ?>" />

                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <label for="com_id" class="col-form-label">Company Name <span
                                                                    class="text-danger">*</span></label>
                                                            <select class="form-control" id="com_id" name="com_id" required>
                                                                <option value="">Select company</option>
                                                                <?php
                                                                if ($_SESSION['c_id'] != "") {
                                                                    $qry_company = "SELECT * FROM tbl_company_black WHERE id='" . $_SESSION['c_id'] . "' ORDER BY id ASC";
                                                                } else {
                                                                    $qry_company = "SELECT * FROM tbl_company_black ORDER BY id ASC";
                                                                }
                                                                $result = $ai_db->aiGetQueryObj($qry_company);
                                                                foreach ($result as $row_company) {
                                                                ?>
                                                                    <option value=" <?php echo $row_company->id; ?>"
                                                                        <?php if ($row_company->id == $row[0]->com_id) {
                                                                            echo 'selected';
                                                                        } ?>>
                                                                        <?php echo $row_company->company_name . ' (' . $row_company->gstin . ') '; ?>
                                                                    </option>
                                                                <?php
                                                                }
                                                                ?>
                                                            </select>

                                                            <div class="invalid-feedback">Please select a company.</div>
                                                        </div>
                                                        <!--<div class="col-sm-3">-->
                                                        <!--    <div class="form-group">-->
                                                        <!--        <label for="input-21" class="col-sm-12 col-form-label">Client Name</label>-->
                                                        <!--        <div class="col-sm-12">-->
                                                        <!--            <select class="description form-control" name="party_id" id="party_id">-->
                                                        <!--                <option value="">Select Clint Name </option>-->
                                                        <?php
                                                        //if (isset($_SESSION['c_id'])) {
                                                        //$qry_product = "SELECT * FROM tbl_clients_black  WHERE com_id='" . $_SESSION['c_id'] . "'   ORDER BY id ASC";
                                                        //} else {
                                                        //$qry_product = "SELECT * FROM tbl_clients ORDER BY id ASC";
                                                        // }
                                                        //$result_pro_details = $ai_db->aiGetQueryObj($qry_product);
                                                        //foreach ($result_pro_details as $row_pro) {
                                                        ?>
                                                        <!--<option value="<?php //echo $row_pro->id; 
                                                                            ?>" <?php //if($row_pro->id == $row[0]->party_id){ echo 'selected'; } 
                                                                                ?>><?php // echo $row_pro->party_name; 
                                                                                    ?></option>-->
                                                        <?php
                                                        //}
                                                        ?>
                                                        <!--            </select>-->
                                                        <!--        </div>-->
                                                        <!--    </div>-->
                                                        <!--</div>-->
                                                        <div class="col-sm-4">
                                                            <div class="form-group">
                                                                <label for="input-21" class="col-sm-12 col-form-label">Total Cash
                                                                    Amount</label>
                                                                <div class="col-sm-12">
                                                                    <input type="text" class="form-control" id="sale_total"
                                                                        name="sale_total"
                                                                        value="<?php echo $row[0]->total_amount; ?>"
                                                                        placeholder="Enter Sale Total">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <div class="form-group">
                                                                <label for="input-21" class="col-sm-12 col-form-label">Date</label>
                                                                <div class="col-sm-12">
                                                                    <input type="date" class="form-control" id="date" name="date"
                                                                        value="<?php if ($_REQUEST['mode'] == 'add') {
                                                                                    echo date('Y-m-d');
                                                                                } else {
                                                                                    echo $row[0]->date;
                                                                                } ?>"
                                                                        data-parsley-required="true">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!--<div class="col-sm-4">-->
                                                        <!--    <div class="form-group">-->
                                                        <!--        <label for="input-21" class="col-sm-12 col-form-label">Debit Amount</label>-->
                                                        <!--        <div class="col-sm-12">-->
                                                        <!--            <input type="text" class="form-control" id="debit_amount" name="debit_amount" onkeyup="Calc(this);" value="<?php // if ($_REQUEST['mode'] == 'edit') { echo $row[0]->debit_amount; } 
                                                                                                                                                                                    ?>" placeholder="Enter Debit Amount" data-parsley-required="true">-->
                                                        <!--        </div>-->
                                                        <!--    </div>-->
                                                        <!--</div>-->
                                                        <!--<div class="col-sm-4">-->
                                                        <!--    <div class="form-group">-->
                                                        <!--        <label for="input-21" class="col-sm-12 col-form-label">Pending Amount</label>-->
                                                        <!--        <div class="col-sm-12">-->
                                                        <!--            <input type="text" class="form-control pending_amount" id="pending_amount" name="pending_amount" value="<?php // if ($_REQUEST['mode'] == 'edit') { echo $row[0]->pending_amount; } 
                                                                                                                                                                                ?>" placeholder="Enter Pending Amount">-->
                                                        <!--        </div>-->
                                                        <!--    </div>-->
                                                        <!--</div>-->
                                                        <!--<div class="col-sm-4">-->
                                                        <!--    <div class="form-group">-->
                                                        <!--        <label for="input-21" class="col-sm-12 col-form-label">Cash/Bank</label>-->
                                                        <!--        <div class="col-sm-12">-->
                                                        <!--            <select class="form-control" id="type" name="type" data-parsley-required="true">-->
                                                        <!--                <option value="">Select type</option>-->
                                                        <!--                <option value="cash" <?php //if ($row[0]->type == 'cash') { 
                                                                                                    ?> selected="selected" <?php //} 
                                                                                                                            ?>>Cash</option>-->
                                                        <!--                <option value="bank" <?php //if ($row[0]->type == 'bank') { 
                                                                                                    ?> selected="selected" <?php //} 
                                                                                                                            ?>>Bank</option>-->
                                                        <!--            </select>-->
                                                        <!--        </div>-->
                                                        <!--    </div>-->
                                                        <!--</div>-->
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-sm-12">
                                                            <div class="form-group">
                                                                <label for="input-21"
                                                                    class="col-sm-12 col-form-label"><b>*optional</b> :
                                                                    Remark</label>
                                                                <div class="col-sm-12">
                                                                    <input type="text" class="form-control" id="remark"
                                                                        name="remark" value="<?php echo $row[0]->remark; ?>"
                                                                        placeholder="Enter remark" autocomplete="off">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row mt-3">
                                                        <div class="col-sm-3">
                                                            <button type="submit" <?php if ($_REQUEST['mode'] == 'add') { ?>
                                                                name="btn_submit" <?php } else { ?> name="btn_update" <?php } ?>
                                                                id="btn_submit" class="btn btn btn-primary"> Submit</button>
                                                            <a href="<?php echo $pageUrl; ?>" class="btn btn-warning"> Cancel</a>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--End Row-->
                            <?php } else { ?>
                                <div class="col-sm-12">
                                    <div class="card">
                                        <div class="card-header pb-0 card-no-border">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <p>
                                                    <i class="fa fa-table"></i> <?php echo "$page_nm    " ?>
                                                </p>
                                                <?php
                                                if ($add_status == 1) {
                                                    if ($_REQUEST['mode'] != 'add') {   ?>
                                                        <a href="<?php echo $pageUrl . '?mode=add' ?>" class="btn btn-success m-1"> <i
                                                                class="fa fa-plus"></i> <span>Add <?php echo $page_nm; ?></span> </a>
                                                <?php }
                                                } ?>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive custom-scrollbar">
                                                <table class="table table-striped table-hover table-bordered" id="example">
                                                    <thead class="thead-dark">
                                                        <tr>
                                                            <th>Sr No. </th>
                                                            <th>Company Name </th>
                                                            <th>Totle Amount</th>
                                                            <!--<th>Debit Amount </th>-->
                                                            <!--<th>Pending Amount</th>-->
                                                            <th>Date</th>
                                                            <!--<th>Type</th>-->
                                                            <th>Remark</th>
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
                                                                    <td><?php echo $ai_core->aiGetValue(DB_PREFIX . "company_black", "company_name", "id", $row->com_id); ?>
                                                                    </td>
                                                                    <td>₹<?php echo $row->total_amount; ?></td>
                                                                    <!--<td>₹<? php // echo $row->debit_amount; 
                                                                                ?></td>-->
                                                                    <!--<td>₹<?php //echo $row->pending_amount; 
                                                                                ?></td>-->
                                                                    <td><?php echo date("d-m-Y", strtotime($row->date)); ?></td>


                                                                    <!--<td><?php //echo $row->type; 
                                                                            ?></td>-->

                                                                    <td><?php echo $row->remark; ?></td>
                                                                    <td><?php echo date("d-m-Y h:i A", strtotime($row->last_update)); ?>
                                                                    </td>

                                                                    <td>
                                                                        <!-- Action Buttons -->
                                                                        <div class="">
                                                                            <?php if ($edit_status == 1) { ?>
                                                                                <a href="<?php echo $pageUrl . '?mode=edit&id=' . $row->id; ?>"
                                                                                    class="btn btn-primary btn-sm px-2 py-1" title="Edit">
                                                                                    <i class="fa-solid fa-pencil"></i>
                                                                                </a>
                                                                            <?php }
                                                                            if ($delete_status == 1) { ?>
                                                                                <a href="<?php echo $pageUrl . '?mode=delete&id=' . $row->id; ?>"
                                                                                    class="btn btn-danger btn-sm px-2 py-1 delete_check"
                                                                                    title="Delete">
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
                                                                <td colspan="10" class="text-center">No Records Found</td>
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


            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>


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

            <!-- auto complate script end -->
            <script type="text/javascript">
                $(document).ready(function() {
                    // Send Search Text to the server
                    $("#party_name").keyup(function() {
                        let searchText = $(this).val();
                        // console.log(searchText);
                        if (searchText != "") {
                            $.ajax({
                                url: "ajax_cash_voucher.php",
                                method: "post",
                                data: {
                                    query: searchText,
                                },
                                success: function(response) {
                                    $("#result").html(response);
                                },
                            });
                        } else {
                            $("#result").html("");
                        }
                    });
                });
            </script>

            <script>
                $('.select2').select2();
            </script>

            <script>
                // $(document).ready(function () {
                //     $("#com_id").click(function () {
                //         var com_id = $(this).val();
                //         // console.log(com_id);
                //         $.ajax({
                //             type: "POST",
                //             data: {com_id:com_id},
                //             url: "get_cash_voucher_party.php",
                //             success: function(data){
                //                 // console.log(data);
                //                 $("#party_id").html(data);
                //             }
                //         });
                //     });
                // });    
            </script>

        </body>

        </html>
<?php
    } else {

        $ai_core->aiGoPage("dashboard.php");
    }
}


?>