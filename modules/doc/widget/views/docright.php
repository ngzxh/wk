<?php
use app\assets\PcAsset;
use app\modules\doc\models\DocReal;
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
?>
<div class="viewr radius">
    <div class="viewr1 flexbetwen">
        <a href="javascript:;" class="downbtn" data-id="<?php echo $doc->id;?>" >立即下载</a>
        <a href="javascript:;" class="scbtn dofavor favorself favordoc <?php if(Yii::$app->controller->checkFavor(DocReal::shortTableName(),$doc->id)){ ?> on <?php }?>"   data-table_name="<?php echo DocReal::shortTableName();?>" data-id="<?php echo $doc->id;?>"  data-tips="收藏"><i class="iconfont icon-alreadystar favoricon"></i></a>
    </div>
    <?php if(!Yii::$app->controller->module->docconfig['hiderightblock']){ ?>
    <div class="viewr1dec flexstart">
        <?php if(!Yii::$app->controller->module->docconfig['hideownernick']){ ?>
        <span><i class="iconfont icon-wode3"></i><em>作者：</em><?php echo str_cut(Yii::$app->controller->getOwnername($doc->user->user_id,$doc->user->nick_name),0,7);?></span>
        <?php }?>
        <span><i class="iconfont icon-wenjianjia2"></i><em>分类：</em><?php echo DocReal::getTopCatName($doc->root_cat_id?$doc->root_cat_id:$doc->cat_id);?></span>
        <?php if(!Yii::$app->controller->module->docconfig['hidecoin']){ ?>
        <span><i class="iconfont icon-RectangleCopy2"></i><em>价格：</em><?php echo DocReal::getColorShowPriceI($doc->coin_price);?></span>
        <?php }?>
        <?php if($doc->page_num||$doc->data->packfiles){?>
        <span><i class="iconfont icon-zixunzhongxin"></i><em>属性：</em><?php echo DocReal::getShowPageNum($doc->page_num,$doc->ext,string2array($doc->data->packfiles));?></span>
        <?php }?>
        <?php if($doc->filesize){?>
        <span><i class="iconfont icon-flow-owner"></i><em>大小：</em><?php echo sizecount($doc->filesize);?></span>
        <?php } ?>
        <span><i class="iconfont icon-ziliao"></i><em>格式：</em><?php echo $doc->ext?DocReal::getExt($doc->ext):DocReal::typeOptions($doc->doc_type);?></span>
        <span><i class="iconfont icon-shijian9"></i><em>时间：</em><?php echo get_date($doc->create_time,'Y-m-d');?></span>
    </div>
    <?php }?>
</div>