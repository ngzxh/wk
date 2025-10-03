<?php
use app\common\components\SiteUrl;
use app\assets\PcAsset;
use app\assets\PluginsAsset;
use app\modules\doc\models\DocReal;
use app\common\components\MultiSearchUrl;
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
$pluginsAsset = PluginsAsset::register($this);
$pluginsUrl = $pluginsAsset->baseUrl;
$this->title = $title;
Yii::$app->controller->keywords = $keywords;
Yii::$app->controller->description = $description;
//$this->registerMetaTag(['name' => 'keywords', 'content' => $keywords], 'keywords');
//$this->registerMetaTag(['name' => 'description', 'content' => $description], 'description');
?>
<?php $this->registerCssFile($assetsUrl.'/css/index.css');?>
<link rel="stylesheet" href="<?php echo $pluginsUrl;?>/swiper/swiper.min.css"/>
<!-- /header 结束-->
<div id="banner">
    <div class="search flexcenter">
        <div class="logo"><a href="<?php echo SiteUrl::home();?>"><img src="<?php echo getFileUrl(Yii::$app->controller->module->imageconfig['homelogo']);?>"/></a></div>
        <div class="main1">
            <div class="inputbox">
                <form action="<?php echo SiteUrl::searchSwitch();?>" method="get"  id="searchform" >
                    <?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_searchmodels.php'); ?><?php $this->endContent(); ?>
                    <input  type="text" name="keywords"  placeholder="输入关键词" autocomplete="off">
                    <span class="iconfont icon-chazhao3"  onclick="if($(this).siblings('input[name=keywords]').val()==''){message('请输入关键词');return;}$(this).parents('#searchform')[0].submit();"></span>
                </form>
            </div>
            <?php if(!empty($hotWords)){?>
            <div class="hot-words">
                <span>热门搜索:</span>
                <?php foreach($hotWords as $hotword){?>
                <span class="wt2"><a class="hotword" href="<?php echo SiteUrl::search($hotword['content_model_id'],$hotword['keyword']);?>" target="_blank"><?php echo $hotword['keyword'];?></a></span>
                <?php }?>
            </div>
            <?php }?>
        </div>
    </div>
    <div class="banner" >
        <div class="swiper-container bannerlist">
            <div class="swiper-wrapper">
                <?php if(is_array($bannerList))foreach($bannerList as $k=>$banner){?>
                <div class="swiper-slide banner-blue<?php echo ($k+1);?>" style="<?php if($banner->bgcolor){ echo "background:".$banner->bgcolor;}?>">
                    <a href="<?php echo $banner->url?$banner->url:'javascript:;';?>">
                        <img data-src="<?php echo getFileUrl($banner->thumb);?>" class="swiper-lazy">
                        <div class="swiper-lazy-preloader swiper-lazy-preloader-white"></div>
                    </a>
                </div>
                <?php }?>
            </div>
            <!-- Add Pagination -->
            <div class="swiper-pagination swiper-pagination-white"></div>
            <!-- Navigation -->
            <div class="swiper-button-next swiper-button-white"></div>
            <div class="swiper-button-prev swiper-button-white"></div>
        </div>
    </div>
</div>

<!-- 公告 start -->
<div class="notice contain mt25 flexbetwen radius">
    <div class="swiper-wrapper cc">
        <div class="lab"><span class="iconfont icon-affiche"></span></div>
        <div class="swiper noticelist">
            <ul class="list swiper-wrapper">
                <?php if(is_array($announceList))foreach($announceList as $announce){?>
                <li class="swiper-slide">
                    <a  href="<?php echo SiteUrl::announce($announce->id);?>" target="_blank">
                        <strong><?php echo $announce->title;?></strong>
                        <span>发布作者：<?php echo $announce->username;?></span>
                        <span>发表时间：<?php echo get_date($announce->create_time,'Y-m-d');?></span>
                        <span>浏览量：<?php echo $announce->hits;?>次</span>
                    </a>
                </li>
                <?php }?>
            </ul>
        </div>
    </div>
    <div class="more">
        <span><?php echo docnumConvert($docnum);?></span>
        <?php if($predayNum>0){?> <span>，今日新增<b><?php echo $predayNum;?></b>份</span><?php }?>
    </div>
</div>

