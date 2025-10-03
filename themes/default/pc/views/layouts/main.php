<?php
use yii\helpers\Html;
use app\assets\PcAsset;
use app\assets\PluginsAsset;
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
$pluginsAsset = PluginsAsset::register($this);
$pluginsUrl = $pluginsAsset->baseUrl;
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html  data-theme='<?php echo Yii::$app->controller->module->baseconfig['style'];?>'>
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Html::encode($this->title) ?></title>
    <meta name="keywords" content="<?= Html::encode(Yii::$app->controller->keywords); ?>" />
    <meta name="description" content="<?= Html::encode(Yii::$app->controller->description); ?>" />
    <meta name="searchtitle" content="<?= Html::encode(Yii::$app->controller->searchtitle); ?>" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="<?php echo getFileUrl(Yii::$app->controller->module->imageconfig['icon']);?>">
    <script src="<?php echo $assetsUrl;?>/js/jquery-3.4.1.min.js"></script>
    <?php if(!(checkrobot()==true&&Yii::$app->params['seofaker'])){ ?>
    <?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_js.php'); ?><?php $this->endContent(); ?>
    <?php }?>
    <script src="<?php echo $assetsUrl;?>/js/common.js"></script>
    <script src="<?php echo $assetsUrl;?>/js/sendcode.js"></script>
    <?php $this->head() ?>
    <link rel="stylesheet" type="text/css" href="<?php echo $assetsUrl;?>/css/iconfont.css" />
    <link rel="stylesheet" type="text/css" href="<?php echo $assetsUrl;?>/css/cus.css" />
</head>
<body class="whitebg">
<?php $this->beginBody() ?>
<?php
 if(Yii::$app->controller->moduleName=='web'&&Yii::$app->controller->controllerName=='default'&&(in_array(Yii::$app->controller->actionName,['index']))){
     $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_tsheader.php');$this->endContent();
 }
 else
 {
     $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_header.php');$this->endContent();
 }
?>
<?php echo $content;?>
<?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_footer.php'); ?><?php $this->endContent(); ?>
<?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_rightfloat.php'); ?><?php $this->endContent(); ?>
<?php if(!(checkrobot()==true&&Yii::$app->params['seofaker'])){ ?>
<?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_poplogin.php'); ?><?php $this->endContent(); ?>
<?php }?>
<script src="<?php echo $assetsUrl;?>/js/web.js"></script>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>