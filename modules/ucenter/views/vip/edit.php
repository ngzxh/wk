<?php
use yii\widgets\ActiveForm;
?>
<div class="row">
    <div class="col-12">
            <?php $form = ActiveForm::begin(['options' => ['id'=>'modal-form','class' => 'form-horizontal'], 'enableClientValidation' => true]); ?>
            <?php
                echo $form->field($model, 'title', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row '],'inputOptions' =>['class' => 'form-control ','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
            ?>
            <?php
                echo $form->field($model, 'sub_title', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row '],'inputOptions' =>['class' => 'form-control ','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
            ?>
            <?php
                echo $form->field($model, 'ad_title', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row '],'inputOptions' =>['class' => 'form-control ','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
            ?>
            <?php
                echo $form->field($model, 'months', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row '],'inputOptions' =>['class' => 'form-control ','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
            ?>
            <?php
                echo $form->field($model, 'days', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row '],'inputOptions' =>['class' => 'form-control ','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
            ?>
            <?php
                echo $form->field($model, 'old_price', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row '],'inputOptions' =>['class' => 'form-control ','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
            ?>
            <?php
                echo $form->field($model, 'price', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row '],'inputOptions' =>['class' => 'form-control ','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
            ?>
            <?php
                echo $form->field($model, 'list_order', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row '],'inputOptions' =>['class' => 'form-control ','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
            ?>
             <?php if(is_array($vipsettings))foreach($vipsettings as $k=>$v){
                    if(is_array($v))
                    {
                        $vinfo = explode("|",$v[0]);
                    }
                    else
                    {
                        $vinfo = explode("|",$v);
                    }

             ?>
                <div class="mb-3 row required ">
                    <label class="col-md-2 col-form-label"><?php echo $vinfo[0];?></label>
                    <?php if(!empty($v[1])){ ?>
                    <div class="col-md-8">
                        <?php echo \app\modules\admin\models\Sysconfig::returnInputHtml($k,$settings[$k],$vinfo[1],$v[1]);?>
                    </div>
                    <div class="col-md-2">
                        <?php echo \app\modules\admin\models\Sysconfig::returnOptionsHtml($k,$settings[$k],$v[1]);?>
                    </div>
                    <?php }else{ ?>
                    <div class="col-md-10">
                        <input type="text"  class="form-control " name="settings[<?php echo $k;?>]" autocomplete="off" value="<?php echo $settings[$k];?>" >
                        <div class="text-muted input-word-aux"><?php echo $vinfo[1];?></div>
                    </div>
                    <?php }?>
                </div>
            <?php }?>
            <?php
                echo $form->field($model, 'is_recommend', ['template' => '<label class="col-md-2 col-form-label">'.Yii::t('attr','user_vip_type.is_recommend').'</label><div class="col-md-10">{input}{label}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row'],'inputOptions' =>['switch' => 'success','checked'=>$model->is_recommend?true:false,'type'=>'checkbox','value'=>1],'labelOptions' => ['data-on-label' => '开启','data-off-label' => '关闭']])->label('');
            ?>
            <?php
             echo $form->field($model, 'status', ['template' => '<label class="col-md-2 col-form-label">'.Yii::t('attr','user_vip_type.status').'</label><div class="col-md-10">{input}{label}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row'],'inputOptions' =>['switch' => 'success','checked'=>$model->status?true:false,'type'=>'checkbox','value'=>1],'labelOptions' => ['data-on-label' => '启用','data-off-label' => '禁用']])->label('');
            ?>
            <?php
                echo $form->field($model, 'forever', ['template' => '<label class="col-md-2 col-form-label">'.Yii::t('attr','user_vip_type.forever').'</label><div class="col-md-10">{input}{label}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row'],'inputOptions' =>['switch' => 'success','checked'=>$model->forever?true:false,'type'=>'checkbox','value'=>1],'labelOptions' => ['data-on-label' => '开启','data-off-label' => '关闭']])->label('');
            ?>
            <div class="mb-3 row" style="display:none;">
                <label  class="col-md-2 col-form-label">同步修改历史</label>
                <div class="col-md-10">
                    <input  value="1"  id="switch-synorder" type="checkbox" switch="success" class="row-switch" name="synorder">
                    <label class="switch-check-label " for="switch-synorder" data-on-label="是" data-off-label="否"></label>
                    <div class="text-muted input-word-aux">提示：勾选后同步新权限到历史开通记录</div>
                </div>
            </div>
        <?php ActiveForm::end(); ?>
    </div> <!-- end col -->
</div>
<script>
$(document).ready(function() {
    $('.nolimit').change(function() {
        if(this.checked) {
            $('#'+$(this).data('inputid')).val('0');
        } else {
            $('#'+$(this).data('inputid')).val('');
        }
    });
    $('.seltype').change(function() {
        $('#'+$(this).data('inputid')).val($(this).val());
    });
});
</script>