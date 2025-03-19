<?php

include 'root/config.php';


if (isset($_SESSION['aid'])) {

    unset($_SESSION['aid']);
    unset($_SESSION['email']);
    $ai_core->aiGoPage('.');
} elseif (isset($_SESSION['c_id'])) {

    unset($_SESSION['c_id']);
    unset($_SESSION['c_email']);
    $ai_core->aiGoPage('.');
} elseif (isset($_SESSION['em_id'])) {

    unset($_SESSION['em_id']);
    unset($_SESSION['em_email']);
    $ai_core->aiGoPage('.');
} else {
}
