<?php
use app\assets\WapAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>
<?php foreach($dataList as $result){?>
<div class="pay-item  flexbetwen" id="msgunit_<?php echo $result['m_id'];?>">
    <div class="right">
        <div class="right1">
            <input class="layui-form-checkbox ids" type="checkbox" lay-skin="primary"  value="<?php echo $result['m_id'];?>" >
        </div>
    </div>
    <div class="rig">
        <div class="flexbetwen">
            <div class="left <?php if($readedIds&&in_array($result['m_id'],$readedIds)){ ?> fontnormal <?php }?>" id="subject_<?php echo $result['m_id'];?>"><?php echo $result['subject'];?></div>
            <div class="date"><?php echo $result['sent_time'];?></div>
        </div>
        <p id="shortdetail_<?php echo $result['m_id'];?>" ><?php echo str_cut(strip_tags($result['content']),0,25);?><a  class="viewmsg" data-id="<?php echo $result['m_id'];?>"  href="javascript:;">查看</a></p>
        <p class="detailmsg"  id="longdetail_<?php echo $result['m_id'];?>" ><?php echo $result['content'];?></p>
    </div>
</div>
<?php }?>
<script>
layui.form.render();
</script>
