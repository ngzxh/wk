<?php
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use app\common\components\SiteUrl;
use app\assets\PcAsset;
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>
<style>
.cusnum{width:75px;margin-right:10px;border:1px solid #e5e5e5;padding:0 5px;text-align:center}
.cusnumtip{color:#333;font-weight:bold;font-size:14px;}
</style>
<div class="main-con w1060">
    <div class="row fenxiao">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title"><?php echo $coin_name;?>充值</h4>
                    <div class="layui-tab layui-tab-brief" >
                        <div class="layui-tab-content">
                            <div class="layui-tab-item" style="display: block">
                                <form id="payform" class="layui-form layui-form-pane" >
                                    <div class="layui-form-item moneyBox flexaround">
                                        <?php foreach($chargenums as $chargenum){?>
                                        <a href="javascript:;" class="money-option <?php if($chargenum==$default_chargenum){ ?> active <?php }?>" data-num="<?php echo $chargenum;?>">
                                            <?php if($chargenum==$default_chargenum){ ?>
                                             <i class="iconfont chosetui icon-tubiao_yizan"><em>荐</em></i>
                                            <?php }?>
                                            <?php echo $chargenum.$coin_name;?>
                                            <span><?php echo $chargenum.$coin_name;?>=<?php echo $chargenum/$coin_recharge_rate;?>元</span>
                                            <i class="iconfont chosebtn icon-xuanzhong_youxiajiaobiao"></i>
                                        </a>
                                        <?php }?>
                                    </div>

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
                                    <div class="zfmadec">
                                        <h5>温馨提示</h5>
                                        <p>
                                            <?php echo $coin_name;?>充值： 1元=<?php echo $coin_recharge_rate.$coin_name;?>，客服 QQ：<?php echo Yii::$app->controller->module->csrconfig['qq'];?><br/>
                                            <?php echo $coin_name;?>仅用于当前账号在平台购买服务和商品，不可转让
                                            <br/>
                                        </p>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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
        var layer = layui.layer
            ,form = layui.form;
        timer(intDiff);
        var num = <?php echo $default_chargenum;?>;
        $('a.money-option').bind('click', function(){
            num = $(this).data('num');
            $('a.money-option').removeClass('active');
            $(this).addClass('active');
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
        $("#coin_num").val(num);
        $("#price").text((num/coin_recharge_rate)*coin_recharge_discount);
        $("#oldprice").text((num/coin_recharge_rate));
        $('#total_price').val($("#price").text());
        if(coin_recharge_discount>0&&coin_recharge_discount<1){
            $('#discount_price').val(parseFloat($("#oldprice").text())-parseFloat($("#price").text()));
        }
        refreshAllCode();

    }


</script>
