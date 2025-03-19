<?php

include 'root/config.php';

if(isset($_REQUEST['from_date']) && isset($_REQUEST['to_date'])){
    
    $from_date = $_REQUEST['from_date'];
    $to_date = $_REQUEST['to_date'];
    
    $data[0] = 0;
    $data[3] = 0;
    $data[4] = 0;
    $data[5] = 0;
    $data[6] = 0;
    
	$qery_party = "SELECT * FROM tbl_sales_invoice WHERE DATE(`date`) >='".$from_date."' AND DATE(`date`) <='".$to_date."'";
	$rows_party = $ai_db->aiGetQueryObj($qery_party);
	
	foreach($rows_party as $mcrow){
        $data[0] += str_replace('₹', '', $mcrow->grand_total);
        $data[1] = date("d-m-Y", strtotime($from_date));
        $data[2] = date("d-m-Y", strtotime($to_date));
        $data[4] += str_replace('₹', '', $mcrow->sgst);
        $data[5] += str_replace('₹', '', $mcrow->cgst);
        if($mcrow->status == "Completed"){
            $data[3] += str_replace('₹', '', $mcrow->grand_total);
        }
        $data[6] += str_replace('₹', '', $mcrow->total);
        
    } 
    echo json_encode($data);
}

if(isset($_REQUEST['from_date_pur']) && isset($_REQUEST['to_date_pur'])){
    
    $from_date_pur = $_REQUEST['from_date_pur'];
    $to_date_pur = $_REQUEST['to_date_pur'];
    
    $data[0] = 0;
    $data[3] = 0;
    $data[4] = 0;
    $data[5] = 0;
    $data[6] = 0;
    
	$qery_party = "SELECT * FROM tbl_purchase_invoice WHERE DATE(`bill_date`) >='".$from_date_pur."' AND DATE(`bill_date`) <='".$to_date_pur."'";
	$rows_party = $ai_db->aiGetQueryObj($qery_party);
	
	foreach($rows_party as $mcrow){
        $data[0] += str_replace('₹', '', $mcrow->grand_total);
        $data[1] = date("d-m-Y", strtotime($from_date_pur));
        $data[2] = date("d-m-Y", strtotime($to_date_pur));
        $data[4] += str_replace('₹', '', $mcrow->sgst);;
        $data[5] += str_replace('₹', '', $mcrow->cgst);
        if($mcrow->status == "Completed"){
            $data[3] += str_replace('₹', '', $mcrow->grand_total);
        }
        $data[6] += str_replace('₹', '', $mcrow->total);
        
    } 
    echo json_encode($data);
}