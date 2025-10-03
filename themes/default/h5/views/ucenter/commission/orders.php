<?php
use app\assets\WapAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>
<div class="czzbi zhuan xins order">
    <div class="cznum  <?php if(empty($dataList)){?> bgf <?php }?> pd2">
        <!-- 没有消息 -->
        <?php if(empty($dataList)){?>
        <div class="nonedec">
            <div class="noimg"><img src="<?php echo $assetsUrl;?>/images/no.png">
            <p>暂无数据</p></div>
        </div>
        <?php }else{ ?>
        <div class="ddlis" id="content_list">
            <?php foreach($dataList as $result){?>
            <li class="flexbetwen">
                <a href="javascript:;">
                    <div class="lefs">
                        <h2 class="tit"><img class="usertou" src="<?php echo $result['avatar'];?>"  style="width: .65rem;height: .65rem;border-radius: 50%;margin-right:0.1rem;"/><?php echo $result['nick_name'];?> <?php echo $result['title'];?>（支付：<?php echo $result['total_price'];?>）</h2>
                        <div class="date"><em class="iconfont icon-shijian9"></em><?php echo $result['create_time'];?></div>
                    </div>
                    <div class="rig">
                        <div class="price" style="width:1.5rem">+ <b><?php echo $result['commission'];?></b></div>
                        <a href="javascript:;" class="end orderstatus1" style="float:right;"><?php echo $result['referer_level'];?>级成员</a>
                    </div>
                </a>
            </li>
            <?php }?>
        </div>
        <?php }?>
    </div>
    <?php
    if($pageCount>1)
    {
        echo \app\common\widget\SlideloadWidget::widget(['count'=>$count,'pageCount'=>$pageCount,'currentPage'=>$currentPage,'ajaxUrl'=>get_url()]);
    }
    ?>
</div>