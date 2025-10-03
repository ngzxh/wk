<?php
use yii\helpers\Url;
use app\common\components\SiteUrl;
use app\modules\doc\models\DocReal;
use app\assets\WapAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $metaInfo[0];
Yii::$app->controller->keywords = $metaInfo[1];
Yii::$app->controller->description = $metaInfo[2];
Yii::$app->controller->searchtitle = $metaInfo[1];
?>
<link rel="stylesheet" href="<?php echo $assetsUrl;?>/css/video-js.css" />
<script src="<?php echo $assetsUrl;?>/js/video.min.js"></script>
<div class="views">
    <div class="innertop pd2">
        <span class="iconfont icon-left-line" id="goback"></span>
        <h2 class="title"><?php echo DocReal::typeShowOptions($doc->doc_type); ?>详情</h2>
        <a class="gotosearch" href="<?php echo SiteUrl::search(getSysconfigValue('default_search_model'));?>">
            <span class="iconfont icon-chazhao6"><i></i></span>
        </a>
    </div>
    <div style="height: .9rem;"></div>
    <div class="viewcon bgf">
        <div class="mediaDesc" >
            <?php if(DocReal::getVipRights($doc->is_vip,$doc->vip_free,$doc->is_free,$doc->coin_price)>0&&Yii::$app->controller->module->docconfig['vipicon']){?>
           <div class="rights<?php echo DocReal::getVipRights($doc->is_vip,$doc->vip_free,$doc->is_free,$doc->coin_price);?>"></div>
            <?php }?>
            <div class="view-mp4-box" style="text-align: center"></div>
        </div>
        <div class="doc-detail com-width">
            <?php echo \app\modules\doc\widget\DoctitlewapWidget::widget(['doc'=>$doc,'docData'=>$docData]); ?>
            <div class="motag flexbetwen">
                <span><b>文件格式</b><i><?php echo strtoupper($doc->ext);?></i></span>
                <span><b>所属分类</b><i><?php echo DocReal::getTopCatName($doc->root_cat_id);?></i></span>
                <span><b>文件大小</b><i><?php echo sizecount($doc->filesize);?></i></span>
                <span><b>上传时间</b><i><?php echo get_date($doc->create_time,'Y-m-d');?></i></span>
                <span><b>文件时长</b><i><?php echo DocReal::getShowPageNum($doc['page_num'],$doc['ext']);?></i></span>
                <span><b>预览时长</b><i class="lefttime"></i></span>
            </div>
        </div>
        <?php if(!empty($adList)){?>
        <div class="addiv" style="margin:0.1rem;">
            <div class="addivp">
                <div class="adpre">
                    <div class="adpcon">
                        <a  href="<?php echo $adList[0]['url'];?>" target="_blank">
                            <img src="<?php echo getFileUrl($adList[0]['thumb']);?>" >
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php }?>
    </div>
    <!--底部工具条-->
    <?php echo \app\modules\doc\widget\DocbarwapWidget::widget(['doc'=>$doc,'docConfig'=>$docConfig]) ?>
    <!--推荐文档-->
    <?php echo \app\modules\doc\widget\DocrecwapWidget::widget(['doc'=>$doc]) ?>
    <!--支付-->
    <div class="paymenthod-box viewvip" id="paycon" style="display:none" >
        <div class="flexend">
            <div class="paycon bgf">
                <div class="closebtn iconfont icon-guanbi5" id="closebtn" onclick="$('#paycon').hide();"></div>
                <?php if($docConfig['discountAd']){ ?>
                <div class="payment-tips pd2 " style="line-height: 0.5rem;height: 0.5rem;background: linear-gradient(90deg,#fff1f1 0%,#fff1f1 50%);border-radius: 0.2rem;padding: 0.2rem;width:90%;margin:0.8rem 0.2rem 0 0.2rem;font-size:0.3rem">
                    <i class="iconfont icon-vipkehu" style="color:#ff0000;"></i>
                    <a href="<?php echo SiteUrl::vip(get_url());?>" style="color:#ff0000;"><?php echo $docConfig['discountAd'];?></a>
                </div>
                <?php }else{?>
                    <div class="payment-tips pd2 " style="line-height: 0.5rem;height: 0.5rem;">
                        <a href="<?php echo SiteUrl::vip(get_url());?>">&nbsp;</a>
                    </div>
                <?php }?>
                <div class="privilege-container">
                    <?php echo \app\common\widget\PayWidget::widget(['act'=>'buydoc','docConfig'=>$docConfig,'return_url'=>SiteUrl::docDetail($doc->id)]); ?>
                </div>
            </div>
        </div>
    </div>
</div>
<iframe id="downiframe" src="" style="display: none"></iframe>
<?php
//返回首页
$this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/h5/views/layouts/_backhome.php');$this->endContent();
?>
<div style="height: 2rem;"></div>
<input id="visitrecord_script" type="hidden" value="<?php echo Url::to(['/ajax/visitrecord','table_name'=>$doc->shortTableName(),'data_id'=>$doc->id,'cat_id'=>$doc->cat_id,'request_from'=>REQUEST_FROM],true);?>" >
<script>
var previewConfig =  JSON.parse('<?php echo json_encode($previewConfig);?>');
var doc_id = <?php echo $doc->id;?>;
var loaddocblob = "<?php echo Url::to(['/ajax/loaddocblob','id'=>$doc->id],true);?>";
var baseUrl = "<?php echo SiteUrl::docDetail($doc->id);?>";
var docConfig =  JSON.parse('<?php echo json_encode($docConfig);?>');
var rechargeUrl = "<?php echo SiteUrl::coincharge(get_url());?>";
var vipUrl = "<?php echo SiteUrl::vip(get_url());?>";
var vipName = "<?php echo Yii::$app->controller->module->baseconfig['viptit'];?>";
var loginUrl = "<?php echo SiteUrl::loginhome(get_url());?>";
var order_sn = '<?php echo $order_sn;?>';
var bindemailUrl = '<?php echo SiteUrl::bindemail(get_url());?>';
var myemail = '<?php echo Yii::$app->controller->userInfo['email'];?>';
var mediaFile = '<?php echo getFileUrl($h5code[0]);?>';
</script>
<script src="<?php echo $assetsUrl;?>/js/detail.js"></script>
<script>
$(function(){
    loadMediaPreview();
})
function loadMediaPreview()
{
    $('.lefttime').text(previewConfig.preview_time);
    if(previewConfig.ext=='mp4')
    {
        var html = '<video id="video"  class="video-js vjs-theme-sea" controls preload="auto" ';
        html += ' poster="'+previewConfig.media_thumb+'"';
        html += ' data-setup="{}" ';
        html += ' style="width:100%;height:100%; object-fit:cover;" controlslist="nodownload" >';
        html += ' <source src="'+mediaFile+'" type="video/mp4" /><p class="vjs-no-js vjs-theme-sea">To view this video please enable JavaScript, and consider upgrading to a';
        html += 'web browser that';
        html += '<a href="https://videojs.com/html5-video-support/" target="_blank">supports HTML5 video</a>';
        html += '</p>';
        html += '</video>';
        $('.view-mp4-box').html(html);

    }
    else if(previewConfig.ext=='mp3')
    {
        var html = '<audio controls controlslist="nodownload" style="margin:2rem auto;">';
        html += ' <source src="'+mediaFile+'" type="audio/mpeg">';
        html += ' 您的浏览器不支持 audio 元素。';
        html += '</audio>';
        $('.view-mp4-box').html(html);
    }
}
</script>