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
<?php if(check_baiduapp()){ ?>
<style>
.layui-m-layer_mobile2 .layui-m-layer_mobilechild{max-width:10rem;}
.layui-m-layer_mobilecont{line-height:0.5rem;}
.layui-m-layer_mobilebtn{height:0.75rem;line-height:0.75rem;}
.layui-m-layer_mobilechild,.layui-m-layer_mobilebtn span{font-size:0.25rem !important;}
</style>
<?php } ?>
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
            <?php
            //h5预览模式
            if($previewConfig['load_type']=='h5'){ ?>
            <link rel="stylesheet" href="<?php echo $assetsUrl;?>/css/base.min.css"/>
            <link rel="stylesheet" href="<?php echo $assetsUrl;?>/css/fancy.min.css"/>
            <link rel="stylesheet" href="<?php echo getFileUrl($h5code[0]);?>"/>
            <script src="<?php echo $assetsUrl;?>/js/pdf.js"></script>
            <style>
                #page-container{/*background:none;*/position:relative;padding:0.1rem;}
                #page-container .outer_page {
                    box-shadow:none;
                    /*border: 0.01rem solid #e4e5e5 !important;*/
                    border: 0.01rem solid #333 !important;
                    position: relative;
                    min-height: 3rem;
                    background: url('<?php echo $assetsUrl;?>/images/loading.gif') center center no-repeat;
                    margin:0.1rem 0;
                    background-color: #fff !important;
                }
                #page-container .outer_page.loaded{background:none;}
                <?php if(check_baiduapp()){ ?>
                #page-container .pf{box-shadow:none;display:none;margin:0 auto !important;width:100% !important;}
                <?php }else{ ?>
                #page-container .pf{box-shadow:none;display:none;margin:0 auto !important;}
                <?php }?>
            </style>
            <?php }else{ ?>
            <style>
                #page-container{background:none;position:relative;padding:0.1rem;}
                #page-container .outer_page {
                    box-shadow:none;
                    border: 0.01rem solid #e4e5e5 !important;
                    position: relative;
                    min-height: 3rem;
                    background: url('<?php echo $assetsUrl;?>/images/loading.gif') center center no-repeat;
                    margin:0.1rem;
                }
                #page-container .outer_page.loaded{background:none;}
                #page-container .pf{box-shadow:none;display:none;}
            </style>
            <?php }?>
            <div>
                <div id="sidebar" style="display:none">
                    <div id="outline"></div>
                </div>
                <div id="page-container" <?php if(Yii::$app->controller->module->docconfig['forbidden_copy']){?> oncontextmenu="return false" <?php }?> class="page-container">
                    <?php for($i=1;$i<=$previewConfig['preview_num'];$i++){?>
                        <!--加载广告-->
                        <?php if($i<=$previewConfig['init_preview_num']&&$previewConfig['left_page_num']>0&&$previewConfig['left_preview_num']){
                        if(!empty($adList)){?>
                        <div class="addiv" >
                            <div class="addivp">
                                <div class="adpre">
                                    <div class="adpcon">
                                        <a  href="<?php echo $adList[0]['url'];?>" >
                                            <img src="<?php echo getFileUrl($adList[0]['thumb']);?>" >
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php }}?>
                        <div class="outer_page outer_page_<?php echo $previewConfig['load_type'];?> <?php if($i<=$previewConfig['init_preview_num']&&$previewConfig['left_page_num']>0&&$previewConfig['left_preview_num']){?> loaded <?php }?>" id="pageunit_<?php echo $i;?>" style="<?php if($i>$previewConfig['init_preview_num']){?> display:none <?php }?>" >
                            <?php if(DocReal::getVipRights($doc->is_vip,$doc->vip_free,$doc->is_free,$doc->coin_price)>0&&Yii::$app->controller->module->docconfig['vipicon']){?>
                            <div class="rights<?php echo DocReal::getVipRights($doc->is_vip,$doc->vip_free,$doc->is_free,$doc->coin_price);?>"></div>
                            <?php }?>
                            <div class="pageunit_content" >
                                <?php if($i<=$previewConfig['init_preview_num']&&$previewConfig['left_page_num']>0&&$previewConfig['left_preview_num']){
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
                                    $previewConfig['start_page']++;
                                    $previewConfig['left_page_num']--;
                                    $previewConfig['left_preview_num']--;
                                }
                                ?>
                            </div>
                        </div>
                    <?php }?>
                </div>
                <div class="loading-indicator" style="display:none">
                    <img alt="加载中" src=""/>
                </div>
            </div>
            <?php if(in_array($doc->ext,['jpg','jpeg','png','gif','bmp'])){?>
            <div class="motag flexbetwen">
                <span><b>文件格式</b><i><?php echo strtoupper($doc->ext);?></i></span>
                <span><b>所属分类</b><i><?php echo DocReal::getTopCatName($doc->root_cat_id);?></i></span>
                <span><b>文件大小</b><i><?php echo sizecount($doc->filesize);?></i></span>
                <span><b>上传时间</b><i><?php echo get_date($doc->create_time,'Y-m-d');?></i></span>
            </div>
            <?php } ?>
            <!-- 翻页 -->
            <div class="readmores" style="<?php if(in_array($doc->ext,['jpg','jpeg','png','gif','bmp'])){ ?> display:none; <?php }?>">
                <div class="open-zhe"></div>
                <div class="bott" id="loadtip">
                    <div class="tolal">剩余<span id="leftpage"></span>页未读</div>
                    <a href="javascript:;" id="loadmorepage" class="readbtn">继续阅读<i class="iconfont icon-spread-line" ></i></a>
                </div>
                <div class="bott" id="loadtip1" style="display:none">
                    <div class="tolal">已全部加载</div>
                </div>
            </div>
        </div>
    </div>

    <!--底部工具条-->
    <?php echo \app\modules\doc\widget\DocbarwapWidget::widget(['doc'=>$doc,'docConfig'=>$docConfig]) ?>
    <!--推荐文档-->
    <?php echo \app\modules\doc\widget\DocrecwapWidget::widget(['doc'=>$doc]) ?>
    <!--支付-->
    <?php if(!(checkrobot()==true&&Yii::$app->params['seofaker'])){ ?>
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
    <?php }?>
