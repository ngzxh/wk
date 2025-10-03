<?php
use app\common\components\SiteUrl;
use app\assets\WapAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>
<div class="czzbi zhuan switch">
    <div class="cznum bgf pd2">

        <form class="layui-form" method="post" id="duiform">

            <h2>兑换<?php echo Yii::$app->controller->module->baseconfig['viptit'];?></h2>
            <input type="text" class="recharge-price-int" name="coupon_no" id="coupon_no" placeholder="请输入兑换码" value="" lay-verify="required" lay-verType="tips">
            <button class="recharge-pay" lay-submit lay-filter="duiform">立即兑换</button>

       </form>

    </div>
    <div style="height: 1rem;"></div>
</div>
<script>
//提交兑换
layui.form.on('submit(duiform)',
    function(data) {
        var loading = showLoad('正在请求，请稍候...');
        //提交
        $.ajax({
            type: "POST",
            url:api_url+"user/usevipcoupon",
            data: data.field,
            headers: {'Authorization': 'Bearer '+access_token},
            success: function (res) {
                layer_mobile.close(loading);
                message(res.msg);
                if(res.error==0)
                {
                    window.location.href='<?php echo SiteUrl::ucenter();?>';
                }
            }
        });
        return false;
    }
);
</script>