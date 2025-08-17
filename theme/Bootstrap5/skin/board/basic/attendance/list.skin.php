<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

if ($is_guest)
    alert('회원 로그인 후 이용해 주십시오.');
// 선택옵션으로 인해 셀합치기가 가변적으로 변함
$colspan = 5;

if ($is_checkbox) $colspan++;
if ($is_good) $colspan++;
if ($is_nogood) $colspan++;

$write_pages = chg_paging($write_pages);

print_r2($write_pages);
if ($member['mb_id']) {
    $sql = " select * from {$g5['member_table']}_block where bl_recv_mb_id = '{$member['mb_id']}' ";

    $rst = sql_query($sql);
    for ($i = 0; $row = sql_fetch_array($rst); $i++) $block[] = $row['bl_send_mb_id'];
}

$resources_view_path = G5_PATH . '/' . G5_RESOURCEVIEW_DIR;

add_stylesheet('<link rel="stylesheet" href="' . $board_skin_url . '/custom.css">', 0);
add_stylesheet('<link rel="stylesheet" href="' . $board_skin_url . '/attendance/style.css">', 0);


/*************************************************/
// 달력
$today = date('Y-m-d'); // 오늘
$date = $_GET['date'] ?? $today;
$d = explode('-', $date);
$_y = $d[0];
$_m = $d[1];
$_d = $d[2];
$_days = date('t', strtotime("{$_y}-{$_m}-01")); // Number of days in the given month

// qstr 재정의
$qstr = preg_replace('#(&amp;)?date=[^\&]*#', '', $qstr);
$qstr = ($qstr ? $qstr . '&amp;' : '') . 'date=' . $date;

// 날짜 이동 정의
$timestamp = strtotime($date);
$prev_m = date('Y-m-d', strtotime("-1 month", $timestamp)); // 이전달
$prev_d = date('Y-m-d', strtotime("-1 day", $timestamp)); // 이전일
$next_d = date('Y-m-d', strtotime("+1 day", $timestamp)); // 다음일
$next_m = date('Y-m-d', strtotime("+1 month", $timestamp)); // 다음달

// 날짜 이동 링크
//$goto_prev_m    = short_url_clean(G5_HTTP_BBS_URL.'/board.php?bo_table='.$bo_table.'&amp;'.$qstr);
//$goto_prev_d    = short_url_clean(G5_HTTP_BBS_URL.'/board.php?bo_table='.$bo_table.'&amp;'.$qstr);
//$goto_today     = short_url_clean(G5_HTTP_BBS_URL.'/board.php?bo_table='.$bo_table.'&amp;'.$qstr);
//$goto_next_d    = short_url_clean(G5_HTTP_BBS_URL.'/board.php?bo_table='.$bo_table.'&amp;'.$qstr);
//$goto_next_m    = short_url_clean(G5_HTTP_BBS_URL.'/board.php?bo_table='.$bo_table.'&amp;'.$qstr);
// 날짜 이동 링크 (검색 이후 이동시 검색 쿼리 제거)
$goto_prev_m = short_url_clean(G5_DOMAIN . '/attendance?date=' . $prev_m);
$goto_prev_d = short_url_clean(G5_DOMAIN . '/attendance?date=' . $prev_d);
$goto_today = short_url_clean(G5_DOMAIN . '/attendance?date=' . $today);
$goto_next_d = short_url_clean(G5_DOMAIN . '/attendance?date=' . $next_d);
$goto_next_m = short_url_clean(G5_DOMAIN . '/attendance?date=' . $next_m);

// 나의 출석 (월간)
$myc = array();
if ($is_member) {
    $foo = "select distinct(left(wr_datetime,10)) as wr_date from {$write_table} 
            where mb_id='{$member['mb_id']}' order by wr_date ";
    $bar = sql_query($foo);
    for ($i = 0; $tmp = sql_fetch_array($bar); $i++) {
        $myc[] = $tmp['wr_date'];
    }
}

$wr_disabled = $is_member ? '' : 'disabled';
$cm_disabled = $is_member ? '' : 'disabled';

$bo_1 = $board['bo_1'] ? explode('|', $board['bo_1']) : array(); // 자동 출석체크 문구
$bo_2 = $board['bo_2'] ? explode('|', $board['bo_2']) : array(); // 자동 출석댓글 문구