<!-- 首页推荐链接 -->
<?php if(!empty($topLinkList)){ ?>
<div class="lanlist wd126 mt20">
    <div class="lanlist-mian">
        <?php if(is_array($topLinkList))foreach($topLinkList as $k=>$topLink){?>
        <div class="lanlist-item">
            <h1><a href="<?php echo $topLink['url']?$topLink['url']:'javascript:;';?>" class="font<?php echo ($k+1);?>"><i class="<?php echo $topLink['iconfont'];?>"></i><?php echo $topLink['title'];?></a></h1>
            <div class="lanlist-childs">
                <?php if(is_array($topLink['childs']))foreach($topLink['childs'] as $childLink){?>
                <a href="<?php echo $childLink['url']?$childLink['url']:'javascript:;';?>"   target="<?php echo $childLink['blank']?'_blank':'_self';?>"><?php echo $childLink['title'];?><?php if($childLink['is_new']){?><i class="new">新</i><?php } ?><?php if($childLink['is_hot']){ ?><i class="hot">热</i><?php } ?></a>
                <?php }?>
            </div>
        </div>
        <?php }?>
    </div>
</div>
<?php }?>
<!--横幅广告-->
<?php if(!empty($imgAd)){?>
<div class="wowen_ad wd12 mt20">
    <a href="<?php echo $imgAd[0]['url']?$imgAd[0]['url']:'javascript:;';?>" target="_blank"><img src="<?php echo getFileUrl($imgAd[0]['thumb']);?>"/></a>
</div>
<?php }?>
<div class="maincon1 contain cc mt20">
    <div class="sift h683 fl">
        <div class="hd1 flexbetwen">
            <div class="title flexstart"><h2>最新<?php echo Yii::$app->controller->module->docconfig['docname']; ?></h2><span><?php echo Yii::$app->controller->module->docconfig['newlogan'];?></span></div>
            <div class="more">
                <a href="<?php echo SiteUrl::docList();?>"  target="_blank">查看更多<span class="iconfont icon-right-line"></span></a>
            </div>
        </div>
        <ul class="list">
            <?php if(is_array($newDocList))foreach($newDocList as $newDoc){?>
            <li>
                <a href="<?php echo SiteUrl::docDetail($newDoc->id);?>" title="<?php echo $newDoc->title;?>"  target="_blank">
                    <div class="cover">
                        <?php if(($newDoc->is_vip||$newDoc->vip_free||$newDoc->is_free)&&Yii::$app->controller->module->docconfig['vipicon']){?>
                        <div class="viponly" ><span class="layui-badge"><?php echo DocReal::getVipTit($newDoc->is_vip,$newDoc->vip_free,$newDoc->is_free,$newDoc->coin_price);?></span></div>
                        <?php }?>
                        <img class="pic" src="<?php echo Yii::$app->controller->makeThumb($newDoc->thumb,320,362);?>" />
                        <img class="doc1"  src="<?php echo $assetsUrl;?>/images/icon/<?php echo DocReal::getExtImgName($newDoc->ext);?>.png"/>
                    </div>
                    <strong class="title"><?php echo $newDoc->title;?></strong>
                    <div class="itemdate flexbetwen">
                        <span><?php echo get_date($newDoc->create_time,'Y-m-d');?></span>
                        <span><i class="iconfont icon-liulan3"></i><?php echo DocReal::getDocView($newDoc->views);?></span>
                    </div>
                </a>
            </li>
            <?php }?>
        </ul>
    </div>
    <div class="auth fr">
        <div class="authtop">
            <?php if(Yii::$app->controller->hasLogined()){?>
            <div class="login">
                <a href="javascript:;" class="flexcenter">
                    <div class="avatar">
                        <img src="<?php echo Yii::$app->controller->makeAvatar(Yii::$app->controller->userInfo['avatar'],200,200);?>" >
                    </div>
                    <h3><?php echo str_cut(Yii::$app->controller->userInfo['nick_name'],0,7);?></h3>
                </a>
            </div>
            <div class="uservip flexcenter">
                <div class="list1">
                    <div class="num"><?php echo Yii::$app->controller->userInfo['doc_num'];?></div>
                    <div class="dec"><?php echo Yii::$app->controller->module->docconfig['docname']; ?></div>
                </div>
                <div class="list1">
                    <div class="num"><?php echo Yii::$app->controller->userInfo['fans_num'];?></div>
                    <div class="dec">粉丝</div>
                </div>
                <div class="list1">
                    <div class="num"><?php echo Yii::$app->controller->userInfo['coin'];?></div>
                    <div class="dec"><?php echo Yii::$app->controller->module->coinconfig['coin_name'];?></div>
                </div>
            </div>
            <?php }else{?>
            <div class="login poplogin">
                <a href="javascript:;" class="flexcenter">
                    <div class="avatar">
                        <span class="iconfont icon-wode"></span>
                    </div>
                    <h3>登录享以下特权</h3>
                </a>
            </div>
            <div class="uservip flexcenter">
                <div class="list1">
                    <div class="num">0</div>
                    <div class="dec"><?php echo Yii::$app->controller->module->docconfig['docname']; ?></div>
                </div>
                <div class="list1">
                    <div class="num">0</div>
                    <div class="dec">粉丝</div>
                </div>
                <div class="list1">
                    <div class="num">0</div>
                    <div class="dec"><?php echo Yii::$app->controller->module->coinconfig['coin_name'];?></div>
                </div>
            </div>
            <?php }?>
            <div class="enjoy">
                <ul class="flexcenter">
                    <li>
                        <i class="iconfont icon-yonghutongbu"></i>
                        <span>多端同步记录</span>
                    </li>
                    <li>
                        <i class="iconfont icon-yunxiazai"></i>
                        <span>高速下载文档</span>
                    </li>
                    <li>
                        <i class="iconfont icon-bianjiwenjian"></i>
                        <span>免费文档工具</span>
                    </li>
                    <li>
                        <i class="iconfont  icon-zhuanqian"></i>
                        <span>分享文档赚钱</span>
                    </li>
                    <li>
                        <i class="iconfont  icon-choujiang1"></i>
                        <span>每日登录抽奖</span>
                    </li>
                    <li>
                        <i class="iconfont  icon-youzhi"></i>
                        <span>优质衍生服务</span>
                    </li>
                </ul>
                <div class="btns">
                     <?php if(Yii::$app->controller->hasLogined()){?>
                     <a class="btn btn-upload" href="<?php echo SiteUrl::vip();?>" ><?php echo Yii::$app->controller->userInfo['vip_name']?Yii::$app->controller->userInfo['vip_name']:'加入VIP';?></a>
                     <?php }else{?>
                     <a class="btn btn-login poplogin" href="javascript:;">立即登录</a>
                     <?php }?>
                </div>
            </div>
        </div>
        <div class="guarantee">
            <div class="hd1 title flexbetwen">
                <h3>用户动态</h3>
                <div class="more" style="display:none">
                    <a href="javascript:;" target="_blank">更多<i class="iconfont icon-right-line"></i></a>
                </div>
            </div>
            <div class="userbox">
                <div class="bd">
                    <ul class="userlist">
                        <?php if(is_array($newDownLogs))foreach($newDownLogs as $newDownLog){?>
                        <li>
                            <div class="loglistl">
                                <a href="<?php echo $newDownLog['url'];?>" target="_blank"><img src="<?php echo $newDownLog['avatar'];?>" /></a>
                            </div>
                            <div class="loglistr">
                                <a class="tit" href="javascript:;" >
                                    <span class="auther"><?php echo $newDownLog['nick_name'];?></span>
                                    <span class="time"><?php echo $newDownLog['date'];?></span>
                                </a>
                                <div class="content">下载<a href='<?php echo $newDownLog['url'];?>' target='_blank' >《<?php echo $newDownLog['title'];?>》</a></div>
                            </div>
                        </li>
                        <?php }?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="wd12 home-tui mt20 cc">
    <div class="category pd20 fl">
        <div class="rank_wrapl row">
            <div class="rank_box">
                <div class="hd1 title flexbetwen">
                    <h2><a href="<?php echo SiteUrl::docList();?>" target="_blank">推荐<?php echo Yii::$app->controller->module->docconfig['docname']; ?></a></h2>
                </div>
                <ul class="column boderr mt10">
                    <?php if(is_array($recDocList))foreach($recDocList as $k=>$recDoc){?>
                    <li>
                        <a href="<?php echo SiteUrl::docDetail($recDoc->id);?>" target="_blank" title="<?php echo $recDoc->title;?>" class="list_txt row acenter">
                            <span class="num num<?php echo ($k+1);?>"><?php echo ($k+1);?></span>
                            <p class="ml5"><?php echo $recDoc->title;?></p>
                            <img class="icog"  src="<?php echo $assetsUrl;?>/images/icon/s-<?php echo DocReal::getExtImgName($recDoc->ext);?>.png"/>
                            <?php if($recDoc->is_elected){?><div class="good-label ml5 shrink">精品</div><?php }?>
                        </a>
                        <a href="<?php echo SiteUrl::docDetail($recDoc->id);?>" target="_blank"  title="<?php echo $recDoc->title;?>" class="list_pic row acenter mt10" style="display:<?php echo $k==0?'flex':'none';?>;">
                            <div class="file_pic row jcenter">
                                <?php if($recDoc->is_original){?><div class="original_icon">原创</div><?php }?>
                                <img class="img2" src="<?php echo Yii::$app->controller->makeThumb($recDoc->thumb,494,278,2);?>">
                                <div class="maskbg row aend between">
                                    <div class="bor_white fontS12 fontC07"><?php echo DocReal::typeOptions($recDoc->doc_type);?></div>
                                    <div class="txt">
                                        <span class="iconfont icon-huo"></span><?php echo DocReal::getDocDowns($recDoc->downs);?>
                                    </div>
                                </div>
                            </div>
                            <div class="lineH18 column fontC02 fontS12 ml10">
                                <p>栏目：<?php echo DocReal::getTopCatName($recDoc->root_cat_id);?></p>
                                <p>上传时间：<?php echo get_date($recDoc->create_time,'Y-m-d');?></p>
                                <p>标签：<?php echo DocReal::getFirstTag($recDoc->tags);?></p>
                                <?php if(Yii::$app->controller->module->docconfig['hideownernick']){ if($recDoc->page_num||$recDoc->data->packfiles){ ?>
                                <p><?php echo $recDoc->data->packfiles?'文件数量：':'页数：';?><?php echo DocReal::getShowPageNum($recDoc->page_num,$recDoc->ext,string2array($recDoc->data->packfiles));?></p>
                                <?php }}else{ ?>
                                <p>作者：<?php echo Yii::$app->controller->getOwnername($recDoc->user->user_id,$recDoc->user->nick_name);?></p>
                                <?php }?>
                                <?php if(Yii::$app->controller->module->docconfig['hidecoin']){ if($recDoc->filesize) { ?>
                                 <p>大小：<?php echo sizecount($recDoc->filesize);?></p>
                                <?php }}else{ ?>
                                <p>价格：<?php echo DocReal::getShowPrice($recDoc->coin_price);?></p>
                                <?php }?>
                            </div>
                        </a>
                    </li>
                    <?php } ?>
                </ul>
            </div>
            <div class="rank_box">
                <div class="row hd1 title acenter">
                    <h2><a href="<?php echo SiteUrl::docList();?>" target="_blank">热门<?php echo Yii::$app->controller->module->docconfig['docname']; ?></a></h2>
                    <div class="home_labels row">
                        <a class="fontS12 ml10 active" href="javascript:;">周榜</a>
                        <a class="fontS12 ml10" href="javascript:;">月榜</a>
                        <a class="fontS12 ml10" href="javascript:;">季榜</a>
                    </div>
                </div>
                <div class="hover_content">
                    <ul class="hover_pane column mt10" style="display: block;">
                        <?php if(is_array($weekRankList))foreach($weekRankList as $k=>$recDoc){?>
                        <li>
                            <a href="<?php echo SiteUrl::docDetail($recDoc->id);?>" target="_blank" title="<?php echo $recDoc->title;?>" class="list_txt row acenter">
                                <span class="num num<?php echo ($k+1);?>"><?php echo ($k+1);?></span>
                                <p class="ml5"><?php echo $recDoc->title;?></p>
                                <img class="icog"  src="<?php echo $assetsUrl;?>/images/icon/s-<?php echo DocReal::getExtImgName($recDoc->ext);?>.png"/>
                                <?php if($recDoc->is_elected){?><div class="good-label ml5 shrink">精品</div><?php }?>
                            </a>
                            <a href="<?php echo SiteUrl::docDetail($recDoc->id);?>" target="_blank"  title="<?php echo $recDoc->title;?>" class="list_pic row acenter mt10" style="display:<?php echo $k==0?'flex':'none';?>;">
                                <div class="file_pic row jcenter">
                                    <?php if($recDoc->is_original){?><div class="original_icon">原创</div><?php }?>
                                    <img class="img2" src="<?php echo Yii::$app->controller->makeThumb($recDoc->thumb,494,278,2);?>">
                                    <div class="maskbg row aend between">
                                        <div class="bor_white fontS12 fontC07"><?php echo DocReal::typeOptions($recDoc->doc_type);?></div>
                                        <div class="txt">
                                            <span class="iconfont icon-huo"></span><?php echo DocReal::getDocDowns($recDoc->downs);?>
                                        </div>
                                    </div>
                                </div>
                                <div class="lineH18 column fontC02 fontS12 ml10">
                                    <p>栏目：<?php echo DocReal::getTopCatName($recDoc->root_cat_id);?></p>
                                    <p>上传时间：<?php echo get_date($recDoc->create_time,'Y-m-d');?></p>
                                    <p>标签：<?php echo DocReal::getFirstTag($recDoc->tags);?></p>
                                    <?php if(Yii::$app->controller->module->docconfig['hideownernick']){ if($recDoc->page_num||$recDoc->data->packfiles){ ?>
                                        <p><?php echo $recDoc->data->packfiles?'文件数量：':'页数：';?><?php echo DocReal::getShowPageNum($recDoc->page_num,$recDoc->ext,string2array($recDoc->data->packfiles));?></p>
                                    <?php }}else{ ?>
                                        <p>作者：<?php echo Yii::$app->controller->getOwnername($recDoc->user->user_id,$recDoc->user->nick_name);?></p>
                                    <?php }?>
                                    <?php if(Yii::$app->controller->module->docconfig['hidecoin']){ if($recDoc->filesize) { ?>
                                        <p>大小：<?php echo sizecount($recDoc->filesize);?></p>
                                    <?php }}else{ ?>
                                        <p>价格：<?php echo DocReal::getShowPrice($recDoc->coin_price);?></p>
                                    <?php }?>
                                </div>
                            </a>
                        </li>
                        <?php }?>
                    </ul>
                    <ul class="hover_pane column mt10" style="display: none;">
                        <?php if(is_array($monthRankList))foreach($monthRankList as $k=>$recDoc){?>
                        <li>
                            <a href="<?php echo SiteUrl::docDetail($recDoc->id);?>" target="_blank" title="<?php echo $recDoc->title;?>" class="list_txt row acenter">
                                <span class="num num<?php echo ($k+1);?>"><?php echo ($k+1);?></span>
                                <p class="ml5"><?php echo $recDoc->title;?></p>
                                <img class="icog"  src="<?php echo $assetsUrl;?>/images/icon/s-<?php echo DocReal::getExtImgName($recDoc->ext);?>.png"/>
                                <?php if($recDoc->is_elected){?><div class="good-label ml5 shrink">精品</div><?php }?>
                            </a>
                            <a href="<?php echo SiteUrl::docDetail($recDoc->id);?>" target="_blank"  title="<?php echo $recDoc->title;?>" class="list_pic row acenter mt10" style="display:<?php echo $k==0?'flex':'none';?>;">
                                <div class="file_pic row jcenter">
                                    <?php if($recDoc->is_original){?><div class="original_icon">原创</div><?php }?>
                                    <img class="img2" src="<?php echo Yii::$app->controller->makeThumb($recDoc->thumb,494,278,2);?>">
                                    <div class="maskbg row aend between">
                                        <div class="bor_white fontS12 fontC07"><?php echo DocReal::typeOptions($recDoc->doc_type);?></div>
                                        <div class="txt">
                                            <span class="iconfont icon-huo"></span><?php echo DocReal::getDocDowns($recDoc->downs);?>
                                        </div>
                                    </div>
                                </div>
                                <div class="lineH18 column fontC02 fontS12 ml10">
                                    <p>栏目：<?php echo DocReal::getTopCatName($recDoc->root_cat_id);?></p>
                                    <p>上传时间：<?php echo get_date($recDoc->create_time,'Y-m-d');?></p>
                                    <p>标签：<?php echo DocReal::getFirstTag($recDoc->tags);?></p>
                                    <?php if(Yii::$app->controller->module->docconfig['hideownernick']){ if($recDoc->page_num||$recDoc->data->packfiles){ ?>
                                        <p><?php echo $recDoc->data->packfiles?'文件数量：':'页数：';?><?php echo DocReal::getShowPageNum($recDoc->page_num,$recDoc->ext,string2array($recDoc->data->packfiles));?></p>
                                    <?php }}else{ ?>
                                        <p>作者：<?php echo Yii::$app->controller->getOwnername($recDoc->user->user_id,$recDoc->user->nick_name);?></p>
                                    <?php }?>
                                    <?php if(Yii::$app->controller->module->docconfig['hidecoin']){ if($recDoc->filesize) { ?>
                                        <p>大小：<?php echo sizecount($recDoc->filesize);?></p>
                                    <?php }}else{ ?>
                                        <p>价格：<?php echo DocReal::getShowPrice($recDoc->coin_price);?></p>
                                    <?php }?>
                                </div>
                            </a>
                        </li>
                        <?php } ?>
                    </ul>
                    <ul class="hover_pane column mt10" style="display: none;">
                        <?php if(is_array($sesRankList))foreach($sesRankList as $k=>$recDoc){?>
                        <li>
                            <a href="<?php echo SiteUrl::docDetail($recDoc->id);?>" target="_blank" title="<?php echo $recDoc->title;?>" class="list_txt row acenter">
                                <span class="num num<?php echo ($k+1);?>"><?php echo ($k+1);?></span>
                                <p class="ml5"><?php echo $recDoc->title;?></p>
                                <img class="icog"  src="<?php echo $assetsUrl;?>/images/icon/s-<?php echo DocReal::getExtImgName($recDoc->ext);?>.png"/>
                                <?php if($recDoc->is_elected){?><div class="good-label ml5 shrink">精品</div><?php }?>
                            </a>
                            <a href="<?php echo SiteUrl::docDetail($recDoc->id);?>" target="_blank"  title="<?php echo $recDoc->title;?>" class="list_pic row acenter mt10" style="display:<?php echo $k==0?'flex':'none';?>;">
                                <div class="file_pic row jcenter">
                                    <?php if($recDoc->is_original){?><div class="original_icon">原创</div><?php }?>
                                    <img class="img2" src="<?php echo Yii::$app->controller->makeThumb($recDoc->thumb,494,278,2);?>">
                                    <div class="maskbg row aend between">
                                    <div class="bor_white fontS12 fontC07"><?php echo DocReal::typeOptions($recDoc->doc_type);?></div>
                                        <div class="txt">
                                        <span class="iconfont icon-huo"></span><?php echo DocReal::getDocDowns($recDoc->downs);?>
                                        </div>
                                    </div>
                                </div>
                                <div class="lineH18 column fontC02 fontS12 ml10">
                                    <p>栏目：<?php echo DocReal::getTopCatName($recDoc->root_cat_id);?></p>
                                    <p>上传时间：<?php echo get_date($recDoc->create_time,'Y-m-d');?></p>
                                    <p>标签：<?php echo DocReal::getFirstTag($recDoc->tags);?></p>
                                    <?php if(Yii::$app->controller->module->docconfig['hideownernick']){ if($recDoc->page_num||$recDoc->data->packfiles){ ?>
                                        <p><?php echo $recDoc->data->packfiles?'文件数量：':'页数：';?><?php echo DocReal::getShowPageNum($recDoc->page_num,$recDoc->ext,string2array($recDoc->data->packfiles));?></p>
                                    <?php }}else{ ?>
                                        <p>作者：<?php echo Yii::$app->controller->getOwnername($recDoc->user->user_id,$recDoc->user->nick_name);?></p>
                                    <?php }?>
                                    <?php if(Yii::$app->controller->module->docconfig['hidecoin']){ if($recDoc->filesize) { ?>
                                        <p>大小：<?php echo sizecount($recDoc->filesize);?></p>
                                    <?php }}else{ ?>
                                        <p>价格：<?php echo DocReal::getShowPrice($recDoc->coin_price);?></p>
                                    <?php }?>
                                </div>
                            </a>
                        </li>

                        <?php }?>
                    </ul>
                </div>
            </div>
        <!-- 收益排行榜 -->
        </div>
    </div>
    <div class="rank_wrapr radius fr">
        <div class="rank_box">
            <div class="row hd1 title between acenter">
                <h3><a href="javascript:;" ><?php echo Yii::$app->controller->module->baseconfig['incomerank']?'收益':'创作';?>排行</a></h3>
                <?php if(!empty($monthRanks)&&!empty($yearRanks)&&count($monthRanks)>=8){ ?>
                <div class="home_labels row">
                    <a class="fontS12 ml10 active" href="javascript:;">月榜</a>
                    <a class="fontS12 ml10" href="javascript:;">年榜</a>
                </div>
                <?php }?>
            </div>
            <div class="hover_content incomerank">
                <?php if(!empty($monthRanks)&&!empty($yearRanks)&&count($monthRanks)>=8){ ?>
                <ul class="hover_pane row mt10" style="display: block;">
                    <div class="profit-wrap row fwrap">
                        <?php if(is_array($monthRanks))foreach(array_slice($monthRanks,0,8) as $k=>$rankInfo){?>
                        <div class="profit-content">
                            <div class="profit-text row">
                                <a <?php echo Yii::$app->controller->getUpage($rankInfo['user_id'],$rankInfo['open_home']);?> class="flexbetwen"  >
                                    <?php if($k<3){ ?>
                                    <img class="profit-pic" src="<?php echo $assetsUrl;?>/images/No_<?php echo ($k+1);?>.png">
                                    <?php }else{ ?>
                                    <div class="profit-num"><?php echo ($k+1);?></div>
                                    <?php } ?>
                                    <div class="profitl flexstart">
                                        <img class="profit-photo"  src="<?php echo Yii::$app->controller->makeAvatar(Yii::$app->controller->getOwneravatar($rankInfo['user_id'],$rankInfo['avatar']),200,200);?>">
                                        <div class="name1"><?php echo str_cut(Yii::$app->controller->getOwnername($rankInfo['user_id'],$rankInfo['nick_name']),0,7);?></div>
                                    </div>
                                    <div class="desc mt5">
                                        <span class="ml5"><?php echo Yii::$app->controller->module->baseconfig['incomerank']?'收益':'上传'.Yii::$app->controller->module->docconfig['docname'];?> :</span>
                                        <span class="ml5"><?php echo Yii::$app->controller->module->baseconfig['incomerank']?$rankInfo['ranknum'].Yii::$app->controller->module->coinconfig['coin_name']:$rankInfo['ranknum'].'份';?></span>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <?php }?>
                    </div>
                </ul>
                <ul class="hover_pane column mt10" style="display: none;">
                    <div class="profit-wrap row fwrap">
                        <?php if(is_array($yearRanks))foreach(array_slice($yearRanks,0,8) as $k=>$rankInfo){?>
                            <div class="profit-content">
                                <div class="profit-text row">
                                    <a <?php echo Yii::$app->controller->getUpage($rankInfo['user_id'],$rankInfo['open_home']);?> class="flexbetwen"  >
                                        <?php if($k<3){ ?>
                                        <img class="profit-pic" src="<?php echo $assetsUrl;?>/images/No_<?php echo ($k+1);?>.png">
                                        <?php }else{ ?>
                                        <div class="profit-num"><?php echo ($k+1);?></div>
                                        <?php } ?>
                                        <div class="profitl flexstart">
                                            <img class="profit-photo"  src="<?php echo Yii::$app->controller->makeAvatar(Yii::$app->controller->getOwneravatar($rankInfo['user_id'],$rankInfo['avatar']),200,200);?>">
                                            <div class="name1"><?php echo str_cut(Yii::$app->controller->getOwnername($rankInfo['user_id'],$rankInfo['nick_name']),0,7);?></div>
                                        </div>
                                        <div class="desc mt5">
                                            <span class="ml5"><?php echo Yii::$app->controller->module->baseconfig['incomerank']?'收益':'上传'.Yii::$app->controller->module->docconfig['docname'];?> :</span>
                                            <span class="ml5"><?php echo Yii::$app->controller->module->baseconfig['incomerank']?$rankInfo['ranknum'].Yii::$app->controller->module->coinconfig['coin_name']:$rankInfo['ranknum'].'份';?></span>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        <?php }?>
                    </div>
                </ul>
                <?php }else{ ?>
                <ul class="hover_pane row mt10" style="display: block;">
                    <div class="profit-wrap row fwrap">
                        <?php if(is_array($allRanks))foreach(array_slice($allRanks,0,8) as $k=>$rankInfo){?>
                            <div class="profit-content">
                                <div class="profit-text row">
                                    <a <?php echo Yii::$app->controller->getUpage($rankInfo['user_id'],$rankInfo['open_home']);?> class="flexbetwen"  >
                                        <?php if($k<3){ ?>
                                            <img class="profit-pic" src="<?php echo $assetsUrl;?>/images/No_<?php echo ($k+1);?>.png">
                                        <?php }else{ ?>
                                            <div class="profit-num"><?php echo ($k+1);?></div>
                                        <?php } ?>
                                        <div class="profitl flexstart">
                                            <img class="profit-photo"  src="<?php echo Yii::$app->controller->makeAvatar(Yii::$app->controller->getOwneravatar($rankInfo['user_id'],$rankInfo['avatar']),200,200);?>">
                                            <div class="name1"><?php echo str_cut(Yii::$app->controller->getOwnername($rankInfo['user_id'],$rankInfo['nick_name']),0,7);?></div>
                                        </div>
                                        <div class="desc mt5">
                                            <span class="ml5"><?php echo Yii::$app->controller->module->baseconfig['incomerank']?'收益':'上传'.Yii::$app->controller->module->docconfig['docname'];?> :</span>
                                            <span class="ml5"><?php echo Yii::$app->controller->module->baseconfig['incomerank']?$rankInfo['ranknum'].Yii::$app->controller->module->coinconfig['coin_name']:$rankInfo['ranknum'].'份';?></span>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        <?php }?>
                    </div>
                </ul>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<!-- 推荐合集 -->
<?php if(count($recColList)){?>
<div class="home-topic wd126 mt20">
    <div class="hd1 title flexbetwen p15">
        <h2>推荐<?php echo Yii::$app->controller->module->docconfig['colname'];?></h2>
        <div class="more">
            <a href="<?php echo SiteUrl::colList();?>"  target="_blank">更多<i class="iconfont icon-right-line"></i></a>
        </div>
    </div>
    <div class="home-topic-wrap row acenter fwrap p20">
        <?php if(is_array($recColList))foreach($recColList as $recCol){?>
        <div class="hbox">
            <a class="column" href="<?php echo SiteUrl::colDetail($recCol->id);?>" title="<?php echo $recCol->title;?>" target="_blank">
                <div class="pics">
                    <img src="<?php echo Yii::$app->controller->makeThumb($recCol->thumb,920,620);?>">
                </div>
                <p class="htitle"><?php echo $recCol->title;?></p>
            </a>
            <div class="row acenter between p10">
                <div class="fontC05">共<?php echo $recCol->doc_num;?>份</div>
                <!--未收藏-->
                <div class="dofavor favorself collect-nor <?php if(Yii::$app->controller->checkFavor($recCol::shortTableName(),$recCol->id)){ ?> on <?php }?> row acenter jcenter"  data-table_name="<?php echo $recCol::shortTableName();?>" data-id="<?php echo $recCol->id;?>" data-tips="收藏">
                    <div class="cang"><span class="iconfont icon-alreadystar"></span></div>
                    <p class="favortxt" data-tip="收藏"><?php if(Yii::$app->controller->checkFavor($recCol::shortTableName(),$recCol->id)){ echo '已收藏'; }else{ echo '收藏';}?></p>
                </div>
            </div>
        </div>
        <?php }?>
    </div>
</div>
<?php }?>
<!-- 推荐机构 -->
<?php if(Yii::$app->controller->module->baseconfig['open_org']){?>
<div class="home_author mt20 wd126">
    <div class="hd1 title flexbetwen p15">
        <h2>推荐<?php echo Yii::$app->controller->module->baseconfig['orgtit'];?></h2>
    </div>
    <div class="row fwrap p20">
        <?php if(is_array($storeList))foreach($storeList as $store){?>
        <div class="home_author_list row acenter">
            <a <?php echo Yii::$app->controller->getUpage($store->user->user_id,$store->user->open_home);?>><img class="author_photo" src="<?php echo Yii::$app->controller->makeAvatar($store->logo,200,200);?>"></a>
            <ul class="author_name ml10">
                <li class="row acenter between">
                    <div class="row acenter">
                        <a <?php echo Yii::$app->controller->getUpage($store->user->user_id,$store->user->open_home);?>  class="fontS18"><?php echo $store->store_name;?></a>
                        <?php if($store->userinfo['cert_'.getSysconfigValue('store_cert_type_id')]){?>
                        <div class="cardb ml8" title="<?php echo Yii::$app->controller->module->baseconfig['orgtit'];?>认证"></div>
                        <?php }?>
                        <span class="level-other level-small ml8" ><?php echo $store->userinfo['group_level_name'];?></span>
                    </div>
                    <div class="follow_div">
                        <div class="dofavor favorself followbtn  <?php if(Yii::$app->controller->checkFavor($store->user->shortTableName(),$store->user->user_id)){ ?> on <?php }?> row acenter jcenter ml10" data-table_name="<?php echo $store->user->shortTableName();?>" data-id="<?php echo $store->user->user_id;?>" data-tips="关注" >
                            <span class="iconfont icon-tianjia1"></span>
                            <p class="fontC03 fontS13 favortxt" data-tip="关注"><?php if(Yii::$app->controller->checkFavor($store->user->shortTableName(),$store->user->user_id)){ echo '已关注'; }else{ echo '关注';}?></p>
                        </div>
                    </div>
                </li>
                <?php if(!empty($store->keywords)){?>
                <li class="row acenter author_desc mt8">
                    <?php foreach(explode(',',$store->keywords) as $keyword){?>
                    <p><?php echo $keyword;?><span>&nbsp;</span></p>
                    <?php }?>
                </li>
                <?php }?>
            </ul>
        </div>
       <?php }?>
    </div>
</div>
<?php }?>

<!-- 资讯 -->
<?php  if(Yii::$app->controller->module->baseconfig['readnews']){ ?>
<div class="maincon1 news contain cc mt20">
    <div class="sift fl">
        <div class="hd1 flexbetwen">
            <div class="title flexstart"><h2>最新<?php echo  Yii::$app->controller->module->cmsconfig['news_contentname'];?></h2></div>
            <div class="more">
                <a href="<?php echo SiteUrl::newsList(); ?>"  target="_blank">更多<span class="iconfont icon-right-line"></span></a>
            </div>
        </div>
        <ul class="list">
            <?php if(is_array($newsList))foreach($newsList as $news){ ?>
            <li>
                <a href="<?php echo SiteUrl::newsDetail($news['id']); ?>"  target="_blank">
                    <div class="cover">
                        <img class="pic" src="<?php echo Yii::$app->controller->makeThumb($news['thumb'],434,336);?>" />
                    </div>
                    <strong class="title"><?php echo $news['title'];?></strong>
                    <div class="itemdesc"><?php echo $news['description'];?></div>
                </a>
            </li>
            <?php }?>
        </ul>
    </div>
    <div class="auth radius fr">
        <div class="hd1 title flexbetwen">
            <h3>热门<?php echo  Yii::$app->controller->module->cmsconfig['news_contentname'];?></h3>
            <div class="more">
                <a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::newsList(),'conditions'=>array('sp'=>2)))->createSearchCondition();?>"  target="_blank">更多<i class="iconfont icon-right-line"></i></a>
            </div>
        </div>
        <ul class="hotlist">
            <?php if(is_array($hotNewsList))foreach($hotNewsList as $news){ ?>
            <li>
                <a href="<?php echo SiteUrl::newsDetail($news['id']); ?>" class="flexstart"  target="_blank">
                    <div class="cover">
                        <img class="pic"  src="<?php echo Yii::$app->controller->makeThumb($news['thumb'],160,110);?>" >
                    </div>
                    <div class="hottit">
                        <strong class="title1"><?php echo $news['title'];?></strong>
                        <div class="itemdesc"><?php echo $news['description'];?></div>
                    </div>
                </a>
            </li>
            <?php } ?>
        </ul>
    </div>
