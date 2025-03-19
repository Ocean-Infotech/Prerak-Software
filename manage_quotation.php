<?php
include('root/config.php');
// error_reporting(E_ALL);

    $page_nm = "Quotation";
    $pageUrl = "manage_quotation.php";

    if ($_GET['mode'] != '') {

      $id = (int) $_REQUEST['id'];

      if (isset($_POST['btn_submit'])) {
        $com_id = $_POST['com_id'];
        $parsion_id = $_POST['parsion_id'];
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
          $query = "INSERT INTO tbl_quotation SET 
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


            $query_pro = "INSERT INTO tbl_quotation_product SET 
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
        $update_query = "UPDATE tbl_quotation SET 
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
            $insert_product_query = "INSERT INTO tbl_quotation_product SET 
                                  party_id = '" . $id . "',
                                  description = '" . $desc . "',
                                  hsn_code = '" . $hsn . "',
                                  rate = '" . $rate_val . "',
                                  gst_rate = '" . $gst_rate . "',
                                  quantity = '" . $qty . "',
                                  net_amount = '" . $net_amt . "'";
            $ai_db->aiQuery($insert_product_query);
          } else {
            $pro_query = "UPDATE tbl_quotation_product SET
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
        $qry_del_su = "DELETE from tbl_quotation WHERE id=" . $id;
        $ai_db->aiQuery($qry_del_su);

        $qry_procut_del = "DELETE from tbl_quotation_product WHERE id=" . $id;
        $ai_db->aiQuery($qry_procut_del);

        $ai_core->aiGoPage($pageUrl . "?msg=3");
      }

      if ($_GET['id'] != '' && $_GET['mode'] == 'Active') {
        $editqry2 = "UPDATE tbl_quotation SET 
                      status='Active'
                      WHERE id=" . $id;

        $ai_db->aiQuery($editqry2);
        $ai_core->aiGoPage($pageUrl . "?msg=2");
      }
      // recored status deactive to active update code 
      if ($_GET['id'] != '' && $_GET['mode'] == 'Deactive') {
        $editqry2 = "UPDATE tbl_quotation SET 
                      status='Deactive'
                      WHERE id=" . $id;

        $ai_db->aiQuery($editqry2);
        $ai_core->aiGoPage($pageUrl . "?msg=2");
      }
      // get data for edit
      if ($id != '') {
        $qry = "SELECT * FROM tbl_quotation WHERE id=" . $id;
        $row = $ai_db->aiGetQueryObj($qry);
      }
    } else {
      // select all record
      $qry = "SELECT * FROM tbl_quotation ORDER BY id ASC";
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
                        <form name="frm" id="frm" data-parsley-validate method="POST" action="" enctype="multipart/form-data">
                          <input type="hidden" name="mode" id="mode" value="<?php echo $_REQUEST['mode']; ?>" />
                          <input type="hidden" name="id" id="id" value="<?php echo $_REQUEST['id']; ?>" />
                          <!-- form row start  -->
                          <div class="row">

                            <div class="col-sm-5">
                              <div class="form-group">
                                <label for="input-21" class="col-sm-12 col-form-label">Party Name</label>
                                <div class="col-sm-12 dropdown">
                                  <input type="text" class="form-control" id="party_name" name="party_name" value="<?php echo $row[0]->party_name; ?>" placeholder="Enter party name" data-parsley-required="true" autocomplete="off">
                                  <div class="dropdown-content" id="result"></div>
                                </div>
                              </div>
                            </div>

                            <div class="col-sm-4">
                              <div class="form-group">
                                <label for="input-21" class="col-sm-12 col-form-label">GST No.</label>
                                <div class="col-sm-12">
                                  <input type="text" class="form-control" id="gst_in_no" name="gst_in_no" data-parsley-required="false"
                                    value="<?php if ($_REQUEST['mode'] == 'edit' || $_REQUEST['mode'] == 'generate_invoice') {
                                              echo $row[0]->gst_in_no;
                                            } else {
                                              echo $row[0]->gst_in_no;
                                            } ?>" placeholder="Enter GST no.">
                                </div>
                              </div>
                            </div>

                            <div class="col-sm-3">
                              <div class="form-group">
                                <label for="input-21" class="col-sm-12 col-form-label"><?php if ($_REQUEST['mode'] == 'generate_invoice') { ?> Invoice No. <?php } else { ?>Quotation No. <?php } ?></label>
                                <div class="col-sm-12">
                                  <input type="text" class="form-control" id="quotation_no" name="quotation_no" value="<?php if ($_REQUEST['mode'] == 'edit') {
                                                                                                                          echo $row[0]->quotation_no;
                                                                                                                        } else {
                                                                                                                          echo $number;
                                                                                                                        } ?>">
                                </div>
                              </div>
                            </div>

                          </div>
                          <!-- form row end  -->
                          <!-- row start -->
                          <div class="row">

                            <div class="col-sm-5">
                              <div class="form-group">
                                <label for="input-21" class="col-sm-12 col-form-label">Address</label>
                                <div class="col-sm-12">
                                  <textarea name="address" id="address" cols="1" rows="1" class="form-control pre_address" <?php echo $validation; ?>><?php echo $row[0]->address; ?></textarea>
                                </div>
                              </div>
                            </div>


                            <div class="col-sm-2">
                              <div class="form-group">
                                <label for="input-21" class="col-sm-12 col-form-label">State</label>
                                <div class="col-sm-12">
                                  <input type="text" class="form-control" id="state" name="state" value="<?php if ($_REQUEST['mode'] == 'edit' || $_REQUEST['mode'] == 'generate_invoice') {
                                                                                                            echo $row[0]->state;
                                                                                                          } else {
                                                                                                            echo $row[0]->city;
                                                                                                          } ?>" placeholder="Enter state">
                                </div>
                              </div>
                            </div>
                            <div class="col-sm-2">
                              <label for="input-21" class="col-sm-12 col-form-label">RCA</label>
                              <div class="col-sm-12">
                                <select class="form-control" id="rca" name="rca" <?php echo $validation; ?>>
                                  <option value="no" <?php if ($row[0]->rca_no == 'no') { ?> selected="selected" <?php } ?>>No</option>
                                  <option value="yes" <?php if ($row[0]->rca_no == 'yes') { ?> selected="selected" <?php } ?>>Yes</option>
                                </select>
                              </div>
                            </div>
                            <div class="col-sm-3">
                              <div class="form-group">
                                <label for="input-21" class="col-sm-12 col-form-label">Date</label>
                                <div class="col-sm-12">
                                  <input type="date" class="form-control" id="date" name="date" value="<?php if ($_REQUEST['mode'] == 'edit') {
                                                                                                          echo $row[0]->date;
                                                                                                        } elseif ($_REQUEST['mode'] == 'generate_invoice') {
                                                                                                          echo date('Y-m-d');
                                                                                                        } else {
                                                                                                          echo date('Y-m-d');
                                                                                                        } ?>" <?php echo $validation; ?>>
                                </div>
                              </div>
                            </div>
                          </div>
                          <!-- row end -->

                          <br>
                          <div class="row">
                            <div class="card-header col-sm-10">Add Product Details</div>
                            <div class="col-sm-2"><button type="button" class="btn btn-success" data-toggle="modal" data-target="#exampleModal" data-whatever="@mdo">Add Product</button></div>
                          </div>
                          <div class="row">
                            <div class="col-sm-4">
                              <div class="form-group">
                                <label for="input-21" class="col-sm-12 col-form-label">description</label>
                                <div class="col-sm-12 dropdown">
                                  <input type="text" class="form-control des1" placeholder="Enter description" name="description[]" id="description" autocomplete="off" onkeyup="keypress(this);">
                                  <div class="dropdown-content2" id="ans"></div>
                                  <p id="error" style="font-size: 0.9em;color: red;"></p>
                                </div>
                              </div>
                            </div>
                            <div class="col-sm-2">
                              <div class="form-group">
                                <label for="input-21" class="col-sm-12 col-form-label">HSN Code</label>
                                <div class="col-sm-12">
                                  <input type="text" name="hsn_code" id="hsn_code" class="form-control" readonly>
                                  <p id="error2" style="font-size: 0.9em;color: red;"></p>
                                </div>
                              </div>
                            </div>
                            <div class="col-sm-2">
                              <label for="input-21" class="col-sm-12 col-form-label">Rate</label>
                              <div class="col-sm-12">
                                <input type="text" name="price" id="price" onkeyup="Calc(this);" class="form-control" readonly>
                                <p id="error3" style="font-size: 0.9em;color: red;"></p>
                              </div>
                            </div>

                            <div class="col-sm-3">
                              <label for="input-21" class="col-sm-12 col-form-label">select GST</label>
                              <div class="col-sm-12">
                                <select class="form-control" name="gst_percentage" id="gst_percentage">
                                  <option value="0">Select GST</option>
                                  <option value="0.025">05%</option>
                                  <option value="0.06">12%</option>
                                  <option value="0.09">18%</option>
                                  <option value="0.14">28%</option>
                                </select>
                              </div>
                            </div>

                            <div class="col-sm-1">
                              <div class="form-group">
                                <label for="input-21" class="col-sm-12 col-form-label py-3"></label>
                                <div class="col-sm-10">
                                  <button type="button" class="btn btn-sm btn-success" onclick="<?php if ($_REQUEST['mode'] == 'add') { ?>BtnAdd() <?php } else { ?>EdtAdd() <?php } ?>">+</button>
                                </div>
                              </div>
                            </div>
                          </div>
                          <br>


                          <!-- table -->
                          <?php if ($_REQUEST['mode'] == 'add') { ?>
                            <table class="table table-bordered">
                              <thead>
                                <tr>
                                  <th scope="col">SR No.</th>
                                  <th scope="col">description</th>
                                  <th scope="col">HSN Code</th>
                                  <th scope="col">Rate</th>
                                  <th scope="col">Qty</th>
                                  <th scope="col">Net Amount</th>
                                  <th scope="col" class="NoPrint">
                                    <!-- <button type="button" class="btn btn-sm btn-success" onclick="BtnAdd()">+</button> -->
                                  </th>
                                </tr>
                              </thead>
                              <tbody id="TBody">
                                <tr id="TRow" class="d-none">
                                  <th scope="row">1</th>
                                  <td>
                                    <div class="dropdown"><input type="text" class="form-control" placeholder="Enter description" name="description[]" id="description" autocomplete="off">
                                      <div class="dropdown-content" id="result"> </div>
                                    </div>
                                  </td>
                                  <td><input type="text" class="form-control" placeholder="Enter HSN Code" name="hsn[]" id="hsn" autocomplete="off"></td>
                                  <td><input type="text" class="form-control" name="rate[]" id="rate" onkeyup="Calc(this);" autocomplete="off"></td>
                                  <td><input type="text" class="form-control" name="qty[]" id="qty" onkeyup="Calc(this);" autocomplete="off"></td>
                                  <input type="hidden" class="form-control" name="gstin[]" id="gstin" autocomplete="off" data-parsley-required="false">
                                  <td><input type="text" class="form-control" name="amount[]" id="amount"></td>
                                  <td class="NoPrint"><button type="button" class="btn btn-sm btn-danger" onclick="BtnDel(this)">X</button></td>
                                </tr>
                              </tbody>
                            </table>
                          <?php } else { ?>
                            <table class="table table-bordered">
                              <thead>
                                <tr>
                                  <th scope="col">SR No.</th>
                                  <th scope="col">description</th>
                                  <th scope="col">HSN Code</th>
                                  <th scope="col">Rate</th>
                                  <th scope="col">Qty</th>
                                  <th scope="col">Net Amount</th>
                                  <th scope="col" class="NoPrint">
                                    <!-- <button type="button" class="btn btn-sm btn-success" onclick="EdtAdd()">+</button> -->
                                  </th>
                                </tr>
                              </thead>
                              <tbody id="TBody">
                                <?php
                                $Query = "SELECT * FROM `tbl_quotation_product` where party_id='" . $id . "'";
                                $result_tbl = $ai_db->aiGetQueryObj($Query);
                                $count = 1;
                                if (COUNT($result_tbl) == 0) {
                                ?>

                                  <tr id="TRow" class="d-none">
                                    <th scope="row">1</th>
                                    <td>
                                      <div class="dropdown"><input type="text" class="form-control" placeholder="Enter description" name="des[]" id="des" autocomplete="off">
                                        <div class="dropdown-content" id="result"> </div>
                                      </div>
                                    </td>
                                    <td><input type="text" class="form-control" name="hsn[]" id="hsn" placeholder="Enter HSN Code" autocomplete="off"></td>
                                    <td><input type="text" class="form-control" name="rate[]" id="rate" onkeyup="Calc(this);" autocomplete="off"></td>
                                    <td><input type="text" class="form-control" name="qty[]" id="qty" onkeyup="Calc(this);" autocomplete="off"></td>
                                    <input type="hidden" class="form-control" name="gstin[]" id="gstin" autocomplete="off" data-parsley-required="false">
                                    <td><input type="text" class="form-control" name="amount[]" id="amount"></td>
                                    <td class="NoPrint"><button type="button" class="btn btn-sm btn-danger" onclick="BtnDel(this)">X</button></td>
                                  </tr>
                                  <?php
                                } else {

                                  foreach ($result_tbl as $row_tbl) {
                                  ?>

                                    <tr id="TRow">
                                      <th><?php echo $count; ?></th>
                                      <input type="hidden" value="<?php echo $row_tbl->id; ?>" name="pro_id[]" id="id">
                                      <td><input type="text" class="form-control" value="<?php echo $row_tbl->description; ?>" name="des[]" id="des" autocomplete="off"></td>
                                      <td><input type="text" class="form-control" value="<?php echo $row_tbl->hsn_code; ?>" name="hsn[]" id="hsn" autocomplete="off"></td>
                                      <td><input type="text" class="form-control" value="<?php echo $row_tbl->rate; ?>" name="rate[]" id="rate" onkeyup="Calc(this);" autocomplete="off"></td>
                                      <td><input type="text" class="form-control" value="<?php echo $row_tbl->quantity; ?>" name="qty[]" id="qty" onkeyup="Calc(this);" autocomplete="off"></td>
                                      <input type="hidden" class="form-control" name="gstin[]" id="gstin" autocomplete="off" value="<?php echo $row_tbl->gstin; ?>" data-parsley-required="false">
                                      <td><input type="text" class="form-control" value="<?php echo $row_tbl->net_amount; ?>" name="amount[]" id="amount"></td>
                                      <td class="NoPrint"><button type="button" class="btn btn-sm btn-danger" onclick="EdtDel(this)">X</button></td>
                                    </tr>

                                <?php $count++;
                                  }
                                }
                                ?>
                              </tbody>
                            </table>
                          <?php } ?>
                          <br>

                          <div class="row">
                            <div class="col-sm-8"></div>
                            <div class="col-4">
                              <div class="input-group mb-3">
                                <span class="input-group-text">Total Amount</span>
                                <input type="text" class="form-control text-end" id="FTotal" value="<?php echo $row[0]->total; ?>" name="FTotal">
                              </div>
                              <div class="input-group mb-3">
                                <span class="input-group-text">CGST</span>
                                <input type="text" class="form-control text-end" id="SGST" name="SGST" value="<?php echo $row[0]->sgst; ?>" onkeyup="GetTotal()">
                              </div>
                              <div class="input-group mb-3">
                                <span class="input-group-text">SGST</span>
                                <input type="text" class="form-control text-end" id="CGST" name="CGST" value="<?php echo $row[0]->cgst; ?>" onkeyup="GetTotal()">
                              </div>
                              <div class="input-group mb-3">
                                <span class="input-group-text">Grand Total</span>
                                <input type="text" class="form-control text-end" id="FNet" name="FNet" value="<?php echo $row[0]->grand_total; ?>">
                              </div>

                            </div>
                          </div>

                          <div class="form-group row">
                            <label class="col-sm-9 col-form-label"></label>
                            <div class="col-sm-3">
                              <button type="submit" name="btn_submit" id="btn_submit" class="btn btn btn-primary"><i class="icon-plus"></i> Submit</button>
                              <a href="<?php echo $pageUrl; ?>" class="btn btn-warning"><i class="icon-minus"></i> Cancel</a>
                            </div>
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

      <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>


      <?php include "include/extrajs.php"; ?>

      <?php include "include/msg.php"; ?>

    </body>

    </html>
