<?php
use yii\helpers\Html;
use app\common\components\SiteUrl;
use app\assets\PcAsset;
use app\assets\PluginsAsset;
use app\assets\BootstrapAsset;
use app\assets\CoreAsset;
use yii\widgets\Breadcrumbs;
$coreAsset = CoreAsset::register($this);
$coreAssetsUrl = $coreAsset->baseUrl;
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
$bootstrapAsset = BootstrapAsset::register($this);
$bootstrapUrl = $bootstrapAsset->baseUrl;
$pluginsAsset = PluginsAsset::register($this);
$pluginsUrl = $pluginsAsset->baseUrl;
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
    <?php $this->head() ?>
    <!-- Core Css -->
    <link href="<?php echo $coreAssetsUrl;?>/css/icons.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo $coreAssetsUrl;?>/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" type="text/css" href="<?php echo $assetsUrl;?>/css/iconfont.css" />
    <link rel="stylesheet" type="text/css" href="<?php echo $assetsUrl;?>/css/user.css" />
    <link rel="stylesheet" type="text/css" href="<?php echo $assetsUrl;?>/css/cus.css" />
</head>
<body class="user uplood">
<!-- Begin page -->
<div id="layout-wrapper">
    <?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_ucheader.php'); ?><?php $this->endContent(); ?>
    <div class="wd12 areafod flexstart">
        <?php
        echo Breadcrumbs::widget([
            'links' => isset(Yii::$app->controller->breadcrumbs) ?Yii::$app->controller->breadcrumbs:[],
            'itemTemplate' => "{link}",
            'options'=>['class'=>'layui-breadcrumb','style'=>'visibility: visible;','lay-separator'=>'<i class="iconfont icon-right-line"></i>']
        ]);
        ?>
    </div>
    <div class="ucbox wd126">
        <div class="p20 astart">
            <div class="content detail">
                <div class="fly-panel fly-panel-user">
                    <div class="layui-tab layui-tab-brief">
                        <ul class="layui-tab-title">
                            <li <?php if(Yii::$app->controller->actionName=='single'){?> class="layui-this" <?php }?>><a href="<?php echo SiteUrl::upload();?>">上传<?php echo Yii::$app->controller->module->docconfig['docname']; ?></a></li>
<?php if(Yii::$app->controller->userInfo['group_rights']['doc_uploadcol']){?><li <?php if(Yii::$app->controller->actionName=='collect'){?> class="layui-this" <?php }?>><a href="<?php echo SiteUrl::uploadcol();?>">上传<?php echo Yii::$app->controller->module->docconfig['colname']; ?></a></li><?php }?>
                            <?php if(Yii::$app->controller->userInfo['group_rights']['doc_multiupload']){?><li <?php if(Yii::$app->controller->actionName=='multi'){?> class="layui-this" <?php }?>><a href="<?php echo SiteUrl::multiupload();?>">批量上传</a></li><?php }?>
                            <?php if(Yii::$app->controller->userInfo['group_rights']['doc_upload_source']){?><li <?php if(Yii::$app->controller->actionName=='source'){?> class="layui-this" <?php }?>><a href="<?php echo SiteUrl::uploadsource();?>">发布资源</a></li><?php }?>
                        </ul>
                    </div>
                </div>
                <?php echo $content;?>
            </div>
        </div>
    </div>
    <?php if(Yii::$app->controller->actionName=='multi'){?>
    <div class="batchupload-floor3 wd12 flexbetwen margintop12px astart">
        <div class="left">
            <div class="batchupload-block-tit">
                <h2>上传常见问题</h2>
                <div class="mor">
                    <a href="javascript:;">
                    <span>
                        更多
                    </span>
                        <i class="iconfont icon-right-line">
                        </i>
                    </a>
                </div>
            </div>
            <ul class="batchupload-faq">
                <?php if(is_array(Yii::$app->controller->pageList))foreach(Yii::$app->controller->pageList as $k=>$page){?>
                <li>
                    <div class="batchupload-faq-tit">
                    <span>
                        <?php echo ($k+1).'. '.$page['title'];?>
                    </span>
                        <i class="iconfont icon-below-s">
                        </i>
                    </div>
                    <div class="batchupload-faq-content" >
                       <?php echo $page['content'];?>
                    </div>
                </li>
                <?php }?>
            </ul>
        </div>
        <div class="right">
            <div class="batchupload-block-tit">
                <h2>
                    上传重要提示：
                </h2>
            </div>
            <ul class="batchupload-tips">
                <li>
                    1、请勿上传国家法律禁止的内容 （查看
                    <a href="<?php echo SiteUrl::page(getSysconfigValue('uploaddoc_agreements_cat_id'));?>" target="_blank">
                        《<?php echo Yii::$app->controller->pubagreements->title;?>》
                    </a>
                    ）
                </li>
                <li>
                    2、不得上传涉嫌泄密的文件
                </li>
                <li>
                    3、在本平台上传文件，即表示您已阅读并同意
                    <a href="<?php echo SiteUrl::page(getSysconfigValue('user_agreements_cat_id'));?>" target="_blank">
                        《<?php echo Yii::$app->controller->module->baseconfig['brand'];?>用户协议》
                    </a>
                    <a href="<?php echo SiteUrl::page(getSysconfigValue('uploaddoc_agreements_cat_id'));?>" target="_blank">
                        《<?php echo Yii::$app->controller->pubagreements->title;?>》
                    </a>
                    ，如您上传的文件违反以上内容，网站有权对违规较严重的账号进行封号处理
                </li>
            </ul>
        </div>
    </div>
    <?php }?>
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