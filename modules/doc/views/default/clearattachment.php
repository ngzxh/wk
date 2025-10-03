<?php
use yii\helpers\Url;
?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">文件总数</h4>
                <div class="row">
                    <div class="col-sm-6">
                       <!-- <p class="text-muted">This month</p>-->
                        <h3 id="count"><?php echo $count;?></h3>
                        <div class="mt-4" id="stopinfo">
                            <a href="javascript: void(0);" class="btn btn-primary waves-effect waves-light btn-sm" id="startclear">立即清理<i class="mdi mdi-arrow-right ms-1"></i></a>
                        </div>
                        <div class="mt-4" id="workinfo" style="display:none;">
                            <a href="javascript: void(0);" class="btn btn-primary waves-effect waves-light btn-sm" id="startclear"><i class="bx bx-loader bx-spin font-size-16 align-middle me-2"></i>正在清理</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
$(document).on("click", "#startclear", function(){
    <?php if($count>0){ ?>
    $('#stopinfo').hide();
    $('#workinfo').show();
    doClear();
    <?php }?>

})
function doClear()
{
    $.get('<?php echo Url::to(['/doc/default/clearattachment'],true);?>',{do:1},function(result) {
        if (result.error == '0') {
            var count = result.data.count;
            $('#count').text(count);
            if(count>0)
            {
                doClear();
            }
            else
            {
                $('#stopinfo').show();
                $('#workinfo').hide();
                Toast.fire({
                    icon: 'success',
                    title: '清理完成',
                    didClose: (toast) => {}
                })
            }
        }
        else
        {
            Toast.fire({
                icon: 'error',
                title: '清理出错（'+result.msg+'）',
                didClose: (toast) => {

                }
            })
        }


    })
}
</script>