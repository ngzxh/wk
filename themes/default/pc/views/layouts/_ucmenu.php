<?php
use app\common\components\SiteUrl;
?>
<div class="vertical-menu">
    <div data-simplebar class="h-100">
        <!--- Sidemenu -->
        <div id="sidebar-menu">
            <!-- Left Menu Start -->
            <ul class="metismenu list-unstyled" id="side-menu">
                <li class="menu-logo">
                    <div class="uc-avatar">
                        <img class="rounded-circle usertou" src="<?php echo Yii::$app->controller->makeAvatar(Yii::$app->controller->userInfo['avatar'],120,120);?>">
                        <span class="usename"><?php echo Yii::$app->controller->userInfo['nick_name'];?></span>
                    </div>
                    <?php
                        if(!Yii::$app->controller->module->docconfig['forbidden_upload']&&Yii::$app->controller->userInfo['open_upload']){
                    ?>
                    <a class="uplod" href="<?php echo SiteUrl::upload();?>" >
                        <span class="iconfont icon-yunshangchuan1"></span><span>上传<?php echo Yii::$app->controller->module->docconfig['docname']; ?></span>
                    </a>
                    <?php }else{?>
                    <div style="margin-bottom: 10px;"></div>
                    <?php }?>
                </li>
                <li>
                    <a href="<?php echo SiteUrl::ucenter();?>" class="waves-effect <?php if(Yii::$app->controller->controllerName=='default'&&Yii::$app->controller->actionName=='index'){?> mm-active <?php }?>">
                        <i class="iconfont icon-zhuye2"></i>
                        <span >我的首页</span>
                    </a>
                </li>
                <?php if(Yii::$app->controller->userInfo['open_upload']){?>
                <li <?php if(Yii::$app->controller->controllerName=='writer'&&in_array(Yii::$app->controller->actionName,array('index'))){?> class="mm-active"   <?php }?>>
                    <a href="javascript: void(0);" class="has-arrow waves-effect ">
                        <i class="iconfont icon-flow-Mark"></i>
                        <span key="t-layouts">创作中心</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="true">
                        <li class="waves-effect <?php if(Yii::$app->controller->controllerName=='writer'&&Yii::$app->controller->actionName=='index'){ ?> mm-active <?php } ?>">
                            <a href="<?php echo SiteUrl::writerindex();?>" key="t-default"  >创作首页</a>
                        </li>
                        <li class="waves-effect <?php if(Yii::$app->controller->controllerName=='writer'&&Yii::$app->controller->actionName=='myupload'){ ?> mm-active <?php } ?>">
                            <a href="<?php echo SiteUrl::myupload();?>" key="t-default"  >最新上传</a>
                        </li>
                        <li class="waves-effect <?php if(Yii::$app->controller->controllerName=='writer'&&Yii::$app->controller->actionName=='mydoc'){ ?> mm-active <?php } ?>">
                            <a href="<?php echo SiteUrl::mydoc();?>" key="t-default"  >管理<?php echo Yii::$app->controller->module->docconfig['docname']; ?></a>
                        </li>
                        <li class="waves-effect <?php if(Yii::$app->controller->controllerName=='writer'&&Yii::$app->controller->actionName=='mysales'){ ?> mm-active <?php } ?>">
                            <a href="<?php echo SiteUrl::mysales();?>" key="t-default"  >最新出售</a>
                        </li>
                    </ul>
                </li>
                <?php }?>
                <li>
                    <a href="<?php echo SiteUrl::docpaylog();?>" class="waves-effect <?php if(Yii::$app->controller->actionName=='docpaylog'){?> mm-active <?php }?>">
                        <i class="iconfont icon-xiazai20"></i>
                        <span>我的下载</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo SiteUrl::myfavorite();?>" class="waves-effect <?php if(Yii::$app->controller->actionName=='myfavorite'){?> mm-active <?php }?>">
                        <i class="iconfont icon-shoucang4"></i>
                        <span>我的收藏</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo SiteUrl::myhistory();?>" class="waves-effect <?php if(Yii::$app->controller->actionName=='myhistory'){?> mm-active <?php }?>">
                        <i class="iconfont icon-zuji8"></i>
                        <span>我的足迹</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo SiteUrl::myfocus();?>" class="waves-effect <?php if(Yii::$app->controller->actionName=='myfocus'){?> mm-active <?php }?>">
                        <i class="iconfont icon-guanzhu"></i>
                        <span>我的关注</span>
                    </a>
                </li>

                <li <?php if(in_array(Yii::$app->controller->actionName,array('coinrecharge','coinlog','setbank','withdraw','duivip'))){?> class="mm-active"   <?php }?>>
                    <a href="javascript: void(0);" class="has-arrow waves-effect ">
                        <i class="iconfont icon-qianbao3"></i>
                        <span key="t-layouts">我的钱包</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="true">
                        <li class="waves-effect <?php if(Yii::$app->controller->actionName=='coinrecharge'){?>mm-active <?php }?>">
                            <a href="<?php echo SiteUrl::coincharge();?>" key="t-default"  ><?php echo Yii::$app->controller->module->coinconfig['coin_name'];?>充值</a>
                        </li>
                        <li  class="waves-effect <?php if(Yii::$app->controller->actionName=='coinlog'){?>mm-active <?php }?>">
                            <a href="<?php echo SiteUrl::coinlog();?>" key="t-default" ><?php echo Yii::$app->controller->module->coinconfig['coin_name'];?>明细</a>
                        </li>
                        <li  class="waves-effect <?php if(Yii::$app->controller->actionName=='duivip'){?>mm-active <?php }?>">
                            <a href="<?php echo SiteUrl::duivip();?>" key="t-default" >兑换<?php echo Yii::$app->controller->module->baseconfig['viptit'];?></a>
                        </li>
                        <li  class="waves-effect <?php if(Yii::$app->controller->actionName=='setbank'){?>mm-active <?php }?>">
                            <a href="<?php echo SiteUrl::setbank(1);?>" key="t-default" >提现账户</a>
                        </li>
                        <li  class="waves-effect <?php if(Yii::$app->controller->actionName=='withdraw'){?>mm-active <?php }?>">
                            <a href="<?php echo SiteUrl::withdraw();?>" key="t-default" >申请提现</a>
                        </li>

                    </ul>
                </li>
                <?php if(Yii::$app->controller->module->docconfig['paperdoc']||Yii::$app->controller->module->shoppingconfig['open']){?>
                <li <?php if(in_array(Yii::$app->controller->actionName,array('myaddress','myorder'))){?> class="mm-active"   <?php }?>>
                    <a href="javascript: void(0);" class="has-arrow waves-effect ">
                        <i class="iconfont icon-dingdan2"></i>
                        <span key="t-layouts">我的订单</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="true">
                        <li class="waves-effect <?php if(Yii::$app->controller->actionName=='myaddress'){?> mm-active <?php }?>">
                            <a href="<?php echo SiteUrl::myaddress();?>" key="t-default"  >收货地址</a>
                        </li>
                        <li  class="waves-effect <?php if(Yii::$app->controller->actionName=='myorder'){?>mm-active <?php }?>">
                            <a href="<?php echo SiteUrl::myorder();?>">我的订单</a>
                        </li>
                    </ul>
                </li>
                <?php }else{ ?>
                <li>
                    <a href="<?php echo SiteUrl::myorder();?>" class="waves-effect <?php if(Yii::$app->controller->actionName=='myorder'){?> mm-active <?php }?>">
                        <i class="iconfont icon-dingdan2"></i>
                        <span>购买记录</span>
                    </a>
                </li>
                <?php }?>
                <?php if(Yii::$app->controller->module->commissionconfig['on']){ ?>
                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="iconfont icon-shichangtuiguang-"></i>
                        <span key="t-layouts">我的分销<small class="icon-zhuan">赚</small></span>
                    </a>
                    <ul class="sub-menu" aria-expanded="true">
                        <li class="waves-effect <?php if(Yii::$app->controller->controllerName=='commission'&&Yii::$app->controller->actionName=='index'){ ?> mm-active <?php }?>">
                            <a href="<?php echo SiteUrl::mycommission();?>">分销中心</a>
                        </li>
                        <li class="waves-effect <?php if(Yii::$app->controller->controllerName=='commission'&&Yii::$app->controller->actionName=='team'){ ?> mm-active <?php }?>">
                            <a href="<?php echo SiteUrl::commissionteam();?>">我的团队</a>
                        </li>
                        <li class="waves-effect <?php if(Yii::$app->controller->controllerName=='commission'&&Yii::$app->controller->actionName=='orders'){ ?> mm-active <?php }?>">
                            <a href="<?php echo SiteUrl::commissionorders();?>" >分销订单</a>
                        </li>
                        <!--<li>
                            <a href="<?php /*echo SiteUrl::commissionlogs();*/?>" >财务明细</a>
                        </li>-->
                    </ul>
                </li>
                <?php }?>
                <li>
                    <a href="<?php echo SiteUrl::myinvite();?>" class="waves-effect <?php if(Yii::$app->controller->actionName=='myinvite'){?> mm-active <?php }?>">
                        <i class="iconfont icon-guanzhu3"></i>
                        <span>邀请奖励</span>
                    </a>
                </li>
                <li <?php if(in_array(Yii::$app->controller->actionName,array('account','centindex','certuser','certorg'))){?> class="mm-active"   <?php }?>>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="iconfont icon-shezhi11"></i>
                        <span key="t-layouts">我的账号</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="<?php echo in_array(Yii::$app->controller->actionName,array('account','centindex','certuser','certorg'))?'true':'false';?>">
                        <li class="waves-effect <?php if(Yii::$app->controller->actionName=='account'&&Yii::$app->request->get('tab')=='1'){?> mm-active <?php }?>">
                            <a href="<?php echo SiteUrl::myaccount();?>" key="t-default">账号设置</a>
                        </li>
                        <li class="waves-effect <?php if(Yii::$app->controller->actionName=='account'&&Yii::$app->request->get('tab')=='2'){?> mm-active <?php }?>">
                            <a href="<?php echo SiteUrl::myaccount(2);?>" key="t-default">修改密码</a>
                        </li>
                        <li class="waves-effect <?php if(Yii::$app->controller->actionName=='account'&&Yii::$app->request->get('tab')=='3'){?> mm-active <?php }?>" >
                            <a href="<?php echo SiteUrl::myaccount(3);?>" key="t-default">账号绑定</a>
                        </li>
                        <?php
                            if(Yii::$app->controller->module->baseconfig['open_cert']){
                        ?>
                        <li class="waves-effect <?php if(in_array(Yii::$app->controller->actionName,array('centindex','certuser','certorg'))){?> mm-active <?php }?>" >
                            <a href="<?php echo SiteUrl::certindex();?>" key="t-default">实名认证</a>
                        </li>
                        <?php }?>
                    </ul>
                </li>
                <li>
                    <a href="<?php echo SiteUrl::mymsg();?>" class="waves-effect <?php if(Yii::$app->controller->actionName=='mymsg'){?> mm-active <?php }?>" aria-expanded="false">
                        <i class="iconfont icon-xiaoxi13"></i>
                        <?php if(Yii::$app->controller->userInfo['msgcount']){?>
                        <span class="badge rounded-pill bg-danger float-end"><?php echo Yii::$app->controller->userInfo['msgcount'];?></span>
                        <?php }?>
                        <span key="t-forms">我的消息</span>
                    </a>
                </li>
            </ul>
        </div>
        <!-- Sidebar -->
    </div>
</div>