<?php
$sub_menu = "210000";
require_once './_common.php';

if ($is_admin != 'super') {
    alert_close('최고관리자만 접근 가능합니다.');
}

$g5['title'] = '배너 추가';
require_once G5_PATH . '/head.sub.php';

$bn_id = $_GET['bn_id'] ?? null;
$banner = null;

if($bn_id){
    $sql = " select * from {$g5['banner_table']} where bn_id = '{$bn_id}' ";
    $banner = sql_fetch($sql);
}


?>

<div id="banner_frm" class="new_win">
    <h1><?php echo $g5['title']; ?></h1>

    <?php if(isset($bn_id) && isset($banner)){ ?>
    <form  name="fbannerform" id="fbannerform" class="new_win_con" method="post" action="banner_form_update.php" enctype="multipart/form-data">

        <input type="hidden" name="bn_id" value="<?php echo $bn_id ?>">
        <div class="new_win_desc">
            <label for="bn_url">URL</label>
            <input type="text" id="bn_url" name="bn_url" class="form-control2 bg-body-secondary" value="<?php echo $banner['bn_url'] ?>" >
        </div>

        <div class="new_win_desc">
            <label className="input-file-button" for="bn_image">이미지</label>
            <input type="text" class="form-control bg-body-secondary" value="<?php echo $banner['bn_image'] ?>">
        </div>

        <div class="new_win_desc">
        <input type="file" accept="image/*" name="bn_image" id="bn_image">
        </div>

        <div class="new_win_desc">
            <label for="bn_order">순서</label>
            <input type="number" id="bn_order" name="bn_order" class="form-control3 bg-body-secondary" value="<?php echo $banner['bn_order'] ?>">
        </div>

        <div class="new_win_desc">
        <button type="submit" class="banner_btn_submit btn ">수정하기</button>
        </div>
    </form>
    <?php } else { ?>
    <form  name="fbannerform" id="fbannerform" class="new_win_con" method="post" action="banner_form_update.php" enctype="multipart/form-data">

        <div class="new_win_desc">
            <label for="bn_url">URL</label>
            <input type="text" id="bn_url" name="bn_url" class="form-control2 bg-body-secondary">
        </div>

        <div class="new_win_desc">
            <label className="input-file-button" for="bn_image">이미지</label>
            <input type="text" class="form-control bg-body-secondary" value="<?php echo $banner['bn_image'] ?>">
        </div>

        <div class="new_win_desc">
        <input type="file" accept="image/*" name="bn_image" id="bn_image">
        </div>

        <div class="new_win_desc">
            <label for="bn_order">순서</label>
            <input type="number" id="bn_order" name="bn_order" class="form-control3 bg-body-secondary">
        </div>

        <div class="new_win_desc">
        <button type="submit" class="banner_btn_submit btn ">추가하기</button>
        </div>
    </form>
    <?php } ?>
</div>

<script>
    $(function() {

        function link_checks_all_chage() {

            var $links = $(opener.document).find("#bannerlist input[name='me_link[]']"),
                $o_link = $(".td_mngsmall input[name='link[]']"),
                hrefs = [],
                menu_exist = false;

            if ($links.length) {
                $links.each(function(index) {
                    hrefs.push($(this).val());
                });

                $o_link.each(function(index) {
                    if ($.inArray($(this).val(), hrefs) != -1) {
                        $(this).closest("tr").find("td:eq( 0 )").addClass("exist_banner_link");
                        menu_exist = true;
                    }
                });
            }

            if (menu_exist) {
                $(".banner_exists_tip").show();
            } else {
                $(".banner_exists_tip").hide();
            }
        }

        function banner_result_change(type) {

            var dfd = new $.Deferred();

            $("#banner_result").empty().load(
                "./banner_form_search.php", {
                    type: type
                },
                function() {
                    dfd.resolve('Finished');
                }
            );

            return dfd.promise();
        }

    });
</script>

<?php
require_once G5_PATH . '/tail.sub.php';
