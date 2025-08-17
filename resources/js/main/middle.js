$(document).ready(function () {
    $("#item-free").click(function () {
        $("#item-report,#item-humor,#item-online,#item-offline,#item-knowhow, #item-news, #item-dispute, #item-sexy").removeClass("on");
        $(this).addClass("on");
        $("div.content_inner div.freeboard_con").css('display', 'block');
        $("div.content_inner div.report_con,div.content_inner div.humor_con,div.content_inner div.online_con,div.content_inner div.offline_con,div.content_inner div.know_how_con,div.content_inner div.news_con,div.content_inner div.dispute_con,div.content_inner div.sexy_con").css('display', 'none');
    });
    $("#item-report").click(function () {
        $("#item-free,#item-humor,#item-online,#item-offline,#item-knowhow, #item-news, #item-dispute, #item-sexy").removeClass("on");
        $(this).addClass("on");
        $("div.content_inner div.report_con").css('display', 'block');
        $("div.content_inner div.freeboard_con,div.content_inner div.humor_con,div.content_inner div.online_con,div.content_inner div.offline_con,div.content_inner div.know_how_con,div.content_inner div.news_con,div.content_inner div.dispute_con,div.content_inner div.sexy_con").css('display', 'none');
    });
    $("#item-humor").click(function () {
        $("#item-free,#item-report,#item-online,#item-offline,#item-knowhow, #item-news, #item-dispute, #item-sexy").removeClass("on");
        $(this).addClass("on");
        $("div.content_inner div.humor_con").css('display', 'block');
        $("div.content_inner div.report_con,div.content_inner div.freeboard_con,div.content_inner div.online_con,div.content_inner div.offline_con,div.content_inner div.know_how_con,div.content_inner div.news_con,div.content_inner div.dispute_con,div.content_inner div.sexy_con").css('display', 'none');
    });
    $("#item-online").click(function () {
        $("#item-free,#item-report,#item-humor,#item-offline,#item-knowhow, #item-news, #item-dispute, #item-sexy").removeClass("on");
        $(this).addClass("on");
        $("div.content_inner div.online_con").css('display', 'block');
        $("div.content_inner div.report_con,div.content_inner div.humor_con,div.content_inner div.freeboard_con,div.content_inner div.offline_con,div.content_inner div.know_how_con,div.content_inner div.news_con,div.content_inner div.dispute_con,div.content_inner div.sexy_con").css('display', 'none');
    });
    $("#item-offline").click(function () {
        $("#item-free,#item-report,#item-humor,#item-online,#item-knowhow, #item-news, #item-dispute, #item-sexy").removeClass("on");
        $(this).addClass("on");
        $("div.content_inner div.offline_con").css('display', 'block');
        $("div.content_inner div.report_con,div.content_inner div.humor_con,div.content_inner div.online_con,div.content_inner div.freeboard_con,div.content_inner div.know_how_con,div.content_inner div.news_con,div.content_inner div.dispute_con,div.content_inner div.sexy_con").css('display', 'none');
    });
    $("#item-knowhow").click(function () {
        $("#item-free,#item-report,#item-humor,#item-online,#item-offline, #item-news, #item-dispute, #item-sexy").removeClass("on");
        $(this).addClass("on");
        $("div.content_inner div.know_how_con").css('display', 'block');
        $("div.content_inner div.report_con,div.content_inner div.humor_con,div.content_inner div.online_con,div.content_inner div.offline_con,div.content_inner div.freeboard_con,div.content_inner div.news_con,div.content_inner div.dispute_con,div.content_inner div.sexy_con").css('display', 'none');
    });
    $("#item-news").click(function () {
        $("#item-free,#item-report,#item-humor,#item-online,#item-offline, #item-knowhow, #item-dispute, #item-sexy").removeClass("on");
        $(this).addClass("on");
        $("div.content_inner div.news_con").css('display', 'block');
        $("div.content_inner div.report_con,div.content_inner div.humor_con,div.content_inner div.online_con,div.content_inner div.offline_con,div.content_inner div.know_how_con,div.content_inner div.freeboard_con,div.content_inner div.dispute_con,div.content_inner div.sexy_con").css('display', 'none');
    });
    $("#item-dispute").click(function () {
        $("#item-free,#item-report,#item-humor,#item-online,#item-offline, #item-news, #item-knowhow, #item-sexy").removeClass("on");
        $(this).addClass("on");
        $("div.content_inner div.dispute_con").css('display', 'block');
        $("div.content_inner div.report_con,div.content_inner div.humor_con,div.content_inner div.online_con,div.content_inner div.offline_con,div.content_inner div.know_how_con,div.content_inner div.news_con,div.content_inner div.freeboard_con,div.content_inner div.sexy_con").css('display', 'none');
    });
    $("#item-sexy").click(function () {
        $("#item-free,#item-report,#item-humor,#item-online,#item-offline, #item-news, #item-dispute, #item-knowhow").removeClass("on");
        $(this).addClass("on");
        $("div.content_inner div.sexy_con").css('display', 'block');
        $("div.content_inner div.report_con,div.content_inner div.humor_con,div.content_inner div.online_con,div.content_inner div.offline_con,div.content_inner div.know_how_con,div.content_inner div.news_con,div.content_inner div.dispute_con,div.content_inner div.freeboard_con").css('display', 'none');
    });
});
