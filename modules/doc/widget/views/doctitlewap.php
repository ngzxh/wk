<?php
use app\modules\doc\models\DocReal;
use app\assets\WapAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
?>
<script type="text/javascript">
var shareroot = {
    static_url: '<?php echo $assetsUrl;?>',
    shareInfo : {
        site_name : "<?php echo Yii::$app->controller->module->baseconfig['title'];?>",
        title: "<?php echo $doc->title;?>",
        pic: "<?php echo getFileUrl($doc->thumb);?>"
    }
};
</script>
<script src="<?php echo $assetsUrl;?>/js/share.js"></script>
<!--文档标题-->
<div class="tits flexstart astart pd2">
    <span class="ico i-word">
        <img src="<?php echo $assetsUrl;?>/images/icon/s-<?php echo DocReal::getExtImgName($doc->ext);?>.png" />
    </span>
    <h1 class="ttle"><?php echo $doc->title;?></h1>
</div>
<!--文档状态信息-->
<div class="ttag flexbetwen pd2">
    <div class="infos flexstart">
        <?php if($doc->stars>0&&!Yii::$app->controller->module->docconfig['hidestars']){ ?>
        <span><em class="iconfont icon-alreadystar"></em><?php echo number_format($doc->stars,1);?></span>
        <?php } ?>
        <?php if($doc->user&&!Yii::$app->controller->module->docconfig['hideownernick']){?>
        <a  <?php echo Yii::$app->controller->getUpage($doc->user->user_id,$doc->user->open_home);?>>
            <span>
                <em class="iconfont icon-wode3"></em>
                <?php echo Yii::$app->controller->getOwnername($doc->user->user_id,$doc->user->nick_name);?>
            </span>
        </a>
        <?php }?>
        <?php if(Yii::$app->controller->module->docconfig['hidedowns']){ if($doc->page_num||$doc->data->packfiles){ ?>
        <span><em class="iconfont icon-flow-owner"></em><?php echo DocReal::getShowPageNum($doc->page_num,$doc->ext,string2array($docData->packfiles),'文件');?></span>
        <?php }}else{ ?>
        <span><em class="iconfont icon-xiazai22"></em><?php echo DocReal::getDocDowns($doc->downs);?></span>
        <?php }?>
        <?php if(!Yii::$app->controller->module->docconfig['hidecoin']){ ?>
        <span><em class="iconfont icon-jinbi2"></em><?php echo DocReal::getShowPriceForWap($doc->coin_price);?></span>
        <?php } ?>
        <span><em class="iconfont icon-shijian9"></em><?php echo get_date($doc->create_time,'Y-m-d');?></span>
    </div>
    <a href="<?php echo \app\common\components\SiteUrl::report(DocReal::shortTableName(),$doc->id);?>" class="jubaobtn" style="display:none;"><i></i>举报</a>
</div>
<div class="tools">
    <div class="item">
        <a href="javascript:" class="dofavor favorself <?php if(Yii::$app->controller->checkFavor(DocReal::shortTableName(),$doc->id)){ ?> on <?php } ?> "  data-table_name="<?php echo DocReal::shortTableName();?>" data-id="<?php echo $doc->id;?>"  data-tips="收藏">
            <i class="iconfont icon-shoucang13"></i>
            <div class="tip">收藏</div>
        </a>
    </div>
    <?php if(Yii::$app->controller->module->posterconfig['on']){?>
    <div class="item">
        <a href="javascript:" class="doshare" data-table_name="<?php echo DocReal::shortTableName();?>" data-id="<?php echo $doc->id;?>" data-type="doc" data-url="<?php echo $doc->doc_type==2?\app\common\components\SiteUrl::colDetail($doc->id):\app\common\components\SiteUrl::docDetail($doc->id);?>">
            <i class="iconfont icon-tupian1"></i>
            <div>海报</div>
        </a>
    </div>
    <?php }?>
    <div class="item">
        <a href="javascript:"  <?php if(Yii::$app->controller->module->commissionconfig['on']){?> class="commissionshare doshare" data-table_name="<?php echo DocReal::shortTableName();?>" data-id="<?php echo $doc->id;?>" data-type="doc" data-url="<?php echo $doc->doc_type==2?\app\common\components\SiteUrl::colDetail($doc->id):\app\common\components\SiteUrl::docDetail($doc->id);?>" data-commission="1" <?php }else{ ?> onclick="share()" <?php }?> style="display:block;">
            <i class="iconfont icon-ico2"></i>
            <div>分享</div>
            <?php if(Yii::$app->controller->module->commissionconfig['on']){?> <small class="i-tips" >赏</small><?php }?>
        </a>
    </div>
    <div class="item">
        <a href="<?php echo \app\common\components\SiteUrl::report(DocReal::shortTableName(),$doc->id);?>">
            <i class="iconfont icon-jubao"></i>
            <div>举报</div>
        </a>
    </div>
    <?php if(Yii::$app->controller->module->printconfig['open']&&$doc->is_print&&$doc->doc_type==1&&!in_array($doc->ext,['mp3','mp4','zip','rar'])){ ?>
    <div class="item">
        <a href="javascript:;" class="printBtn localprint">
            <i class="iconfont icon-dayin1"></i>
            <div>打印</div>
        </a>
    </div>
    <?php }?>
</div>
