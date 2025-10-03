<?php foreach($dataList as $result){?>
<li class="flexbetwen">
    <a href="javascript:;">
        <div class="lefs">
            <h2 class="tit"><?php echo $result['title'];?></h2>
            <div class="date">
                <em class="iconfont icon-shijian9"></em><?php echo $result['create_time'];?>
            </div>
        </div>
        <div class="rig">
            <div class="price">¥ <b><?php echo number_format($result['money'],2);?></b></div>
            <a href="javascript:;" class="end withdrawstatus<?php echo $result['process_result_v'];?>"><?php echo $result['process_result'];?></a>
        </div>
    </a>
</li>
<?php }?>