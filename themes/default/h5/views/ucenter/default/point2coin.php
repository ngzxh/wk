<?php
use app\common\components\SiteUrl;
use app\assets\WapAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>
<div class="czzbi zhuan switch">
    <div class="cznum bgf pd2">
        <form class="layui-form" method="post" id="switchform">
        <h2>当前可兑换<?php echo Yii::$app->controller->module->coinconfig['coin_name'];?>数量： <b><?php echo intval(Yii::$app->controller->userInfo['point']/Yii::$app->controller->module->pointconfig['point2coin_rate']);?></b></h2>
        <input type="text" class="recharge-price-int" name="coin_num"  placeholder="请输入<?php echo Yii::$app->controller->module->coinconfig['coin_name'];?>数量" value="" lay-verify="required|number" lay-verType="tips">
        <button class="recharge-pay" lay-submit lay-filter="switchform">立即兑换</button>
        <div class="logintip">兑换比例：<?php echo Yii::$app->controller->module->pointconfig['point2coin_rate'].Yii::$app->controller->module->pointconfig['point_name'];?>可以兑换1<?php echo Yii::$app->controller->module->coinconfig['coin_name'];?></div>
       </form>
    </div>
    <div style="height: 1rem;"></div>
</div>
<script>
//提交兑换
layui.form.on('submit(switchform)',
    function(data) {
        var loading = showLoad('正在请求，请稍候...');
        //提交
        $.ajax({
            type: "POST",
            url:api_url+"user/pointswitch",
            data: data.field,
            headers: {'Authorization': 'Bearer '+access_token},
            success: function (res) {
                layer_mobile.close(loading);
                message(res.msg);
                if(res.error==0)
                {
                    window.location.href='<?php echo SiteUrl::wallet();?>';
                }
            }
        });
        return false;
    }
);
</script>