<?php
$sub_menu = "100320";
require_once './_common.php';

if ($is_admin != 'super') {
    alert('최고관리자만 접근 가능합니다.');
}

// 배너 테이블 추가
if (isset($g5['banner_table'])) {
    sql_query(" CREATE TABLE IF NOT EXISTS `{$g5['banner_table']}` (
                  `bn_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
                  `bn_url` varchar(255) NOT NULL DEFAULT '#',
                  `bn_image` text NOT NULL,
                  `bn_order` int(10) NOT NULL,
                  `bn_created_at` datetime ,
                  `bn_updated_at` datetime ,
                   PRIMARY KEY `bn_id` (`bn_id`)
                ) ENGINE=MyISAM DEFAULT CHARSET=utf8;", true);
}

$sql = " select * from {$g5['banner_table']} order by bn_id ";
$result = sql_query($sql);

$g5['title'] = "배너설정";
require_once './admin.head.php';

$colspan = 7;
$sub_banner_info = '';

$sql_table = " from {$g5['banner_table']} ";
$cnt_sql = " select count(*) as cnt {$sql_table} ";
$row = sql_fetch($cnt_sql);
$total_count = $row['cnt'];

$banners = sql_query(" select * {$sql_table} ");
?>
    <form name="fbannerlist" id="fbannerlist" >
        <input type="hidden" name="token" value="">
        <div id="bannerlist" class="tbl_head01 tbl_wrap">
            <table>
                <caption><?php echo $g5['title']; ?> 목록</caption>
                <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">링크</th>
                    <th scope="col">이미지</th>
                    <th scope="col">순서</th>
                    <th scope="col">생성날짜</th>
                    <th scope="col">수정날짜</th>
                    <th scope="col">관리</th>
                </tr>
                </thead>
                <tbody>
                <?php
                foreach ($banners as $banner) {
                    $bn_id = $banner['bn_id'];
                    $bg = 'bg' . ($bn_id % 2);
                    $search = array('"', "'");
                    $replace = array('&#034;', '&#039;');
                    $bn_image = str_replace($search, $replace, $banner['bn_image']);
                    ?>
                    <tr class="<?php echo $bg; ?> banner_list banner_group_<?php echo $bn_id; ?>">
                        <td class="td_category">
                            <input type="hidden" name="code[]" value="<?php echo $bn_id ?>">
                            <label for="bn_id_<?php echo $bn_id; ?>" class="sound_only">ID<strong class="sound_only">
                                    필수</strong></label>
                            <input readonly type="text" value="<?php echo $bn_id; ?>" id="bn_id_<?php echo $bn_id; ?>"
                                   required class="required tbl_input full_input">
                        </td>
                        <td class="td_mng">
                            <label for="bn_url_<?php echo $bn_id; ?>" class="sound_only">링크<strong class="sound_only">
                                    필수</strong></label>
                            <input readonly type="text" name="bn_url[]" value="<?php echo $banner['bn_url'] ?>"
                                   id="bn_url_<?php echo $bn_id; ?>" required class="required tbl_input full_input">
                        </td>
                        <td class="td_mng">
                            <label for="bn_image_<?php echo $bn_id; ?>"
                                   class="sound_only"><?php echo $banner['bn_image'] ?></label>
                            <input readonly type="text" value="<?php echo $banner['bn_image'] ?>"
                                   id="bn_image_<?php echo $bn_id; ?>" required class="required tbl_input full_input">
                        </td>
                        <td class="td_num">
                            <label for="bn_order_<?php echo $bn_id; ?>" class="sound_only">순서</label>
                            <input readonly type="number" name="bn_order" value="<?php echo $banner['bn_order'] ?>"
                                   id="bn_order_<?php echo $bn_id; ?>" class="tbl_input" size="5">
                        </td>
                        <td class="td_mng">
                            <label for="bn_created_at_<?php echo $bn_id; ?>" class="sound_only">생성시간</label>
                            <input readonly type="text" name="bn_created_at[]"
                                   value="<?php echo $banner['bn_created_at'] ?>"
                                   id="bn_created_at_<?php echo $bn_id; ?>" class="tbl_input" size="5">

                        </td>
                        <td class="td_mng">
                            <label for="bn_updated_at_<?php echo $bn_id; ?>" class="sound_only">수정시간</label>
                            <input readonly type="text" name="bn_updated_at[]"
                                   value="<?php echo $banner['bn_updated_at'] ?>"
                                   id="bn_updated_at_<?php echo $bn_id; ?>" class="tbl_input" size="5">

                        </td>
                        <td class="td_mng">
                            <button class="btn btn_03" onclick="update_banner(<?php echo $bn_id ?>)">수정</button>
                            <button type="button" class="btn_del_banner btn_02"
                                    onclick="delete_banner(<?php echo $bn_id ?>)">삭제
                            </button>
                        </td>
                    </tr>
                    <?php
                }
                ?>
                </tbody>
            </table>
        </div>
        <div class="btn_fixed_top">
            <button type="button" onclick="return add_banner();" class="btn btn_02">배너추가
                <span class="sound_only"> 새창</span></button>
        </div>
    </form>

    <script>
        // $(function () {
        //     $(document).on("click", ".btn_update_banner", function () {
        //         var code = $(this).closest("tr").find("input[name='code[]']").val().substr(0, 2);
        //         update_banner(code);
        //     });

            //$(document).on("click", ".btn_del_banner", function () {
            //    if (!confirm("배너를 삭제하시겠습니까?"))
            //        return false;
            //
            //    var $tr = $(this).closest("tr");
            //    if ($tr.find("td.sub_banner_class").length > 0) {
            //        $tr.remove();
            //    } else {
            //        var code = $(this).closest("tr").find("input[name='code[]']").val().substr(0, 2);
            //        $("tr.banner_group_" + code).remove();
            //    }
            //
            //    if ($("#bannerlist tr.banner_list").length < 1) {
            //        var list = "<tr id=\"empty_banner_list\"><td colspan=\"<?php //echo $colspan; ?>//\" class=\"empty_table\">자료가 없습니다.</td></tr>\n";
            //        $("#bannerlist table tbody").append(list);
            //    } else {
            //        $("#bannerlist tr.banner_list").each(function (index) {
            //            $(this).removeClass("bg0 bg1")
            //                .addClass("bg" + (index % 2));
            //        });
            //    }
            //});
        // });

        function add_banner() {
            let max_code = base_convert(0, 10, 36);
            $("#bannerlist tr.banner_list").each(function () {
                var me_code = $(this).find("input[name='code[]']").val().substr(0, 2);
                if (max_code < me_code)
                    max_code = me_code;
            });

            const url = "./banner_form.php";
            window.open(url, "배너 추가", "left=100,top=100,width=550,height=650,scrollbars=yes,resizable=yes");
            return false;
        }

        function update_banner(bn_id) {
            const url = "./banner_form.php?bn_id=" + bn_id;
            window.open(url, "배너 수정", "left=100,top=100,width=550,height=650,scrollbars=yes,resizable=yes");
            return false;
        }

        function delete_banner(bn_id) {
            if(!confirm("해당 배너를 삭제하시겠습니까?")){
                return false;
            }

            $.ajax({
                type : 'get',
                url : './banner_delete.php?bn_id=' + bn_id,
                success: function(){
                    document.location.reload();
                }
            })
        }

        function base_convert(number, frombase, tobase) {
            //  discuss at: http://phpjs.org/functions/base_convert/
            // original by: Philippe Baumann
            // improved by: Rafał Kukawski (http://blog.kukawski.pl)
            //   example 1: base_convert('A37334', 16, 2);
            //   returns 1: '101000110111001100110100'

            return parseInt(number + '', frombase | 0)
                .toString(tobase | 0);
        }

        function fbannerlist_submit(f) {

            var me_links = document.getElementsByName('me_link[]');
            var reg = /^javascript/;

            for (i = 0; i < me_links.length; i++) {

                if (reg.test(me_links[i].value)) {

                    alert('링크에 자바스크립트문을 입력할수 없습니다.');
                    me_links[i].focus();
                    return false;
                }
            }

            return true;
        }
    </script>

<?php
require_once './admin.tail.php';
