<?php
use app\assets\WapAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>
<div class="czzbi zhuan xins order">
    <!--
    <div class="uc-nav flexbetwen ord bgf">
        <span class="active">全部</span>
        <span>待付款<b>2</b></span>
        <span>待发货</span>
        <span>已完成</span>
    </div>
    -->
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
                        <h2 class="tit"><?php echo $result['typename'];?></h2>
                        <div class="date">
                            <em class="iconfont icon-shijian9"></em><?php echo $result['create_time'];?>
                        </div>
                    </div>
                    <div class="rig">
                        <div class="price">¥ <b><?php echo number_format($result['total_price'],2);?></b></div>
                        <a href="javascript:;" class="end orderstatus<?php echo $result['status'];?>"><?php echo getSysconfigValue('order_status',$result['status']);?></a>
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