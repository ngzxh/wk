<?php
use yii\widgets\Breadcrumbs;
use app\common\components\SiteUrl;
use yii\widgets\LinkPager;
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
    <img src="<?php echo Yii::$app->controller->module->imageconfig['announce']?getFileUrl(Yii::$app->controller->module->imageconfig['announce']):$assetsUrl."/images/ggao1.png";?>" />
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
        <a href="<?php echo SiteUrl::announce();?>" class="active">平台公告</a>
        <?php foreach($catList as $cat){?>
            <a href="<?php echo SiteUrl::page($cat->cat_id);?>" <?php if($cat->cat_id==$catId){ ?> class="active" <?php }?> ><?php echo $cat->cat_name;?></a>
        <?php }?>
    </div>
    <div class="w1060 cont gao" style="min-height:450px;">
        <h3 class="title">公告详情</h3>
        <div class="conten">
            <h3 class="title"><?php echo $announce->title;?></h3>
            <div class="ttag flexbetwen">
                <div class="infos flexstart">
                    <span><em class="iconfont icon-wode3"></em><?php echo $announce->username;?></span>
                    <span><em class="iconfont icon-liulanjilu"></em><?php echo $announce->hits;?></span>
                </div>
                <div class="infos"><em class="iconfont icon-shijian9"></em><?php  echo get_date($announce['create_time'],'Y-m-d');?></div>
            </div>
            <div class="decpt"><?php echo $announce['content'];?></div>
        </div>

    </div>
</div>
