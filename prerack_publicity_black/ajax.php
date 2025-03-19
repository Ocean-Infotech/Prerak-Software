<?php

include 'root/config.php';
if (!isset($_POST['action'])) {
    echo '';
    exit;
}
if ($_POST['action'] == 'login') {
    $loginUname = addslashes($_POST['loginUname']);
    $loginPassword = md5($_POST['loginPassword']);
    $qry = "SELECT * FROM tbl_admin_black WHERE  email='" . $loginUname . "' AND password='" . $loginPassword . "' ";
    $row = $ai_db->aiGetQuery($qry);
    if (count($row)) {
        foreach ($row as $user) {
            if ($loginPassword == $user['password']) {
                if ($user['is_active'] == '1') {
                    $_SESSION['aid'] = $user['id'];
                    $_SESSION['login_type'] = "ADMIN";
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role_id'] = $user['role_id'];
                    $data = "success";
                } else {
                    $data = "not active";
                }
            }
        }
    } else {

        $qry1 = "SELECT * FROM tbl_company_black  WHERE email='" . $loginUname . "'";
        $row1 = $ai_db->aiGetQuery($qry1);
        if (count($row1)) {
            foreach ($row1 as $user1) {
                if ($loginPassword == $user1['password']) {
                    if ($user1['status'] == 'Active') {
                        $_SESSION['c_id'] = $user1['id'];
                        $_SESSION['login_type'] = "company";
                        $_SESSION['c_email'] = $user1['email'];
                        $_SESSION['c_compny'] = $user1['company_name'];
                        $_SESSION['role_id'] = $user1['role_id'];

                        $data = "success";
                    } else {
                        $data = "not active";
                    }
                }
            }
        } else {
            $qry2 = "SELECT * FROM tbl_add_em_black WHERE email='" . $loginUname . "' OR mobilenumber='" . $loginUname . "'";
            $row1 = $ai_db->aiGetQuery($qry2);
            if (count($row1)) {
                foreach ($row1 as $user1) {
                    if ($loginPassword == $user1['password']) {
                        if ($user1['status'] == 'Active') {
                            $_SESSION['em_id'] = $user1['id'];
                            $_SESSION['login_type'] = "employee";
                            $_SESSION['em_email'] = $user1['email'];
                            $_SESSION['emp_com'] = $user1['comp_id'];
                            $_SESSION['em_name'] = $user1['em_name'];


                            $data = "success";
                        } else {
                            $data = "not active";
                        }
                    }
                }
            } else {
                $data = "not found";
            }
        }
    }
    echo $data;
}

if ($_POST['action'] == 'check-password') {
    $OldPassword = md5($_POST['old_pass']);
    $qry = "SELECT * FROM " . DB_PREFIX . "admin_black WHERE password='" . $OldPassword . "' AND id=" . $_SESSION['aid'];
    $result = $ai_db->aiGetQueryObj($qry);
    if (empty($result)) {
        echo 'fail';
    } else {
        echo 'success';
    }
}
