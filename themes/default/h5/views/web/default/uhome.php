<?php
use app\common\components\SiteUrl;
use app\assets\WapAsset;
use app\modules\doc\models\DocReal;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>
<div class="liss myli">
    <div class="innertop pd2">
        <span class="iconfont icon-left-line" id="goback"></span>
        <h2 class="title">我的主页</h2>
        <a class="gotosearch" href="<?php echo SiteUrl::search(getSysconfigValue('default_search_model'));?>">
            <span class="iconfont icon-chazhao6">
                <i></i>
            </span>
        </a>
    </div>

    <div style="height: .9rem;"></div>

    <div class="mytop flexcenter">
        <div class="topp">
            <div class="timg">
                <img src="<?php echo Yii::$app->controller->makeAvatar(Yii::$app->controller->getOwneravatar($userInfo['user_id'],$userInfo['avatar']),200,200);?>">
            </div>
            <div class="tname"><?php echo Yii::$app->controller->getOwnername($userInfo['user_id'],$userInfo['nick_name']);?></div>
            <ul class="rig flexaround">
                <li>
                    <div class="nums"><b><?php echo numconvert($count);?></b></div>
                    <div>文档</div>
                </li>
                <li>
                    <div class="nums"><b><?php echo $downs;?></b></div>
                    <div>下载</div>
                </li>
                <li>
                    <div class="nums"><b><b><?php echo $views;?></b></div>
                    <div>浏览</div>
                </li>
            </ul>
            <div class="dec"><i class="iconfont icon-qianming"></i><?php echo Yii::$app->controller->getOwnerdes($userInfo['user_id'],$userInfo['signature'])?str_cut(Yii::$app->controller->getOwnerdes($userInfo['user_id'],$userInfo['signature']),0,30):'这个人很懒，什么都没留下';?></div>
        </div>
    </div>

    <div class="sel-list">
        <ol class="clear flexbetwen">
            <?php if(is_array(Yii::$app->controller->docFilterConfig['sortConfig']))foreach(Yii::$app->controller->docFilterConfig['sortConfig'] as $k=>$v){?>
            <li <?php  if(in_array('st'.$k,$searchConditions)){ ?> class="active" <?php }?>><a href="<?php echo \app\common\components\MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::uHome($user_id),'conditions'=>array('st'=>$k)))->createSearchCondition();?>"><?php echo $v['title'];?></a></li>
            <?php }?>
        </ol>
    </div>
    <div class="list-container">
        <!-- 热推文档 -->
        <div class="hometab-content">
            <div class="doclist-box2 bgf" id="content_list">
                <?php if(is_array($resultList))foreach($resultList as $result){ ?>
                <dl class="clear">
                    <a href="<?php echo $result['doc_type']==1?SiteUrl::docDetail($result['id']):SiteUrl::colDetail($result['id']);?>">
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
        <div class="hometab-content" style="display:none">
            <ul  class="collist-box bgf">

                <a href="https://mdoc.kiivo.net/collect/1561/" >
                    <li class="item">
                        <div class="item-left">
                            <img src="https://mdoc.kiivo.net/p/177/127/cdd9d7bd059d88bd6f528a2d632777ef.jpg">
                        </div>
                        <div class="item-right">
                            <div class="tit">苏州科技学院考研真题合辑</div>
                            <p class="descp">13种法定公文和20种事务文书写作框架指导13种法定公文和20种事务文书写作框架指导13种法定公文和20种事务文书写作框架指导</p>
                            <div class="other flexbetwen">
                                <div class="flexstart">
                                    <span><i class="iconfont icon-liulanjilu"></i>277</span>
                                    <span><i class="iconfont icon-xiazai22"></i>0</span>
                                    <span><i class="iconfont icon-doc-line"></i>8篇</span>
                                </div>
                                <span><i class="iconfont icon-jinbi2"></i><b>10</b>知币</span>
                            </div>
                        </div>
                    </li>
                </a>

                <a href="https://mdoc.kiivo.net/collect/1560/" >
                    <li class="item">
                        <div class="item-left">
                            <img src="https://mdoc.kiivo.net/p/177/127/42ae08337e1d3731e15119f8e4f7f9f0.jpg">
                        </div>
                        <div class="item-right">
                            <div class="tit">经营管理会员专享</div>
                            <p class="descp">13种法定公文和20种事务文书写作框架指导13种法定公文和20种事务文书写作框架指导13种法定公文和20种事务文书写作框架指导</p>
                            <div class="other flexbetwen">
                                <div class="flexstart">
                                    <span><i class="iconfont icon-liulanjilu"></i>277</span>
                                    <span><i class="iconfont icon-xiazai22"></i>0</span>
                                    <span><i class="iconfont icon-doc-line"></i>8篇</span>
                                </div>
                                <span><i class="iconfont icon-jinbi2"></i><b>10</b>知币</span>
                            </div>
                        </div>
                    </li>
                </a>

                <a href="https://mdoc.kiivo.net/collect/1561/" >
                    <li class="item">
                        <div class="item-left">
                            <img src="https://mdoc.kiivo.net/p/177/127/cdd9d7bd059d88bd6f528a2d632777ef.jpg">
                        </div>
                        <div class="item-right">
                            <div class="tit">苏州科技学院考研真题合辑</div>
                            <div class="other flexbetwen">
                                <div class="flexstart">
                                    <span><i class="iconfont icon-liulanjilu"></i>277</span>
                                    <span><i class="iconfont icon-xiazai22"></i>0</span>
                                    <span><i class="iconfont icon-doc-line"></i>8篇</span>
                                </div>
                                <span><i class="iconfont icon-jinbi2"></i><b>10</b>知币</span>
                            </div>
                        </div>
                    </li>
                </a>

                <a href="https://mdoc.kiivo.net/collect/1560/" >
                    <li class="item">
                        <div class="item-left">
                            <img src="https://mdoc.kiivo.net/p/177/127/42ae08337e1d3731e15119f8e4f7f9f0.jpg">
                        </div>
                        <div class="item-right">
                            <div class="tit">经营管理会员专享</div>
                            <div class="other flexbetwen">
                                <div class="flexstart">
                                    <span><i class="iconfont icon-liulanjilu"></i>277</span>
                                    <span><i class="iconfont icon-xiazai22"></i>0</span>
                                    <span><i class="iconfont icon-doc-line"></i>8篇</span>
                                </div>
                                <span><i class="iconfont icon-jinbi2"></i><b>10</b>知币</span>
                            </div>
                        </div>
                    </li>
                </a>

            </ul>
            <a href="https://mdoc.kiivo.net/collist/">
                <button class="listmore-btn" >查看更多<i class="iconfont icon-right-line"></i></button>
            </a>

        </div>
    </div>
</div>