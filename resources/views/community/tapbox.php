<?php

const FREE_BOARD = 'freeboard';
const REPORT = 'report';
const HUMOR = 'humor';
const KNOW_HOW = 'know_how';
const NEWS = 'news';
const DISPUTE = 'dispute';
const ONLINE = 'online';
const OFFLINE = 'offline';
const SEXY = 'sexy';
const NOTIFICATION = 'notification';
const EATRUN = 'eatrun';
const FLAST_GAME = 'flash_game';
const CS_CENTER = 'cs_center';
const ATTENDANCE = 'attendance';
const QNA = 'qna';
const GUARANTEE = 'guarantee';

$none_tap_menu = '("'
                . implode('","',
                            [ONLINE,OFFLINE,SEXY,NOTIFICATION,EATRUN,FLAST_GAME,CS_CENTER,ATTENDANCE,QNA,GUARANTEE]
                         )
                . '")';

$menus = get_menu_db(0, true);

$communities = null;
foreach($menus as $menu){
    if($menu['me_name'] === '커뮤니티') {
        $communities = $menu['sub'];
    }
}

$news_query= " select bn_id, bo_table,GROUP_CONCAT(wr_id order by bn_id desc limit 4) as 'wr_ids'
                    from g5_board_new where wr_is_comment = 0 and bo_table not in{$none_tap_menu} group by bo_table ";
$news = sql_query($news_query);

$news_collection = [];
$news_list = [
    FREE_BOARD => [],
    REPORT => [],
    HUMOR => [],
    KNOW_HOW => [],
    NEWS => [],
    DISPUTE => []
];

foreach($news as $new) {
    $specific_news_query = " select wr_id,wr_subject,'{$new['bo_table']}' as 'bo_table' from g5_write_{$new['bo_table']} where wr_id in({$new['wr_ids']}) ";
    $inner_news= sql_query($specific_news_query);
    foreach($inner_news as $inner_row) {
         switch ($new['bo_table']) {
             case FREE_BOARD:
                 array_push($news_list[FREE_BOARD],$inner_row);
                 break;
             case REPORT:
                 array_push($news_list[REPORT],$inner_row);
                 break;
             case HUMOR:
                 array_push($news_list[HUMOR],$inner_row);
                 break;
             case KNOW_HOW:
                 array_push($news_list[KNOW_HOW],$inner_row);
                 break;
             case NEWS:
                 array_push($news_list[NEWS],$inner_row);
                 break;
             case DISPUTE:
                 array_push($news_list[DISPUTE],$inner_row);
                 break;
        };
    }
}

foreach($communities as &$community) {
    if(strrpos($community['me_name'],'자유') !== false){
        $community['item_id'] =  'item-free';
        $community['news'] = $news_list[FREE_BOARD];
        $community['bo_table'] = FREE_BOARD;
    } else if((strrpos($community['me_name'],'제보') || strpos($community['me_name'],'검증')) !== false){
        $community['item_id'] =  'item-report';
        $community['news'] = $news_list[REPORT];
        $community['bo_table'] = REPORT;
    } else if(strrpos($community['me_name'],'유머') !== false) {
        $community['item_id'] =  'item-humor';
        $community['news'] = $news_list[HUMOR];
        $community['bo_table'] = HUMOR;
    }else if (strrpos($community['me_name'],'노하우') !== false) {
        $community['item_id'] =  'item-knowhow';
        $community['news'] = $news_list[KNOW_HOW];
        $community['bo_table'] = KNOW_HOW;
    } else if(strrpos($community['me_name'],'뉴스') !== false) {
        $community['item_id'] =  'item-news';
        $community['news'] = $news_list[NEWS];
        $community['bo_table'] = NEWS;
    } else if (strrpos($community['me_name'],'분쟁') !== false) {
        $community['item_id'] =  'item-dispute';
        $community['news'] = $news_list[DISPUTE];
        $community['bo_table'] = DISPUTE;
    }
}

$item_count = count($communities);
?>
<!--            탭 게시판 -->
<div class="index_tabbox_head">
    <ul id="head_ul">
        <?php unset($community);
        foreach($communities as $index => $community) {
            if(isset($community['item_id']) === false
                || isset($community['news']) === false
                || isset($community['bo_table']) === false
            ){
                continue;
            }
            $onoff = $index === 0 ? 'on' : '';
            ?>
        <li id="<?php echo($community['item_id']) ?>" class="<?php echo($onoff) ?>"
            style="<?php if(++$index === $item_count) echo('border-right:1px solid #e4e8ec'); ?>">
            <span class="title"><?php echo($community['me_name']) ?></span>
        </li>
        <?php } ?>
    </ul>
</div>
<div class="index_tabbox_content">
    <div class="content_inner">
        <?php unset($community);
            foreach($communities as $community) {
                if(isset($community['item_id']) === false || isset($community['news']) === false){
                    continue;
                }
        ?>
        <div class="<?php echo($community['bo_table'])?>_con">
            <div class="left_content">
                <ul class="list_ul">
                    <?php foreach($community['news'] as $index => $news) {
                        if($index === 0 || $index === 1) {
                    ?>
                    <li>
                        <span class="category_<?php echo($community['bo_table']) ?>"><?php echo($community['me_name'])?></span>
                        <span class="subject">
                            <a href="<?php echo(G5_DOMAIN . '/'.$news['bo_table'].'/' . $news['wr_id']) ?>"><?php echo($news['wr_subject']) ?></a>
                        </span>
                    </li>
                    <?php }} ?>
                </ul>
            </div>
            <div class="right_content">
                <ul class="list_ul">
                    <?php foreach($community['news'] as $index => $news) {
                        if($index === 2 || $index === 3) {
                    ?>
                    <li>
                        <span class="category_<?php echo($community['bo_table']) ?>"><?php echo($community['me_name'])?></span>
                        <span class="subject">
                            <a href="<?php echo(G5_DOMAIN . '/'.$news['bo_table'].'/' . $news['wr_id']) ?>"><?php echo($news['wr_subject']) ?></a>
                        </span>
                    </li>
                    <?php }} ?>
                </ul>
            </div>
        </div>
        <?php } ?>
    </div>
</div>