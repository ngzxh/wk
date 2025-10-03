<?php
use yii\helpers\Url;
use app\common\components\SiteUrl;
use app\assets\WapAsset;
use app\modules\doc\models\DocReal;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $metaInfo[0];
Yii::$app->controller->keywords = $metaInfo[1];
Yii::$app->controller->description = $metaInfo[2];
Yii::$app->controller->searchtitle = $metaInfo[1];
?>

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
            <div class="doc-detail-content pd2">
                <?php echo $docData->content;?>
            </div>
            <div class="downvew pd2" id="paninfo">
                <div class="hd1 flexbetwen">
                    <div class="title flexstart"><h2>下载地址</h2></div>
                </div>
                <div class="downvew-con">
                    <?php if(!empty($doc->pan_pwd)||$docConfig['hasRights']){?>
                    <p style="display: inline-block;line-height:0.6rem !important;">网盘地址：<a href="<?php echo $doc->pan_url;?>" ><?php echo $doc->pan_url;?></a></p>
                    <?php }else{ ?>
                    <p style="display: inline-block;line-height:0.6rem !important;">网盘地址：<a href="javascript:;"><?php echo hide_user_name($doc->pan_url);?></a></p>
                    <?php }?>

                    <?php if(!empty($doc->pan_pwd)){?>
                    <p class="flexstart">
                        <span>提取码：<b id="pan_pwd"><?php echo $docConfig['hasRights']?'<input type="text" id="pan_pwd_input" value="'.$doc->pan_pwd.'" style="border:none;color:#666;width:1rem;">':'****';?></b></span>
                        <?php if($docConfig['hasRights']){ ?>
                        <a href="javascript:;" class="fuzbtn"  id="copy_panpwd" >复制</a>
                        <?php }else{ ?>
                        <a href="javascript:;" class="getma downbtn" >获取提取码</a>
                        <?php }?>
                    </p>
                    <?php }?>
                </div>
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
<iframe id="downiframe" src="" style="display: none"   ></iframe>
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
//复制提取码
$('#copy_panpwd').click(function(){
    var Url2=document.getElementById("pan_pwd_input").value;
    var oInput = document.createElement('input');
    oInput.value = Url2;
    document.body.appendChild(oInput);
    oInput.select(); // 选择对象
    document.execCommand("Copy"); // 执行浏览器复制命令
    oInput.className = 'oInput';
    oInput.style.display='none';
    message('复制成功');
})
</script>