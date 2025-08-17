<html lang="ko">

<!-- 콘텐츠 시작 { -->
<body class="responsive is-round">
        <?php include(G5_RESOURCEVIEW_DIR . '/common/header.php') ?>
        <?php include(G5_RESOURCEVIEW_DIR . '/common/menubar.php') ?>
    <div class="wrapper min-vh-100">
        <?php include(G5_RESOURCEVIEW_DIR . '/main/left.php') ?>
        <div id="main_body" class="main_body">
            <div class="bt-container px-0 px-sm-4 px-xl-0 pt-0">
                <div class="row na-row">
                    <?php include(G5_RESOURCEVIEW_DIR . '/main/middle.php') ?>
                    <?php include(G5_RESOURCEVIEW_DIR . '/main/right.php') ?>
                </div>
            </div>
        </div>
        <!-- } 콘텐츠 끝 -->
        <div class="clear"></div>
    </div>
</body>

<script>
    $(function () {
        // 폰트 리사이즈 쿠키있으면 실행
        //font_resize("container", get_cookie("ck_font_resize_rmv_class"), get_cookie("ck_font_resize_add_class"));

        //$('#bo_v img[alt=""]').attr('alt', $('#bo_v img[alt=""]').attr('src'));

        //$('#bo_v img[alt=""]').attr('alt', 'image');
    });

    $(function () {
        if ($("#wr_content").length) {
            $('#wr_content').attr('placeholder', '비제휴 광고, 주소·휴대폰·메신저 연락처 노출, 포인트 획득을 위한 무분별한 도배는 규정 위반입니다.\n위 사항에 해당되는게 없는지 확인 후 작성을 해주세요!');
        }
    });


</script>


<!-- ie6,7에서 사이드뷰가 게시판 목록에서 아래 사이드뷰에 가려지는 현상 수정 -->
<!--[if lte IE 7]>
<script>
    $(function () {
        const $sv_use = $(".sv_use");
        let count = $sv_use.length;

        $sv_use.each(function () {
            $(this).css("z-index", count);
            $(this).css("position", "relative");
            count = count - 1;
        });
    });
</script>
<![endif]-->

<script type="text/javascript"
        src="/_Incapsula_Resource?SWJIYLWA=719d34d31c8e3a6e6fffd425f7e032f3&amp;ns=3&amp;cb=384963618"
        async=""></script>

</html>
