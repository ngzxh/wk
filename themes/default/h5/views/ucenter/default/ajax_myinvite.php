<?php foreach($dataList as $result){?>
<li class="flexbetwen">
    <a href="javascript:;">
        <div class="lefs" >
            <h2 class="tit" >
                <img src="<?php echo $result['avatar'];?>" >
                <?php echo $result['nick_name'];?>
            </h2>
            <div class="date" >
                <em class="iconfont icon-shijian9"></em>
                <?php echo $result['register_time'];?>
            </div>
        </div>
    </a>
</li>
<?php }?>