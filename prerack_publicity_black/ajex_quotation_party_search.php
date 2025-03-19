<?php

include 'root/config.php';

if (isset($_POST['query'])) {

  $party_name = $_POST['query'];
  $query = "SELECT * FROM tbl_party_details_black WHERE party_name LIKE '%$party_name%'";
  $result = $ai_db->aiGetQueryObj($query);

  if ($result) {
    foreach ($result as $row) {
?>
<a href="manage_quotation.php?mode=add&id=<?php echo $row->id; ?>"><?php echo $row->party_name; ?></a>
<?php
    }
  } else {
    echo '<p class="list-group-item border-1 alert alert-danger m-0 text-center">UserName Not Found</p>';
  }
}

// product 
if (isset($_POST['query1'])) {

  $des = $_POST['query1'];
  $query = "SELECT * FROM tbl_product_details_black WHERE product_name LIKE '%$des%'";
  $result = $ai_db->aiGetQueryObj($query);
  ?>

<?php
  if ($result) {
    foreach ($result as $row) {
  ?>
<input type="button" name="button" id="btn" value="<?php echo $row->product_name; ?>"
    onclick="clickBTN(v='<?php echo $row->product_name; ?>')">
<?php
    }
  } else {
    echo '<p class="list-group-item border-1 alert alert-danger m-0 text-center">ProductName Not Found</p>';
  }
}
?>

<?php


// fill data
if (isset($_POST['product'])) {
  $product = $_POST['product'];
  $query = "SELECT * FROM tbl_product_details_black WHERE product_name='" . $product . "'";
  $result = $ai_db->aiGetQueryObj($query);

  if ($result) {
    foreach ($result as $row) {

      $data[0] = $row->hsn_code;
      $data[1] = $row->sales_price;
      $data[2] = $product;
    }

    echo json_encode($data);
  }
}



// delete edit recode
if (isset($_POST['delete'])) {
  $product_id = $_POST['delete'];
  $qry_del_pro = "DELETE from tbl_quotation_product_black WHERE id=" . $product_id;

  if ($ai_db->aiQuery($qry_del_pro)) {
    echo "success";
  } else {
    echo "failed";
  }
}
?>