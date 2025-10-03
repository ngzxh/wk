<?php
use app\common\components\SiteUrl;
?>
<header id="page-topbar">
    <div class="navbar-header wd12" id="header">
        <div class="d-flex">
            <div class="navbar-brand-box">
                <a href="<?php echo SiteUrl::home();?>" class="logo">
                    <img src="<?php echo getFileUrl(Yii::$app->controller->module->imageconfig['logo']);?>"  height="26">
                </a>
            </div>
            <ul class="nav">
                <?php
                if(is_array(Yii::$app->controller->navList))foreach(Yii::$app->controller->navList as $k=>$nav){
                        if($nav['is_dropdown']&&$nav['dropdown_level']==1){
                ?>
                <li class="<?php if(count($nav['childs'])>10){?> docs <?php }else{ ?> course <?php }?> updown" data-key="<?php echo ($k+1);?>">
                    <a href="javascript:;" ><?php echo $nav['title'];?><span class="iconfont choose"></span></a>
                    <div class="drop-down" <?php if($nav['width']>0){?> style="width:<?php echo $nav['width'];?>px"  <?php }?>>
                        <div class="iconfont icon-triangle"></div>
                        <div class="panel">
                            <ul class="list">
                                <?php if(is_array($nav['childs']))foreach($nav['childs'] as $childNav){?>
                                <li>
                                    <a href="<?php echo $childNav['url'];?>"  target="<?php echo $childNav['blank']?'_blank':'_self';?>"><?php echo $childNav['title'];?></a>
                                </li>
                                <?php }?>
                            </ul>
                        </div>
                    </div>
                </li>
               <?php }else if($nav['is_dropdown']&&$nav['dropdown_level']==2){ ?>
                <li class="all updown" data-key="<?php echo ($k+1);?>">
                    <a href="javascript:;" ><?php echo $nav['title'];?> <span class="iconfont choose"></span></a>
                    <div class="drop-down"  <?php if($nav['width']>0){?> style="width:<?php echo $nav['width'];?>px"  <?php }?>>
                        <div class="iconfont icon-triangle"></div>
                        <div class="panel bueatiScroll">
                            <?php if(is_array($nav['childs']))foreach($nav['childs'] as $childNav){?>
                            <dl class="tool">
                                <dt><?php echo $childNav['title'];?></dt>
                                <dd>
                                    <?php if(!empty($childNav['childs'])&&is_array($childNav['childs'])){foreach($childNav['childs'] as $secNav){?>
                                    <a href="<?php echo $secNav['url'];?>" target="<?php echo $secNav['blank']?'_blank':'_self';?>" ><?php echo $secNav['title'];?></a>
                                    <?php }}else{ ?>
                                    <a href="<?php echo $childNav['url'];?>" target="<?php echo $childNav['blank']?'_blank':'_self';?>" ><?php echo $childNav['title'];?></a>
                                    <?php }?>
                                </dd>
                            </dl>
                           <?php }?>
                        </div>
                    </div>
                </li>
               <?php }else{?>
                <li>
                    <a href="<?php echo $nav['url'];?>" target="<?php echo $nav['blank']?'_blank':'_self';?>"><?php if($nav['iconfont']){?><span class="<?php echo $nav['iconfont'];?>"></span><?php }?><?php echo $nav['title'];?></a>
                </li>
                <?php }}?>
            </ul>
            <!-- App Search-->
            <form class="app-search d-lg-block" action="<?php echo SiteUrl::searchSwitch();?>" method="get"  id="searchform">
                <div class="position-relative">
                    <input type="hidden" name="model_id" value="<?php echo getSysconfigValue('default_search_model');?>">
                    <input  type="text"  name="keywords" class="form-control" autocomplete="off" placeholder="输入关键词">
                    <span class="bx bx-search-alt"   onclick="if($(this).siblings('input[name=keywords]').val()==''){message('请输入关键词');return;}$(this).parents('#searchform')[0].submit();"></span>
                </div>
            </form>
        </div>
        <div class="d-flex menu cc">
            <ul>
                <?php
                    if(!Yii::$app->controller->module->docconfig['forbidden_upload']){
                ?>
                <li class="uplode">
                    <a href="<?php echo SiteUrl::upload();?>" ><span class="iconfont uplode-icon"></span>上传<?php echo Yii::$app->controller->module->docconfig['docname']; ?></a>
                </li>
                <?php }?>
                <?php  if(Yii::$app->controller->module->baseconfig['open_vip']){ ?>
                <li class="joinv">
                    <a href="<?php echo SiteUrl::vip();?>">
                        <span class="iconfont joinv-icon"></span>
                        <?php echo Yii::$app->controller->userInfo['vip_name']?Yii::$app->controller->userInfo['vip_name']:'加入'.Yii::$app->controller->module->baseconfig['viptit'];?>
                    </a>
                </li>
                <?php }?>
            </ul>
            <div class="dropdown member">
                <a href="javascript:;" class="login" >
                    <div class="login1">
                        <img class="rounded-circle header-profile-user" src="<?php echo Yii::$app->controller->makeAvatar(Yii::$app->controller->userInfo['avatar'],120,120);?>">
                        <span class="username"><?php echo Yii::$app->controller->userInfo['nick_name'];?></span>
                        <span class="iconfont choose"></span>
                    </div>
                </a>
                <div class="dropdown-menu drop-down">
                    <div class="iconfont icon-triangle"></div>
                    <div class="panel">
                        <ul class="newtip">
                            <li>
                                <a href="<?php echo SiteUrl::ucenter();?>" >
                                    <span class="iconfont icon-shezhi1"></span>
                                    <span class="tipdec">用户中心</span>
                                </a>
                            </li>
                            <li>
                                <a  href="<?php echo SiteUrl::mymsg();?>" >
                                    <span class="iconfont icon-xiaoxi4"></span>
                                    <span class="tipdec">我的消息</span>
                                    <?php if(Yii::$app->controller->userInfo['msgcount']){?><i class="numb"><?php echo Yii::$app->controller->userInfo['msgcount'];?></i><?php }?>
                                </a>
                            </li>
                            <li>
                                <a class="logout" href="javascript:;">
                                    <span class="iconfont icon-tuichu-"></span>
                                    <span class="tipdec">退出登录</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>