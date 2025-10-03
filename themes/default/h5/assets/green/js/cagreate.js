var $navs = $('nav a'),          // 导航
  $sections = $('.section'),       // 模块
  $window = $(window),
  //navLength = $navs.length - 1;
  navLength = $navs.length - 1;
  //nvLength = $navs.length + 1;
   
$window.on('scroll', function() {
  var scrollTop = $window.scrollTop(),
    len = navLength;
 
  for (; len > -1; len--) {
    var that = $sections.eq(len);
	//alert(that);
    if (scrollTop >= that.offset().top) {
       //$navs.removeClass('current').eq(len).addClass('current');
       break;
    }
  }
});
$navs.on('click', function(e) {
	//len = nvLength + 1;
	$(this).addClass( 'current' ).siblings().removeClass( 'current' );
	//$navs.removeClass('current').eq(len).addClass('current');
	//$navs.removeClass('current').eq(len).addClass('current');
	
	//break;
  e.preventDefault();
  $('html, body').animate({
    'scrollTop': $($(this).attr('href')).offset().top
  }, 400);
});