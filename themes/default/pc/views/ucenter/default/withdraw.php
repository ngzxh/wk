<?php
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use app\common\components\SiteUrl;
use app\assets\PcAsset;
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>
<div class="main-con w1060">
    <div class="row fenxiao shezi">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <!-- Nav tabs -->
                    <ul class="nav nav-tabs nav-tabs-custom" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link <?php if($tab==1){?> active <?php }?>" href="<?php echo SiteUrl::withdraw(1);?>" role="tab" aria-selected="<?php echo $tab==1?'true':'false';?>">
                                <span class="d-block d-sm-none"><i class="fas fa-home"></i></span>
                                <span class="d-none d-sm-block">申请提现</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php if($tab==2){?> active <?php }?>" href="<?php echo SiteUrl::withdraw(2);?>" role="tab" aria-selected="<?php echo $tab==2?'true':'false';?>">
                                <span class="d-block d-sm-none"><i class="far fa-user"></i></span>
                                <span class="d-none d-sm-block">提现记录</span>
                            </a>
                        </li>
                    </ul>

                    <!-- Tab panes -->
                    <div class="tab-content fenteam mt20 text-muted">
                        <div class="tab-pane gerenz <?php if($tab==1){?> active <?php }?>" id="home1" role="tabpanel">
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="cznum sqtx bgf pd2">
                                        <?php $form = ActiveForm::begin(['options' => ['class' => 'layui-form','onsubmit'=>'return false;'], 'enableClientValidation' => false]); ?>
                                        <h2>当前可提现余额： <b><?php echo number_format($userInfo['money'],2);?>元</b></h2>
                                        <div class="layui-form-item required ">
                                            <label class="layui-form-label inline-form-label">提现金额</label>
                                            <div class="layui-input-inline">
                                                <input type="text"  class="layui-input recharge-price-int" name="money" lay-verify="required|number" placeholder="请输入提现金额" autocomplete="off" >
                                            </div>
                                        </div>
                                        <div class="layui-form-item required">
                                            <label class="layui-form-label inline-form-label">收款账号</label>
                                            <div class="layui-input-inline">
                                                <select  name="bank_type" lay-verify="required" >
                                                    <option value="">请选择</option>
                                                    <?php if(is_array($bankTypes))foreach($bankTypes as $k=>$bankType){?>
                                                        <option value="<?php echo $k;?>">
                                                            <?php echo $bankType['desc'];?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="layui-form-item">
                                            <button class="layui-btn blue-btn" lay-submit lay-filter="withdraw">确认提交</button>
                                        </div>
                                        <div class="logintip">单笔提现金额≥<?php echo Yii::$app->controller->module->withdrawconfig['min_money'];?>元，<?php echo Yii::$app->controller->module->withdrawconfig['fee']>0?'提现手续费：'.Yii::$app->controller->module->withdrawconfig['fee'].'%，':'';?>72小时内处理，结果通过短信告知</div>
                                        <?php ActiveForm::end(); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane gerenz <?php if($tab==2){?> active <?php }?>"  id="home2"  role="tabpanel">
                            <div class="row">
                                <div class="col-xl-12">
                                <?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_uctable_start.php'); ?><?php $this->endContent(); ?>
                                <?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_uctable.php'); ?><?php $this->endContent(); ?>
                                <?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_uctable_end.php'); ?><?php $this->endContent(); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_uctablejs.php'); ?><?php $this->endContent(); ?>
<script>
$(document).ready(function(){
    var layer = layui.layer
        ,form = layui.form;
    form.on('submit(withdraw)',
        function(data) {
            var loading = commonLoading();
            //提交
            $.ajax({
                type: "POST",
                url:api_url+"user/withdraw",
                data:$.extend(data.field, {request_from:request_from}),
                headers: {'Authorization': 'Bearer '+access_token},
                success: function (res) {
                    layer.close(loading);
                    if (res.error == 0) {
                        timeMsg(res.msg);
                        window.location.href='<?php echo SiteUrl::withdraw(2);?>';
                    } else {
                        message(res.msg);
                    }
                }
            });
            return false;
        }
    );
})
</script>
