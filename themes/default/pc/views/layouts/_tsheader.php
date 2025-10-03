<?php
use app\common\components\SiteUrl;
?>
<div id="header" class="header">
    <div class="contain cc">
        <ul class="nav clear fl">
            <?php
            if(is_array(Yii::$app->controller->navList))foreach(Yii::$app->controller->navList as $k=>$nav){
                if($nav['is_dropdown']&&$nav['dropdown_level']==1){
            ?>
            <li class="<?php if(count($nav['childs'])>10){?> docs <?php }else{ ?> course <?php }?> updown" data-key="<?php echo $k;?>">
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
            <li class="all updown" data-key="<?php echo $k;?>">
                <a href="javascript:;" ><?php echo $nav['title'];?><span class="iconfont choose"></span></a>
                <div class="drop-down" <?php if($nav['width']>0){?> style="width:<?php echo $nav['width'];?>px"  <?php }?>>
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
                               <?php } ?>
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
        <ul class="menu clear fr">
            <?php  if(!Yii::$app->controller->module->docconfig['forbidden_upload']){ ?>
            <li class="uplode">
                <a href="<?php echo SiteUrl::upload();?>" ><span class="iconfont uplode-icon"></span>上传<?php echo Yii::$app->controller->module->docconfig['docname']; ?></a>
            </li>
            <?php }?>
            <?php  if(Yii::$app->controller->module->baseconfig['open_vip']){ ?>
            <li class="joinv">
                <a href="<?php echo SiteUrl::vip();?>" ><span class="iconfont joinv-icon"></span><?php echo Yii::$app->controller->userInfo['vip_name']?Yii::$app->controller->userInfo['vip_name']:'加入'.Yii::$app->controller->module->baseconfig['viptit'];?></a>
            </li>
            <?php }?>
            <?php if(Yii::$app->controller->hasLogined()){?>
            <li class="dropdown member">
                <a href="javascript:;" class="login" >
                    <div class="login1">
                        <img class="rounded-circle header-profile-user" src="<?php echo Yii::$app->controller->makeAvatar(Yii::$app->controller->userInfo['avatar'],120,120);?>">
                        <span class="username" style="max-width:65px;"><?php echo str_cut(Yii::$app->controller->userInfo['nick_name'],0,5,'.');?></span>
                        <span class="iconfont choose"></span>
                    </div>
                </a>
                <div class="drop-down">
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
                                    <?php if(Yii::$app->controller->userInfo['msgcount']){?>
                                    <i class="numb">
                                        <?php echo Yii::$app->controller->userInfo['msgcount'];?>
                                    </i>
                                    <?php }?>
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
            </li>
            <?php }else{ ?>
            <li class="member">
                <div class="login">
                    <a class="login_btn poplogin" href="javascript:;"><span class="iconfont icon-user-line
"></span>登录</a>
                    <!--<a class="split_btn" href="javascript:;" ></a>
                    <a class="reg_btn"   href="<?php /*echo SiteUrl::register();*/?>">注册</a>-->
                </div>
            </li>
            <?php }?>
        </ul>
    </div>
</div>
