<?php
use app\common\components\SiteUrl;
use app\assets\WapAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>
<style>
.uses.mybao.fenxiao.team .list-container .tit .hometab.hometab-active a{color:#ff6d31}
</style>
<div class="uses mybao fenxiao team">
    <div class="headt" style="height:0.3rem;background:none;">
        <!--<div class="headtbg flexbetwen">
            <div class="lef">
                <p>累计总业绩</p>
                <div class="prices"><b>189</b>.00</div>

            </div>
            <div class="lef">
                <p>本月总业绩</p>
                <div class="prices"><b>35</b>.00</div>
            </div>
        </div>-->
    </div>
    <div class="list-container">
        <div class="tit flexaround bgf">
            <span class="hometab <?php if($level==1){?> hometab-active <?php } ?>hometab-first"><a href="<?php echo SiteUrl::commissionteam(1);?>">一级团队(<?php echo intval($count1);?>)</a></span>
            <span class="hometab <?php if($level==2){?> hometab-active <?php } ?>"><a href="<?php echo SiteUrl::commissionteam(2);?>">二级团队(<?php echo intval($count2);?>)</a></span>
        </div>
        <div class="nav-container" style="display:none">
            <p class="nav">海量精品<?php echo Yii::$app->controller->module->docconfig['docname']; ?>尽在掌握</p>
        </div>
        <div class="hometab-content">
            <div class="tuan bgf">
                <div class="tos flexbetwen">
                    <span>用户</span>
                    <span>注册时间</span>
                </div>
                <div  id="content_list">
                    <?php if(is_array($dataList))foreach($dataList as $data){ ?>
                    <div class="bom flexbetwen">
                        <div class="flexstart">
                            <img class="usertou" src="<?php echo $data['avatar'];?>" />
                            <span><?php echo $data['nick_name'];?></span>
                        </div>
                        <span><?php echo $data['register_time'];?></span>
                    </div>
                    <?php }?>
                </div>


            </div>
        </div>
    </div>
</div>
<?php
if($pageCount>1)
{
    echo \app\common\widget\SlideloadWidget::widget(['count'=>$count,'pageCount'=>$pageCount,'currentPage'=>$currentPage,'ajaxUrl'=>get_url()]);
}
?>
<div style="height: 1rem;"></div>
