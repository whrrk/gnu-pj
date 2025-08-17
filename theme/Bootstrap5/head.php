<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

if (G5_IS_MOBILE) {
    include_once(G5_THEME_MOBILE_PATH . '/head.php');
    return;
}

switch(substr($_SERVER['SCRIPT_FILENAME'], strlen(G5_PATH)))
{
    case '/bbs/password_lost.php':
    case '/bbs/member_cert_refresh.php':
    case '/bbs/register.php':
    case '/bbs/register_form.php':
    case '/bbs/register_result.php':
    case '/plugin/social/register_member.php':
        include_once(G5_THEME_PATH.'/head.def.php');
        return;
        break;
}

include_once(G5_THEME_PATH.'/head.def.php');
include_once(G5_LIB_PATH.'/latest.lib.php');
include_once(G5_LIB_PATH.'/outlogin.lib.php');
include_once(G5_LIB_PATH.'/poll.lib.php');
include_once(G5_LIB_PATH.'/visit.lib.php');
include_once(G5_LIB_PATH.'/connect.lib.php');
include_once(G5_LIB_PATH.'/popular.lib.php');


include_once(G5_THEME_PATH.'/functions.php');

$g5['lo_location'] = addslashes($g5['title']);
if (!$g5['lo_location'])
    $g5['lo_location'] = addslashes(clean_xss_tags($_SERVER['REQUEST_URI']));
$g5['lo_url'] = addslashes(clean_xss_tags($_SERVER['REQUEST_URI']));
if (strstr($g5['lo_url'], '/'.G5_ADMIN_DIR.'/') || $is_admin == 'super') $g5['lo_url'] = '';

$g5['sidebar']['right'] = !defined('_INDEX_') && is_file(G5_PATH . '/sidebar.right.php') ? true : false;

if (defined('_INDEX_')) include G5_THEME_PATH . '/newwin.inc.php';
?>
<!doctype html>
<html lang="ko">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=0,maximum-scale=10,user-scalable=yes">
    <meta http-equiv="imagetoolbar" content="no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <?php
    if($config['cf_add_meta'])
        echo $config['cf_add_meta'].PHP_EOL;
    ?>
    <!--[if lte IE 8]>
<script src="<?php echo G5_JS_URL ?>/html5.js"></script>
<![endif]-->
    <script>
        // 자바스크립트에서 사용하는 전역변수 선언
        var g5_url       = "<?php echo G5_URL ?>";
        var g5_bbs_url   = "<?php echo G5_BBS_URL ?>";
        var g5_js_url   = "<?php echo G5_JS_URL ?>";
        var g5_is_mobile = "<?php echo G5_IS_MOBILE ?>";
        var g5_is_member = "";
        var g5_is_admin = "";
        var g5_is_mobile = "";
        var g5_bo_table = "";
        var g5_sca = "";
        var g5_editor = "";
        var g5_cookie_domain = "";
        <?php if(defined('G5_IS_ADMIN')) { ?>
        var g5_admin_url = "<?php echo G5_ADMIN_URL; ?>";
        <?php } ?>

    </script>
    <?php
    add_javascript('<script src="'.G5_JS_URL.'/jquery-1.8.3.min.js"></script>', 0);
    add_javascript('<script src="'.G5_JS_URL.'/jquery.menu.js?ver='.G5_JS_VER.'"></script>', 0);
    add_javascript('<script src="'.G5_JS_URL.'/common.js?ver='.G5_JS_VER.'"></script>', 0);
    add_javascript('<script src="'.G5_JS_URL.'/wrest.js?ver=240222"></script>', );
    add_javascript('<script src="'.G5_JS_URL.'/placeholders.min.js"></script>', );
    add_javascript('<script src="'.G5_URL.'/'.G5_RESOURCEJS_DIR.'/main/middle.js"></script>');
    add_javascript('<script src="'.G5_URL.'/'.G5_RESOURCEJS_DIR.'/main/right.js"></script>');
    add_stylesheet('<link rel="stylesheet" href="'.G5_JS_URL.'/font-awesome/css/font-awesome.min.css">', );
    add_stylesheet('<link rel="stylesheet" href="'.G5_CSS_URL.'/jquery.toast.min.css">', );
    add_stylesheet('<link rel="stylesheet" href="'.G5_URL.'/theme/Bootstrap5/css/default.css">', 0);
    add_stylesheet('<link rel="stylesheet" href="'.G5_URL.'/theme/basic/skin/outlogin/basic/style.css">', 0);
    add_stylesheet('<link rel="stylesheet" href="'.G5_URL.'/skin/latest/all_basic/style.css">', 0);
    add_stylesheet('<link rel="stylesheet" href="'.G5_URL.'/skin/popular/mw.popular/style.css">', 0);
    add_stylesheet('<link rel="stylesheet" href="'.G5_URL.'/skin/latest/tab_basic/style.css">', 0);
    add_stylesheet('<link rel="stylesheet" href="'.G5_URL.'/resources/styles/certify/list.css">', 0);
    add_stylesheet('<link rel="stylesheet" href="'.G5_URL.'/resources/styles/main/main.css">', 0);

    if(G5_IS_MOBILE) {
        add_javascript('<script src="'.G5_JS_URL.'/modernizr.custom.70111.js"></script>', 1); // overflow scroll 감지
    }
    if(!defined('G5_IS_ADMIN'))
        echo $config['cf_add_script'];

    ?>
    <script>
        $(function () {
            $.toast.options = {
                showHideTransition: 'slide',
                hideAfter: 1200,
                loader: false,
                icon: 'info',
                allowToastClose: false,
                position: 'bottom-left'
            };
        });
    </script>
</head>