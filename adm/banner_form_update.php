<?php
$sub_menu = "100320";
require_once "./_common.php";
require_once G5_LIB_PATH . "/register.lib.php";
require_once G5_LIB_PATH . '/thumbnail.lib.php';

$bn_id = $_POST['bn_id'] ?? null;
$bn_url = $_POST['bn_url'] ?? null;
$bn_image = $_FILES['bn_image'] ?? null;
$bn_order = $_POST['bn_order'] ?? null;
$now = date('Y-m-d h:i:s ', time());
$posts = array();

$file = $bn_image;
$directory = '../resources/images/certify/';

if(!isset($bn_id)){
    $sql_create = "  bn_url = '{$bn_url}',
                 bn_image = '{$bn_image['name']}',
                 bn_order = '{$bn_order}',
                 bn_created_at = '{$now}',
                 bn_updated_at = '{$now}' ";

    $sql = " insert into {$g5['banner_table']}
            set {$sql_create} ";

    move_uploaded_file($file['tmp_name'],$directory.$file['name']);
} else {
    $sql_update =  "  bn_url = '{$bn_url}',
                 bn_order = '{$bn_order}',
                 bn_updated_at = '{$now}' ";

    $sql = " update {$g5['banner_table']}
            set {$sql_update}
            where bn_id = '{$bn_id}' ";

    if($file['name'] !== ''){
        $image_update_sql =
            " update {$g5['banner_table']}
            set bn_image = '{$file['name']}'
            where bn_id = '{$bn_id}' ";

        sql_query($image_update_sql);

        move_uploaded_file($file['tmp_name'],$directory.$file['name']);
    }
}
sql_query($sql);

echo "<script> self.close(); opener.location.reload() </script>";
