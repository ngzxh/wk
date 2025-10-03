<?php
use app\common\models\EActiveRecord;
use yii\widgets\ActiveForm;
$papers = EActiveRecord::getPrintPaper();
$colors = EActiveRecord::getPrintColor();
$binds = EActiveRecord::getPrintBind();
?>
<div class="row">
    <div class="col-12">
        <div class="card main-wrapper">
            <div class="card-body">

                <?php $form = ActiveForm::begin(['options' => ['class' => 'form-horizontal'], 'enableClientValidation' => true]); ?>
                <?php
                    if(is_array($papers))foreach($papers as $k=>$v){
                        if(is_array($colors))foreach($colors as $k1=>$v1){
                ?>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label"><?php echo $v.$v1;?></label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text"  name="print[p<?php echo $k;?>_c<?php echo $k1;?>]" class="form-control" autocomplete="off" value="<?php echo $config['p'.$k.'_c'.$k1];?>" >
                            <span class="input-group-text">元/页</span>
                        </div>
                    </div>
                </div>

                <?php }} ?>

                <?php
                  if(is_array($binds))foreach($binds as $k=>$v){
                ?>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label"><?php echo $v;?></label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text"  name="print[b<?php echo $k;?>]" class="form-control" autocomplete="off" value="<?php echo $config['b'.$k];?>" >
                            <span class="input-group-text">元/份</span>
                        </div>
                    </div>
                </div>
                <?php } ?>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">基础邮费</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text"  name="print[postfee]" class="form-control" autocomplete="off" value="<?php echo $config['postfee'];?>" >
                            <span class="input-group-text">元/单</span>
                        </div>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">包邮订单金额</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text"  name="print[freepost_money]" class="form-control" autocomplete="off" value="<?php echo $config['freepost_money'];?>" >
                            <span class="input-group-text">元</span>
                        </div>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：订单超出该金额将享受免邮费优惠</div>
                </div>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">打印提示</label>
                    <div class="col-md-5">
                        <input type="text"  name="print[tips]" class="form-control" autocomplete="off" value="<?php echo $config['tips'];?>" >
                    </div>
                </div>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">开启打印</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-open" type="checkbox" switch="success" class="row-switch" name="print[open]" <?php if($config['open']){?> checked <?php }?> >
                        <label class="switch-check-label mt10" for="switch-open" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后文档详情页会显示打印按钮</div>
                </div>


                <div class="row justify-content-end">
                    <div class="col-md-10">
                        <div>
                            <button type="submit" class="btn btn-primary w-md">提交</button>
                        </div>
                    </div>
                </div>

                <?php ActiveForm::end(); ?>

            </div>
            <!-- end card body -->
        </div>
    </div>
</div>

