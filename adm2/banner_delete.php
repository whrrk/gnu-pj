<?php
$sub_menu = "210000";
require_once "./_common.php";
require_once G5_LIB_PATH . "/register.lib.php";
require_once G5_LIB_PATH . '/thumbnail.lib.php';

$bn_id = $_GET['bn_id'] ?? null;

if($bn_id){
    $delete_sql = "delete from {$g5['banner_table']} where bn_id = '$bn_id' ";
    sql_query($delete_sql);
}
