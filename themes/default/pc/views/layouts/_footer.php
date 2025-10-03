<!-- 底部 -->
<div class="foot mt20">
    <ul class="wd12 copyright">
        <li>
            <?php if(is_array(Yii::$app->controller->footerLinks))foreach(Yii::$app->controller->footerLinks as $footerLink){?>
            <a rel="nofollow" href="<?php echo $footerLink['url'];?>" target="<?php echo $footerLink['blank']?'_blank':'_self';?>">
                <?php echo $footerLink['title'];?>
            </a>
            <?php }?>
        </li>
        <li><?php echo Yii::$app->controller->module->baseconfig['copyright'];?></li>
    </ul>
</div>
<?php
if(Yii::$app->controller->moduleName!='ucenter'){
    echo Yii::$app->controller->module->baseconfig['stats'];
}
?>
<div class="isMask"></div>