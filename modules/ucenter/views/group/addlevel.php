<?php
use yii\widgets\ActiveForm;
?>
<div class="row">
    <div class="col-12">
            <?php $form = ActiveForm::begin(['options' => ['id'=>'modal-form','class' => 'form-horizontal'], 'enableClientValidation' => true]); ?>
            <?php
                echo $form->field($model, 'name', ['template' => '{label}<div class="col-md-8">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row '],'inputOptions' =>['class' => 'form-control ','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
            ?>
            <?php if(is_array($config))foreach($config as $k=>$v){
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
                <div class="col-md-8">
                    <?php echo \app\modules\admin\models\Sysconfig::returnInputHtml($k,'',$vinfo[1],$v[1]);?>
                </div>
                <div class="col-md-2">
                    <?php echo \app\modules\admin\models\Sysconfig::returnOptionsHtml($k,'',$v[1]);?>
                </div>
            </div>
            <?php }?>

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