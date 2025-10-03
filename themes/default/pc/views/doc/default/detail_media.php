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
                <?php echo \app\modules\doc\widget\DoctitleWidget::widget(['doc'=>$doc]) ?>
                <div class="page_view mediapage_view <?php if($doc->ext=='mp3'){?> mediapage_audio <?php }?>">
                    <div class="outer_page">
                        <div class="inner_page"></div>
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
                    <div class="inner_page_more" >
                        <div class="banner-wrap more-btn-banner" >
                            <div id="loading" class="lodae" style="display:block">
                                <img src="<?php echo $assetsUrl;?>/images/loading.gif"><br>文件加载中……请稍候！<br>
                                <a rel="nofollow" href="javascript:;" onclick="loadMediaPreview();">如果长时间未打开，您也可以点击刷新试试。</a>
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
                                <p id="loadtip" class="ntip" >当前仅提供<span class="lefttime" style="color:red;"></span>试看，请下载后观看完整版</p>
                                <p id="loadtip1" class="ntip">当前仅提供<span class="lefttime" style="color:red;"></span>试听，请下载后听取完整版</p>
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
var loaddocblob = "<?php echo Url::to(['/ajax/loaddocblob','id'=>$doc->id],true);?>";
var docConfig =  JSON.parse('<?php echo json_encode($docConfig);?>');
var rechargeUrl = "<?php echo SiteUrl::coincharge(get_url());?>";
var vipUrl = "<?php echo SiteUrl::vip(get_url());?>";
var vipName = "<?php echo Yii::$app->controller->module->baseconfig['viptit'];?>";
$(function(){
    loadMediaPreview();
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

function loadMediaPreview()
{
    $('.lefttime').text(previewConfig.preview_time);
    if(previewConfig.ext=='mp4')
    {
        var html = '<video id="video" src="" controls="controls" width="925px"';
        html += ' height="560px" poster="'+previewConfig.media_thumb+'" style="object-fit:cover;"';
        html += ' controlslist="nodownload">您的浏览器不支持 video 标签。</video>';
        html += '<div class="video-player iconfont icon-bofang3" id="play"></div>';
        $('.mediapage_view .inner_page').html(html);
        $('.mediapage_view').addClass('loaded');
        $('#loadtip').show();
        $('#loadtip1').hide();
        var video = document.getElementById("video");
        var play = document.getElementById("play");
        play.onclick = function() {
            if(video.paused) {
                video.play();
                $(play).hide();
            }else {
                video.pause();
            }
        }
        //监听视频播放结束
        video.addEventListener('ended', function() {
            $(play).removeClass('off').fadeIn();
        }, false);

        //监听视频播放
        video.addEventListener('play', function() {
            $(play).hide();
        }, false);

        //监听视频暂停
        video.addEventListener('pause', function() {
            $(play).addClass('off').fadeIn();
        }, false);
    }
    else if(previewConfig.ext=='mp3')
    {
        var html = '<img class="audiothumb" src="'+previewConfig.media_thumb+'">';
        html += '<audio id="audio" src="" controls="controls" ';
        html += ' controlslist="nodownload">您的浏览器不支持 audio 标签。</audio>';
        $('.mediapage_view .inner_page').html(html);
        $('.mediapage_view').addClass('loaded');
        $('#loadtip').hide();
        $('#loadtip1').show();
    }

    //创建XMLHttpRequest对象读取数据流
    var xhr = new XMLHttpRequest();
    //配置请求方式、请求地址以及是否同步
    xhr.open('GET', loaddocblob, true);
    //设置请求结果类型为blob
    xhr.responseType = 'blob';
    //请求成功回调函数
    xhr.onload = function(e) {
        var blob = this.response;
        //获取blob对象地址，并把值赋给容器
        var url = URL.createObjectURL(blob);
        if(previewConfig.ext=='mp3')$("#audio").attr("src",url);
        if(previewConfig.ext=='mp4')$("#video").attr("src",url);
    }
    xhr.send();
    //插入广告
    $('.mediapage_view .outer_page').before($('#tempad').html());
    $('#loading').hide();
    $('#pagetools').show();
}
</script>
<script src="<?php echo $assetsUrl;?>/js/docdown.js"></script>
