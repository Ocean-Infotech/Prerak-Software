<?php 
    include 'root/config.php';
    
    $party_status = $_REQUEST['party_status'];
    
    if($party_status == "Sell"){
        $qrys = "SELECT * FROM ".DB_PREFIX."clients WHERE party_status='$party_status' ORDER BY id ASC";
    	$rows = $ai_db->aiGetQueryObj($qrys);
    	foreach($rows as $mcrow){
    	    echo '<option value="'.$mcrow->id.'">'.$mcrow->party_name.'</option>';
        }
    }
    
    if($party_status == "Buy"){
        $qry = "SELECT * FROM ".DB_PREFIX."vendor ORDER BY id ASC";
    	$rows = $ai_db->aiGetQueryObj($qry);
    	foreach($rows as $mcrow){
    	    echo '<option value="'.$mcrow->id.'">'.$mcrow->vendor.'</option>';
        }
    }
    
     
 ?>