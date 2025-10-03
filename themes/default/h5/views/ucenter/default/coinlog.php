<?php
use app\assets\WapAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>

<div class="czzbi zhuan ">
    <!-- 用户中心 -->
    <div class="uc-wallet cznum <?php if(empty($dataList)){?> bgf <?php }?>  pd2" id="content_list">
        <?php if(empty($dataList)){?>
        <div class="nonedec">
            <div class="noimg">
                <img src="<?php echo $assetsUrl;?>/images/no.png">
                <p>暂无明细</p>
            </div>
        </div>
        <?php }else{
            foreach($dataList as $result){
        ?>
        <div class="item flexbetwen">
            <div class="left">
                <div class="tit"><?php echo $result['bak'];?></div>
                <div class="msg">
                    <span><?php echo $result['create_time'];?></span>
                    <span>变化前：<?php echo $result['before_num'];?></span>
                    <span>变化后：<?php echo $result['after_num'];?></span>
                </div>
            </div>
            <div class="right"><?php echo $result['change_num'];?></div>
        </div>
        <?php } }?>
    </div>
    <?php
    if($pageCount>1)
    {
        echo \app\common\widget\SlideloadWidget::widget(['count'=>$count,'pageCount'=>$pageCount,'currentPage'=>$currentPage,'ajaxUrl'=>get_url()]);
    }
    ?>
    <div style="height: 1rem;"></div>
</div>