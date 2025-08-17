<?php
if (!defined("_GNUBOARD_")) exit; // 개별 페이지 접근 불가

// add_stylesheet('css 구문', 출력순서); 숫자가 작을 수록 먼저 출력됨
add_stylesheet('<link rel="stylesheet" href="' . $outlogin_skin_url . '/style.css">', 0);
?>

<!-- 로그인 후 아웃로그인 시작 { -->

<div class="UserInfoBox_small-box__IPF58">
    <div class="UserInfoBox_login-box__z86cx">
        <div class="UserInfoBox_login-after__9vHw1">
            <div class="UserInfoBox_menu-user-spot__AkhMV">
                <div class="UserInfoBox_menu-user-spot__main__EetxG">
                    <div class="UserInfoBox_menu-user-spot-icon__7ctGo">
                        <?php echo get_member_profile_img($member['mb_id']); ?>
                    </div>
                    <div class="menu-user-spot__main-text">
                        <a href="<?php echo G5_BBS_URL ?>/member_confirm.php?url=register_form.php"
                           class="UserInfoBox_menu-user-spot__main-name__5o6t4">
                            <strong class="UserInfoBox_menu-user-spot__main-name-inner__aNPzk"><?php echo $nick ?>
                                님</strong>
                        </a>
                        <?php if ($is_admin == 'super' || $is_auth) { ?><a
                            href="<?php echo correct_goto_url(G5_ADMIN_URL); ?>"
                            class="btn_admin btn" title="관리자"><i
                                        class="fa fa-cog fa-spin fa-fw"></i><span class="sound_only">관리자</span>
                            </a><?php } ?>
                    </div>
                </div>
                <div class="UserInfoBox_menu-user-spot__info__Glhfn">
                    <button class="btn_more_opt btn_b03 btn is_list_btn" onclick="location.href='<?php echo G5_BBS_URL ?>/logout.php'">
                        <span class="UserInfoBox_menu-user-spot__info-button-inner__hY+qE">로그아웃</span>
                    </button>
                </div>
            </div>
            <div class="UserInfoBox_main-asset__46Q+k">
                <ul class="UserInfoBox_main-asset-content__uCTBE">
                    <li>
                        <span class="UserInfoBox_main-asset__title__zx9wT">총 보유포인트</span>
                    </li>
                    <li>
                        <a href="#" class=""><span>포인트현황</span>
                        </a>
                    </li>
                    <li class="UserInfoBox_main-asset-txt__KbENf UserInfoBox_main-asset-txt__total__9gA1C">
                        <span class="UserInfoBox_krw-txt-total__YYP5Q"><?php echo $point; ?></span>
                    </li>
                </ul>
            </div>
            <div class="UserInfoBox_main-asset-btn-box__HoDIU">
                <a href="<?php echo G5_BBS_URL ?>/memo.php"
                   class="UserInfoBox_btn__krw__lSsHz">쪽지 <?php echo $memo_not_read; ?></a>
                <a href="<?php echo G5_BBS_URL ?>/scrap.php"
                   class="UserInfoBox_btn__btc__GD+-1">스크랩 <?php echo $mb_scrap_cnt; ?></a>
            </div>
        </div>
    </div>
</div>

<script>
    // 탈퇴의 경우 아래 코드를 연동하시면 됩니다.
    function member_leave() {
        if (confirm("정말 회원에서 탈퇴 하시겠습니까?"))
            location.href = "<?php echo G5_BBS_URL ?>/member_confirm.php?url=member_leave.php";
    }
</script>
<!-- } 로그인 후 아웃로그인 끝 -->
