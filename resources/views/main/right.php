<?php
$new_notices_query = " select wr_id, wr_subject, wr_datetime from g5_write_notification order by wr_id desc limit 3";
$new_notices = sql_query($new_notices_query);

$board_tables_query = " select bo_table from {$g5['board_table']} where gr_id ='community' ";
$board_tables = sql_query($board_tables_query);

$boards = array();
foreach ($board_tables as $board_table) {
    array_push($boards, '"' . $board_table['bo_table'] . '"');
}

$imploded_boards = implode(',', $boards);

$new_write_ids_query = "select bo_table,wr_id,bn_datetime,wr_is_comment from {$g5['board_new_table']}
                where bo_table in({$imploded_boards}) and wr_is_comment != 1
                order by bn_datetime desc limit 6";

$new_write_ids = sql_query($new_write_ids_query);

$new_writes = [];

foreach ($new_write_ids as $new_write_id) {
    $board_query = "select bo_subject,bo_mobile_subject 
                    from {$g5['board_table']} 
                    where bo_table='{$new_write_id['bo_table']}'";
    $board_collection = sql_fetch($board_query);

    $write_query = "select wr_id,wr_subject,wr_datetime 
                    from {$g5['write_prefix']}{$new_write_id['bo_table']} 
                    where wr_id={$new_write_id['wr_id']}";
    $write_collection = sql_fetch($write_query);

    if (!empty($write_collection) && !empty($board_collection)) {
        $new_writes[] = [
            'bo_subject' => $board_collection['bo_subject'],
            'bo_mobile_subject' => $board_collection['bo_mobile_subject'],
            'bo_table' => $new_write_id['bo_table'],
            'wr_id' => $write_collection['wr_id'],
            'wr_subject' => $write_collection['wr_subject'],
            'wr_datetime' => $write_collection['wr_datetime']
        ];
    }
}

$new_comment_ids_query = "select bo_table,wr_id,bn_datetime,wr_is_comment from {$g5['board_new_table']}
                where bo_table in({$imploded_boards}) and wr_is_comment = 1
                order by bn_datetime desc limit 6";

$new_comment_ids = sql_query($new_comment_ids_query);

$new_comments = [];

foreach($new_comment_ids as $new_comment_id) {
    $board_cmt_query = "select bo_subject,bo_mobile_subject 
                    from {$g5['board_table']} 
                    where bo_table='{$new_comment_id['bo_table']}'";
    $board_cmt_view = sql_fetch($board_cmt_query);

    $write_cmt_query = "select wr_parent,wr_content,wr_datetime 
                    from {$g5['write_prefix']}{$new_comment_id['bo_table']} 
                    where wr_id={$new_comment_id['wr_id']}";
    $write_cmt_view = sql_fetch($write_cmt_query);

    if (!empty($write_cmt_view) && !empty($board_cmt_view)) {
        $new_comments[] = [
            'bo_subject' => $board_cmt_view['bo_subject'],
            'bo_mobile_subject' => $board_cmt_view['bo_mobile_subject'],
            'bo_table' => $new_comment_id['bo_table'],
            'wr_parent' => $write_cmt_view['wr_parent'],
            'wr_content' => $write_cmt_view['wr_content'],
            'wr_datetime' => $write_cmt_view['wr_datetime']
        ];
    }
}
?>
<div id="main_right" class="col-md-3 na-col order-md-2">
    <!-- outlogin  -->
    <?php echo outlogin('theme/basic') ?>
    <!--  telegram  -->
    <div class="bg_gray_boxshadow_slope d-none d-md-block"
         style="/* box-shadow:none; -webkit-box-shadow:none; -moz-box-shadow:none; */">
        <a href="https://t.me/betplus8282" target="_blank">
            <img class="tele-box" src="<?php echo G5_DOMAIN.'/'.G5_RESOURCEIMAGE_DIR ?>/main/telegram.jpg" alt="telegram">
        </a>
    </div>
    <!--  main notice  -->
    <div class="bg_gray_boxshadow_slope">
        <div class="notice-block">
            <div class="notice-subject">
                <span>공지사항</span>
            </div>
            <div class="notice-title">
                <span class="icon_notice f-sm">
                    <i class="fa fa-bell lb_icon"></i>
                </span>
                <ul class="rolling-notice ml-4">
                    <?php foreach ($new_notices as $notice) { ?>
                        <li>
                            <a href="<?php echo(G5_DOMAIN . '/notification/' . $notice['wr_id']) ?>" class="link">
                                <span class="main_notice_subject">
                                    <?php echo($notice['wr_subject']) ?>
                                </span>
                                <span class="main_notice_time">
                                    <?php echo(date("m-d", strtotime($notice['wr_datetime']))) ?>
                                </span>
                            </a>
                        </li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    </div>
    <!--  main free tap board  -->
    <div id="wg_latest_wr_n_cmt" class="bg_gray_boxshadow_slope">
        <div class="wg_head_tabs">
            <div class="wg_head_tab active" data-target="wg_latest_wr" data-parent="wg_latest_wr_n_cmt">새 글</div>
            <div class="wg_head_tab" data-target="wg_latest_cmt" data-parent="wg_latest_wr_n_cmt">새 댓글</div>
        </div>
        <div id="wg_latest_wr" class="wg_content_wrap active">
            <div id="main_wr_div" class="wr-list position-relative">
                <ul class="na-list row row-cols-1 mx-n2">
                    <?php foreach ($new_writes as $new_write) { ?>
                        <li class="col px-2">
                            <div>
                                <div class="na-title">
                                    <div class="float-right text-muted f-sm font-weight-normal ml-2">
                                        <span class="sr-only">등록일</span>
                                        <span class="wg_datetime">
                                            <span class="orangered">
                                                <?php echo(date('H:i', strtotime($new_write['wr_datetime']))) ?>
                                            </span>
                                        </span>
                                    </div>
                                    <div class="na-item">
                                        <a href="
                                        <?php echo G5_DOMAIN.'/'.$new_write['bo_table'].'/'.$new_write['wr_id']; ?>"
                                           class="na-subject f-sm">
                                        <span class="wg_subject_head">
                                            [<?php echo($new_write['bo_subject']) ?>]
                                        </span>
                                            <?php echo($new_write['wr_subject']) ?>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </li>
                    <?php } ?>
                </ul>
            </div>
        </div>
        <div id="wg_latest_cmt" class="wg_content_wrap">
            <div id="main_cmt_div" class="wr-list position-relative">
                <ul class="na-list row row-cols-1 mx-n2">
                    <?php foreach ($new_comments as $new_comment) { ?>
                    <li class="col px-2">
                        <div>
                            <div class="na-title">
                                <div class="float-right text-muted f-sm font-weight-normal ml-2">
                                    <span class="sr-only">등록일</span>
                                    <span class="wg_datetime">
                                        <span class="orangered">
                                            <?php echo(date('H:i', strtotime($new_comment['wr_datetime']))) ?>
                                        </span>
                                    </span>
                                </div>
                                <div class="na-item">
                                    <a href="
                                        <?php echo G5_DOMAIN.'/'.$new_comment['bo_table'].'/'.$new_comment['wr_parent']; ?>"
                                       class="na-subject f-sm">
                                        <span class="wg_subject_head">
                                            [<?php echo($new_comment['bo_subject']) ?>]
                                        </span>
                                        <?php echo($new_comment['wr_content']) ?>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    </div>
</div>