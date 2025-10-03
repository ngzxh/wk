<?php
use yii\helpers\Url;
use app\common\components\SiteUrl;
use app\modules\doc\models\DocReal;
use app\assets\WapAsset;
use app\assets\PluginsAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$pluginsAsset = PluginsAsset::register($this);
$pluginsUrl = $pluginsAsset->baseUrl;
$this->title = $metaInfo[0];
Yii::$app->controller->keywords = $metaInfo[1];
Yii::$app->controller->description = $metaInfo[2];
Yii::$app->controller->searchtitle = $metaInfo[1];
?>
<style>
.layui-layer-iframe iframe {
    display: block !important;
    width: 100%;
}
</style>
<link href="<?php echo $pluginsUrl;?>/jstree/themes/default/style.css" rel="stylesheet"/>
<script src="<?php echo $pluginsUrl;?>/jstree/jstree.js"></script>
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
        <div class="doc-detail com-width">
            <?php echo \app\modules\doc\widget\DoctitlewapWidget::widget(['doc'=>$doc,'docData'=>$docData]); ?>
            <div class="related mpd2">
                <div class="tilp flexbetwen">
                    <span><i class="iconfont icon-arrow-down"></i>文件清单</span>
                    <a href="javascript:;" class="dbbtn downbtn">打包下载</a>
                </div>
                <div class="related-list"  id="packtree" style="overflow: auto;max-height:8rem">
                    <?php echo Yii::$app->controller->beautifulTree(string2array($docData->packfiles),Yii::$app->controller->module->transferconfig['previewpack']);?>
                </div>
            </div>
            <div class="doc-detail-content pd2">
                <?php echo $docData->content;?>
            </div>
            <div class="motag flexbetwen">
                <span><b>文件格式</b><i><?php echo strtoupper($doc->ext);?></i></span>
                <span><b>文件大小</b><i><?php echo sizecount($doc->filesize);?></i></span>
                <span><b>文件数量</b><i><?php echo DocReal::getShowPageNum($doc->page_num,$doc->ext,string2array($doc->data->packfiles));?></i></span>
                <span><b>上传时间</b><i><?php echo get_date($doc->create_time,'Y-m-d');?></i></span>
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
                    <?php echo \app\common\widget\PayWidget::widget(['act'=>'buydoc','docConfig'=>$docConfig,'return_url'=>SiteUrl::colDetail($doc->id)]); ?>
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
var baseUrl = "<?php echo SiteUrl::docDetail($doc->id);?>";
var docConfig =  JSON.parse('<?php echo json_encode($docConfig);?>');
var rechargeUrl = "<?php echo SiteUrl::coincharge(get_url());?>";
var vipUrl = "<?php echo SiteUrl::vip(get_url());?>";
var vipName = "<?php echo Yii::$app->controller->module->baseconfig['viptit'];?>";
var loginUrl = "<?php echo SiteUrl::loginhome(get_url());?>";
var order_sn = '<?php echo $order_sn;?>';
var bindemailUrl = '<?php echo SiteUrl::bindemail(get_url());?>';
var myemail = '<?php echo Yii::$app->controller->userInfo['email'];?>';
</script>
<script src="<?php echo $assetsUrl;?>/js/detail.js"></script>
<script>
$(function(){
    loadYasuoPreview();
})
function loadYasuoPreview()
{
    //美化压缩包结构
    $('#packtree').jstree();
    $("ul.jstree-children").each(function(){
        var num = $(this).children("li").length;
        var ulobj  = $(this);
        $(ulobj).children("li").each(function(){
            if($(this).index()==num-1)
            {
                $(this).children("i").attr("style"," background-position: -131px -77px!important;background-repeat: no-repeat !important;")
            }
            $(this).attr("style","height:auto;line-height:0.4rem;")
        })
        $("i.jstree-icon").css({"font-size":"0.28rem","margin-right":"0"});
    })
}
//预览压缩包内容
$(document).on("click", ".previewpackfile1", function(){
    var md5 = $(this).data('md5');
    layer.open({
        type: 2, // 1-在content中写html代码， 2-在content中写src路径
        area: ['100%', '100%'],
        title: "文件预览",
        shadeClose: true,
        content: [app_url+'previewpackfile/?md5=' +md5,'no']
    });
})
</script>