</div>
<?php } ?>


<!-- 热门标签 -->
<div class="hometag home-topic wd126 mt20">
    <div class="hd1 title flexbetwen p15">
        <h2>热门标签</h2>
        <!-- <div class="more"><a href="javascript:;" >更多<i class="iconfont icon-right-line"></i></a></div>-->
    </div>
    <div class="home_labels tagbox row">
        <?php if(is_array($tagList))foreach($tagList as $tag){ ?>
        <a href="<?php echo SiteUrl::tagLink($tag->pinyin);?>" target="_blank"><?php echo $tag->tag;?></a>
        <?php }?>
    </div>
</div>

<!-- 友情链接 -->
<div class="hometag home-topic wd126 mt20">
    <div class="hd1 title flexbetwen p15">
        <h2>友情链接</h2>
        <!-- <div class="more"><a href="javascript:;" >更多<i class="iconfont icon-right-line"></i></a></div> -->
    </div>
    <div class="home_labels tagbox row">
        <?php if(is_array($friendLinkList))foreach($friendLinkList as $friendLink){?>
        <a href="<?php echo $friendLink->url;?>" target="_blank"><?php echo $friendLink->title;?></a>
        <?php }?>
    </div>
</div>
<script src="<?php echo $pluginsUrl;?>/superslide/jquery.SuperSlide.2.1.3.js"></script>
<script src="<?php echo $pluginsUrl;?>/swiper/swiper.min.js"></script>
<script src="<?php echo $pluginsUrl;?>/lazyload/lazyload.js"></script>
<script>
var banSwiper = new Swiper('.bannerlist', {
    nextButton: '.swiper-button-next',
    prevButton: '.swiper-button-prev',
    pagination: '.swiper-pagination',
    autoplay:2500,
    paginationClickable: true,
    // Disable preloading of all images
    preloadImages: false,
    loop: true,
    // Enable lazy loading
    lazyLoading: true
});
var mySwiper = new Swiper(".noticelist", {
    pagination: '.swiper-pagination',
    paginationClickable: true,
    direction: "vertical",
    autoplay:2500,

    pagination: {
        //el: ".swiper-pagination",
        // clickable: true,
    },
    loop: true
});
jQuery(".userbox").slide({titCell:".hd ul",mainCell:".bd ul",autoPage:true,effect:"topLoop",autoPlay:true,vis:5});
</script>