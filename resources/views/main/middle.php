<?php
$banners = sql_query(" select * from {$g5['banner_table']} order by bn_order asc");
?>

<div id="main_middle" class="col-md-9 na-col order-md-1">
    <!--            메인 배너 -->
    <div id="main_con_1" class="bg_gray_boxshadow_slope"
         style="box-shadow:unset; -webkit-box-shadow:unset; -moz-box-shadow:unset; text-align:center;">
        <img src="<?php echo G5_RESOURCEIMAGE_DIR ?>/main/welcome.jpg" alt="banner">
    </div>
    <!--            메인 3메뉴 -->
    <div id="main_con_2">
        <div class="bg_gray_boxshadow_half" onclick="">
            <div id="main_con_2_1" class="main_con_2_div">
                <div class="main_con_2_title">
                    <img src="<?php echo G5_RESOURCEIMAGE_DIR ?>/main/siren.png" alt="먹튀검증">
                    <span>먹튀 검증</span>
                </div>
                <div class="main_con_2_text">먹튀검증 및 제보</div>
            </div>
        </div>
        <div class="bg_gray_boxshadow_half" onclick="">
            <div id="main_con_2_2" class="main_con_2_div">
                <div class="main_con_2_title">
                    <img src="<?php echo G5_RESOURCEIMAGE_DIR ?>/main/community.png" alt="커뮤니티">
                    <span>커뮤니티</span>
                </div>
                <div class="main_con_2_text">소통,제보,뉴스,노하우 등 다양하게 활동해보세요</div>
            </div>
        </div>
        <div class="bg_gray_boxshadow_half" onclick="">
            <div id="main_con_2_3" class="main_con_2_div">
                <div class="main_con_2_title">
                    <img src="<?php echo G5_RESOURCEIMAGE_DIR ?>/main/calendar.png" alt="출석체크">
                    <span>출석체크</span>
                </div>
                <div class="main_con_2_text">출석체크하고 포인트를 얻으세요</div>
            </div>
        </div>
    </div>

    <!--            보증 업체 -->
    <div id="main_banner">
        <div class="main_banner_title">
                    <span class="icon_main_banner_title">
                        <img class="main_banner_img" src="<?php echo G5_RESOURCEIMAGE_DIR ?>/main/high-quality.png"
                             alt="인증마크">
                    </span>
            <h2>베팅플러스 <span>공식보증업체</span></h2>
            <span class="icon_main_banner_title">
                        <img class="main_banner_img" src="<?php echo G5_RESOURCEIMAGE_DIR ?>/main/high-quality.png"
                             alt="인증마크">
                    </span>
        </div>
        <div class="main_banner_title2">
            <strong>
                베팅플러스의 모든 배너는 인증된 보증업체 입니다.<br class="mobile">사고 발생시 전액 보상!
            </strong>
        </div>
        <div class="betplus_bn_ca" id="betplus_bn_ca_1">
            <ul class="certify_ul">
                <?php foreach ($banners as $banner) { ?>
                    <li>
                        <a href="<?php echo $banner['bn_url']; ?>" class="lt_img" target="_blank">
                            <img src="<?php echo G5_RESOURCEIMAGE_DIR . G5_CERTIFY_DIR ?>/<?php echo $banner['bn_image']; ?>"
                                 alt="#">
                        </a>
                    </li>
                <?php } ?>
            </ul>
        </div>
    </div>

    <!--    소개글        -->
    <div class="main_explain_title_wrap">
        <div class="main_explain_title">
            <h3>국내 최대 규모 NO.1 베팅플러스 소개</h3>
        </div>
        <div class="main_explain_title2">
            <strong>
                국내 최대규모의 방대한 정보를 보유 및 공유하는 검증 커뮤니티입니다.
            </strong>
        </div>
    </div>
    <div id="main_con_3" class="main_explain_con_wrap bg_gray_boxshadow_half">
        <div id="main_con_3_1" class="main_explain_con_div">
            <div class="main_explain_con_title">안녕하세요. 카지노사이트 먹튀검증 커뮤니티 베팅플러스(Betting Plus) 입니다.</div>
            <div class="main_explain_con">
                <div>
                    <strong>
                        베팅플러스는 오랜 시간
                        <span>방대한 카지노사이트 정보들을
                                    <br class="hide_sm">보유하고 공유
                                </span>하고 있는 사이트입니다.
                    </strong>
                </div>
                <div>
                    먹튀 사건이 빈번해지면서 먹튀검증이 그 어느 때보다도 중요해진 상황입니다.<br>
                    베팅플러스는 다년 간의 먹튀사이트 검증경력을 가지고 있고 실제 여러 사이트들을<br class="hide_sm">
                    실사하여 검증하기 때문에 걱정 없이 안전한 사이트를 추천받으실 수 있습니다.
                </div>
                <div>
                    베팅플러스에서 추천하는 모든 카지노사이트는 안전하다고 판단된 업체를 선별하여<br class="hide_sm">
                    보증금을 제공받고 추천해 드리는 것이기 때문에 안심하고 이용이 가능합니다.<br>
                    일부 <a href="#" target="_blank">먹튀검증</a> 사이트에서는 광고비를 받고 먹튀검증은 하지
                    않은 채, 카지노사이트를 추천하는 경우가 있습니다.<br>
                    이 경우에는 먹튀 피해가 고스란히 이용자에게 돌아가기 때문에 주의를 기울여야 합니다.<br>
                    <b>베팅플러스는 검증 없는 추천은 하지 않으며 직접 검증한 사이트에 대해서만 추천함으로 안심하고 이용하시면 되겠습니다.</b>
                </div>
            </div>
        </div>
        <div id="main_con_3_2" class="main_explain_con_div">
            <div class="main_explain_con">
                <div class="main_explain_con_bold_div">
                    <span class="betplus_red_bold">저희 베팅플러스</span>
                    는 매일같이 우후죽순 생겨나는 <span class="betpuls_bold">먹튀사이트의 위험</span>에서 벗어나고자 하는
                    <br>선량한 이용자분들이 정말 많은 실정인 것을 잘 알고 있습니다.
                </div>

                <div>
                    그래서 베팅플러스는 365일 24시간 이용자의 검증을 도와드리고, 피해제보를 신고할 수 있는 먹튀신고 게시판을 운영하는 등<br>
                    다방면으로 단 한명의 이용자라도 안전함을 느끼실 수 있도록 도와드리고 있습니다.
                </div>

                <div>
                    베팅플러스 에서 엄선한 보증업체 리스트는 최대 1억원의 보증금을 예치받아 안전함을 인증받은 제휴업체 입니다.<br>
                    검증분야에서 가히 최고를 자랑하는 저희 커뮤니티의 실력이 가미된 업체들이기에 이용자에게 조금의 불이익이라도 생긴다면,<br>
                    모든 금액을 보증금 한도내에서 전액 보장해드리기 때문에 안심하고 이용하셔도 무방합니다.
                </div>
            </div>
        </div>
        <div id="main_con_3_3" class="main_explain_con_div">
            <div class="main_explain_con">
                <div>
                    <span class="main_explain_con_bold_div">
                        <span class="betpuls_bold">기본 중에 기본</span>
                        , 먹튀사이트 검증 어렵게 느껴지시나요?<br>먹튀사이트 검증은
                        <span class="betplus_red_bold">베팅플러스</span> 에서!
                    </span>
                    <br>
                    많은 분들이 기초적인 먹튀사이트를 검증하는 방법은 알고 계시지만, 심층적인 단계별 검증 과정은 어렵게 느끼실 겁니다.<br>
                    때문에 전문가의 측면과 중립적인 입장에서 보다 객관적인 피드백이 이뤄지는 검증 절차가 필요로 합니다.
                </div>
                <div>
                    그래서 저희 베팅플러스에선 일반 이용자분들은 <br>
                    쉽게 접근할 수 없는 검증이 요청된 사이트의 과거 먹튀이력 정보와 최근 입출금 내역 등을 간파하여,<br>
                    해당 사이트가 안전한지에 대한 정보를 바탕으로 검증 내용을 투명하게 안내해드리고 있습니다.
                </div>
                <div>
                    객관적이고, 투명한 검증 시스템이라 자부할 수 있는 원동력은, <br>저희 커뮤니티의 먹튀검증 담당자는
                    1세대 토토사이트 검증을 오랜기간 담당했던 양성된 전문가로써 검증과정을 돕고있으며, <br>
                    이는 보다 신빙성 있는 근거가 될 것이라 자부합니다.
                </div>
            </div>
        </div>
    </div>
    <?php include(G5_RESOURCEVIEW_DIR . '/community/tapbox.php') ?>
</div>