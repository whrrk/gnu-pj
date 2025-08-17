<?php
$banners = sql_query(" select * from {$g5['banner_table']} order by bn_order asc");
?>

<div class="pic_lt">
    <a href="https://oncapan.com/bbs/partner_site">
        <h2 class="lat_title">검증카지노</h2>
    </a>
    <ul class="certify_ul">
        <?php foreach($banners as $banner){ ?>
        <li>
            <a href="<?php echo $banner['bn_url']; ?>" class="lt_img" target="_blank">
                <img src="<?php echo G5_RESOURCEIMAGE_DIR.G5_CERTIFY_DIR ?>/<?php echo $banner['bn_image']; ?>" alt="#">
            </a>
        </li>
        <?php } ?>
    </ul>
    <a href="#" class="lt_more"><span class="sound_only">검증카지노</span>
        <i class="fa fa-plus" aria-hidden="true"></i>
        <span class="sound_only"> 더보기</span>
    </a>
</div>