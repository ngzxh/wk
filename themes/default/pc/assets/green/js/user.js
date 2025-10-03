//用户中心导航下拉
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
    $('#sidebar-menu').removeClass('mm-active');
    //退出
    $('a.logout').bind('click',function(){
        logout();
    })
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
