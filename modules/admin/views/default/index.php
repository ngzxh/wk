<?php
use app\assets\CoreAsset;
$asset = CoreAsset::register($this);
$assetsUrl = $asset->baseUrl;
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html >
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
    <link href="<?php echo $assetsUrl;?>/css/admin.css?v=12" rel="stylesheet" type="text/css" />
    <script src="<?php echo $assetsUrl;?>/libs/jquery/jquery-3.4.1.min.js"></script>
    <?php $this->head() ?>
</head>
<body data-sidebar="dark" class="layoutbody" >
<?php $this->beginBody() ?>
<div id="layout-wrapper">
    <header id="page-topbar">
        <div class="navbar-header" >
            <div class="d-flex">
                <!-- LOGO -->
                <div class="navbar-brand-box">
                    <a href="<?php echo Yii::$app->controller->adminHomeUrl;?>" class="logo logo-dark">
                       <span class="logo-sm">
                            <img src="<?php echo $assetsUrl;?>/images/logo-light-s.png"  height="22">
                        </span>
                        <span class="logo-lg">
                            <img src="<?php echo $assetsUrl;?>/images/logo-light.png"  height="30">
                        </span>
                    </a>
                    <a href="<?php echo Yii::$app->controller->adminHomeUrl;?>" class="logo logo-light">
                        <span class="logo-sm">
                            <img src="<?php echo $assetsUrl;?>/images/logo-light-s.png"  height="22">
                        </span>
                        <span class="logo-lg">
                            <img src="<?php echo $assetsUrl;?>/images/logo-light.png"  height="30">
                        </span>
                    </a>
                </div>
                <button type="button" class="btn btn-sm px-3 font-size-16 header-item waves-effect" id="vertical-menu-btn">
                    <i class="fa fa-fw fa-bars"></i>
                </button>
            </div>

            <div class="d-flex" style="float: right">
                <div class="dropdown d-none d-lg-inline-block ms-1">
                    <a href="<?php echo APP_URL;?>" target="_blank">
                        <button type="button" class="btn header-item noti-icon waves-effect">
                            <i class="bx bx-globe"></i>
                        </button>
                    </a>
                </div>
                <!--
                <div class="dropdown d-none d-lg-inline-block ms-1">
                    <button type="button" class="btn header-item noti-icon waves-effect" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="bx bx-customize"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                        <div class="px-lg-2">
                            <div class="row g-0">
                                <div class="col">
                                    <a class="dropdown-icon-item" href="#">
                                        <img src="assets/images/brands/github.png" alt="Github">
                                        <span>GitHub</span>
                                    </a>
                                </div>
                                <div class="col">
                                    <a class="dropdown-icon-item" href="#">
                                        <img src="assets/images/brands/bitbucket.png" alt="bitbucket">
                                        <span>Bitbucket</span>
                                    </a>
                                </div>
                                <div class="col">
                                    <a class="dropdown-icon-item" href="#">
                                        <img src="assets/images/brands/dribbble.png" alt="dribbble">
                                        <span>Dribbble</span>
                                    </a>
                                </div>
                            </div>

                            <div class="row g-0">
                                <div class="col">
                                    <a class="dropdown-icon-item" href="#">
                                        <img src="assets/images/brands/dropbox.png" alt="dropbox">
                                        <span>Dropbox</span>
                                    </a>
                                </div>
                                <div class="col">
                                    <a class="dropdown-icon-item" href="#">
                                        <img src="assets/images/brands/mail_chimp.png" alt="mail_chimp">
                                        <span>Mail Chimp</span>
                                    </a>
                                </div>
                                <div class="col">
                                    <a class="dropdown-icon-item" href="#">
                                        <img src="assets/images/brands/slack.png" alt="slack">
                                        <span>Slack</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                -->
                <div class="dropdown d-none d-lg-inline-block ms-1">
                    <button type="button" class="btn header-item noti-icon waves-effect" data-bs-toggle="fullscreen">
                        <i class="bx bx-fullscreen"></i>
                    </button>
                </div>
                <!--
                <div class="dropdown d-inline-block">
                    <button type="button" class="btn header-item noti-icon waves-effect" id="page-header-notifications-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="bx bx-bell bx-tada"></i>
                        <span class="badge bg-danger rounded-pill">3</span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0" aria-labelledby="page-header-notifications-dropdown" style="">
                        <div class="p-3">
                            <div class="row align-items-center">
                                <div class="col">
                                    <h6 class="m-0" key="t-notifications"> Notifications </h6>
                                </div>
                                <div class="col-auto">
                                    <a href="#!" class="small" key="t-view-all"> View All</a>
                                </div>
                            </div>
                        </div>
                        <div data-simplebar="init" style="max-height: 230px;">
                            <div class="simplebar-wrapper" style="margin: 0px;">
                                <div class="simplebar-height-auto-observer-wrapper">
                                    <div class="simplebar-height-auto-observer"></div>
                                </div>
                                <div class="simplebar-mask">
                                    <div class="simplebar-offset" style="right: 0px; bottom: 0px;"><div class="simplebar-content-wrapper" style="height: auto; overflow: hidden;">
                                            <div class="simplebar-content" style="padding: 0px;">
                                            <a href="javascript: void(0);" class="text-reset notification-item">
                                                <div class="d-flex">
                                                    <div class="avatar-xs me-3">
                                                        <span class="avatar-title bg-primary rounded-circle font-size-16">
                                                            <i class="bx bx-cart"></i>
                                                        </span>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <h6 class="mb-1" key="t-your-order">Your order is placed</h6>
                                                        <div class="font-size-12 text-muted">
                                                            <p class="mb-1" key="t-grammer">If several languages coalesce the grammar</p>
                                                            <p class="mb-0"><i class="mdi mdi-clock-outline"></i> <span key="t-min-ago">3 min ago</span></p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                            <a href="javascript: void(0);" class="text-reset notification-item">
                                                <div class="d-flex">
                                                    <img src="assets/images/users/avatar-3.jpg" class="me-3 rounded-circle avatar-xs" alt="user-pic">
                                                    <div class="flex-grow-1">
                                                        <h6 class="mb-1">James Lemire</h6>
                                                        <div class="font-size-12 text-muted">
                                                            <p class="mb-1" key="t-simplified">It will seem like simplified English.</p>
                                                            <p class="mb-0"><i class="mdi mdi-clock-outline"></i> <span key="t-hours-ago">1 hours ago</span></p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                            <a href="javascript: void(0);" class="text-reset notification-item">
                                                <div class="d-flex">
                                                    <div class="avatar-xs me-3">
                                            <span class="avatar-title bg-success rounded-circle font-size-16">
                                                <i class="bx bx-badge-check"></i>
                                            </span>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <h6 class="mb-1" key="t-shipped">Your item is shipped</h6>
                                                        <div class="font-size-12 text-muted">
                                                            <p class="mb-1" key="t-grammer">If several languages coalesce the grammar</p>
                                                            <p class="mb-0"><i class="mdi mdi-clock-outline"></i> <span key="t-min-ago">3 min ago</span></p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>

                                            <a href="javascript: void(0);" class="text-reset notification-item">
                                                <div class="d-flex">
                                                    <img src="assets/images/users/avatar-4.jpg" class="me-3 rounded-circle avatar-xs" alt="user-pic">
                                                    <div class="flex-grow-1">
                                                        <h6 class="mb-1">Salena Layfield</h6>
                                                        <div class="font-size-12 text-muted">
                                                            <p class="mb-1" key="t-occidental">As a skeptical Cambridge friend of mine occidental.</p>
                                                            <p class="mb-0"><i class="mdi mdi-clock-outline"></i> <span key="t-hours-ago">1 hours ago</span></p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="simplebar-placeholder" style="width: 0px; height: 0px;"></div>
                            </div>
                            <div class="simplebar-track simplebar-horizontal" style="visibility: hidden;">
                                <div class="simplebar-scrollbar" style="transform: translate3d(0px, 0px, 0px); display: none;"></div>
                            </div>
                            <div class="simplebar-track simplebar-vertical" style="visibility: hidden;">
                                <div class="simplebar-scrollbar" style="transform: translate3d(0px, 0px, 0px); display: none; height: 136px;"></div>
                            </div>
                        </div>
                        <div class="p-2 border-top d-grid">
                            <a class="btn btn-sm btn-link font-size-14 text-center" href="javascript:void(0)">
                                <i class="mdi mdi-arrow-right-circle me-1"></i> <span key="t-view-more">View More..</span>
                            </a>
                        </div>
                    </div>
                </div>
                -->
                <div class="dropdown d-inline-block">
                    <button type="button" class="btn header-item waves-effect" id="page-header-user-dropdown"
                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <img class="rounded-circle header-profile-user" src="<?php echo getThumb($userInfo['avatar'],100,100,2);?>">
                        <span class="d-none d-xl-inline-block ms-1" ><?php echo $userInfo['real_name']?$userInfo['real_name']:$userInfo['user_name'];?></span>
                        <i class="mdi mdi-chevron-down d-none d-xl-inline-block"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <!-- item-->
                        <a class="dropdown-item" href="<?php echo Yii::$app->controller->createRealUrl(['admin/default/myinfo']);?>" target="mainiframe"><i class="bx bx-user font-size-16 align-middle me-1"></i> <span key="t-profile">个人资料</span></a>
                        <a class="dropdown-item d-block" href="<?php echo Yii::$app->controller->createRealUrl(['admin/default/changepwd']);?>" target="mainiframe"><i class="bx bx-wrench font-size-16 align-middle me-1"></i> <span key="t-settings">修改密码</span></a>

                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item text-danger" href="<?php echo Yii::$app->controller->createRealUrl(['admin/default/logout']);?>"><i class="bx bx-power-off font-size-16 align-middle me-1 text-danger"></i>
                            <span key="t-logout">退出</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- ========== Left Sidebar Start ========== -->
    <div class="vertical-menu">
        <div data-simplebar class="h-100">
        <!--- Sidemenu -->
            <div id="sidebar-menu">
            <!-- Left Menu Start -->
                 <ul class="metismenu list-unstyled" id="side-menu">
                    <?php if(is_array(Yii::$app->controller->resourceBlock))foreach(Yii::$app->controller->resourceBlock as $key=>$title){?>
                    <?php if(in_array($key,$haveBlock)){?>
                    <li class="menu-title"><?php echo $title;?></li>
                    <?php }?>
                    <?php if(is_array($resourceList))foreach($resourceList as $resource){
                          if($resource['block']!=$key||!empty($resource['parent_hash']))continue;
                    ?>
                    <?php if(empty($resource['menuSonList'])){?>
                    <li>
                        <a href="<?php echo Yii::$app->controller->createRealUrl([$resource['module'].'/'.$resource['controller'].'/'.$resource['action']]);?>" class="waves-effect" target="mainiframe">
                            <i class="<?php echo $resource['icon_class'];?>"></i>
                            <span><?php echo Yii::t('resource',$resource['name']);?></span>
                        </a>
                    </li>
                    <?php }else{ ?>
                    <li>
                        <a href="javascript: void(0);" class="has-arrow waves-effect">
                            <i class="<?php echo $resource['icon_class'];?>"></i>
                            <span><?php echo Yii::t('resource',$resource['name']);?></span>
                        </a>
                        <?php if(!empty($resource['menuSonList'])){?>
                        <ul class="sub-menu" aria-expanded="true">
                            <?php
                                foreach($resource['menuSonList'] as $sonResource){
                                    if(empty($sonResource['menuSonList'])){

                            ?>
                            <li><a href="<?php echo Yii::$app->controller->createRealUrl([$sonResource['module'].'/'.$sonResource['controller'].'/'.$sonResource['action']]);?>" target="mainiframe"><?php echo Yii::t('resource',$sonResource['name']);?></a></li>
                            <?php }else{?>
                            <li>
                                <a href="javascript: void(0);" class="has-arrow" ><?php echo Yii::t('resource',$sonResource['name']);?></a>
                                <ul class="sub-menu" aria-expanded="true">
                                    <?php foreach($sonResource['menuSonList'] as $lastSonResource){?>
                                    <li><a href="<?php echo Yii::$app->controller->createRealUrl([$lastSonResource['module'].'/'.$lastSonResource['controller'].'/'.$lastSonResource['action']]);?>"  target="mainiframe"><?php echo Yii::t('resource',$lastSonResource['name']);?></a></li>
                                    <?php }?>
                                </ul>
                            </li>
                           <?php }} ?>
                        </ul>
                        <?php }?>
                    </li>
                    <?php }}?>
                    <?php }?>
                </ul>
            </div>
        <!-- Sidebar -->
        </div>
    </div>
    <!-- Left Sidebar End -->
    <div class="main-content" style="padding:0;" >
        <div class="page-content" style="padding:0;">
            <iframe src="<?php echo $defaultUrl;?>" id="mainiframe"  name="mainiframe" frameborder="0" scrolling="auto" style="width: 100%;padding:0;margin:0;" ></iframe>
        </div>
    </div>
</div>
<!-- JAVASCRIPT -->
<script src="<?php echo $assetsUrl;?>/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo $assetsUrl;?>/libs/metismenu/metisMenu.min.js"></script>
<script src="<?php echo $assetsUrl;?>/libs/simplebar/simplebar.min.js"></script>
<script src="<?php echo $assetsUrl;?>/libs/node-waves/waves.min.js"></script>
<!-- dashboard init -->
<!-- App js -->
<script src="<?php echo $assetsUrl;?>/js/app.js"></script>
<script src="<?php echo $assetsUrl;?>/js/admin.js"></script>
<script>
function changeFrameHeight(){
    var ifm= document.getElementById("mainiframe");
    ifm.height=document.documentElement.clientHeight-$("#page-topbar").height();
    $(".page-content").css("padding-top",$("#page-topbar").height());
}
window.onresize=function(){ changeFrameHeight();}
$(function(){changeFrameHeight();});
</script>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
