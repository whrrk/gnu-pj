<?php
$sub_menu = "100320";
include_once('./_common.php');

if ($is_admin != 'super')
    alert('최고관리자만 접근 가능합니다.');


// 배너 테이블 추가
if(isset($g5['banner_table'])) {
    sql_query(" CREATE TABLE IF NOT EXISTS `{$g5['banner_table']}` (
                  `bn_id` bigint(20) unsigned NOT NULL,
                  `bn_url` varchar(255) NOT NULL DEFAULT '#',
                  `bn_image` text NOT NULL,
                  `bn_order` int(10) NOT NULL,
                  `bn_created_at` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
                  `bn_updated_at` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
                   PRIMARY KEY `bn_id` (`bn_id`)
                ) ENGINE=MyISAM DEFAULT CHARSET=utf8;", true);
}


$sql_table = " from {$g5['banner_table']} ";
$cnt_sql = " select count(*) as cnt {$sql_table} ";
$row = sql_fetch($cnt_sql);
$total_count = $row['cnt'];

$banners = sql_query(" select * {$sql_table} ");

$g5['title'] = "배너설정";
include_once('./admin.head.php');
?>
    <script src="<?php echo G5_ADMIN_URL; ?>/banner.js"></script>
    <div class="btn_fixed_top">
        <button type="button" onclick="return add_banner();" class="btn btn_02">배너추가<span class="sound_only"> 새창</span></button>
        <input type="submit" name="act_button" value="확인" class="btn_submit btn ">
    </div>

    <div class="local_wr">
        <span class="btn_ov01"><span class="ov_txt">총 배너 수</span><span class="ov_num">  <?php echo number_format($total_count); ?></span></span>
    </div>

<?php if($total_count > 0) { ?>
    <ul id="banner_list">
        <?php
        foreach($banners as $banner){
            $image = get_text($banner['bn_image']);
            ?>
            <li>
                <div class="tmli_if">
                    <div class="tmli_tit">
                        <p><?php echo get_text($banner['bn_image']); ?></p>
                    </div>
                </div>
            </li>
            <?php
        }
        ?>
    </ul>
<?php } else { ?>
    <p class="no_banner">이용중인 배너가 없습니다.</p>
<?php } ?>

<?php
include_once ('./admin.tail.php');