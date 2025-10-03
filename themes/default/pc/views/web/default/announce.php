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
        <h3 class="title">公告列表</h3>
        <div class="yiwen" >
            <?php if(is_array($resultList))foreach($resultList as $result){ ?>
            <a href="<?php echo SiteUrl::announce($result->id);?>" class="hedti flexbetwen">
                <span><i class="iconfont icon-affiche"></i><?php echo $result->title;?></span>
                <span class="date"><?php echo get_date($result->create_time,'Y-m-d');?></span>
            </a>
            <?php }?>
        </div>
        <div class="page">
            <div class="count">
                共<?php echo $pageCount;?>页/<?php echo $count;?>条
            </div>
            <?php  echo LinkPager::widget(['pagination' => $pages,'maxButtonCount' => 10,'options'=>['class'=>'paging'],'nextPageLabel' => '下一页','prevPageLabel' => '上一页',]);?>
        </div>
    </div>
</div>