$member_profile_img = get_member_profile_img($member['mb_id']);
preg_match('% src="([^"]+)"%i', $member_profile_img, $matches);
$member_profile_src = $matches[1];

$avatar = array();
$imgdir = 'avatar';
if (is_dir($board_skin_path . '/' . $imgdir)) {
    if ($handle = opendir($board_skin_path . '/' . $imgdir)) {
        while (false !== ($file = readdir($handle))) {
            if ($file == "." || $file == "..") continue;
            if (!preg_match('%^.*\.(gif|png|jpg|jpeg)$%i', $file)) continue;
            $avatar[] = $board_skin_url . '/' . $imgdir . '/' . $file;
        }
        closedir($handle);
    }
}
$imgtxt = $board_skin_path . '/avatar.txt';
$imgarr = file_exists($imgtxt) ? file($imgtxt) : array();
foreach ($imgarr as $img) {
    $img = trim($img);
    if ($img && substr($img, 0, 1) != '#') {
        $avatar[] = $img;
    }
}
?>
<?php include($resources_view_path . '/common/header.php') ?>
<?php include($resources_view_path . '/common/menubar.php') ?>
<?php include($resources_view_path . '/main/left.php') ?>
<div class="bt-container px-0 px-sm-4 px-xl-0 pt-0 mtmb-30">
    <div class="row na-row">
        <?php include($resources_view_path . '/main/right.php') ?>
        <div class="col-md-9 na-col order-md-1 board_list_middle">
            <div class="calendar-border">
                <div id="calendar" class="mb-3">
                    <?php
                    echo '<div class="flipover">';
                    echo '<h3>';
                    echo ' <strong class="y_title"><b>' . $_y . '</b><span>년</span></strong> ';
                    echo ' <strong class="m_title"><b>' . $_m . '</b><span>월</span></strong> ';
                    echo '</h3>';
                    echo '<div class="row mx-n1 goto-btn">';
                    echo '<div class="col-auto px-1"><a class="btn btn-outline-secondary btn-sm prev_m" data-goto="' . $prev_m . '" href="' . $goto_prev_m . '">이전달</a></div>';
                    echo '<div class="col-auto px-1"><a class="btn btn-outline-secondary btn-sm prev_d" data-goto="' . $prev_d . '" href="' . $goto_prev_d . '">이전일</a></div>';
                    echo '<div class="col px-1 text-center">';
                    if ($today != $date) {
                        echo '<a class="btn btn-outline-secondary btn-sm today' . ($date == $today ? 'active' : '') . '" data-goto="' . $today . '" href="' . $goto_today . '">오늘</a>';
                    }
                    echo '</div>';
                    echo '<div class="col-auto px-1"><a class="btn btn-outline-secondary btn-sm next_d" data-goto="' . $next_d . '" href="' . $goto_next_d . '">다음일</a></div>';
                    echo '<div class="col-auto px-1"><a class="btn btn-outline-secondary btn-sm next_m" data-goto="' . $next_m . '" href="' . $goto_next_m . '">다음달</a></div>';
                    echo '</div>';
                    echo '</div>';

                    echo '<hr class="my-2">';

                    // 달력
                    echo '<div class="calendar text-center">';
                    $_qstr = preg_replace('#(&amp;)?date=[^\&]*#', '', $qstr);
                    for ($i = 1; $i <= $_days; $i++) {
                        $_i = sprintf('%02d', $i);
                        $_date = $_y . '-' . $_m . '-' . $_i;
                        $_r = date('w', strtotime($_date));
                        switch ($_r) {
                            case 0:
                                $_yoil = '일';
                                $_cc = 'sun';
                                break;
                            case 1:
                                $_yoil = '월';
                                $_cc = 'mon';
                                break;
                            case 2:
                                $_yoil = '화';
                                $_cc = 'tue';
                                break;
                            case 3:
                                $_yoil = '수';
                                $_cc = 'wed';
                                break;
                            case 4:
                                $_yoil = '목';
                                $_cc = 'thu';
                                break;
                            case 5:
                                $_yoil = '금';
                                $_cc = 'fri';
                                break;
                            case 6:
                                $_yoil = '토';
                                $_cc = 'sat';
                                break;
                            default:
                                $_yoil = '';
                                $_cc = '';
                        }
                        $_href = $today < $_date
                            ? ''
                            : short_url_clean(G5_HTTP_BBS_URL . '/board.php?bo_table=' . $bo_table . '&amp;' . ($_qstr ? $_qstr . '&amp;' : '') . 'date=' . $_date);
                        $_to = $_date == $today ? 'to' : '';
                        $_on = $_date == $date ? 'on' : '';
                        $_cc .= empty($_href) ? ' dim' : '';
                        $_my = in_array($_date, $myc) ? 'myc' : ''; // 내 출석

                        echo ' <span class="dts ' . $_cc . ' ' . $_my . '"> ';
                        if ($_href) {
                            echo '<a href="' . $_href . '" class="day ' . $_on . ' ' . $_to . '" data-date="' . $_date . '">' . $_i . '</a><em>' . $_yoil . '</em>';
                            if ($_my) echo '<b>내 출석</b>';
                        } else {
                            echo '<i class="day ' . $_on . ' ' . $_to . '" data-date="' . $_date . '">' . $_i . '</i><em>' . $_yoil . '</em>';
                        }
                        echo ' </span> ';
                    }
                    echo '</div>';
                    ?>
                </div>
                <?php if ($date == $today) { ?>
                <div class="prompt card mb-3 bg-light">
                    <div class="card-body">
                        <h3 class="sr-only"><?php echo $board['bo_subject']; ?> 작성</h3>
                        <form name="attendance_write" id="attendance_write"
                              action="<?php echo https_url(G5_BBS_DIR) . "/write_update.php"; ?>"
                              method="post" onsubmit="return attendance_write_submit(this);">
                            <input type="hidden" name="w" value="">
                            <input type="hidden" name="bo_table" value="<?php echo $bo_table ?>">
                            <input type="hidden" name="date" value="<?php echo $date; ?>">
                            <input type="hidden" name="is_list" value="1">
                            <input type="hidden" name="wr_subject" id="wr_subject" <?php echo $wr_disabled; ?> required
                                   value="<?php echo $member['mb_nick']; ?>님의 출석체크">
                            <input type="hidden" name="wr_link1" value="">
                            <div class="row mx-n1">
                                <div class="col-auto px-1 dropright">
                                    <div class="pull-left rounded-circle overflow-hidden avatar" <?php if (count($avatar) > 0) { ?> data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"<?php } ?>
                                         id="avatar"><?php echo $member_profile_img; ?></div>
                                    <?php
                                    echo '<div class="dropdown-menu p-3 clearfix" style="width: 988px;">';
                                    echo '<span class="avatar float-left m-1"><img src="' . $member_profile_src . '" alt=""></span>';
                                    foreach ($avatar as $src) {
                                        echo '<span class="avatar float-left m-1"><img src="' . $src . '" alt="" onerror="this.style.display=\'none\'"></span>';
                                    }
                                    echo '</div>';
                                    ?>
                                </div>
                                <div class="col px-1">
                        <textarea name="wr_content" id="wr_content" class="form-control d-block h-100"
                                  placeholder="출석체크" <?php echo $wr_disabled; ?> required></textarea>
                                </div>
                                <div class="col-1 px-1 attendance-submit-button">
                                    <button type="submit" class="btn btn-primary d-block w-100 h-100"
                                            id="list_write_submit" <?php echo $wr_disabled; ?> accesskey="s">출석
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <?php } ?>
            <?php if ($is_checkbox) { ?>
                <noscript>
                    <p>자바스크립트를 사용하지 않는 경우<br>별도의 확인 절차 없이 바로 선택삭제 처리하므로 주의하시기 바랍니다.</p>
                </noscript>
            <?php }
            // list.php
            include_once($board_skin_path . "/attendance/list.php");
            ?>
        </div>
    </div>
</div>

<script>
    $(document).on('click', '#avatar + .dropdown-menu .avatar', function (e) {
        var $this = $(this),
            $that = $('#avatar img'),
            $form = $that.closest('form'),
            _src = $this.find('img').attr('src');

        $that.attr('src', _src);
        $form.find('[name="wr_link1"]').val($this.index() > 0 ? _src : '');
        $form.find('[name="wr_content"]').focus();
    });
</script>

<script>
    function attendance_write_submit(f) {
        // 양쪽 공백 없애기
        var pattern = /(^\s*)|(\s*$)/g; // \s 공백 문자
        f.wr_content.value = f.wr_content.value.replace(pattern, "");
        if (!f.wr_content.value) {
            alert("출석체크를 입력하여 주십시오.");
            return false;
        }

        var subject = "";
        var content = "";
        $.ajax({
            url: g5_bbs_url + "/ajax.filter.php",
            type: "POST",
            data: {
                "subject": f.wr_subject.value,
                "content": f.wr_content.value
            },
            dataType: "json",
            async: false,
            cache: false,
            success: function (data, textStatus) {
                subject = data.subject;
                content = data.content;
            }
        });

        if (subject) {
            alert("제목에 금지단어('" + subject + "')가 포함되어있습니다");
            f.wr_subject.focus();
            return false;
        }

        if (content) {
            alert("내용에 금지단어('" + content + "')가 포함되어있습니다");
            if (typeof (ed_wr_content) != "undefined")
                ed_wr_content.returnFalse();
            else
                f.wr_content.focus();
            return false;
        }

        if (typeof (f.bo_table) == "undefined") {
            return;
        }
        var bo_table = f.bo_table.value;
        var token = get_write_token(bo_table);
        var $f = $(f);
        if (typeof f.token === "undefined")
            $f.prepend('<input type="hidden" name="token" value="">');
        $f.find("input[name=token]").val(token);

        document.getElementById("list_write_submit").disabled = "disabled";
        return true;
    }

    function flistcomment_submit(f) {
        var subject = "";
        var content = "";
        $.ajax({
            url: g5_bbs_url + "/ajax.filter.php",
            type: "POST",
            data: {
                "subject": "",
                "content": f.wr_content.value
            },
            dataType: "json",
            async: false,
            cache: false,
            success: function (data, textStatus) {
                subject = data.subject;
                content = data.content;
            }
        });

        if (content) {
            alert("내용에 금지단어('" + content + "')가 포함되어있습니다");
            f.wr_content.focus();
            return false;
        }

        // 양쪽 공백 없애기
        var pattern = /(^\s*)|(\s*$)/g; // \s 공백 문자
        f.wr_content.value = f.wr_content.value.replace(pattern, "");
        if (!f.wr_content.value) {
            alert("환영댓글을 입력하여 주십시오.");
            return false;
        }

        set_comment_token(f);
        document.getElementById("list_comment_submit").disabled = "disabled";
        return true;
    }
</script>


<?php if ($is_checkbox) { ?>
    <script>
        function all_checked(sw) {
            var f = document.fboardlist;

            for (var i = 0; i < f.length; i++) {
                if (f.elements[i].name == "chk_wr_id[]")
                    f.elements[i].checked = sw;
            }
        }

        function fboardlist_submit(f) {
            var chk_count = 0;

            for (var i = 0; i < f.length; i++) {
                if (f.elements[i].name == "chk_wr_id[]" && f.elements[i].checked)
                    chk_count++;
            }

            if (!chk_count) {
                alert(document.pressed + "할 게시물을 하나 이상 선택하세요.");
                return false;
            }

            if (document.pressed == "선택복사") {
                select_copy("copy");
                return;
            }

            if (document.pressed == "선택이동") {
                select_copy("move");
                return;
            }

            if (document.pressed == "선택삭제") {
                if (!confirm("선택한 게시물을 정말 삭제하시겠습니까?\n\n한번 삭제한 자료는 복구할 수 없습니다\n\n답변글이 있는 게시글을 선택하신 경우\n답변글도 선택하셔야 게시글이 삭제됩니다."))
                    return false;

                f.removeAttribute("target");
                f.action = g5_bbs_url + "/board_list_update.php";
            }

            return true;
        }

        // 선택한 게시물 복사 및 이동
        function select_copy(sw) {
            var f = document.fboardlist;

            if (sw == "copy")
                str = "복사";
            else
                str = "이동";

            var sub_win = window.open("", "move", "left=50, top=50, width=500, height=550, scrollbars=1");

            f.sw.value = sw;
            f.target = "move";
            f.action = g5_bbs_url + "/move.php";
            f.submit();
        }

        // 게시판 리스트 관리자 옵션
        jQuery(function ($) {
            $(".btn_more_opt.is_list_btn").on("click", function (e) {
                e.stopPropagation();
                $(".more_opt.is_list_btn").toggle();
            });
            $(document).on("click", function (e) {
                if (!$(e.target).closest('.is_list_btn').length) {
                    $(".more_opt.is_list_btn").hide();
                }
            });
        });
    </script>
<?php } ?>
<!-- } 게시판 목록 끝 -->
</div>
<!-- }} .fwSRA6OHQMjc4Com -->
