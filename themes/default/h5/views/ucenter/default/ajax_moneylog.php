<?php  foreach($dataList as $result){ ?>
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
<?php } ?>