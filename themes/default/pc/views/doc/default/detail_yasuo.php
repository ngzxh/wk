<?php
use yii\helpers\Url;
use app\assets\PcAsset;
use app\assets\PluginsAsset;
use app\modules\doc\models\DocReal;
use yii\widgets\Breadcrumbs;
use app\common\components\SiteUrl;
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
<link href="<?php echo $pluginsUrl;?>/jstree/themes/default/style.css" rel="stylesheet"/>
<script src="<?php echo $pluginsUrl;?>/jstree/jstree.js"></script>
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
                <div class="layui-tab layui-tab-card yasuo_pageview" >
                    <ul class="layui-tab-title">
                        <li class="layui-this">文件清单</li>
                        <?php if(!empty($docData->content)){?> <li>详细介绍</li> <?php }?>
                    </ul>
                    <div class="layui-tab-content" >
                        <div class="layui-tab-item layui-show" id="packtree">
                            <?php echo Yii::$app->controller->beautifulTree(string2array($docData->packfiles),Yii::$app->controller->module->transferconfig['previewpack']);?>
                        </div>
                        <?php if(!empty($docData->content)){?>
                        <div class="layui-tab-item" style="padding:10px 20px;">
                            <?php echo $docData->content;?>
                        </div>
                        <?php }?>
                    </div>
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
                <div id="outer_page_more">
                    <div class="inner_page_more" style="height:200px;" >
                        <div class="banner-wrap more-btn-banner" >
                            <div id="loading" class="lodae" style="display:block">
                                <img src="<?php echo $assetsUrl;?>/images/loading.gif"><br>文件加载中……请稍候！<br>
                                <a rel="nofollow" href="javascript:;" onclick="loadYasuoPreview();">如果长时间未打开，您也可以点击刷新试试。</a>
                            </div>
                            <div id="pagetools" style="display:none">
                                <p class="ftip"><span id="ftip">下载文件到电脑，查找使用更方便</span></p>
                                <?php if(!Yii::$app->controller->module->docconfig['hidecoin']&&!Yii::$app->controller->module->docconfig['hidedowns']){ ?>
                                <p class="ftip1">
                                    <span><?php echo DocReal::getColorShowPrice($doc->coin_price);?></span>&nbsp;&nbsp;<span class="fcff"><?php echo DocReal::getDocDowns($doc->downs);?>人已下载</span>
                                </p>
                                <?php }?>
                                <div class="viebtn flexaround" <?php if(Yii::$app->controller->module->docconfig['hidecoin']||Yii::$app->controller->module->docconfig['hidedowns']){ ?> style="margin-top: 10px;" <?php }?>>
                                    <a href="javascript:;" class="download downbtn" data-id="<?php echo $doc->id;?>"><i class="iconfont icon-xiazai19"></i>立即下载</a>
                                    <?php if($doc->vip_free){?>
                                        <a href="javascript:;" class="download vip vipfree_downbtn" data-id="<?php echo $doc->id;?>" ><i class="iconfont icon-huiyuan4"></i>VIP免费下载</a>
                                    <?php }?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--横幅广告-->
                <div class="tempdiv cssnone" id="tempad">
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
<?php echo \app\modules\doc\widget\DocbarWidget::widget(['doc'=>$doc,'previewConfig'=>$previewConfig]); ?>
<?php echo \app\modules\doc\widget\DocdownWidget::widget(['docConfig'=>$docConfig]); ?>
<?php echo \app\modules\doc\widget\DocactiveWidget::widget(); ?>
<?php if((Yii::$app->controller->module->posterconfig['on']||Yii::$app->controller->module->commissionconfig['on'])){  echo \app\common\widget\ShareWidget::widget(); } ?>
<input id="visitrecord_script" type="hidden" value="<?php echo Url::to(['/ajax/visitrecord','table_name'=>$doc->shortTableName(),'data_id'=>$doc->id,'cat_id'=>$doc->cat_id,'request_from'=>REQUEST_FROM],true);?>" >
<script>
var previewConfig =  JSON.parse('<?php echo json_encode($previewConfig);?>');
var docConfig =  JSON.parse('<?php echo json_encode($docConfig);?>');
var rechargeUrl = "<?php echo SiteUrl::coincharge(get_url());?>";
var vipUrl = "<?php echo SiteUrl::vip(get_url());?>";
var vipName = "<?php echo Yii::$app->controller->module->baseconfig['viptit'];?>";
$(function(){
    loadYasuoPreview();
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
        })
    })
    //插入广告
    $('.yasuo_pageview').before($('#tempad').html());
    $('#loading').hide();
    $('#pagetools').show();
}

//预览压缩包内容
$(document).on("click", ".previewpackfile1", function(){
    var md5 = $(this).data('md5');
    layer.open({
        type: 2, // 1-在content中写html代码， 2-在content中写src路径
        area: ['70%', '90%'],
        title: "文件预览",
        content: [app_url+'previewpackfile/?md5=' +md5,'no']
    });
})
</script>
<script src="<?php echo $assetsUrl;?>/js/docdown.js"></script>