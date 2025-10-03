
$(function(){
    loadPreview();
    //禁止复制
    if(forbidden_copy&&document.getElementsByClassName('page_view').length>0)
    {
        document.getElementsByClassName('page_view')[0].οncοntextmenu=new Function("event.returnValue=false");
        document.getElementsByClassName('page_view')[0].onselectstart=new Function("event.returnValue=false");
    }
    //初始化摘要
    initSummary();
    //初始化全屏显示模式
    initFullscreen();
    //初始化翻页
    initGoPage();
    //底部工具条吸底
    readerDownloadFixed();
    $(window).scroll(function () {
        if($('#det-bm').length!=0){
            readerDownloadFixed();
        }
    });
})

//底部工具条吸底
function readerDownloadFixed(){
    var downH = $('#det-bm').offset().top - $(window).height(),
        starDownH = $('.barfixed').offset().top + $('.barfixed').outerHeight();
    var scroH = $(window).scrollTop();
    if (downH > scroH && scroH< starDownH) {
        $('.barfixed').addClass('fixed');
    } else {
        $('.barfixed').removeClass('fixed');
    }
}

//翻页
function initGoPage()
{
    //翻页
    $("#prePageButton").click(function(){
        var pagenow = $('#pageNumInput').val();
        if(pagenow>1)pagenow--;
        if(pagenow==1)$('#pageNumInput').attr('disabled');
        $("#pageNumInput").val(pagenow);
        var t = $("#pageunit_"+pagenow).offset().top;
        $(window).scrollTop(t);//滚动到锚点位置
    })

    $("#nextPageButton").click(function(){
        var pagenow = $('#pageNumInput').val();
        var totalPage = $('.page_view .outer_page').length;
        if(pagenow<totalPage){
            pagenow++;
            $("#pageNumInput").val(pagenow);
            $('#pageNumInput').removeAttr('disabled');
            if(!$("#pageunit_"+pagenow).hasClass('loaded')){
                $('#loadmorepage').click();
            }
            var t = $("#pageunit_"+pagenow).offset().top;
            $(window).scrollTop(t);//滚动到锚点位置
        }
        else
        {
            message("到底了！");
        }
    })
    //鼠标滚动
    var sigleHeight = 0;
    var maxunit = 0;
    $(window).scroll(function(){//开始监听滚动条
        var topp = $(document).scrollTop()-headerHeight;
        sigleHeight = parseInt($('#pageunit_1').find('.pageunit_content').height());
        maxunit = $('.page_view .outer_page.loaded').length;
        var temPage = Math.ceil(topp/(sigleHeight));
        if(temPage>0&&temPage<=maxunit)$("#pageNumInput").val(temPage);

    })
}

function initSummary()
{
    //展开收起摘要
    if($(".summary-box").length>0)
    {
        var summaryHeight = $(".summary-box").height();
        summaryHeight <= 67 ? $(".summary-open").hide() : summaryHeight > 67 && ($(".summary-box").css("min-height", "96px"),
            $(".summary-open").show());
        $(".summary-open").click(function() {
            $(this).hide();
            $(".summary-wrap").css("height", "auto");
            $(".summary-close").show()
        });
        $(".summary-close").click(function() {
            $(this).hide();
            $(".summary-wrap").css("height", "67px");
            $(".summary-open").show()
        })
    }

}

//初始加载
function loadPreview()
{
    if($('#page_view').length>0)
    {
        $('#leftpage').text(previewConfig.left_page_num);
        //showmorePage();
    }
}

//显示更多内容块
function loadmorePage()
{
    for(var i=1;i<=previewConfig.step_preview_num;i++)
    {
        var page = parseInt(previewConfig.start_page)+1;
        if(page>previewConfig.preview_num||page>previewConfig.page_num) continue;
        var unitobj = $('#pageunit_'+page);
        $(unitobj).show();
    }
    return true;
}

//加载更多内容块内容
function showmorePage()
{
    //全部加载完毕
    if(previewConfig.left_page_num==0)
    {
        $('#loadtip').hide();
        $('#loadtip1').show();
        return;
    }

    //没有更多预览了
    if(previewConfig.left_preview_num==0){
        message('请下载后继续阅读');
        return;
    }

    for(var i=1;i<=previewConfig.step_preview_num;i++)
    {
        var page = parseInt(previewConfig.start_page)+1;
        if(page>previewConfig.preview_num||page>previewConfig.page_num) continue;
        var unitobj = $('#pageunit_'+page);
        $.ajax({
            type : 'get',
            async : false,
            url : loaddocpage,
            cache : false,
            data : {id:doc_id,page:page,type:previewConfig.load_type},
            success : function(result){
                $(unitobj).find('.pageunit_content').html(result.data);
                $(unitobj).before($('#tempad').html()).addClass('loaded').show();
                //初始化时候，切换主页内容区域工具区块
                if(previewConfig.start_page==0)
                {
                    $('#loading').hide();
                    $('#pagetools').show();
                }
                previewConfig.start_page++;
                previewConfig.left_page_num--;
                previewConfig.left_preview_num--;
                $('#leftpage').text(previewConfig.left_page_num);
                if(previewConfig.left_page_num==0)
                {
                    $('#loadtip').hide();
                    $('#loadtip1').show();
                    return;
                }
            }
        });
    }
}

