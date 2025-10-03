<input type="hidden" name="model_id" id="switch_model_id" value="<?php echo isset($_GET['model_id'])?intval($_GET['model_id']):getSysconfigValue('default_search_model');?>">
<?php
if(Yii::$app->controller->module->higherconfig['multisearch']){
        $modelList = getSysconfigValue('search_models');
?>
<div class="switch-search-model">
    <span class="switch-search-model-tit"><?php echo isset($_GET['model_id'])?$modelList[intval($_GET['model_id'])]:$modelList[getSysconfigValue('default_search_model')];?></span><i class="iconfont icon-arrow-down"></i>
    <div class="model-list none">
        <ul>
            <?php if(is_array($modelList))foreach($modelList as $k=>$v){?>
            <li><a href="javascript:;" class="switch-model-unit" data-k="<?php echo $k;?>" data-v="<?php echo $v;?>" ><?php echo $v;?></a></li>
            <?php }?>
        </ul>
    </div>
</div>
<?php }?>