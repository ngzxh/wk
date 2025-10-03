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