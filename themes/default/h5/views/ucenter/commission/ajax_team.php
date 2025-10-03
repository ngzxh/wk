<?php if(is_array($dataList))foreach($dataList as $data){ ?>
<div class="bom flexbetwen">
    <div class="flexstart">
        <img class="usertou" src="<?php echo $data['avatar'];?>" />
        <span><?php echo $data['nick_name'];?></span>
    </div>
    <span><?php echo $data['register_time'];?></span>
</div>
<?php }?>