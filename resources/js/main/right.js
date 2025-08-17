$(document).ready(function () {
    // 메인 공지 롤링 시작
    const height = $(".notice-title").height();
    const num = $(".rolling-notice li").length;
    const max = height * num;
    let move = 0;

    function noticeRolling() {
        move += height;
        $(".rolling-notice").animate({"top": -move}, 600, function () {
            if (move >= max) {
                $(this).css("top", 0);
                move = 0;
            }
        });
    }

    noticeRollingOff = setInterval(noticeRolling, 3000);
    $(".rolling-notice").append($(".rolling-notice li").first().clone());

    $(".rolling_stop").click(function () {
        clearInterval(noticeRollingOff);
    });
    $(".rolling_start").click(function () {
        noticeRollingOff = setInterval(noticeRolling, 1000);
    });
    // 메인 공지 롤링 끝

    //우측 하단 게시판 프리뷰 탭
    $(".wg_head_tab").hover(function () {
        const wg_wrapper = $(this).attr('data-parent');
        const target_id = $(this).attr("data-target");
        const more_href = $(this).attr("data-url");
        $("#" + wg_wrapper + " .wg_head_tab").removeClass('active');
        $("#" + wg_wrapper + " .wg_head_tab").each(function () {
            if ($(this).attr("data-target") == target_id) {
                $(this).addClass('active');
            } else {
                $(this).removeClass('active');
            }
        });
        if (more_href) {
            $("#" + wg_wrapper + " .wg_head_more a").attr("href", more_href);
        }
        $("#" + wg_wrapper + " .wg_content_wrap").each(function () {
            if ($(this).attr("id") == target_id) {
                $(this).addClass('active');
            } else {
                $(this).removeClass('active');
            }
        });
    });

    $(".wg_head_tab").click(function () {
        const wg_wrapper = $(this).attr('data-parent');
        const target_id = $(this).attr("data-target");
        const more_href = $(this).attr("data-url");
        $("#" + wg_wrapper + " .wg_head_tab").removeClass('active');
        $("#" + wg_wrapper + " .wg_head_tab").each(function () {
            if ($(this).attr("data-target") == target_id) {
                $(this).addClass('active');
                if (more_href) {
                    if ($(this).parent().parent().attr('id') == 'wg_main_board_head_m') {
                        $(this).attr("onclick", "location.href='" + more_href + "'");
                    }
                }
            } else {
                $(this).removeClass('active');
                if ($(this).parent().parent().attr('id') == 'wg_main_board_head_m') {
                    $(this).removeAttr('onclick');
                }
            }
        });
        if (more_href) {
            $("#" + wg_wrapper + " .wg_head_more a").attr("href", more_href);
        }
        $("#" + wg_wrapper + " .wg_content_wrap").each(function () {
            if ($(this).attr("id") == target_id) {
                $(this).addClass('active');
            } else {
                $(this).removeClass('active');
            }
        });
    });
});
