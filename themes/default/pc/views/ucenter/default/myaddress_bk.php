<?php
use yii\widgets\ActiveForm;
$this->title = $title;
?>
<div class="main-con w1060">
    <div class="row fenxiao">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <!-- Nav tabs -->
                    <ul class="nav nav-tabs nav-tabs-custom" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" href="#addresslist" role="tab" aria-selected="true">
                                <span class="d-block d-sm-none"><i class="fas fa-home"></i></span>
                                <span class="d-none d-sm-block">收货地址</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#createaddress" role="tab" aria-selected="false">
                                <span class="d-block d-sm-none"><i class="far fa-user"></i></span>
                                <span class="d-none d-sm-block">新增地址</span>
                            </a>
                        </li>
                    </ul>

                    <!-- Tab panes -->
                    <div class="tab-content fenteam mt20 text-muted">
                        <div class="tab-pane active" id="addresslist" role="tabpanel">
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="card main-wrapper">
                                        <div class="card-body">

                                            <?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_uctable_start.php'); ?><?php $this->endContent(); ?>
                                            <?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_uctable.php'); ?><?php $this->endContent(); ?>
                                            <?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_uctable_end.php'); ?><?php $this->endContent(); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane adres" id="createaddress" role="tabpanel">
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="card">
                                        <div class="card-body">
                                                <?php $form = ActiveForm::begin(['options' => ['class' => 'layui-form uform'], 'enableClientValidation' => true]); ?>
                                                <?php
                                                    echo $form->field($model, 'name', ['template' => '{label}<div class="layui-input-inline" >{input}</div>','options' =>['class' => 'layui-form-item required flexstart'],'inputOptions' =>['class' => 'layui-input','lay-verify'=>'required|real_name','placeholder'=>'请输入收货人姓名','autocomplete'=>'off'],'labelOptions' => ['class' => 'layui-form-label inline-form-label']])->label('收货人');
                                                ?>
                                                <?php
                                                    echo $form->field($model, 'mobile', ['template' => '{label}<div class="layui-input-inline" >{input}</div>','options' =>['class' => 'layui-form-item required flexstart'],'inputOptions' =>['class' => 'layui-input','lay-verify'=>'required|phone|number','placeholder'=>'请输入收货人手机号','autocomplete'=>'off'],'labelOptions' => ['class' => 'layui-form-label inline-form-label']])->label('手机号码');
                                                ?>
                                                <div class="layui-form-item prol required flexstart">
                                                    <label class="layui-form-label inline-form-label" >所在地区</label>
                                                    <div class="layui-input-inline">
                                                        <div class='row select-linkmenu flexbetwen'>
                                                            <?php echo  \app\common\widget\LinkmenuWidget::widget(['key_id'=>1,'name'=>'region_id','level'=>3,'model'=>$model,'emptyTxts'=>['省份','城市','区县'],'value'=>'','selectClass'=>'form-select original ','blockClass'=>'mb-3 row','unitClass'=>'col-md-4','unitStyle'=>'padding-right:10px;']);?>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php
                                                    echo $form->field($model, 'address', ['template' => '{label}<div class="layui-input-inline" >{input}</div>','options' =>['class' => 'layui-form-item required flexstart'],'inputOptions' =>['class' => 'layui-input','lay-verify'=>'required','placeholder'=>'街道、楼牌号等','autocomplete'=>'off'],'labelOptions' => ['class' => 'layui-form-label inline-form-label']])->label('详细地址');
                                                ?>
                                                <div class="layui-form-item" style="margin-left: 120px;">
                                                    <input class="layui-form-checkbox" type="checkbox"  lay-skin="primary"   value="1"  id="shoppingaddress-is_default"   title="设为默认" name="ShoppingAddress[is_default]">
                                                </div>
                                                <div class="layui-form-item">
                                                    <button class="layui-btn blue-btn bigblue-btn" lay-submit lay-filter="createaddress" >立即提交</button>
                                                </div>
                                            <?php ActiveForm::end(); ?>
                                        </div>
                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>

                </div>
            </div>

        </div>

    </div>
</div>
<!-- end main content-->
<?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_uctablejs.php'); ?><?php $this->endContent(); ?>
<script>
    $(document).ready(function(){
        var layer = layui.layer
            ,form = layui.form;
        form.verify({
            real_name:[/^[\u4E00-\u9FA5]{2,4}$/,'只能输入汉字2-4个']
        });
        //基本信息
        form.on('submit(createaddress)',
            function(data) {
                if($("input[name='ShoppingAddress[region_id]']").val()=='')
                {
                    requireAlert('请选择地区');
                    return false;
                }
                var loading = commonLoading();
                //提交
                $.ajax({
                    type: "POST",
                    url:api_url+"shop/createaddress",
                    data:$.extend(data.field, {request_from:request_from}),
                    headers: {'Authorization': 'Bearer '+access_token},
                    success: function (res) {
                        layer.close(loading);
                        if (res.error == 0) {
                            timeMsg(res.msg);
                            window.location.reload();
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