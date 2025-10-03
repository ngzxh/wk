<?php
use yii\helpers\Html;
use app\assets\WapAsset;
use app\assets\PluginsAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$pluginsAsset = PluginsAsset::register($this);
$pluginsUrl = $pluginsAsset->baseUrl;
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html  data-theme='<?php echo Yii::$app->controller->module->wapconfig['style'];?>'>
<head>
    <title><?= Html::encode($this->title) ?></title>
    <meta charset="utf-8">
    <meta name="renderer" content="webkit">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="keywords" content="<?= Html::encode(Yii::$app->controller->keywords); ?>" />
    <meta name="description" content="<?= Html::encode(Yii::$app->controller->description); ?>" />
    <meta name="searchtitle" content="<?= Html::encode(Yii::$app->controller->searchtitle); ?>" />
    <link rel="shortcut icon" href="<?php echo getFileUrl(Yii::$app->controller->module->imageconfig['icon']);?>">
    <script src="<?php echo $assetsUrl;?>/js/jquery-3.4.1.min.js"></script>
    <?php if(!(checkrobot()==true&&Yii::$app->params['seofaker'])){ ?>
    <?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->wapconfig['theme'].'/h5/views/layouts/_js.php'); ?><?php $this->endContent(); ?>
    <?php }?>
    <?php $this->head() ?>
    <link rel="stylesheet" href="<?php echo $assetsUrl;?>/css/iconfont.css" />
    <link rel="stylesheet" href="<?php echo $assetsUrl;?>/css/wap.css">
    <link rel="stylesheet" href="<?php echo $assetsUrl;?>/css/cus.css">
    <script src="<?php echo $assetsUrl;?>/js/rem.js"></script>
    <script src="<?php echo $assetsUrl;?>/js/common.js?v=11"></script>
</head>
<body>
<?php $this->beginBody() ?>
<?php echo $content;?>
<?php
if(!in_array(Yii::$app->controller->actionName,['login','loginhome','mplogin','register','forgetpwd','coincharge','detail'])){
    $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/h5/views/layouts/_nav.php');$this->endContent();
}
?>
<?php
if(Yii::$app->controller->moduleName!='ucenter'){
    echo Yii::$app->controller->module->wapconfig['stats'];
}
?>
<?php if((Yii::$app->controller->module->posterconfig['on']||Yii::$app->controller->module->commissionconfig['on'])){  echo \app\common\widget\ShareWidget::widget();} ?>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>