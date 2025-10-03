<?php
use app\assets\WapAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>
<div class="czzbi">
    <div class="cznum bgf pd2">
        <form id="payform" class="layui-form layui-form-pane" onsubmit="return false;" method="post">
            <h2>充值数量</h2>
            <div class="recharge-price" id="pay_list">
                <?php foreach($chargenums as $chargenum){?>
                <li  class="money-option <?php if($chargenum==$default_chargenum){ ?> active <?php }?>" data-num="<?php echo $chargenum;?>">
                    <div><span>￥</span><?php echo $chargenum/$coin_recharge_rate;?></div>
                    <div><?php echo $chargenum.$coin_name;?></div>
                </li>
                <?php }?>
            </div>
            <h2>手动输入</h2>
            <input class="recharge-price-int"  id="cusnum" placeholder="输入充值数量" value="<?php echo $default_chargenum;?>" lay-verify="required|number" lay-verType="tips">
            <div class="time-item">
                <?php if(Yii::$app->controller->module->coinconfig['discount_end_date']&&str_to_time(Yii::$app->controller->module->coinconfig['discount_end_date'])-TIMESTAMP>0&&Yii::$app->controller->module->coinconfig['recharge_discount']>0){?>
                    <span class="timeon">
                    限时<?php echo Yii::$app->controller->module->coinconfig['recharge_discount']>0?(Yii::$app->controller->module->coinconfig['recharge_discount']*10).'折':'';?>优惠
                    <span id="day_show">0天</span>
                    <span id="hour_show">0</span>
                    <span id="minute_show">0</span>
                    <span id="second_show">0</span>
                </span>
                <?php }?>
                <span class="totall">
                应付<span class="scanarea-title5" id="price"><?php echo $default_chargenum/$coin_recharge_rate;?></span>元
                </span>
                <?php if(Yii::$app->controller->module->coinconfig['discount_end_date']&&str_to_time(Yii::$app->controller->module->coinconfig['discount_end_date'])-TIMESTAMP>0&&Yii::$app->controller->module->coinconfig['recharge_discount']>0){?>
                 <span class="scanarea-title6" id="oldprice_box" >原价<font id="oldprice"><?php echo $default_chargenum/$coin_recharge_rate;?></font>元</span>
                <?php }?>
            </div>
            <?= \app\common\widget\PayWidget::widget(['act'=>'coinrecharge','return_url'=>$return_url]) ?>
            <button class="recharge-pay" id="dopay_btn" >立即支付</button>
            <div class="logintip"><?php echo $coin_name;?>仅用于当前账号在平台购买服务和商品，不可转让 </div>
        </form>
    </div>
</div>
<script>
var intDiff = parseInt(coin_recharge_discount_time); //倒计时总秒数量
var timeInterval=null;
function timer(intDiff) {
    if(coin_recharge_discount_time<=0||coin_recharge_discount==1){
        if(timeInterval!=null)clearInterval(timeInterval);
        $('.timeon').hide();
        $('#oldprice_box').hide();
        return;
    }
    timeInterval = window.setInterval(function() {
            var day = 0,
                hour = 0,
                minute = 0,
                second = 0; //时间默认值
            if (intDiff > 0) {
                day = Math.floor(intDiff / (60 * 60 * 24));
                hour = Math.floor(intDiff / (60 * 60)) - (day * 24);
                minute = Math.floor(intDiff / 60) - (day * 24 * 60) - (hour * 60);
                second = Math.floor(intDiff) - (day * 24 * 60 * 60) - (hour * 60 * 60) - (minute * 60);
            }
            if (minute <= 9) minute = '0' + minute;
            if (second <= 9) second = '0' + second;
            $('#day_show').html(day + "天");
            $('#hour_show').html('<s id="h"></s>' + hour + ':');
            $('#minute_show').html('<s></s>' + minute + ':');
            $('#second_show').html('<s></s>' + second);
            intDiff--;
        },
        1000);
}

$(document).ready(function(){
    timer(intDiff);
    var num = <?php echo $default_chargenum;?>;
    $('li.money-option').bind('click', function(){
        num = $(this).data('num');
        $('li.money-option').removeClass('active');
        $(this).addClass('active');
        $('#cusnum').val(num);
        initCoinRechargeArgs(num);
    });
    $("#cusnum").bind('blur',function(){
        num = parseInt($(this).val());
        initCoinRechargeArgs(num);
    })
    initCoinRechargeArgs(num);

})

function initCoinRechargeArgs(num)
{
    $("#price").text((num/coin_recharge_rate)*coin_recharge_discount);
    $("#oldprice").text((num/coin_recharge_rate));
    $("#coin_num").val(num);
    $('#total_price').val($("#price").text());
    if(coin_recharge_discount>0&&coin_recharge_discount<1){
        $('#discount_price').val(parseFloat($("#oldprice").text())-parseFloat($("#price").text()));
    }

}
</script>