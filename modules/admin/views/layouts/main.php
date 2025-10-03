<?php
use app\assets\CoreAsset;
use app\assets\PluginsAsset;
$asset = CoreAsset::register($this);
$assetsUrl = $asset->baseUrl;
$pluginsAsset = PluginsAsset::register($this);
$pluginsUrl = $pluginsAsset->baseUrl;
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="<?php echo CHARSET;?>" />
    <title><?php echo Yii::t('admin','system name');?> - <?php echo Yii::t("admin","system full name");?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- App favicon -->
    <link rel="shortcut icon" href="<?php echo $assetsUrl;?>/images/favicon.ico">
    <!-- Bootstrap Css -->
    <link href="<?php echo $assetsUrl;?>/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="<?php echo $assetsUrl;?>/css/icons.min.css" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="<?php echo $assetsUrl;?>/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />
    <link href="<?php echo $assetsUrl;?>/css/admin.css?v=13" rel="stylesheet" type="text/css" />
    <script src="<?php echo $assetsUrl;?>/libs/jquery/jquery-3.4.1.min.js"></script>
    <script src="<?php echo $assetsUrl;?>/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- Toast-->
    <link href="<?php echo $pluginsUrl;?>/toast/jquery.toast.css"  rel="stylesheet" >
    <script src="<?php echo $pluginsUrl;?>/toast/jquery.toast.js"></script>
    <!-- Sweet Alerts js -->
    <link href="<?php echo $assetsUrl;?>/libs/sweetalert2/sweetalert2.min.css" rel="stylesheet" type="text/css" />
    <script src="<?php echo $assetsUrl;?>/libs/sweetalert2/sweetalert2.min.js"></script>
    <link rel="stylesheet" href="<?php echo $assetsUrl;?>/libs/dselect/dist/css/dselect.css">
    <?php $this->head() ?>
</head>
<body  class="iframebody">
<?php $this->beginBody() ?>
<script>
const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 2000,
    timerProgressBar: false,
    showClass: {
        popup: ''
    }
})
</script>
<?php if(Yii::$app->session->hasFlash('success')): ?>
<script type="text/javascript">
    Toast.fire({
        icon: 'success',
        title: '<?php echo Yii::$app->session->getFlash('success');?>',
        didClose: (toast) => {
        }
    })
</script>
<?php
endif; ?>

<?php if(Yii::$app->session->hasFlash('successrefresh')): ?>
<script type="text/javascript">
    Toast.fire({
        icon: 'success',
        title: '<?php echo Yii::$app->session->getFlash('successrefresh');?>',
        didClose: (toast) => {
            var url = window.location.href;
            window.location.href = url;
        }
    })
</script>
<?php
endif; ?>


<?php if(Yii::$app->session->hasFlash('warning')): ?>
<script type="text/javascript">
    Toast.fire({
        icon: 'warning',
        title: '<?php echo Yii::$app->session->getFlash('warning');?>'
    })
</script>
<?php endif; ?>

<?php if(Yii::$app->session->hasFlash('error')): ?>
<script type="text/javascript">
    Toast.fire({
        icon: 'error',
        title: '<?php echo Yii::$app->session->getFlash('error');?>'
    })
</script>
<?php endif; ?>
<?php if(Yii::$app->session->hasFlash('info')): ?>
<script type="text/javascript">
    Toast.fire({
        icon: 'info',
        title: '<?php echo Yii::$app->session->getFlash('info');?>'
    })
</script>
<?php endif; ?>
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18"><?php echo Yii::t('resource',Yii::$app->controller->currentResource['name']);?></h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);"><?php echo Yii::$app->controller->resourceBlock[Yii::$app->controller->currentResource['block']];?></a></li>
                        <li class="breadcrumb-item active"><?php echo Yii::t('resource',Yii::$app->controller->currentResource['name']);?></li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- end page title -->
    <?php echo $content;?>
    <footer class="footer">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <script>document.write(new Date().getFullYear())</script> &copy; <?php echo Yii::t('admin','company');?>
                </div>
                <div class="col-sm-6">
                    <div class="text-sm-end d-none d-sm-block">

                    </div>
                </div>
            </div>
        </div>
    </footer>
</div>
<!-- end main content-->
<!-- JAVASCRIPT -->

<script src="<?php echo $assetsUrl;?>/libs/dselect/dist/js/dselect.js"></script>
<script src="<?php echo $assetsUrl;?>/libs/metismenu/metisMenu.min.js"></script>
<script src="<?php echo $assetsUrl;?>/libs/simplebar/simplebar.min.js"></script>
<script src="<?php echo $assetsUrl;?>/libs/node-waves/waves.min.js"></script>
<script src="<?php echo $assetsUrl;?>/js/app.js"></script>
<script src="<?php echo $assetsUrl;?>/js/admin.js"></script>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>