<?php
use yii\widgets\ActiveForm;
use app\assets\PcAsset;
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>
<div class="main-con w1060">
    <div class="row fenxiao">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body vippay">
                    <h4 class="card-title">兑换<?php echo Yii::$app->controller->module->baseconfig['viptit'];?></h4>
                    <div class="duihuanvip">
                        <div class="title">兑换<?php echo Yii::$app->controller->brand.Yii::$app->controller->module->baseconfig['viptit'];?>／代金券</div>
                        <div class="formbox flexstart">
                            <form class="flexbetwen astart layui-form" onsubmit="return false;">
                                <input type="text" class="text layui-input" name="coupon_no" id="coupon_no" placeholder="输入兑换码">
                                <span class="duibtn" id="duibtn" onclick="usevipcoupon()">兑换</span>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<script>
//兑换VIP
function usevipcoupon()
{
    var coupon_no = $('#coupon_no').val();
    if(coupon_no=='')
    {
        message('请输入兑换码');
        return;
    }
    else
    {
        var loading = commonLoading();
        //提交
        $.ajax({
            type: "POST",
            url:api_url+"user/usevipcoupon",
            data:{coupon_no:coupon_no},
            headers: {'Authorization': 'Bearer '+access_token},
            success: function (res) {
                layer.close(loading);
                if (res.error == 0) {
                    timeMsg(res.msg);
                    if(typeof refer_page !='undefined' && refer_page!='' && refer_page.indexOf('coincharge')==-1 && refer_page.indexOf('vip')==-1)
                    {
                        window.location.href = refer_page;
                    }
                    else
                    {
                        window.location.reload();
                    }
                } else {
                    message(res.msg);
                }
            }
        });

    }
}
</script>
