<?php
use app\assets\PcAsset;
use app\common\components\SiteUrl;
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
?>
<div class="guarantee ketuijg radius">
    <div class="rank_box">
        <div class="hd1 title flexbetwen">
            <h3><a href="javascript:;" >推荐作者</a></h3>
        </div>
        <ul class="wenlist list">
            <?php foreach($userList as $user){?>
            <li class="flexbetwen">
                <a <?php echo Yii::$app->controller->getUpage($user->user_id,$user->open_home);?> class="flexstart" >
                    <img class="wenimg" src="<?php echo Yii::$app->controller->makeAvatar(Yii::$app->controller->getOwneravatar($user->user_id,$user->avatar),200,200);?>" >
                    <div class="titb">
                        <div class="titp"><?php echo str_cut(Yii::$app->controller->getOwnername($user->user_id,$user->nick_name),0,7);?></div>
                        <div class="tittag">
                            <span><?php echo Yii::$app->controller->module->docconfig['docname'];?> <?php echo $user->detail['doc_num'];?></span>
                            <span>粉丝 <?php echo $user->detail['fans_num'];?></span>
                        </div>
                    </div>
                </a>
                <a href="javascript:;" title="关注"  class="shegbtn1 iconfont icon-tianjia1 dofavor favorself <?php if(Yii::$app->controller->checkFavor($user->shortTableName(),$user->user_id)){ ?> on <?php }?>" data-table_name="<?php echo $user->shortTableName();?>" data-id="<?php echo $user->user_id;?>"  data-tips="关注"></a>
            </li>
            <?php }?>
        </ul>
    </div>
</div>