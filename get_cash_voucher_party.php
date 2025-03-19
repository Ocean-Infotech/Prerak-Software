<?php 
include 'root/config.php';

if(isset($_REQUEST['com_id'])){
    
    $com_id = @$_REQUEST['com_id'];
    
    $qrys = "SELECT * FROM ".DB_PREFIX."clients WHERE com_id='$com_id' ORDER BY id ASC";
    $rows = $ai_db->aiGetQueryObj($qrys);
    foreach($rows as $mcrow){
        echo '<option value="'.$mcrow->id.'">'.$mcrow->party_name.'</option>';
    }    
} 
 
 
 ?>