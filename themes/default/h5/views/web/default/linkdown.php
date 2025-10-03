<?php
$this->title = $title;
?>
<div class="login" style="margin-top:4rem;">
    <div class="comform-box">
        <div class="content-item">
            <div class="third-way">
                <a href="javascript:;" class="qqbt" data-link="<?php echo $downurl;?>" id="stardown" >
                    <div class="flexstart">
                        <span class="iconfont icon-xiazai17"></span>
                        <span>下载文件</span>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
<iframe id="downiframe" src="" style="display: none"   ></iframe>
<script>
$(document).on("click", "#stardown", function(){
    var link = $(this).data('link');
    //解析出下载码
    var linkinfo = link.split("downcode=");
    var downcode  = linkinfo[1].split('&');
    downcode = downcode[0];
    var loading = showLoad('正在请求，请稍候...');
    $('#downiframe').attr('src',link);
    var timer = setInterval(function () {
        $.get(app_url+"ajax/checkdown/",{downcode:downcode},function(checkres){
            if(checkres.error==0)
            {
                clearInterval(timer);
                layer_mobile.close(loading);
            }
        })
    }, 2000);
})
</script>
