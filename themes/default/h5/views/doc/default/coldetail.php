<?php
use app\common\components\SiteUrl;
use app\assets\WapAsset;
use app\modules\doc\models\DocReal;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $metaInfo[0];
Yii::$app->controller->keywords = $metaInfo[1];
Yii::$app->controller->description = $metaInfo[2];
Yii::$app->controller->searchtitle = $metaInfo[1];
//$this->registerMetaTag(['name' => 'keywords', 'content' => $metaInfo[1]], 'keywords');
//$this->registerMetaTag(['name' => 'description', 'content' => $metaInfo[2]], 'description');
//$this->registerMetaTag(['name' => 'searchtitle', 'content' => $metaInfo[1]], 'searchtitle');
?>
<div class="liss hejilis">
    <div class="innertop pd2">
        <span class="iconfont icon-left-line" id="goback"></span>
        <h2 class="title"><?php echo Yii::$app->controller->module->docconfig['colname'];?>详情</h2>
        <a class="gotosearch" href="<?php echo SiteUrl::search(getSysconfigValue('default_search_model'));?>">
            <span class="iconfont icon-chazhao6"><i></i></span>
        </a>
    </div>
    <div style="height: .9rem;"></div>
    <div class="htop">
        <h2><?php echo $doc->title;?></h2>
        <div class="flexbetwen">
            <div class="lefs flexstart">
                <a class="goubtn downbtn" href="javascript:;" data-id="<?php echo $doc->id;?>" >立即下载</a>
                <span>共<?php echo $doc->doc_num;?>份</span>
            </div>
            <?php if(Yii::$app->controller->checkFavor(DocReal::shortTableName(),$doc->id)){ ?>
            <a class="shoubtn dofavor on" href="javascript:;"  data-table_name="<?php echo DocReal::shortTableName();?>" data-id="<?php echo $doc->id;?>"  data-tips="收藏"><span class="tip">已收藏</span><i class="iconfont icon-shoucangxuanzhong"></i></a>
            <?php }else{ ?>
            <a class="shoubtn dofavor" href="javascript:;" data-table_name="<?php echo DocReal::shortTableName();?>" data-id="<?php echo $doc->id;?>"  data-tips="收藏"><span class="tip">+收藏</span><i class="iconfont icon-shoucang12"></i></a>
            <?php }?>
        </div>
    </div>
    <div class="list-container">
        <!-- 热推文档 -->
        <div class="hometab-content">
            <div class="doclist-box2 bgf" id="content_list">
                <?php foreach($resultList as $result){?>
                <dl class="clear">
                    <a href="<?php echo SiteUrl::docDetail($result['id']);?>">
                        <div class="flt">
                            <img src="<?php echo Yii::$app->controller->makeThumb($result['thumb'],320,362);?>">
                            <div class="file-label"><img src="<?php echo $assetsUrl;?>/images/icon/<?php echo DocReal::getExtImgName($result['ext']);?>.png" /></div>
                        </div>
                        <div class="rigt">
                            <h3 class="tit"><?php echo $result['title'];?></h3>
                            <p class="descp"><?php echo $result['description'];?></p>
                            <div class="other flexbetwen">
                                <div class="flexstart">
                                    <span><i class="iconfont icon-liulanjilu"></i><?php echo DocReal::getDocView($result['views']);?></span>
                                    <?php if(Yii::$app->controller->module->docconfig['hidedowns']){ if($result['page_num']||$result['packfiles']){ ?>
                                        <span><i class="iconfont icon-flow-owner"></i><?php echo DocReal::getShowPageNum($result['page_num'],$result['ext'],string2array($result['packfiles']),'文件');?></span>
                                    <?php }}else{ ?>
                                        <span><i class="iconfont icon-xiazai22"></i><?php echo DocReal::getDocDowns($result['downs']);?></span>
                                    <?php }?>
                                </div>
                                <?php if(Yii::$app->controller->module->docconfig['hidecoin']){ ?>
                                    <span><i class="iconfont icon-shijian9"></i><?php echo get_date($result['create_time'],'Y-m-d');?></span>
                                <?php }else{ ?>
                                    <span><i class="iconfont icon-jinbi2"></i><?php echo DocReal::getShowPriceForWap($result['coin_price']);?></span>
                                <?php }?>
                            </div>
                        </div>
                    </a>
                </dl>
                <?php }?>
            </div>
            <?php
            if($pageCount>1)
            {
                echo \app\common\widget\SlideloadWidget::widget(['count'=>$count,'pageCount'=>$pageCount,'currentPage'=>$currentPage,'ajaxUrl'=>get_url()]);
            }
            ?>
        </div>
    </div>
    <div style="height: 1rem;"></div>
</div>

<div class="views">
    <div class="paymenthod-box viewvip" id="paycon" style="display:none" >
        <div class="flexend">
            <div class="paycon bgf">
                <div class="closebtn iconfont icon-guanbi5" id="closebtn" onclick="$('#paycon').hide();"></div>
                <div class="payment-tips pd2 " style="line-height: 0.5rem;height: 0.5rem;<?php if($docConfig['discountAd']){ ?> margin-top:0.8rem <?php }?>"><?php echo $docConfig['discountAd']?$docConfig['discountAd']:'&nbsp;';?></div>
                <div class="privilege-container">
                    <?php echo \app\common\widget\PayWidget::widget(['act'=>'buydoc','docConfig'=>$docConfig,'return_url'=>SiteUrl::colDetail($doc->id)]); ?>
                </div>
            </div>
        </div>
    </div>
</div>
<iframe id="downiframe" src="" style="display: none"   ></iframe>
<script>
var baseUrl = "<?php echo SiteUrl::colDetail($doc->id);?>";
var docConfig =  JSON.parse('<?php echo json_encode($docConfig);?>');
var vipUrl = "<?php echo SiteUrl::vip(get_url());?>";
var vipName = "<?php echo Yii::$app->controller->module->baseconfig['viptit'];?>";
var rechargeUrl = "<?php echo SiteUrl::coincharge(get_url());?>";
var loginUrl = "<?php echo SiteUrl::loginhome(get_url());?>";
var order_sn = '<?php echo $order_sn;?>';
</script>
<script src="<?php echo $assetsUrl;?>/js/detail.js"></script>