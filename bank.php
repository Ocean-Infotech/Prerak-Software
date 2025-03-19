<?php
include('root/config.php');

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$page_nm = "Bank Detail";
$pageUrl = "bank.php";

if ($_GET['mode'] != '') {
    
    $id = (int) $_REQUEST['id'];

    if (isset($_POST['btn_submit'])) {
        
        $com_id = $_POST['com_id'];
        $bank_name = $_POST['bank_name'];
        $ac_holder_name = $_POST['ac_holder_name'];
        $bank_ac = $_POST['bank_ac'];
        $bank_ifsc = $_POST['bank_ifsc'];
        $pan_no = $_POST['pan_no'];
        $gst_in = $_POST['gst_in'];
        
        if ($_POST['id'] == '' && $_POST['mode'] == 'add') {
            $query = "INSERT INTO tbl_bank_details SET 
                    com_id='" . $com_id . "',
                    bank_name='" . $bank_name . "',
                    ac_holder_name='" . $ac_holder_name . "',
                    bank_ac='" . $bank_ac . "',
                    bank_ifsc='" . $bank_ifsc . "',
                    pan_no='" . $pan_no . "',
                    gst_in='" . $gst_in . "'";
                $ai_db->aiQuery($query);
                $ai_core->aiGoPage($pageUrl . "?msg=1");
        }


        if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {
            $update_query = "UPDATE tbl_bank_details SET 
                    com_id='" . $com_id . "',
                    bank_name='" . $bank_name . "',
                    ac_holder_name='" . $ac_holder_name . "',
                    bank_ac='" . $bank_ac . "',
                    bank_ifsc='" . $bank_ifsc . "',
                    pan_no='" . $pan_no . "',
                    gst_in='" . $gst_in . "' WHERE id=" . $id;
            $ai_db->aiQuery($update_query);
            $ai_core->aiGoPage($pageUrl . "?msg=2");
        }
    
    }

    // delete record
    if ($_GET['mode'] == 'delete' && $id != '') {
        $qry_del_su = "DELETE from tbl_bank_details WHERE id=" . $id;
        $ai_db->aiQuery($qry_del_su);

        $ai_core->aiGoPage($pageUrl . "?msg=3");
    }
    
    // get data for edit
    if ($id != '') {
        $qry = "SELECT * FROM tbl_bank_details WHERE id=" . $id;
        $row = $ai_db->aiGetQueryObj($qry);
    }
} else {
    if (isset($_SESSION['c_id'])) {
        $quotation_query = "SELECT * FROM tbl_bank_details WHERE com_id='" . $_SESSION['c_id'] . "'   ORDER BY id ASC";
    } else {
        $quotation_query = "SELECT * FROM tbl_bank_details ORDER BY id ASC";
    }
    $result = $ai_db->aiGetQueryObj($quotation_query);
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
                                                <form class="row g-3 needs-validation custom-input" name="frm" id="frm" method="POST" action="" enctype="multipart/form-data" novalidate>

                                                    <input type="hidden" name="mode" id="mode" value="<?php echo $_REQUEST['mode'] ?>" />
                                                    <input type="hidden" name="id" id="id" value="<?php echo $_REQUEST['id'] ?>" />

                                                    <div class="col-md-3">
                                                        <label for="Company name" class="col-form-label">Company Name</label>
                                                        <select class="form-control" name="com_id" id="com_id" required>
                                                            <option value="">Select Company Name</option>
                                                            <?php
                                                            if($_SESSION['c_id'] != ""){
                                                                $qry_company = "SELECT * FROM tbl_company WHERE id='" . $_SESSION['c_id'] . "' ORDER BY id ASC";
                                                            }else{
                                                                $qry_company = "SELECT * FROM tbl_company ORDER BY id ASC";
                                                            }
                                                            $result_company = $ai_db->aiGetQueryObj($qry_company);
                                                            foreach ($result_company as $row_company) {
                                                            ?>
                                                            <option value=" <?php echo $row_company->id; ?>" <?php if($row_company->id == $row[0]->com_id){ echo 'selected'; } ?>><?php echo $row_company->company_name; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <label for="bank_name" class="col-form-label">Bank Name <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" id="bank_name" name="bank_name" value="<?php echo  $row[0]->bank_name; ?>" placeholder="Enter Bank Name" autocomplete="off" required>
                                                        <div class="invalid-feedback">Please enter a valid Bank Name.</div>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <label for="address" class="col-form-label">A/C Holder Name <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" id="ac_holder_name" name="ac_holder_name" value="<?php echo $row[0]->ac_holder_name; ?>" placeholder="Enter A/C Holder Name" autocomplete="off" required>
                                                        <div class="invalid-feedback">Please enter a valid A/C Holder Name.</div>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <label class="col-form-label">Bank A/C <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" id="bank_ac" name="bank_ac" value="<?php echo $row[0]->bank_ac; ?>" placeholder="Enter Bank A/C" autocomplete="off" required>
                                                        <div class="invalid-feedback">Please enter a valid Bank A/C.</div>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <label class="col-form-label">Bank IFSC <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" id="bank_ifsc" name="bank_ifsc" value="<?php echo $row[0]-> bank_ifsc; ?>" placeholder="Enter Bank IFSC" autocomplete="off" required>
                                                        <div class="invalid-feedback">Please enter a valid Bank IFSC.</div>
                                                    </div>
                                                    
                                                    <div class="col-md-3">
                                                        <label for="email" class="col-form-label">Pan No<span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" id="pan_no" name="pan_no" value="<?php echo $row[0]-> pan_no; ?>" placeholder="Enter Pan No" autocomplete="off" required>
                                                        <div class="invalid-feedback">Please enter a valid pan no.</div>
                                                    </div>
                                                    
                                                    <!--<div class="col-md-3">-->
                                                    <!--    <label for="email" class="col-form-label">GST IN <span class="text-danger">*</span></label>-->
                                                    <!--    <input type="text" class="form-control" id="gst_in" name="gst_in"value="<?php echo $row[0]-> gst_in; ?>" placeholder="Enter GST IN" autocomplete="off" required>-->
                                                    <!--    <span id="gst_error" style="color: red; display: none;">Invalid GSTIN format!</span>-->
                                                    <!--</div>-->
                                                    
                                                    <div class="col-md-3">
                                                        <label class="col-sm-12 col-form-label">GSTIN </label>
                                                        <input class="form-control" id="gst_in" name="gst_in" type="text"
                                                            value="<?php echo $row[0]->gst_in; ?>" placeholder="Enter GSTIN"
                                                            maxlength="15" style="text-transform: uppercase;"
                                                            oninput="validateGSTIN()" required>
                                                        <small id="gstin-error" class="text-danger" style="display: none;">Please
                                                            enter a valid GSTIN in the format: XXLLLLL0000X0X.</small>
                                                        <div class="invalid-feedback">GSTIN is required.</div>
                                                    </div>

                                                    <div class="col-md-12 d-flex justify-content-end mt-3">
                                                        <button type="submit" name="btn_submit" id="btn_submit" class="btn btn-primary me-2"> Submit</button>
                                                        <a href="<?php echo ADMIN_URL . $pageUrl ?>" class="btn btn-warning"> Cancel</a>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } else { ?>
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
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive custom-scrollbar">
                                                <table class="table table-striped table-hover table-bordered " id="example">
                                                    <thead class="thead-dark">
                                                        <tr>
                                                            <th>Sr No</th>
                                                            <th>Company Name</th>
                                                            <th>Bank Name</th>
                                                            <th>GSTIN</th>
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
                                                                    <td><?php echo $ai_core->aiGetValue(DB_PREFIX . "company", "company_name", "id", $row->com_id); ?>
                                                                    </td>
                                                                    <td><?php echo $row->bank_name; ?></td>
                                                                    <td><?php echo $row->gst_in; ?></td>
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
             function validateGSTIN() {
                 const gstin = document.getElementById("gst_in").value;
                 const errorElement = document.getElementById("gstin-error");
        
                 const gstinPattern = /^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[0-9]{1}[A-Z]{1}[0-9]{1}$/;
        
                 if (!gstin.match(gstinPattern)) {
                     errorElement.style.display = "block";
                 } else {
                     errorElement.style.display = "none";
                 }
        
                 // Convert text to uppercase while typing
                 document.getElementById("gstin").value = gstin.toUpperCase();
             }
         </script>
            <script>
            // $(document).ready(function() {
            //     $('#gst_in').on('keyup', function() {
            //         var gstin = $(this).val().toUpperCase();
            //         var gstRegex = /^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}[Z]{1}[0-9A-Z]{1}$/;
            
            //         if (gstRegex.test(gstin)) {
            //             $('#gst_error').hide();
            //             $(this).css("border", "2px solid #dc3545");
            //         } else {
            //             $('#gst_error').show();
            //             $(this).css("border", "2px solid #20c997");
            //         }
            //     });
            
            //     $('#frm').on('submit', function(e) {
            //         var gstin = $('#gst_in').val();
            //         var gstRegex = /^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}[Z]{1}[0-9A-Z]{1}$/;
            
            //         if (!gstRegex.test(gstin)) {
            //             e.preventDefault();
            //             alert("Please enter a valid GSTIN.");
            //         }
            //     });
            // });
            </script>

            <style>
                .dataTables_filter {
                    margin: 50px -35px 0px 0px;
                }
            </style>

        </body>

        </html>