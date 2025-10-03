<?php
use yii\widgets\ActiveForm;
use app\common\components\SiteUrl;
use app\assets\WapAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>
<div class="login bangd address">
    <div class="comform-box login-box bgf md2 czzbi zhuan">
        <div class="login-item" style="display: block;margin-top:0.65rem;">
            <div class="uc-tab" >
                <?php $form = ActiveForm::begin(['options' => ['class' => 'layui-form','onsubmit'=>'return false;'], 'enableClientValidation' => false,'id'=>'reportform']); ?>
                <input hidden="hidden" name="table_name" id="table_name" value="<?php echo $table_name;?>">
                <input hidden="hidden" name="data_id" id="data_id" value="<?php echo $data_id;?>">
                <div class="layui-form-item">
                    <label class="iconfont icon-email-line"></label>
                    <div class="layui-input-block int marginbt20">
                        <input type="text"  class="layui-input int1" name="contact"  placeholder="请输入邮箱" autocomplete="off" lay-verify="required|email"  lay-verType="tips" value="<?php echo Yii::$app->controller->userInfo['email'];?>">
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="iconfont icon-warn-line"></label>
                    <div class="layui-input-block int marginbt20">
                        <select  class="layui-input int1" name="type" lay-verify="required" lay-verType="tips">
                            <option value="">请选择举报类型</option>
                            <?php
                            $reportTypes = \app\modules\ucenter\models\UserReport::typeOptions();
                            foreach($reportTypes as $k=>$v){
                            ?>
                            <option value="<?php echo $k;?>"><?php echo $v;?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="iconfont icon-mbxiugai"></label>
                    <div class="layui-input-block int marginbt20">
                        <textarea  class="layui-textarea int5" id="description" name="description" lay-verify="required" placeholder="请输入您举报的理由" autocomplete="off" aria-invalid="false" lay-verType="tips"></textarea>
                    </div>
                </div>
                <div class="layui-form-item">
                    <div class="layui-input-block int marginbt20">
                        <button class="layui-btn submit-btn" lay-submit lay-filter="reportform">立即提交</button>
                    </div>
                </div>
                <?php ActiveForm::end(); ?>
                <div class="tis">感谢您的支持，我们会将处理结果尽快反馈至上面的邮箱地址！</div>
            </div>
        </div>
    </div>
</div>
<div style="height:2rem;"></div>
<script>
$(document).ready(function(){
    $(".layui-input").each(function(){
        if(!$(this).hasClass('int1'))
        {
            $(this).addClass('int1');
        }
    })
    //提交投诉
    layui.form.on('submit(reportform)',
        function(data) {

            var loading = showLoad('正在请求，请稍候...');
            //提交
            $.ajax({
                type: "POST",
                url:api_url+"user/doreport",
                data: $.extend(data.field,{from_url:document.referrer}),
                headers: {'Authorization': 'Bearer '+access_token},
                success: function (res) {
                    layer_mobile.close(loading);
                    messageGoto(res.msg,app_url,3000)
                }
            });
            return false;
        }
    );
})
</script>

