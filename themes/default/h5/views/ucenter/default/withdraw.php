<?php
use yii\widgets\ActiveForm;
use app\common\components\SiteUrl;
use app\assets\WapAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>
<div class="login bangd address setbank withdrawbox">
    <div class="login-tab flexaround">
        <a href="<?php echo SiteUrl::withdraw(1);?>" class="hometab <?php if($tab==1){?> active <?php }?>">申请提现</a>
        <a href="<?php echo SiteUrl::withdraw(2);?>" class="hometab <?php if($tab==2){?> active <?php }?>">提现记录</a>
    </div>
    <div class="comform-box login-box bgf md2 czzbi zhuan">
        <div class="login-item" style="display: block;">
            <?php if($tab==1){?>
            <div class="uc-tab" >
                <div class="tis">当前可提现余额： <b><?php echo number_format($userInfo['money'],2);?>元</b></div>
                <?php $form = ActiveForm::begin(['options' => ['class' => 'layui-form','onsubmit'=>'return false;'], 'enableClientValidation' => false]); ?>
                <div class="layui-form-item">
                    <label class="iconfont icon-chongzhi1"></label>
                    <div class="layui-input-block int marginbt20">
                        <input type="text"  class="layui-input int1" name="money"  placeholder="请输入提现金额" autocomplete="off" lay-verify="required|number"  lay-verType="tips">
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="iconfont icon-webicon301"></label>
                    <div class="layui-input-block int marginbt20">
                        <select  class="layui-input int1" name="bank_type" lay-verify="required" lay-verType="tips">
                            <option value="">请选择收款账户</option>
                            <?php if(is_array($bankTypes))foreach($bankTypes as $k=>$bankType){?>
                                <option value="<?php echo $k;?>">
                                    <?php echo $bankType['desc'];?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="layui-form-item">
                    <div class="layui-input-block int marginbt20">
                        <button class="layui-btn submit-btn" lay-submit lay-filter="withdraw">提交申请</button>
                    </div>
                </div>
                <div class="tis">单笔提现金额≥<?php echo Yii::$app->controller->module->withdrawconfig['min_money'];?>元，<?php echo Yii::$app->controller->module->withdrawconfig['fee']>0?'提现手续费：'.Yii::$app->controller->module->withdrawconfig['fee'].'%，':'';?>72小时内处理，结果通过短信告知</div>
                <?php ActiveForm::end(); ?>
            </div>
            <?php }?>
            <?php if($tab==2){?>
            <div class="uc-tab" >
                <!-- 没有消息 -->
                <?php if(empty($dataList)){?>
                <div class="nonedec">
                    <div class="noimg"><img src="<?php echo $assetsUrl;?>/images/no.png">
                        <p>暂无数据</p>
                    </div>
                </div>
                <?php }else{ ?>
                <div class="ddlis" id="content_list">
                    <?php foreach($dataList as $result){?>
                    <li class="flexbetwen">
                        <a href="javascript:;">
                            <div class="lefs">
                                <h2 class="tit"><?php echo $result['title'];?></h2>
                                <div class="date">
                                    <em class="iconfont icon-shijian9"></em><?php echo $result['create_time'];?>
                                </div>
                            </div>
                            <div class="rig">
                                <div class="price">¥ <b><?php echo number_format($result['money'],2);?></b></div>
                                <a href="javascript:;" class="end withdrawstatus<?php echo $result['process_result_v'];?>"><?php echo $result['process_result'];?></a>
                            </div>
                        </a>
                    </li>
                    <?php }?>
                </div>
                <?php }?>
            </div>
            <?php }?>
        </div>
    </div>
    <?php
    if($pageCount>1)
    {
        echo \app\common\widget\SlideloadWidget::widget(['count'=>$count,'pageCount'=>$pageCount,'currentPage'=>$currentPage,'ajaxUrl'=>get_url()]);
    }
    ?>
</div>
<div style="height:2rem;"></div>
<script>
$(document).ready(function(){
    var form = layui.form;
    $(".layui-input").each(function(){
        if(!$(this).hasClass('int1'))
        {
            $(this).addClass('int1');
        }
    })
    form.on('submit(withdraw)',
        function(data) {
            var loading = showLoad('正在请求，请稍候...');
            //提交
            $.ajax({
                type: "POST",
                url:api_url+"user/withdraw",
                data:$.extend(data.field, {request_from:request_from}),
                headers: {'Authorization': 'Bearer '+access_token},
                success: function (res) {
                    layer_mobile.close(loading);
                    if (res.error == 0) {
                        messageLocation(res.msg,'<?php echo SiteUrl::withdraw(2);?>',2000);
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

