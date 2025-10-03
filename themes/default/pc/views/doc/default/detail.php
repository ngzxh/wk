<?php
use yii\helpers\Url;
use app\common\components\SiteUrl;
use app\assets\PcAsset;
use app\assets\PluginsAsset;
use app\modules\doc\models\DocReal;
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
<link rel="stylesheet" type="text/css" href="<?php echo $pluginsUrl;?>/viewdoc/css/base.min.css">
<link rel="stylesheet" type="text/css" href="<?php echo $pluginsUrl;?>/viewdoc/css/fancy.min.css">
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
                <!--主内容-->
                <?php if($previewConfig['load_type']=='h5'){ ?>
                <link rel="stylesheet" type="text/css" href="<?php echo getFileUrl($h5code[0]);?>">
                <?php }?>
                <div  id="page_view" class="page_view" <?php if(Yii::$app->controller->module->docconfig['forbidden_copy']){?> oncontextmenu="return false" <?php }?>>
                    <?php for($i=1;$i<=$previewConfig['preview_num'];$i++){?>
                     <!--加载广告-->
                    <?php if($i<=$previewConfig['init_preview_num']&&$previewConfig['left_page_num']>0&&$previewConfig['left_preview_num']){
                     if(!empty($adList)){?>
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
                    <?php }}?>
                    <div class="outer_page outer_page_<?php echo $previewConfig['load_type'];?> <?php if($i<=$previewConfig['init_preview_num']&&$previewConfig['left_page_num']>0&&$previewConfig['left_preview_num']){?> loaded <?php }?>" id="pageunit_<?php echo $i;?>" style="<?php if($i>$previewConfig['init_preview_num']){?> display:none <?php }?>">
                        <div class="pageunit_content" >
                            <?php if($i<=$previewConfig['init_preview_num']&&$previewConfig['left_page_num']>0&&$previewConfig['left_preview_num']){?>
                            <?php
                                if($previewConfig['load_type']=='h5')
                                {
                                    $h5Result =  https_request(getFileUrl($h5code[$i]));
                                    //过滤
                                    $filter = Yii::$app->controller->module->badwordconfig['open']?true:false;
                                    if($filter)
                                    {
                                        $hournow = get_date(TIMESTAMP,'H');
                                        if(Yii::$app->controller->module->badwordconfig['hours'])
                                        {
                                            $hours = explode(",",Yii::$app->controller->module->badwordconfig['hours']);
                                            if(!in_array($hournow,$hours))
                                            {
                                                $filter = false;
                                            }
                                        }
                                    }

                                    //爬虫过滤
                                    if(isSpider()&&!Yii::$app->controller->module->badwordconfig['open_spider'])
                                    {
                                        $filter = false;
                                    }
                                    if($filter)
                                    {
                                        $h5SesResult = sensitive($h5Result);
                                        if(!empty($h5SesResult['after']))
                                        {
                                            $h5Result = $h5SesResult['after'];
                                        }
                                    }
                                    echo $h5Result;

                                }
                                else
                                {
                                    echo https_request(Url::to(['/ajax/loaddocpagedirect','page'=>$i,'type'=>$previewConfig['load_type'],'id'=>$doc->id,'h5'=>$h5code[$i],'img'=>$imgcode[$i-1]],true));
                                }
                             ?>
                            <?php
                                $previewConfig['start_page']++;
                                $previewConfig['left_page_num']--;
                                $previewConfig['left_preview_num']--;
                            }
                            ?>
                        </div>
                    </div>
                    <?php }?>
                </div>
                <!--主内容状态-->
                <div id="outer_page_more">
                    <div class="inner_page_more" >
                        <div class="banner-wrap more-btn-banner" >
                            <div id="loading" class="lodae" >
                                <img src="<?php echo $assetsUrl;?>/images/loading.gif"><br><?php echo Yii::$app->controller->module->docconfig['docname']; ?>加载中……请稍候！<br>
                                <a rel="nofollow" href="javascript:;" onclick="loadPreview();">如果长时间未打开，您也可以点击刷新试试。</a>
                            </div>
                            <div id="pagetools" >
                                <p class="ftip"><span id="ftip">下载<?php echo Yii::$app->controller->module->docconfig['docname']; ?>到电脑，查找使用更方便</span></p>
                                <?php if(!Yii::$app->controller->module->docconfig['hidecoin']&&!Yii::$app->controller->module->docconfig['hidedowns']){ ?>
                                <p class="ftip1">
                                    <span><?php echo DocReal::getColorShowPrice($doc->coin_price);?></span>&nbsp;&nbsp;
                                    <span class="fcff"><?php echo DocReal::getDocDowns($doc->downs);?>人已下载</span>
                                </p>
                                <?php }?>
                                <div class="viebtn flexaround"  <?php if(Yii::$app->controller->module->docconfig['hidecoin']||Yii::$app->controller->module->docconfig['hidedowns']){ ?> style="margin-top: 10px;" <?php }?>>
                                    <a href="javascript:;" class="download downbtn" data-id="<?php echo $doc->id;?>" ><i class="iconfont icon-xiazai19"></i>立即下载</a>
                                    <?php if($doc->vip_free){?>
                                    <a href="javascript:;" class="download vip vipfree_downbtn" data-id="<?php echo $doc->id;?>"><i class="iconfont icon-huiyuan4"></i>VIP免费下载</a>
                                    <?php }?>
                                </div>
                                <p   id="loadtip1" class="ntip" style="<?php if($previewConfig['left_page_num']>0){ ?>display:none <?php }?>">已全部加载</p>
                                <div id="loadtip" class="banner-more-btn" style="<?php if($previewConfig['left_page_num']==0){ ?>display:none;<?php }?>" >
                                    <span class="moreBtn" style="text-align: center">
                                        <span>还剩<span id="leftpage"></span>页未读，</span>
                                        <span class="fc2e" id="loadmorepage">继续阅读</span>
                                    </span>
                                    <p class="down-arrow"></p>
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
                <div class="summary mt10">
                    <div class="summary-wrap">
                        <div class="summary-box">摘要：<p><?php echo $doc->description;?></p></div>
                        <span class="summary-open"><span class="fontC03">展开>></span></span>
                        <span class="summary-close fontC03">收起&lt;&lt;</span>
                    </div>
                </div>
                <?php }else{ if(!empty($description)){ ?>
                <div class="summary mt10">
                    <div class="summary-wrap">
                        <div class="summary-box"><p><?php echo $description;?></p></div>
                        <span class="summary-open"><span class="fontC03">展开>></span></span>
                        <span class="summary-close fontC03">收起&lt;&lt;</span>
                    </div>
                </div>
                <?php }}?>
                <!--全屏展示-->
                <div class="large_pop" style="z-index:999999;">
                    <div class="pop_box_wrap">
                        <div class="large_mask"></div>
                        <div class="large_cont_btn">
                            <div class="large_add"></div>
                            <div class="large_cut mt20"></div>
                            <div class="large_normal mt20"></div>
                        </div>
                        <!-- 头部信息 -->
                        <div class="large_top">
                            <div class="top_wrap row acenter jcenter">
                                <div class="large_title"><?php echo $doc->title.'.'.$doc->ext;?></div>
                                <div>
                                    <p>共<?php echo $fullPreviewConfig['page_num'];?>页,预览<?php echo $fullPreviewConfig['preview_num'];?>页</p>
                                </div>
                                <div class="large_small"></div>
                                <a href="javascript:;" class="large_down downbtn"  data-id="<?php echo $doc->id;?>"></a>
                            </div>
                        </div>
                        <!-- 内容区 -->
                        <div class="large_wrap">
                            <div class="mask"></div>
                            <div class="full_loadbar" >
                                <p   id="full_loadtip1" style="display:none">已全部加载</p>
                                <div id="full_loadtip">
                                    <span class="moreBtn" style="text-align: center">
                                        <span>还剩<span id="full_leftpage"></span>页未读，</span>
                                        <span class="fc2e" id="full_loadmorepage" style="cursor:pointer;">继续阅读</span>
                                    </span>
                                    <p class="down-arrow"></p>
                                </div>
                            </div>
                            <div class="img_wrap" id="fullpreview">
                                <?php for($i=1;$i<=$fullPreviewConfig['preview_num'];$i++){?>
                                <div class="fullpageunit fullpageunit_<?php echo $fullPreviewConfig['load_type'];?>" id="fullpageunit_<?php echo $i;?>" style="<?php if($i>$fullPreviewConfig['init_preview_num']){?> display:none <?php }?>" >
                                    <div class="fullpageunit_content" ></div>
                                </div>
                                <?php }?>
                            </div>
                        </div>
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
        <?php if(!empty( Yii::$app->controller->module->docconfig['disclaimer'])){ ?>
        <div class="vmainbom mt20 ">
            <div class="mt20"></div>
            <div><b>声明：</b><?php echo Yii::$app->controller->module->docconfig['disclaimer'];?></div>
            <div class="mt20"></div>
        </div>
        <?php }?>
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
<?php if(!(checkrobot()==true&&Yii::$app->params['seofaker'])){ ?>
<?php echo \app\modules\doc\widget\DocdownWidget::widget(['docConfig'=>$docConfig]); ?>
<?php echo \app\modules\doc\widget\DocactiveWidget::widget(); ?>
<?php if((Yii::$app->controller->module->posterconfig['on']||Yii::$app->controller->module->commissionconfig['on'])){  echo \app\common\widget\ShareWidget::widget(); } ?>

<?php
if(Yii::$app->controller->module->printconfig['open']&&$doc->is_print&&$doc->doc_type==1&&!in_array($doc->ext,['mp3','mp4','zip','rar'])) {
    echo \app\modules\doc\widget\DocprintWidget::widget(['doc'=>$doc]);
}
?>
<input id="visitrecord_script" type="hidden" value="<?php echo Url::to(['/ajax/visitrecord','table_name'=>$doc->shortTableName(),'data_id'=>$doc->id,'cat_id'=>$doc->cat_id,'request_from'=>REQUEST_FROM],true);?>" >
<script>
var previewConfig =  JSON.parse('<?php echo json_encode($previewConfig);?>');
var fullPreviewConfig =  JSON.parse('<?php echo json_encode($fullPreviewConfig);?>');
var doc_id = <?php echo $doc->id;?>;
var forbidden_copy = <?php echo intval(Yii::$app->controller->module->docconfig['forbidden_copy']);?>;
var loaddocpage = "<?php echo Url::to(['/ajax/loaddocpage'],true);?>";
var baseUrl = "<?php echo SiteUrl::docDetail($doc->id);?>";
var headerHeight = <?php echo !empty($adList)?380:270;?>;
var docConfig =  JSON.parse('<?php echo json_encode($docConfig);?>');
var rechargeUrl = "<?php echo SiteUrl::coincharge(get_url());?>";
var vipUrl = "<?php echo SiteUrl::vip(get_url());?>";
var vipName = "<?php echo Yii::$app->controller->module->baseconfig['viptit'];?>";
</script>
<script src="<?php echo $assetsUrl;?>/js/detail.js"></script>
<script src="<?php echo $assetsUrl;?>/js/docdown.js"></script>
<?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_share.php'); ?><?php $this->endContent(); ?>
<?php }?>