</div>
<?php if(!(checkrobot()==true&&Yii::$app->params['seofaker'])){ ?>
<!--横幅广告模板-->
<div id="tempad" style="display:none">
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
<iframe id="downiframe" src="" style="display: none" ></iframe>
<?php
//返回首页
$this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/h5/views/layouts/_backhome.php');$this->endContent();
?>
<div style="height: 2rem;"></div>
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
var docConfig =  JSON.parse('<?php echo json_encode($docConfig);?>');
var vipUrl = "<?php echo SiteUrl::vip(get_url());?>";
var vipName = "<?php echo Yii::$app->controller->module->baseconfig['viptit'];?>";
var rechargeUrl = "<?php echo SiteUrl::coincharge(get_url());?>";
var loginUrl = "<?php echo SiteUrl::loginhome(get_url());?>";
var order_sn = '<?php echo $order_sn;?>';
var bindemailUrl = '<?php echo SiteUrl::bindemail(get_url());?>';
var myemail = '<?php echo Yii::$app->controller->userInfo['email'];?>';
</script>
<script src="<?php echo $assetsUrl;?>/js/detail.js"></script>
<script>
$(function(){
    //初始化未读页数
    if($('#page-container').length>0)
    {
        $('#leftpage').text(previewConfig.left_page_num);
        if(previewConfig.left_page_num==0)
        {
            $('#loadtip').hide();
            $('#loadtip1').show();
        }
    }

    //禁止复制
    if(forbidden_copy&&document.getElementsByClassName('page-container').length>0)
    {
        document.getElementsByClassName('page-container')[0].οncοntextmenu=new Function("event.returnValue=false");
        document.getElementsByClassName('page-container')[0].onselectstart=new Function("event.returnValue=false");
    }

    zoomit();
})

$(document).on("click", "#loadmorepage", function(){
    if(loadmorePage())
    {
        setTimeout(function(){showmorePage();},100);
    }
})

//将h5内容缩放到合适比例
function zoomit()
{
    <?php if(check_baiduapp()){ ?>
    if($("#page-container .pf").length>0)
    {
        var zoom = $(".outer_page").width()/$("#page-container .pf").width();
    }
    <?php if($previewConfig['load_type']=='h5'&&in_array($doc->ext,['doc','docx','pdf'])&&Yii::$app->controller->module->docconfig['mobzoom']){ ?>
    //控制内容单元的放大
    $(".pc:not(.zoom)").each(function(){
        var unit = $(this);
        var left = [];
        var minleft = 0;
        unit.find(".t").each(function(){
            left[left.length] = $(this).css('left').replace('px','');
        })
        if(left.length>0)
        {
            minleft = parseInt(Math.min.apply(null, left));
        }
        if(minleft<0)minleft=0;
        if(minleft>0)
        {
            var fixzoom = ((minleft*2)/$(unit).width()).toFixed(2);
            fixzoom = parseFloat(fixzoom);
            //放大
            $(unit).css("transform","scale("+(1+fixzoom)+")").addClass('zoom');
            //宽度调节
            var changeNum = (1-(1/(1+fixzoom)));
            var fixWidth = changeNum*((1+fixzoom)*unit.find(".c").width())*0.45;
            $(unit).css("margin-left","-"+fixWidth+'px');
            //高度调节
            var fixHeight = (fixzoom*unit.find(".c").height());
            $(unit).css({"height":($(unit).height()+fixHeight)+'px'});
            $(unit).parent().css({"height":$(unit).height()+'px'});
            unit.find(".c").css({"height":$(unit).height()+'px'});
            $(unit).css("margin-top","-"+fixHeight*(1+fixzoom)+'px');
        }
    })
    <?php }?>
    $("#page-container .pf").show();
    return;
    <?php }else{ ?>

        if($("#page-container .pf").length>0)
        {
            var zoom = $(".outer_page").width()/$("#page-container .pf").width();
            $("#page-container .pf").css("zoom",zoom).show();
        }

        <?php if($previewConfig['load_type']=='h5'&&in_array($doc->ext,['doc','docx','pdf'])&&Yii::$app->controller->module->docconfig['mobzoom']){ ?>
        //控制内容单元的放大
        $(".pc:not(.zoom)").each(function(){
            var unit = $(this);
            var left = [];
            var minleft = 0;
            unit.find(".t").each(function(){
                left[left.length] = $(this).css('left').replace('px','');
            })
            if(left.length>0)
            {
                minleft = parseInt(Math.min.apply(null, left));
            }
            if(minleft<0)minleft=0;
            if(minleft>0)
            {
                var fixzoom = ((minleft*2)/$(unit).width()).toFixed(2);
                fixzoom = parseFloat(fixzoom);
                $(unit).css('zoom',1+fixzoom).addClass('zoom');
                //宽度调节
                var changeNum = (1-(1/(1+fixzoom)));
                var fixWidthPercent = changeNum*100*0.52+'%';
                //高度调节
                var fixHeight = (fixzoom*unit.find(".c").height());
                $(unit).css({"height":($(unit).height()+fixHeight)+'px'});
                $(unit).parent().css({"height":$(unit).height()+'px'});
                unit.find(".c").css({"height":$(unit).height()+'px'});
                $(unit).css("transform","translate(-"+(fixWidthPercent)+",-"+fixHeight+"px)");
            }
        })
        <?php }?>
    <?php }?>
}

//显示更多内容块
function loadmorePage()
{
    for(var i=1;i<=previewConfig.step_preview_num;i++)
    {
        var page = parseInt(previewConfig.start_page)+1;
        if(page>previewConfig.preview_num||page>previewConfig.page_num) continue;
        var unitobj = $('#pageunit_'+page);
        $(unitobj).show();
    }
    return true;
}

//加载更多内容块内容
function showmorePage()
{
    //全部加载完毕
    if(previewConfig.left_page_num==0)
    {
        $('#loadtip').hide();
        $('#loadtip1').show();
        return;
    }

    //没有更多预览了
    if(previewConfig.left_preview_num==0){
        message('请下载后继续阅读');
        return;
    }

    for(var i=1;i<=previewConfig.step_preview_num;i++)
    {
        var page = parseInt(previewConfig.start_page)+1;
        if(page>previewConfig.preview_num||page>previewConfig.page_num) continue;
        var unitobj = $('#pageunit_'+page);
        $.ajax({
            type : 'get',
            async : false,
            url : loaddocpage,
            cache : false,
            data : {id:doc_id,page:page,type:previewConfig.load_type},
            success : function(result){
                $(unitobj).find('.pageunit_content').html(result.data);
                $(unitobj).before($('#tempad').html()).addClass('loaded').show();
                previewConfig.start_page++;
                previewConfig.left_page_num--;
                previewConfig.left_preview_num--;
                $('#leftpage').text(previewConfig.left_page_num);
                if(previewConfig.left_page_num==0)
                {
                    $('#loadtip').hide();
                    $('#loadtip1').show();
                    return;
                }
            }
        });
    }
    zoomit();

}

</script>
<style>
/*.fs0 {
    font-size: 1.5rem !important;
}
.fs1 {
    font-size: 1.4rem !important;
}*/
</style>

<?php }?>