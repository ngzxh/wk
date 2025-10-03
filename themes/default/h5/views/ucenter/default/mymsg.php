<?php
use app\common\components\SiteUrl;
use app\assets\WapAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>

<div class="czzbi zhuan xins">
    <div class="uc-nav flexbetwen xin bgf">
        <div class="flexstart">
            <a  href="<?php echo SiteUrl::mymsg();?>"><span class="<?php if($type==1){?> active <?php }?>">系统消息(<em id="type1_num"><?php echo $sysmsgCount;?></em>)</span></a>
                <a  href="<?php echo SiteUrl::mymsg(0);?>"><span class="<?php if($type==0){?> active <?php }?>" >站内信(<em id="type0_num"><?php echo $commsgCount;?></em>)</span></a>
        </div>
        <?php if(($type==1&&$sysmsgCount>0)||($type==0&&$commsgCount>0)){?>
        <div class="mangebtn" >管理</div>
        <?php } ?>
    </div>
    <div class="cznum <?php if(empty($dataList)){?> bgf <?php }?> pd2">
        <?php if(empty($dataList)){?>
        <!-- 没有消息 -->
        <div class="nonedec">
            <div class="noimg"><img src="<?php echo $assetsUrl;?>/images/no.png">
            <p>暂无数据</p>
        </div>
        <?php }else{ ?>
        <form  class="layui-form" onsubmit="return false;" >
            <div class="newsl" id="content_list">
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
            </div>
            <?php
            if($pageCount>1)
            {
                echo \app\common\widget\SlideloadWidget::widget(['count'=>$count,'pageCount'=>$pageCount,'currentPage'=>$currentPage,'ajaxUrl'=>get_url()]);
            }
            ?>
            <div class="newsbtns flexaround" style="display: none;">
                <a href="javascript:;" class="resbtn" id="readall">标记已读</a>
                <a href="javascript:;" class="delbtn" id="delall">删除全部</a>
            </div>
        </form>
        <?php }?>
    </div>
    <div style="height: 1rem;"></div>
</div>
<script>
$(document).ready(function(){

    $(".mangebtn").click(function(){
        var text = $(this).html();
        if(text=="管理"){
            $('.mangebtn').html("取消×");
            $('.mangebtn').addClass('on');
            $(".newsl").addClass('leftshow');
            $(".pay-item .right1,.newsbtns").show();
        }else if(text=="取消×"){
            $(".mangebtn").html("管理");
            $('.mangebtn').removeClass('on');
            $(".newsl").removeClass('leftshow');
            $(".pay-item .right1,.newsbtns").hide();
        }
    })
    $(document).on("click", ".viewmsg", function(){
        var id = $(this).data('id');
        $('#shortdetail_'+id).hide();
        $('#longdetail_'+id).show();
        $('#subject_'+id).addClass('fontnormal');
        var ids = id;
        $.ajax({
            type: "GET",
            url:api_url+"user/readmsg",
            data:{ids:ids},
            headers: {'Authorization': 'Bearer '+access_token},
            success: function (res) {
                if (res.error == 1) {
                    message(res.msg);
                }
            }
        });
    })


    $("#readall").click(function(){
        var ids = [];
        $(".ids").each(function(){
            if($(this).prop('checked')==true)
            {
                ids[ids.length] = $(this).val();
                $('#subject_'+$(this).val()).addClass('fontnormal');
                $('#shortdetail_'+$(this).val()).hide();
                $('#longdetail_'+$(this).val()).show();
            }
        })

        $.ajax({
            type: "GET",
            url:api_url+"user/readmsg",
            data:{ids:ids.join(',')},
            headers: {'Authorization': 'Bearer '+access_token},
            success: function (res) {
                if (res.error == 1) {
                    message(res.msg);
                }
            }
        });
        $(".mangebtn").click();

    })
    $("#delall").click(function(){
        var ids = [];
        $(".ids").each(function(){
            if($(this).prop('checked')==true)
            {
                ids[ids.length] = $(this).val();
                $('#msgunit_'+$(this).val()).remove();
            }
        })
        <?php if($type==1){?>
        $('#type1_num').text(parseInt($('#type1_num').text())-ids.length);
        <?php }?>
        <?php if($type==0){?>
        $('#type0_num').text(parseInt($('#type0_num').text())-ids.length);
        <?php }?>
        $.ajax({
            type: "GET",
            url:api_url+"user/delmsg",
            data:{ids:ids.join(',')},
            headers: {'Authorization': 'Bearer '+access_token},
            success: function (res) {
                if (res.error == 1) {
                    message(res.msg);
                }
            }
        });
        $(".mangebtn").click();
    })

})
</script>