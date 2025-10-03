<?php
use app\assets\PcAsset;
use app\modules\doc\models\DocReal;
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
?>
<div class="flexstart">
    <div class="title"><h1><?php echo $doc->title;?></h1>
        <?php if($doc->ext){ ?>
        <img class="icog"  src="<?php echo $assetsUrl;?>/images/icon/s-<?php echo DocReal::getExtImgName($doc->ext);?>.png"/>
        <?php }?>
        <?php if($doc->is_original){ ?><div class="good-label yuan ml5 shrink">原创</div><?php }?>
        <?php if($doc->is_elected){ ?><div class="good-label ml5 shrink">精品</div><?php }?>
        <?php if($doc->is_vip||$doc->vip_free||$doc->is_free){?>
        <div class="good-label vip ml5 shrink"><?php echo DocReal::getVipTit($doc->is_vip,$doc->vip_free,$doc->is_free,$doc->coin_price);?></div>
        <?php }?>
    </div>
</div>
<div class="ttag flexbetwen">
    <div class="infos flexstart">
        <?php if($doc->stars>0&&!Yii::$app->controller->module->docconfig['hidestars']){ ?>
        <span><em class="iconfont icon-alreadystar"></em><?php echo number_format($doc->stars,1);?></span>
        <?php }?>
        <?php if($doc->user&&!Yii::$app->controller->module->docconfig['hideownernick']){?>
        <a  <?php echo Yii::$app->controller->getUpage($doc->user->user_id,$doc->user->open_home);?>>
            <span>
                <em class="iconfont icon-wode3"></em>
                <?php echo Yii::$app->controller->getOwnername($doc->user->user_id,$doc->user->nick_name);?>
            </span>
        </a>
        <?php }?>
        <span><em class="iconfont icon-shijian9"></em><?php echo get_date($doc->create_time,'Y-m-d');?></span>
        <span><em class="iconfont icon-liulanjilu"></em><?php echo DocReal::getDocView($doc->views);?></span>
        <?php if(!Yii::$app->controller->module->docconfig['hidedowns']){ ?>
        <span><em class="iconfont icon-xiazai22"></em><?php echo DocReal::getDocDowns($doc->downs);?></span>
        <?php }?>
        <?php if($doc->filesize){?>
        <span><em class="iconfont icon-flow-owner"></em><?php echo sizecount($doc->filesize);?></span>
        <?php } ?>
        <?php if($doc->page_num||$docData->packfiles){?>
        <span><em class="iconfont icon-zixunzhongxin"></em><?php echo DocReal::getShowPageNum($doc->page_num,$doc->ext,string2array($docData->packfiles));?></span>
        <?php }?>
        <?php if(!Yii::$app->controller->module->docconfig['hidecoin']){ ?>
        <span><em class="iconfont icon-jinbi2"></em><?php echo DocReal::getShowPrice($doc->coin_price);?></span>
        <?php }?>
        <?php if(Yii::$app->controller->module->posterconfig['on']){?>
        <span class="doshare"  data-table_name="<?php echo DocReal::shortTableName();?>" data-id="<?php echo $doc->id;?>" data-type="doc" data-url="<?php echo $doc->doc_type==2?\app\common\components\SiteUrl::colDetail($doc->id):\app\common\components\SiteUrl::docDetail($doc->id);?>" style="cursor: pointer;"><em class="iconfont icon-huiyizhongxin-tupianqiang"></em>海报</span>
        <?php }?>
    </div>
    <a href="javascript:;" class="jubaobtn doreport"  data-table_name="<?php echo DocReal::shortTableName();?>" data-id="<?php echo $doc->id;?>"><i></i>侵权投诉</a>
</div>