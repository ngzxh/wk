//评分和举报
var starlayer;
var reportlayer;
var starRating = 0;
//头部用户登录后的下拉菜单
$('.updown,.member').mouseenter(function(){
    $(this).find('.choose').addClass('on');
})
$('.updown,.member').mouseleave(function(){
    $(this).find('.choose').removeClass('on');
})
//右侧客服
$('.right-btn .service').each(function () {
    $(this).hover(function () {
        $(this).find('.service-jiao, .service-pic').css("display", "flex");
    }, function () {
        $(this).find('.service-jiao, .service-pic').css("display", "none");
    });
})

$(function () {
    //回到顶部
    $(window).scroll(function () {
        if ($(window).scrollTop() > 500) {
            $(".gotop").css("display", "flex");
        } else {
            $(".gotop").css("display", "none");
        }
    });
    $(".gotop").click(function () {
        $('body,html').animate({
                scrollTop: 0
            },
            500);
        return false;
    });
    //导航条样式纠正
    $('#header .nav li.updown').each(function(){
        var firstPosition = $('#header  .nav li').eq(0).position();
        var position = $(this).position();
        var width = $(this).width();
        var key = $(this).data('key');
        var dropdownObj = $(this).children('.drop-down');
        var triangleObj = $(this).find('.icon-triangle');
        var fixwidth = key>2?$(dropdownObj).width()*0.5:0;
        if(fixwidth>(position.left-firstPosition.left))
        {
            fixwidth = position.left-firstPosition.left;
        }
        $(dropdownObj).css({'left':'0','margin-left':'-'+fixwidth+'px'})
        $(triangleObj).css({'left':'0','margin-left':(width-30+fixwidth)+'px'})
    })
    //退出
    $('a.logout').bind('click',function(){logout();})
    // 排行榜图片列表
    $('.rank_box').each(function () {
        $(this).find('ul li:first-child .list_pic').css("display", "flex");
        $(this).find('ul li').not(':first-child').each(function () {
            $(this).hover(function () {
                $(this).find('.list_pic').css("display", "flex");
                $(this).parents('ul').find('li:first-child').find('.list_pic').css("display", "none");
            }, function () {
                $(this).find('.list_pic').css("display", "none");
                $(this).parents('ul').find('li:first-child').find('.list_pic').css("display", "flex");

            });
        })
    });
    //首页热门文档tab切换
    $('.rank_box, .recommend').each(function () {
        $(this).find('.home_labels a').eq(0).addClass('active');
        $(this).find('.hover_content .hover_pane').eq(0).show().siblings().hide();
        $(this).find('.home_labels a').each(function () {
            $(this).hover(function () {
                var index = $(this).index();
                $(this).addClass("active").siblings().removeClass("active");
                $(this).parents('.rank_box, .recommend').find('.hover_content .hover_pane').eq(index).show().siblings().hide();
            });
        })
    });
    //多模型搜索切换
    $('.switch-search-model').mouseenter(function(){
        $(this).find('.none').show();
    })
    $('.switch-search-model').mouseleave(function(){
        $(this).find('.none').hide();
    })

    $('.switch-search-model .model-list li').click(function(){
        $(this).parents('.switch-search-model').find('.switch-search-model-tit').addClass('on');
        $(this).parents('.switch-search-model').find('.switch-search-model-tit').html($(this).text());
    })
    $('.switch-search-model .switch-model-unit').click(function()
    {
        $('#searchform #switch_model_id,#cursearchform #switch_model_id').val($(this).data('k'));
        $('.switch-search-model .switch-search-model-tit').text($(this).data('v'));
        $('.switch-search-model .model-list').hide();
    })

    //访问统计
    if($('#visitrecord_script').length>0)
    {
        scriptDomElement($('#visitrecord_script').val());
    }
    //收藏
    $(document).on("click", ".dofavor", function(){
        if(!has_logined){
            popLogin();
            return;
        }
        var btn = $(this);
        var table_name = $(this).data('table_name');
        var data_id = $(this).data('id');
        var tips = $(this).data('tips');
        $.ajax({
            type: "POST",
            url:api_url+"user/dofavor",
            data:{table_name:table_name,data_id:data_id,tips:tips},
            headers: {'Authorization': 'Bearer '+access_token},
            success: function (res) {
                if (res.error == 0) {
                    message(res.msg);
                    if($(btn).hasClass('favordoc')){
                        $(".favordoc").each(function(){
                            if($(this).hasClass('favorself')){
                                var clsName = $(this).hasClass('favoractive')?'active':'on';
                                $(this).toggleClass(clsName);
                                $(this).find('.favortxt').text(res.data.text);
                            }
                            else
                            {
                                $(this).find('.favoricon').toggleClass('active');
                            }
                        })
                    }
                    else
                    {
                        if($(btn).hasClass('favorself')){
                            var clsName = $(btn).hasClass('favoractive')?'active':'on';
                            $(btn).toggleClass(clsName);
                            $(btn).find('.favortxt').text(res.data.text);
                        }
                        else
                        {
                            $(btn).find('.favoricon').toggleClass('active');
                        }
                    }

                } else {
                    message(res.msg);
                }
            }
        });


    })
    //评分
    $('.photo span').on('mouseenter',function () {
        var index = $(this).index()+1;
        $(this).prevAll().find('.high').css('z-index',1)
        $(this).find('.high').css('z-index',1)
        $(this).nextAll().find('.high').css('z-index',0)
        $('.starNum').html((index*1).toFixed(1)+'分')
    })

    $('.photo').on('mouseleave',function () {
        $(this).find('.high').css('z-index',0)
        var count = starRating / 1
        if(count == 5) {
            $('.photo span').find('.high').css('z-index',1);
        } else {
            $('.photo span').eq(count).prevAll().find('.high').css('z-index',1);
        }
        $('.starNum').html(starRating.toFixed(1)+'分')
    })

    $('.photo span').on('click',function () {
        var index = $(this).index()+1;
        $(this).prevAll().find('.high').css('z-index',1)
        $(this).find('.high').css('z-index',1)
        starRating = index*1;
        $('.starNum').html(starRating.toFixed(1)+'分');
    })

    //取消评分
    $('.cancleStar').on('click',function () {
        starRating = 0;
        $('.photo span').find('.high').css('z-index',0);
        $('.starNum').html(starRating.toFixed(1)+'分');
    })

    //确定评分
    $('.sureStar').on('click',function () {
        if(starRating===0) {
            message('最低一颗星！');
        } else {
            if(!has_logined){
                popLogin();
                return;
            }
            var loading = commonLoading();
            var table_name = $('.dostars').data('table_name');
            var data_id = $('.dostars').data('id');
            $.ajax({
                type: "POST",
                url:api_url+"user/dostars",
                data:{table_name:table_name,data_id:data_id,stars:starRating.toFixed(1)},
                headers: {'Authorization': 'Bearer '+access_token},
                success: function (res) {
                    layer.close(loading);
                    layer.close(starlayer);
                    message(res.msg);
                }
            })
        }
    })

    $(document).on("click", ".dostars", function(){
        if(!has_logined){
            popLogin();
            return;
        }
        starlayer =  layer.open({
            type: 1,
            closeBtn: 1,
            title: '评分',
            content: $('#starRating'),
            area: ['400px', '220px']
        });
    })

    //侵权举报
    $('.doreport').click(function (){
        if(!has_logined){
            popLogin();
            return;
        }
        reportlayer = layer.open({
            type: 1,
            closeBtn: 1,
            title: '侵权投诉',
            content: $('#complain_box'),
            area: ['500px', 'auto']
        });
        var table_name = $('.doreport').data('table_name');
        var data_id = $('.doreport').data('id');
        $('#reportform').find("input[name=table_name]").val(table_name);
        $('#reportform').find("input[name=data_id]").val(data_id);
    })

    //关闭侵权举报弹框
    $('.cancelreport').click(function (){layer.close(reportlayer);})
    //提交投诉
    layui.form.on('submit(reportform)',
        function(data) {
            if($('#reportform').find("input[name=type]:checked").length==0)
            {
                message('请选择举报类型');
                return false;
            }
            var loading = commonLoading();
            //提交
            $.ajax({
                type: "POST",
                url:api_url+"user/doreport",
                data: $.extend(data.field,{from_url:current_url}),
                headers: {'Authorization': 'Bearer '+access_token},
                success: function (res) {
                    layer.close(loading);
                    layer.close(reportlayer);
                    message(res.msg);
                }
            });
            return false;
        }
    );

});

//退出
function logout()
{
    $.get(logout_url, {request_from:request_from},
        function(res) {
            if (res.error == 0) {
                message(res.msg);
                window.location.reload();
            } else {
                message('error');
            }
        },'json');
}

//暂时不知道用在哪
$(".lookmore").click(function() {
    // if($(this).text()="查看详情"){
    // 	$(this).text()="收起详情";
    // }else{
    // 	$(this).text()="查看详情";
    // }
    $(this).toggleClass('on');
    $(this).parent().find(".findall").toggle();
})

