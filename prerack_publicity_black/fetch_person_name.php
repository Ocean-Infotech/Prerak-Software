<?php
include("root/config.php");

if (isset($_REQUEST['com_id']) && !empty($_REQUEST['com_id'])) {
    $com_id = $_REQUEST['com_id'];
    $qry = "SELECT id, person_name FROM tbl_person_name_black WHERE com_id='$com_id'";
    $result = $ai_db->aiQuery($qry);

    $persons = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $persons[] = [
            'id' => $row['id'],
            'name' => $row['person_name']
        ];
    }

    header('Content-Type: application/json');
    echo json_encode(['persons' => $persons]);
} else {
    header('Content-Type: application/json');
    echo json_encode(['persons' => []]);
}
?>