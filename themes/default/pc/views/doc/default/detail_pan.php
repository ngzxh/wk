<?php
use yii\helpers\Url;
use app\assets\PcAsset;
use app\assets\PluginsAsset;
use app\modules\doc\models\DocReal;
use app\common\components\SiteUrl;
use yii\widgets\Breadcrumbs;
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
$pluginsAsset = PluginsAsset::register($this);
$pluginsUrl = $pluginsAsset->baseUrl;
$this->title = $metaInfo[0];
Yii::$app->controller->keywords = $metaInfo[1];
Yii::$app->controller->description = $metaInfo[2];
Yii::$app->controller->searchtitle = $metaInfo[1];
?>
<?php $this->registerCssFile($assetsUrl.'/css/list.css');?>
<link href="<?php echo  $pluginsUrl;?>/jstree/themes/default/style.css" rel="stylesheet"/>
<script src="<?php echo $pluginsUrl;?>/jstree/jstree.js"></script>
<script src="<?php echo $pluginsUrl;?>/clipboard/clipboard.min.js"></script>
<div class="wd12 areafod flexstart">
<?php
    echo Breadcrumbs::widget([
    'links' => isset(Yii::$app->controller->breadcrumbs) ?Yii::$app->controller->breadcrumbs:[],
    //面包屑显示的模板
    'itemTemplate' => "{link}",
    'options'=>['class'=>'layui-breadcrumb commonbread','style'=>'visibility: visible;','lay-separator'=>' <span class="iconfont icon-right-line"></span>']
]);
?>
</div>
<div class="maincon1 contain viewcon cc">
    <div class="sift fl">
        <div class="vmain">
            <div class="leftcont mt20">
                <?php echo \app\modules\doc\widget\DoctitleWidget::widget(['doc'=>$doc,'docData'=>$docData]) ?>
                <!--横幅广告-->
                <?php if(!empty($adList)){?>
                <div class="addiv" >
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
                <!--摘要-->
                <?php if(!empty($doc->description)){?>
                    <div class="summary mt10" style="margin-bottom:10px;">
                        <div class="summary-wrap">
                            <div class="summary-box">摘要：<p><?php echo $doc->description;?></p></div>
                            <span class="summary-open"><span class="fontC03">展开>></span></span>
                            <span class="summary-close fontC03">收起&lt;&lt;</span>
                        </div>
                    </div>
                <?php }?>
                <div class="doc-detail-content">
                    <?php echo $docData->content;?>
                </div>
                <!--标签-->
                <?php if(!empty($tagLinks)){?>
                <div class="row acenter viedec">
                    <p>
                        标签： <?php if(is_array($tagLinks))foreach($tagLinks as $tagLink){?>
                            <a href="<?php echo $tagLink['link'];?>" class="linkt" target="_blank">#<?php echo $tagLink['title'];?></a>
                        <?php }?>
                    </p>
                    <p class="Y-line ml10"></p>
                </div>
                <?php }?>


                <div class="downvew" id="downloadbox">
                    <div class="hd1 flexbetwen">
                        <div class="title flexstart"><h2>下载地址</h2></div>
                    </div>
                    <div class="downvew-con">
                        <?php if(!empty($doc->pan_pwd)||$docConfig['hasRights']){?>
                        <p>网盘地址：<a href="<?php echo $doc->pan_url;?>" target="_blank"><?php echo $doc->pan_url;?></a></p>
                        <?php }else{ ?>
                        <p>网盘地址：<a href="javascript:;"><?php echo hide_user_name($doc->pan_url);?></a></p>
                        <?php }?>
                        <?php if(!empty($doc->pan_pwd)){?>
                        <p class="flexstart">
                            <span>提取码：<b id="pan_pwd"><?php echo $docConfig['hasRights']?'<input type="text" id="pan_pwd_input" value="'.$doc->pan_pwd.'" style="border:none;color:#666;width:50px;">':'****';?></b></span>
                            <?php if($docConfig['hasRights']){?>
                             <a href="javascript:;" class="fuzbtn panpwd-Copy"  id="copy_panpwd" data-clipboard-target="#pan_pwd_input">复制</a>
                            <?php }else{ ?>
                            <a href="javascript:;" class="fuzbtn getma downbtn" >获取提取码</a>
                            <?php }?>
                        </p>
                        <?php }?>
                    </div>
                </div>


            </div>
            <!--评论-->
            <?php
            if(Yii::$app->controller->module->docconfig['comment']){
                echo \app\common\widget\CommentWidget::widget();
            }else{
                echo "<div class='mt20'></div>";
            }
            ?>
        </div>
        <?php if(!Yii::$app->controller->module->docconfig['hiderec']){ ?>
        <?php echo \app\modules\doc\widget\DocrecWidget::widget(['doc'=>$doc]) ?>
        <?php }?>
    </div>
    <div class="auth fr">
        <?php echo \app\modules\doc\widget\DocrightWidget::widget(['doc'=>$doc]); ?>
        <?php if(!Yii::$app->controller->module->docconfig['hidevipad']){ ?>
        <?php echo \app\modules\doc\widget\DocvipWidget::widget(['doc'=>$doc]); ?>
        <?php }?>
        <?php if(!Yii::$app->controller->module->docconfig['hideownerblock']){ ?>
        <?php echo \app\modules\doc\widget\DocwriterWidget::widget(['doc'=>$doc]); ?>
        <?php }?>
        <?php if(!Yii::$app->controller->module->docconfig['hiderel']){ ?>
        <?php echo \app\modules\doc\widget\DocrelWidget::widget(['doc'=>$doc]); ?>
        <?php }?>
        <?php if(!Yii::$app->controller->module->docconfig['hiderecwriter']){ ?>
        <?php echo \app\modules\doc\widget\RecwriterWidget::widget(['doc'=>$doc]); ?>
        <?php }?>
        <?php echo \app\modules\doc\widget\DoctagsWidget::widget(['doc'=>$doc]); ?>
    </div>
</div>
<!--底部工具条-->
<?php echo \app\modules\doc\widget\DocbarWidget::widget(['doc'=>$doc]); ?>
<?php echo \app\modules\doc\widget\DocdownWidget::widget(['docConfig'=>$docConfig]); ?>
<?php echo \app\modules\doc\widget\DocactiveWidget::widget(); ?>
<?php if((Yii::$app->controller->module->posterconfig['on']||Yii::$app->controller->module->commissionconfig['on'])){  echo \app\common\widget\ShareWidget::widget(); } ?>
<input id="visitrecord_script" type="hidden" value="<?php echo Url::to(['/ajax/visitrecord','table_name'=>$doc->shortTableName(),'data_id'=>$doc->id,'cat_id'=>$doc->cat_id,'request_from'=>REQUEST_FROM],true);?>" >
<script>
var docConfig =  JSON.parse('<?php echo json_encode($docConfig);?>');
var rechargeUrl = "<?php echo SiteUrl::coincharge(get_url());?>";
var vipUrl = "<?php echo SiteUrl::vip(get_url());?>";
var vipName = "<?php echo Yii::$app->controller->module->baseconfig['viptit'];?>";
$(function(){
    initSummary();
    //底部工具条吸底
    readerDownloadFixed();
    $(window).scroll(function () {
        if($('#det-bm').length!=0){
            readerDownloadFixed();
        }
    });
})

//底部工具条吸底
function readerDownloadFixed(){
    var downH = $('#det-bm').offset().top - $(window).height(),
        starDownH = $('.barfixed').offset().top + $('.barfixed').outerHeight();
    var scroH = $(window).scrollTop();
    if (downH > scroH && scroH< starDownH) {
        $('.barfixed').addClass('fixed');
    } else {
        $('.barfixed').removeClass('fixed');
    }
}

function initSummary()
{
    //展开收起摘要
    if($(".summary-box").length>0)
    {
        var summaryHeight = $(".summary-box").height();
        summaryHeight <= 67 ? $(".summary-open").hide() : summaryHeight > 67 && ($(".summary-box").css("min-height", "96px"),
            $(".summary-open").show());
        $(".summary-open").click(function() {
            $(this).hide();
            $(".summary-wrap").css("height", "auto");
            $(".summary-close").show()
        });
        $(".summary-close").click(function() {
            $(this).hide();
            $(".summary-wrap").css("height", "67px");
            $(".summary-open").show()
        })
    }
}

</script>
<script src="<?php echo $assetsUrl;?>/js/docdown.js"></script>
<script>
    $(function(){
        var clip = new ClipboardJS('.panpwd-Copy');
        clip.on('success', function(e) {
            message("复制成功√");
            //$('.userInvite-linktips').show();
            e.clearSelection();
        });
    })
</script>