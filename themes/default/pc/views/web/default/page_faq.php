<?php
use yii\widgets\Breadcrumbs;
use app\common\components\SiteUrl;
use app\assets\PcAsset;
use app\assets\PluginsAsset;
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
$pluginsAsset = PluginsAsset::register($this);
$pluginsUrl = $pluginsAsset->baseUrl;
$this->title = $title;
?>
<?php $this->registerCssFile($assetsUrl.'/css/list.css');?>
<!-- /header 结束-->
<div class="aboutus">
    <img src="<?php echo Yii::$app->controller->module->imageconfig['about']?getFileUrl(Yii::$app->controller->module->imageconfig['about']):$assetsUrl."/images/about1.png";?>" />
</div>
<div class="wd12 areafod flexstart">
    <?php
        echo Breadcrumbs::widget([
        'links' => isset(Yii::$app->controller->breadcrumbs) ?Yii::$app->controller->breadcrumbs:[],
        //面包屑显示的模板
        'itemTemplate' => "{link}",
        'options'=>['class'=>'layui-breadcrumb commonbread','style'=>'visibility: visible;','lay-separator'=>' <span class="iconfont icon-right-line"></span>']
    ]);
    ?>
</div>
<div class="wd12 aboutmain flexbetwen astart">
    <div class="w200 meiu">
        <a href="<?php echo SiteUrl::announce();?>">平台公告</a>
        <?php foreach($catList as $cat){?>
        <a href="<?php echo SiteUrl::page($cat->cat_id);?>" <?php if($cat->cat_id==$catId){ ?> class="active" <?php }?> ><?php echo $cat->cat_name;?></a>
        <?php }?>
    </div>
    <div class="w1060 cont" style="min-height: 450px;">
        <?php if(is_array($faqList))foreach($faqList as $faq){?>
        <div class="yiwen">
            <h5 class="hedti"><i class="iconfont icon-add-circle-s"></i><?php echo $faq->title;?></h5>
            <div class="descp"><?php echo $faq->content;?></div>
        </div>
        <?php }?>
    </div>
</div>
<script>
var flag=true;
$('.hedti').click(function(){
    if(flag){
        $(this).next('.descp').show();
        $(this).addClass('on');
        flag=false;
    }
    else{
        $(this).next('.descp').hide();
        $(this).removeClass('on');
        flag=true;
    }
});
</script>