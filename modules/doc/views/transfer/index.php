<?php
use yii\helpers\Url;
?>
<div class="row">
    <div class="col-md-3">
        <div class="card mini-stats-wid">
            <div class="card-body">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium">待转换</p>
                        <h4 class="mb-0" id="num"><?php echo $num;?></h4>
                    </div>
                    <div class="flex-shrink-0 align-self-center">
                        <div class="mini-stat-icon avatar-sm rounded-circle bg-primary">
                            <span class="avatar-title">
                                <i class="bx bx-file   font-size-24"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card mini-stats-wid">
            <div class="card-body">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium">转换成功</p>
                        <h4 class="mb-0" id="num1">0</h4>
                    </div>
                    <div class="flex-shrink-0 align-self-center ">
                        <div class="avatar-sm rounded-circle bg-success  mini-stat-icon">
                            <span class="avatar-title rounded-circle bg-success">
                                <i class="bx bx-check-circle  font-size-24"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card mini-stats-wid">
            <div class="card-body">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium">转换失败</p>
                        <h4 class="mb-0" id="num88"><?php echo $num88;?></h4>
                    </div>

                    <div class="flex-shrink-0 align-self-center ">
                        <div class="avatar-sm rounded-circle bg-danger mini-stat-icon">
                            <span class="avatar-title rounded-circle bg-danger">
                                <i class="bx bx-error   font-size-24"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card mini-stats-wid">
            <div class="card-body">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium">转换中(异常中断)</p>
                        <h4 class="mb-0" id="num99"><?php echo $num99;?></h4>
                    </div>

                    <div class="flex-shrink-0 align-self-center">
                        <div class="avatar-sm rounded-circle bg-warning mini-stat-icon">
                            <span class="avatar-title rounded-circle bg-warning">
                                <i class="bx bx-time  font-size-24"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h4 class="card-title mb-4">转换面板</h4>
        <div class="row">
            <div class="col-sm-6">
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-primary waves-effect waves-light col-sm-3" id="start">开始转换</button>
                    <button type="button" class="btn btn-light waves-effect col-sm-3" id="stop">停止转换</button>
                </div>
            </div>
            <div class="col-sm-6" id="workinfo" style="display:none">
                <p class="text-muted"><span class="title"><i class="bx bx-loader bx-spin font-size-16 align-middle me-2"></i>正在转换：</span><span></span><span id="title"></span><span class="badge badge-pill" id="msg" style="margin-left:10px;"></span></p>
            </div>
        </div>
        <p class="text-muted mb-0"></p>
    </div>
</div>
<script>
var fetchInterval = null;
var id = 0;
var stop = false;
$(document).on("click", "#start", function(){
    stop = false;
    fetchdoc();
    fetchInterval = setInterval(function(){
        fetchdoc();
    },30000);
})
$(document).on("click", "#stop", function(){
    //clearInterval(fetchInterval);
    stop = true;
    Toast.fire({
        icon: 'success',
        title: '停止转换',
        didClose: (toast) => {
        clearInterval(fetchInterval);
        $('#workinfo').hide();
        }
    })
})
function fetchdoc()
{
    if(stop)return;
    $.get('<?php echo Url::to(['/doc/transfer/fetchdoc'],true);?>',function(result){
        if(result.error=='0'){
            var data = result.data;
            $('#num').text(data.num);
            $('#num88').text(data.num88);
            $('#num99').text(data.num99);
            if(data.num==0)
            {
                Toast.fire({
                    icon: 'success',
                    title: '转换完成',
                    didClose: (toast) => {
                        clearInterval(fetchInterval);
                        $('#workinfo').hide();
                    }
                })
            }
            else
            {
                $('#title').html(data.title+'.'+data.ext);
                $('#workinfo').show();
                if(id!=data.id)
                {
                    id = data.id;
                    doTrans(data.id);
                    $('#msg').text('');
                }

            }
        }
        else if(result.error==2)
        {
            $('#msg').text('');
            $('#workinfo').hide();
            fetchdoc();
        }
        else
        {
            Toast.fire({
                icon: 'error',
                title: '转换出错',
                didClose: (toast) => {

                }
            })
        }
    });
}

function doTrans(id)
{
    $.get('<?php echo Url::to(['/doc/transfer/do'],true);?>',{id:id},function(result){
        if(result==null)
        {
            $('#msg').removeClass('badge-soft-success').addClass('badge-soft-danger').text('文件读取异常');
            $.get('<?php echo Url::to(['/doc/transfer/setfailed'],true);?>',{id:id},function(result){
                if(result.error==0)
                {
                    $('#msg').removeClass('badge-soft-success').addClass('badge-soft-danger').text(result.msg);
                    fetchdoc();
                }
            })
        }
        else
        {
            if(result.error==1)
            {
                $('#msg').removeClass('badge-soft-success').addClass('badge-soft-danger').text(result.msg);
            }
            else
            {
                $('#msg').removeClass('badge-soft-danger').addClass('badge-soft-success').text(result.msg);
                $('#num1').text(parseInt($('#num1').text())+1);
            }
        }

        fetchdoc();
    })
}
</script>