//全屏展示时候，先把对应区块切换为显示状态
function loadmoreFullPage()
{
    for(var i=1;i<=fullPreviewConfig.step_preview_num;i++)
    {
        var page = parseInt(fullPreviewConfig.start_page)+1;
        if(page>fullPreviewConfig.preview_num||page>fullPreviewConfig.page_num) continue;
        var unitobj = $('#fullpageunit_'+page);
        $(unitobj).show();
    }
    return true;
}
//全屏展示时候，加载区块内容
function showmoreFullPage(from)
{
    //全部加载完毕
    if(fullPreviewConfig.left_page_num==0)
    {
        $('#full_loadtip').hide();
        $('#full_loadtip1').show();
        return;
    }

    //没有更多预览了
    if(from !=1&&fullPreviewConfig.left_preview_num==0){
        message('请下载后继续阅读');
        return;
    }

    for(var i=1;i<=fullPreviewConfig.step_preview_num;i++)
    {
        var page = parseInt(fullPreviewConfig.start_page)+1;
        if(page>fullPreviewConfig.preview_num||page>fullPreviewConfig.page_num) continue;
        var unitobj = $('#fullpageunit_'+page);
        $.ajax({
            type : 'get',
            async : false,
            url : loaddocpage,
            cache : false,
            data : {id:doc_id,page:page,type:fullPreviewConfig.load_type},
            success : function(result){
                $(unitobj).find('.fullpageunit_content').html(result.data);
                $(unitobj).addClass('loaded').show();
                fullPreviewConfig.start_page++;
                fullPreviewConfig.left_page_num--;
                fullPreviewConfig.left_preview_num--;
                $('#full_leftpage').text(fullPreviewConfig.left_page_num);
                if(fullPreviewConfig.left_page_num==0)
                {
                    $('#full_loadtip').hide();
                    $('#full_loadtip1').show();
                    return;
                }
            }
        });
    }
}

//初始化全屏显示模式
function initFullscreen()
{
    var n = $(".large_wrap").width()
        , t = $(window).width()
        ,zoom = 1;

    //点击放大
    $(".large_add").click(function() {
        zoom = zoom+0.1;
        if ($(".large_cut").removeClass("cut_active"),
            n*zoom >= t-90) {
            $(".large_add").addClass("add_active");
            return
        }
        $(".large_add").removeClass("add_active");
        $(".large_wrap").css({"zoom":zoom})
    });

    //点击缩小
    $(".large_cut").click(function() {
        zoom = zoom-0.1;
        if ($(".large_add").removeClass("add_active"),
            n*zoom <= 400) {
            $(".large_cut").addClass("cut_active");
            return
        }
        $(".large_cut").removeClass("cut_active");
        $(".large_wrap").css({"zoom":zoom})
    });

    //点击全屏
    $(".large_btn").click(function() {
        n = 900;
        $(".large_wrap").css("width", 900);
        $(".large_add").removeClass("add_active");
        $(".large_cut").removeClass("cut_active");
        $(this).hide();
        $(".large_pop").show();
        $('html').css('overflow','hidden');
        showmoreFullPage(1);
    });

    $(".large_mask, .large_small").click(function() {
        $(".large_pop").hide();
        $(".large_btn").show();
        $('html').css('overflow','auto');
    });

    $(".large_normal").click(function() {
        n = 900;
        $(".large_wrap").css("width", 900);
        $(".large_add").removeClass("add_active");
        $(".large_cut").removeClass("cut_active");
        $(this).hide()
    })

    //底部放大按钮
    $('.fangdabtn').click(function(){
        if($('.viewcon').hasClass('v100')){
            message('已经是最大了');
        }else{
            var oldwidth = $(".outer_page").width();
            $('.viewcon').addClass('v100');
            var nowwidth =($(".outer_page").width());
            var zoom = nowwidth/oldwidth;
            $(".page_view .pf").css("zoom",zoom);
            $(".page_view .imgmode_unit").css("zoom",zoom);
        }
    });

    //底部缩小按钮
    $('.suobtn').click(function(){
        if($('.viewcon').hasClass('v100')){
            $('.viewcon').removeClass('v100');
            $(".page_view .pf").css("zoom",1);
            (".page_view .imgmode_unit").css("zoom",zoom);
        }else{
            message('已经是最小了');
        }
    });
}

$(document).on("click", "#loadmorepage", function(){
    if(loadmorePage())
    {
        setTimeout(function(){showmorePage();},100);
    }
})


$(document).on("click", "#full_loadmorepage", function(){
    if(loadmoreFullPage())
    {
        setTimeout(function(){showmoreFullPage();},100);
    }
})