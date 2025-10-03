<?php
use app\assets\PcAsset;
use app\common\components\SiteUrl;
use app\modules\doc\models\DocReal;
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
?>
<style>
    .viewcon .auth .hotlist li .cover{justify-content: center;align-items: center;display: flex;border:1px solid #eee;border-radius: 8px;}
    .viewcon .auth .hotlist li .cover img{height: auto !important;}
</style>
<div class="guarantee">
    <div class="hd1 title flexbetwen">
        <h3>作者详情</h3>
        <?php if($userInfo['open_home']){?>
        <div class="more">
            <a <?php echo Yii::$app->controller->getUpage($userInfo['user_id'],$userInfo['open_home']);?>>Ta的主页<i class="iconfont icon-right-line"></i></a>
        </div>
        <?php }?>
    </div>
    <ul class="wenlist list">
        <li class="flexbetwen">
            <a <?php echo Yii::$app->controller->getUpage($userInfo['user_id'],$userInfo['open_home']);?> class="flexstart" >
                <img class="wenimg " src="<?php echo Yii::$app->controller->makeAvatar(Yii::$app->controller->getOwneravatar($userInfo['user_id'],$userInfo['avatar']),200,200);?>" >
                <div class="titb">
                    <div class="row acenter">
                        <div class="fontS18"><?php echo str_cut(Yii::$app->controller->getOwnername($userInfo['user_id'],$userInfo['nick_name']),0,5,'..');?></div>
                        <?php if($userInfo['cert_3']||$userInfo['cert_4']){?>
                        <div class="carda ml8" title="<?php echo $userInfo['cert_4']?$userInfo['cert_4_name']:$userInfo['cert_3_name'];?>"></div>
                        <?php }?>
                        <?php if($userInfo['org_vip_name']||$userInfo['vip_name']){?>
                        <span class="ml8 member-Normal" title="<?php echo $userInfo['org_vip_name']?$userInfo['org_vip_name']:$userInfo['vip_name'];?>" style="display:none"></span>
                        <?php }?>
                        <span class="level-other level-small ml8" title="<?php echo $userInfo['group_level_name'];?>"><?php echo $userInfo['group_level_name'];?></span>
                    </div>
                    <div class="tittag">
                        <span><?php echo Yii::$app->controller->module->docconfig['docname'];?> <b><?php echo $userInfo['doc_num'];?></b></span>
                        <span>粉丝 <b><?php echo $userInfo['fans_num'];?></b></span>
                    </div>
                </div>
            </a>
            <a href="javascript:;" title="关注"  class="shegbtn1 iconfont icon-tianjia1 dofavor favorself <?php if(Yii::$app->controller->checkFavor($doc->user->shortTableName(),$doc->user->user_id)){ ?> on <?php }?>" data-table_name="<?php echo $doc->user->shortTableName();?>" data-id="<?php echo $doc->user->user_id;?>"  data-tips="关注"></a>
        </li>
    </ul>
    <?php if(!empty($recDocList)){?>
    <ul class="hotlist">
        <?php foreach($recDocList as $recDoc){
                if(Yii::$app->controller->module->docconfig['hidecoin']||Yii::$app->controller->module->docconfig['hidedowns']){
        ?>
        <li>
            <a href="<?php echo SiteUrl::docDetail($recDoc->id);?>" class="flexbetwen" title="<?php echo $recDoc->title;?>" target="_blank">
                <div class="hottit" style="height:65px;overflow: hidden;">
                    <strong class="title1" style="-webkit-line-clamp: 2 !important;"><?php echo str_cut($recDoc->title,0,25,'');?></strong>
                </div>
                <div class="cover">
                    <img class="pic" src="<?php echo Yii::$app->controller->makeThumb($recDoc->thumb,320,362);?>" >
                </div>
            </a>
        </li>
        <?php }else{ ?>
        <li>
            <a href="<?php echo SiteUrl::docDetail($recDoc->id);?>" class="flexbetwen" title="<?php echo $recDoc->title;?>" target="_blank">
                <div class="hottit">
                    <strong class="title1"><?php echo $recDoc->title;?></strong>
                    <div class="itemdesc">
                        <?php echo DocReal::getColorShowPrice($doc->coin_price);?><span><?php echo DocReal::getDocDowns($recDoc->downs);?>人下载</span>
                    </div>
                </div>
                <div class="cover">
                    <img class="pic" src="<?php echo Yii::$app->controller->makeThumb($recDoc->thumb,320,362);?>" >
                </div>
            </a>
        </li>
        <?php }} ?>
    </ul>
    <?php }?>
</div>
