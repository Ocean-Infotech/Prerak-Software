<?php include('root/config.php'); 

$page_nm = "Sales Inward";
$pageUrl = "inward.php";

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

if ($_GET['mode'] != '') {
  $id = (int) $_REQUEST['id'];

  if (isset($_POST['btn_submit'])) {

    if ($_POST['id'] == '' && $_POST['mode'] == 'add') {
      
      $com_id = $_POST['com_id'];
      $party_id = $_POST['party_name'];
      $total_amount = $_POST['sale_total'];
      $date = $_POST['date'];
      $debit_amount = $_POST['debit_amount'];
      $pending_amount = $_POST['pending_amount'];
      $type = $_POST['type'];
       $remark = $_POST['remark'];
          
      $query="INSERT INTO tbl_sale_lasser SET 
            com_id='".$com_id."',	
            party_id='".$party_id."',	   
            total_amount='".$total_amount."',   
            debit_amount='".$debit_amount."',
            pending_amount='".$pending_amount."',
            date='".$date."',
            type='".$type."',
            remark='[ ".$remark." ]'";
      
      if($ai_db->aiQuery($query)){
          // echo "success";
          $ai_core->aiGoPage($pageUrl . "?msg=1");
      }else{
          // echo "<script>alert('Data faild');</script>";
          $ai_core->aiGoPage($pageUrl . "?msg=3");
      }
    }
  }
  //delete record
  if ($_GET['mode'] == 'delete' && $id != '') 
  {
    $qry_del_su = "Delete from tbl_sale_lasser WHERE id=".$id;
        $ai_db->aiQuery($qry_del_su);
    
    $ai_core->aiGoPage($pageUrl . "?msg=4");
  }
  //fetch form data 
  if ($id != '') 
  {
        $qry = "SELECT * FROM tbl_sale_lasser WHERE id=" . $id;
        $row = $ai_db->aiGetQueryObj($qry);
  }
}
else{
  $qry = "SELECT * FROM tbl_sale_lasser";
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
                                                    if(isset($_SESSION['c_id'])){
                                                    $qry_branch = "SELECT * FROM tbl_company id='".$_SESSION['c_id']."' ORDER BY id ASC";
                                                    }else{
                                                    $qry_branch = "SELECT * FROM tbl_company ORDER BY id ASC";    
                                                    }
                                                    $result_branch = $ai_db->aiGetQueryObj($qry_branch);
                                                    foreach ($result_branch as $row_company) {
                                                    ?>
                                                        <option value="<?php echo $row_company->id; ?>" <?php if ($row[0]->com_id == $row_company->id) { echo "selected"; } ?>><?php echo $row_company->company_name; ?></option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>

                                            <div class="col-md-3">
                                                <label for="party_name" class="col-form-label">Party Name</label>
                                                <select class="form-control" id="party_name" name="party_name">
                                                    <?php
                                                    if(isset($_SESSION['c_id'])){
                                                    $qry_party = "SELECT * FROM tbl_clients id='".$_SESSION['c_id']."' ORDER BY id ASC";
                                                    }else{
                                                    $qry_party = "SELECT * FROM tbl_clients ORDER BY id ASC";    
                                                    }
                                                    $result_party = $ai_db->aiGetQueryObj($qry_party);
                                                    foreach ($result_party as $row_party) {
                                                    ?>
                                                        <option value="<?php echo $row_party->id; ?>" <?php if ($row[0]->party_id == $row_party->id) { echo "selected"; } ?>><?php echo $row_party->party_name; ?></option>
                                                    <?php
                                                    }
                                                    ?>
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
                                                <label for="date" class="col-form-label">Select Date</label>
                                                <input class="form-control" id="date" name="date" type="date" required="">
                                                <div class="invalid-feedback">Please select a valid date.</div>
                                            </div>


                                            <div class="col-md-4">
                                                <label class="col-sm-12 col-form-label">Credit Amount</label>
                                                <input class="form-control" id="debit_amount" name="debit_amount" type="text"
                                                    placeholder="Enter Debit" onkeyup="Calc(this);">
                                                <small id="gstin-error" class="text-danger" style="display: none;">
                                                </small>
                                            </div>


                                            <div class="col-md-4">
                                                <label class="col-sm-12 col-form-label">Pending Amount</label>
                                                <input type="text" class="form-control pending_amount" id="pending_amount" name="pending_amount" value="" placeholder="Enter Pending Amount">
                                                <small id="gstin-error" class="text-danger" style="display: none;">
                                                </small>
                                            </div>



                                            <div class="col-md-4">
                                                <label for="rca" class="col-form-label">Cash/Bank</label>
                                                <select class="form-control" id="type" name="type" required="">
                                                    <option value="">Select Cash/Bank</option>
                                                    <option value="Cash" <?php echo isset($row[0]->type) && $row[0]->type == "Cash" ? 'selected' : ''; ?>> Cash</option>
                                                    <option value="Bank" <?php echo isset($row[0]->type) && $row[0]->type == "Bank" ? 'selected' : ''; ?>> Bank</option>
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
                    <?php } else { ?>
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-header pb-0 card-no-border">
                                <div class="d-flex justify-content-between align-items-center">
                                    <p>
                                        <i class="fa fa-table"></i><?php echo $page_nm; ?>
                                    </p>
                                    <?php
                                    if ($_REQUEST['mode'] != 'add') { ?>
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
                                                <th>Party Name</th>
                                                <th>total amount</th>
                                                <th>debit amount</th>
                                                <th>pending amount</th>
                                                <th>date</th>
                                                <th>type</th>
                                                <th>remark</th>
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
                                                        <td><?php echo $ai_core->aiGetValue("tbl_clients","party_name","id",$row->party_id) ;?></td>
                                                        <td><?php echo $row->total_amount;?></td> 
                                                        <td><?php echo $row->debit_amount;?></td>
                                                        <td><?php echo $row->pending_amount;?></td>
                                                        <td><?php echo date("d-m-Y" ,strtotime($row->date));?></td>
                                                        <td><?php echo $row->type;?></td>
                                                        <td><?php echo $row->remark;?></td>
                                                        <td><?php echo date("d-m-Y g:i A", strtotime($row->last_update));?></td>
                                                        <td>
                                                            <a href="<?php echo $pageUrl . "?mode=edit&id=" . $row->id . ""; ?>" class="text-lg text-primary m-1" style="font-size:20px;"><i class="fa fa-edit"></i></a>
                                                            <a href="<?php echo $pageUrl . "?mode=delete&id=" . $row->id . ""; ?>" class="delete_check text-danger text-lg m-1" style="font-size:20px;"><i class="fa fa-trash-o"></i></a>
                                                        </td>
                                                    </tr>
                                                    
                                                <?php
                                                }
                                            } else {
                                                ?>
                                                <tr>
                                                    <td colspan="9" class="text-center">No Records Found</td>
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
            $('#date').val(formattedDate);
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
                        // console.log(companyId);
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
        <script>
            $(document).ready(function() {
                $('#party_name').change(function() {
                    var party_name = $('#party_name').val();
                    $.ajax({
                        url: "fetch_inward.php",
                        method: "post",
                        data: {
                              party_name : party_name,
                        },
                        dataType : 'json',
                        success: function (response) {
                            // console.log(response[0]);
                            $("#party_name").val(response[0].party_name);
                            $("#sale_total").val(response[0].grand_total);
                            $("#debit_amount").focus();
                            $("#result").html("");
                        },
                    });
                });
            });   
        </script>
        <script>
        function Calc(v)
        {
            /*Detail Calculation Each Row*/
            var debit = document.getElementById('debit_amount').value;
            var total = document.getElementById('sale_total').value;
            var amt = total - debit;
            console.log(amt);
            $('.pending_amount').val(amt);
        }
        </script>
</body>

</html>