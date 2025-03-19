<?php

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

include('root/config.php');


if ($_POST['edit_id'] != '') {
    $id = $_POST['edit_id'];
    $role_name = $_POST['role_name'];
    $permissions = $_POST['permissions'];

    $query = "UPDATE tbl_user_roles_black SET role_name='" . $role_name . "' WHERE id=" . $id;
    $ai_db->aiQuery($query);

    $query = "DELETE FROM tbl_role_permissions_black WHERE role_id=" . $id;
    $ai_db->aiQuery($query);

    foreach ($permissions as $key => $value) {
        $query = "INSERT INTO tbl_role_permissions_black SET 
                    role_id='" . $id . "',
                    module_key='" . $key . "',
                    module_name='" . $value['module_name'] . "',
                    is_main_menu='" . $value['is_main_menu'] . "',
                    can_read='" . $value['can_read'] . "',
                    can_create='" . $value['can_create'] . "',
                    can_update='" . $value['can_update'] . "',
                    can_delete='" . $value['can_delete'] . "'";
        $ai_db->aiQuery($query);
    }
    $ai_core->aiGoPage("view_user_role.php?msg=2");
} else {
    $role_name = $_POST['role_name'];
    $permissions = $_POST['permissions'];

    // Check if the role name already exists
    $checkQuery = "SELECT * FROM tbl_user_roles_black WHERE role_name = '" . $role_name . "'";
    $row = $ai_db->aiGetQueryObj($checkQuery);

    if ($row) {
        $ai_core->aiGoPage("view_user_role.php?msg=6");
        exit;
    }

    // Insert new role
    $query = "INSERT INTO tbl_user_roles_black SET role_name = '" . $role_name . "'";
    $ai_db->aiQuery($query);
    $role_id = $ai_db->aiLastInsert();

    // Insert role permissions
    foreach ($permissions as $key => $value) {
        $query = "INSERT INTO tbl_role_permissions_black SET 
            role_id='" . $role_id . "',
            module_key='" . $key . "',
            module_name='" . $value['module_name'] . "',
            is_main_menu='" . $value['is_main_menu'] . "',
            can_read='" . $value['visible'] . "',
            can_create='" . $value['add'] . "',
            can_update='" . $value['edit'] . "',
            can_delete='" . $value['delete'] . "'";
        $ai_db->aiQuery($query);
    }

    // Redirect to success page
    $ai_core->aiGoPage("view_user_role.php?msg=1");
}
