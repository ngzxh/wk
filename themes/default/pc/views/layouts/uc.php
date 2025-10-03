<?php
use yii\helpers\Html;
use yii\helpers\Url;
use app\common\helpers\Cookie;
use app\assets\PcAsset;
use app\assets\PluginsAsset;
use app\assets\BootstrapAsset;
use app\assets\CoreAsset;
use app\common\components\SiteUrl;
use yii\widgets\Breadcrumbs;
$coreAsset = CoreAsset::register($this);
$coreAssetsUrl = $coreAsset->baseUrl;
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
$pluginsAsset = PluginsAsset::register($this);
$pluginsUrl = $pluginsAsset->baseUrl;
$bootstrapAsset = BootstrapAsset::register($this);
$bootstrapUrl = $bootstrapAsset->baseUrl;
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html  data-theme='<?php echo Yii::$app->controller->module->baseconfig['style'];?>'>
<head>
    <meta charset="utf-8" />
    <title><?= Html::encode($this->title) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- App favicon -->
    <link rel="shortcut icon" href="<?php echo getFileUrl(Yii::$app->controller->module->imageconfig['icon']);?>">
    <script src="<?php echo $assetsUrl;?>/js/jquery-3.4.1.min.js"></script>
    <?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_js.php'); ?><?php $this->endContent(); ?>
    <script src="<?php echo $assetsUrl;?>/js/common.js"></script>
    <script src="<?php echo $assetsUrl;?>/js/sendcode.js"></script>
    <?php $this->head() ?>
    <!-- Core Css -->
    <link href="<?php echo $coreAssetsUrl;?>/css/icons.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo $coreAssetsUrl;?>/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" type="text/css" href="<?php echo $assetsUrl;?>/css/iconfont.css" />
    <link rel="stylesheet" type="text/css" href="<?php echo $assetsUrl;?>/css/user.css" />
    <link rel="stylesheet" type="text/css" href="<?php echo $assetsUrl;?>/css/cus.css" />
</head>
<body class="user">
<?php $this->beginBody() ?>
<!-- Begin page -->
<div id="layout-wrapper">
    <?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_ucheader.php'); ?><?php $this->endContent(); ?>
    <div class="wd12 areafod flexstart">
        <?php
            echo Breadcrumbs::widget([
            'links' => isset(Yii::$app->controller->breadcrumbs) ?Yii::$app->controller->breadcrumbs:[],
            //面包屑显示的模板
            'itemTemplate' => "{link}",
            'options'=>['class'=>'layui-breadcrumb','style'=>'visibility: visible;','lay-separator'=>'<i class="iconfont icon-right-line"></i>']
        ]);
       ?>
    </div>
    <div class="wd12 maincon position-relative flexbetwen astart">
        <div class="w200">
            <?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_ucmenu.php'); ?><?php $this->endContent(); ?>
        </div>
        <!-- Left Sidebar End -->
        <?php echo $content;?>
        <!-- end main content-->
    </div>
</div>
<!-- END layout-wrapper -->
<?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_footer.php'); ?><?php $this->endContent(); ?>
<?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_rightfloat.php'); ?><?php $this->endContent(); ?>
<script src="<?php echo $coreAssetsUrl;?>/libs/dselect/dist/js/dselect.js"></script>
<script src="<?php echo $coreAssetsUrl;?>/libs/metismenu/metisMenu.min.js"></script>
<script src="<?php echo $coreAssetsUrl;?>/libs/simplebar/simplebar.min.js"></script>
<script src="<?php echo $coreAssetsUrl;?>/libs/node-waves/waves.min.js"></script>
<script src="<?php echo $coreAssetsUrl;?>/js/app.js"></script>
<script src="<?php echo $assetsUrl;?>/js/user.js"></script>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>