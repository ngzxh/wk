<?php
use app\assets\PcAsset;
use app\common\models\EActiveRecord;
use app\common\components\SiteUrl;
$papers = EActiveRecord::getPrintPaper();
$colors = EActiveRecord::getPrintColor();
$binds = EActiveRecord::getPrintBind();
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
?>

<style>
.hide-scrollbar {
    overflow: hidden;
}
.barfixed .bar .barright .barbtn a.printBtn:hover,.barfixed .bar .barright .barbtn a.printBtn:hover i {color:#fc5531;}

.printShadow{display:none;position: fixed;height:100vh;width: 100%;background: #333;opacity: 0.5;z-index:9998;top:0;left:0;}
.printBoxTit{font-size:18px;text-align:center;color:#333;font-weight:bold;margin-top:5px;}
.printBlock{padding:10px;margin:10px;border:1px solid #eee;line-height:30px;}
.printBlock h2{font-size:14px;font-weight: bold;color:#333;}
.printBlock .rigbtn{font-size:12px;font-weight: normal;color:#005ea7;cursor: pointer;float:right;}

.printBlock .notip{text-align: center;}
.printBlock .unitselect{width:33.3%;}
.printBlock .unitselect .form-select{height:38px;width: 100%;border-radius:4px;}
.printBlock .layui-btn.cancel-btn{background:#ccc;color:#333 !important;}
.printBlock .layui-btn.do-btn{background:#3580e6;color: #fff !important;}
.printBlock .addressOptions{max-height:100px;overflow-x:hidden;overflow-y:auto;}
.printBlock .address-option{padding:0 5px;border: 1px solid #fff;}
.printBlock .address-option:hover,.printBlock .address-option.active{padding:0 5px;border: 1px solid #edd491;background:#fffdee;cursor: pointer;}
.printBlock .address-option  input[type=radio]{display:inline-block !important;margin-right:5px;}
.printBlock .otherForm{border-top:1px solid #eee;padding-top:10px;}
.printBlock .priceblock{font-size:14px;color:#333;display: inline-block}
.printBlock .pricetotal{font-size:16px;color:#ff0000;display: inline-block}
.printBlock .layui-btn{padding:0 20px;}
.printBlock .paperType,.printBlock .bindType{padding:0px 10px;border:1px solid #eee;color:#333;margin-right:10px;float:left;cursor: pointer;}
.printBlock .paperType.active,.printBlock .bindType.active{border: 1px solid #edd491;background:#fffdee;color:#000;}
.printPayBox{ width: 610px !important;height: 545px;position: relative;overflow:hidden;display: none;}
</style>
<!--添加地址-->
<div id="print_box" style='display:none; <?php if(defined('IN_WAP')&&IN_WAP){ ?> position:absolute;z-index:9999;top:0;left:0;background:#fff;width:100% !important; <?php }else{ ?> width:600px; <?php }?>' >
    <?php if(defined('IN_WAP')&&IN_WAP){ ?> <h1 class="printBoxTit">在线打印</h1> <?php }?>
    <div class='printBlock' id='localprint_block'>
        <h2>收货人信息<span class='rigbtn' onclick='addAddress()'>新增收货地址</span></h2>

        <form class="layui-form" method="post" id="localprint_form" >
            <div class="addressOptions" id="address_options"></div>
            <div class="otherForm">
                <h2>打印信息</h2>
                <input type="hidden" value="<?php echo $doc['id'];?>" name="print_doc_id" id="print_doc_id">
                <div class="layui-form-item">
                    <label class="layui-form-block">纸张类型</label>
                    <div>
                        <?php
                        if(is_array($papers))foreach($papers as $k=>$v){
                            if(is_array($colors))foreach($colors as $k1=>$v1){
                        ?>
                        <div class="paperType <?php if($k==0&&$k1==0){ ?> active <?php }?>" data-tit="<?php echo $v.$v1;?>" data-price="<?php echo $printConfig['p'.$k.'_c'.$k1];?>" data-id="<?php echo 'p'.$k.'_c'.$k1;?>"><?php echo $v.$v1;?></div>
                        <?php }} ?>
                    </div>
                    <input type="hidden" value="<?php echo $printConfig['p0_c0'];?>" name="print_paper_price" id="print_paper_price">
                    <input type="hidden" value="<?php echo $papers[0].$colors[0];?>" name="print_paper_tit" id="print_paper_tit">
                    <input type="hidden" value="<?php echo 'p0_c0';?>" name="print_paper_id" id="print_paper_id">
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-block">装订方式</label>
                    <div>
                        <?php
                         if(is_array($binds))foreach($binds as $k=>$v){
                        ?>
                        <div class="bindType <?php if($k==0){ ?> active <?php }?>"  data-tit="<?php echo $v;?>" data-price="<?php echo $printConfig['b'.$k];?>" data-id="<?php echo 'b'.$k;?>"><?php echo $v;?></div>
                        <?php }?>
                    </div>
                    <input type="hidden" value="<?php echo $printConfig['b0'];?>" name="print_bind_price" id="print_bind_price">
                    <input type="hidden" value="<?php echo $binds[0];?>" name="print_bind_tit" id="print_bind_tit">
                    <input type="hidden" value="<?php echo 'b0';?>" name="print_bind_id" id="print_bind_id">
                </div>

                <div class="layui-form-item">
                    <label class="layui-form-block">打印数量（份）</label>
                    <input type="text"  class="layui-input" name="print_num"  id="print_num" lay-verify="required|number" lay-vertype="tips" placeholder="请填写打印数量" autocomplete="off">
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-block">打印费用</label>
                    <div id="show_print_base_price" class="priceblock">--</div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-block">邮寄费用</label>
                    <div id="show_print_post_price" class="priceblock">--</div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-block">费用合计</label>
                    <div id="show_print_total_price" class="pricetotal">--</div>
                </div>
                <input type="hidden"  name="print_base_price" id="print_base_price">
                <input type="hidden"  name="print_post_price" id="print_post_price">
                <input type="hidden"  name="print_total_price" id="print_total_price">
                <?php if(!empty($printConfig['tips'])){ ?>
                <p style="font-weight:bold;">提示：<?php echo $printConfig['tips'];?></p>
                <?php }?>
                <div class="row jcenter mt15">
                    <?php  if(defined('IN_WAP')&&IN_WAP){ ?>
                        <a class="layui-btn cancel-btn" href="javascript:;" onclick="cancelPrint()">取消</a>
                        <a class="layui-btn do-btn" href="javascript:;" onclick="payPrintOrder()">支付</a>
                    <? }else{ ?>
                        <a class="layui-btn cancel-btn" href="javascript:;" onclick="layer.closeAll();">取消</a>
                        <a class="layui-btn do-btn" href="javascript:;" lay-submit lay-filter="localprint_form">支付</a>
                    <?php }?>
                </div>
            </div>
        </form>
    </div>

    <div class='printBlock' id='addaddress_block' style="display:none;">
        <h2>添加地址<span class='rigbtn' onclick='toPrint()'>返回</span></h2>
        <form class="layui-form" method="post" id="addaddress_form">
            <div class="layui-form-item">
                <label class="layui-form-block">收货人</label>
                <input type="text" id="shoppingaddress-name" class="layui-input" name="ShoppingAddress[name]" lay-verify="required|real_name" lay-vertype="tips" placeholder="请输入收货人姓名" autocomplete="off">
            </div>

            <div class="layui-form-item">
                <label class="layui-form-block">手机号码</label>
                <input type="text" id="shoppingaddress-mobile" class="layui-input" name="ShoppingAddress[mobile]" lay-verify="required|mobile" lay-vertype="tips" placeholder="请输入收货人手机号" autocomplete="off">
            </div>

            <div class="layui-form-item">
                <label class="layui-form-block">所在地区</label>
                <?php echo  \app\common\widget\LinkmenuWidget::widget(['key_id'=>1,'name'=>'ShoppingAddress[region_id]','id'=>'shoppingaddress-region_id','level'=>3,'model'=>null,'emptyTxts'=>['省份','城市','区县'],'value'=>'0','selectClass'=>'form-select original ','blockClass'=>'linkblock row','unitClass'=>'col-md-4 unitselect','unitStyle'=>'padding-right:10px;','required'=>'required']);?>
            </div>

            <div class="layui-form-item">
                <label class="layui-form-block">详细地址</label>
                <input type="text" id="shoppingaddress-address" class="layui-input" name="ShoppingAddress[address]" lay-verify="required" lay-vertype="tips" placeholder="街道、楼牌号等" autocomplete="off">
            </div>

            <div class="row jcenter mt15">
                <a class="layui-btn cancel-btn" href="javascript:;" onclick="toPrint();">取消</a>
                <?php  if(defined('IN_WAP')&&IN_WAP){ ?>
                <a class="layui-btn do-btn" id="addAddress_form_btn" onclick="submitAddressForm()">提交</a>
                <?php }else{ ?>
                <a class="layui-btn do-btn" lay-submit lay-filter="addaddress_form">提交</a>
                <?php }?>
            </div>

        </form>
    </div>
</div>
<div id="print_shadow"  class="printShadow" ></div>

<!--PC端打印订单支付码-->
<div class="danlist radius printPayBox" id="print_pay_box" >
    <form id="print_pay_form" method="post">
        <input type="hidden" name="total_price" >
        <input type="hidden" name="discount_price" >
        <input type="hidden" name="act" value="doprint">
        <input type="hidden" name="order_sn" id="print_order_sn" value="<?php echo getUniOrderNo();?>">
        <input type="hidden" name="return_url" id="print_return_url"  value="<?php echo SiteUrl::myorder();?>">
        <input type="hidden" name="print_doc_id" value="<?php echo $doc['id'];?>">
        <input type="hidden" name="print_num"  >
        <input type="hidden" name="address_id" >
        <input type="hidden" value="" name="print_paper_price" >
        <input type="hidden" value="" name="print_paper_tit">
        <input type="hidden" value="" name="print_bind_price" >
        <input type="hidden" value="" name="print_bind_tit">
        <input type="hidden"  name="print_base_price">
        <input type="hidden"  name="print_post_price">
        <input type="hidden"  name="print_total_price">
        <?php  if(defined('IN_WAP')&&IN_WAP){
            if(Yii::$app->controller->module->payconfig['hpwx_pay'])
            {
                $wxpay = 'hpwx_pay';
            }
            if(Yii::$app->controller->module->payconfig['hpali_pay'])
            {
                $alipay = 'hpali_pay';
            }
            if(empty($wxpay)&&Yii::$app->controller->module->payconfig['wxh5_pay'])
            {
                $wxpay = 'wxh5_pay';
            }
            if(empty($alipay)&&Yii::$app->controller->module->payconfig['apw_pay'])
            {
                $alipay = 'apw_pay';
            }
       ?>
        <input type="hidden" value="<?php if(check_micromsg()){  echo 'weixin_pay';  }else{ echo $alipay?$alipay:$wxpay; } ?>" name="pay_method" id="pay_method">
        <?php }?>
    </form>
    <div class="doc">
        <div class="hover_content">
            <ul class="hover_pane paylist1 row mt10" style="display: block;">
                <div class="title2">打印此文件<b>需支付<i id="print_head_price">--</i>元</b></div>
                <div class="zfuma  flexbetwen" id="print_pay" style="margin-top:60px;">
                    <div class="scanarea">
                        <div class="vip-qrcodebox">
                            <div class="ifr_cont">
                                <img class="vip-qrcode" id="print_wxpay_code" src="" style="display:none;">
                            </div>
                            <div class="scanarea-title3"><span class="iconfont icon-weixin8"></span>微信支付</div>
                        </div>
                    </div>
                    <div class="scanarea">
                        <div class="vip-qrcodebox">
                            <div class="ifr_cont zfbf">
                                <iframe class="vip-qrcode" id="print_alipay_code"  src=""   frameborder="no" border="0" marginwidth="0" marginheight="0" scrolling="no" allowtransparency="yes"  style="width: 120px;height: 120px;margin-left: 15px; margin-top: 15px;"></iframe>
                            </div>
                            <div class="scanarea-title3"><span class="iconfont icon-zhifubao3"></span>支付宝支付</div>
                        </div>
                    </div>
                </div>
                <div class="zibotm flexaround"><div class="lef">我们将在收到订单信息后，尽快安排发货</div></div>
            </ul>
        </div>
    </div>
</div>

<script>
var printconfig = JSON.parse('<?php echo json_encode($printConfig);?>');
var docPageNum = <?php echo $doc['page_num'];?>;
<?php if(defined('IN_WAP')&&IN_WAP){ ?>
<!-- 手机端 -->
$(document).on("click", ".localprint", function(){

    if(!has_logined){
        popLogin('<?php echo SiteUrl::loginhome(get_url());?>');
        return;
    }
    $.ajax({
        type: "GET",
        url:api_url+"shop/addresslist",
        data: {},
        headers: {'Authorization': 'Bearer '+access_token},
        success: function (res) {
            if (res.error == 0) {
                $('#print_box').show();
                $('#print_shadow').show();
                initAddress(res.data.addressList);
                $('body').addClass('hide-scrollbar');
            } else {
                message(res.msg);
            }
        }
    });

})
//手机端提交新增地址
function submitAddressForm()
{

    if($('#shoppingaddress-name').val()=='')
    {
        message('请输入姓名');
        return;
    }

    if($('#shoppingaddress-mobile').val()=='')
    {
        message('请输入手机号');
        return;
    }
    if($('#shoppingaddress-region_id').val()=='')
    {
        message('请选择区域');
        return;
    }
    if($('#shoppingaddress-address').val()=='')
    {
        message('请输入详细地址');
        return;
    }
    showLoad('请求中...',2)
    //提交
    $.ajax({
        type: "POST",
        url:api_url+"shop/createaddress",
        data: $('#addaddress_form').serialize(),
        headers: {'Authorization': 'Bearer '+access_token},
        success: function (result) {
            //初始化地址
            $.ajax({
                type: "GET",
                url:api_url+"shop/addresslist",
                data: {},
                headers: {'Authorization': 'Bearer '+access_token},
                success: function (res) {
                    if (res.error == 0) {
                        initAddress(res.data.addressList);
                        toPrint();
                    } else {
                        message(res.msg);
                    }
                }
            });
        }
    });

}

function cancelPrint()
{
    $('#print_box').hide();
    $('#print_shadow').hide();
    $('body').removeClass('hide-scrollbar');
}

function payPrintOrder()
{
    var print_num = $("#localprint_form input[name='print_num']").val();
    var address_id =$("#localprint_form input[name='address_id']:checked").val();
    if(typeof(address_id)=='undefined')
    {
        message('请选择收货人信息');
        return false;
    }

    if(typeof(print_num)=='undefined'||parseInt(print_num)==0||print_num=='')
    {
        message('请填写打印数量');
        return false;
    }

    $("#print_pay_form input[name='print_num']").val(print_num);
    $("#print_pay_form input[name='address_id']").val(address_id);

    $("#print_pay_form input[name='print_paper_price']").val($("#localprint_form input[name='print_paper_price']").val());
    $("#print_pay_form input[name='print_paper_tit']").val($("#localprint_form input[name='print_paper_tit']").val());
    $("#print_pay_form input[name='print_bind_price']").val($("#localprint_form input[name='print_bind_price']").val());
    $("#print_pay_form input[name='print_bind_tit']").val($("#localprint_form input[name='print_bind_tit']").val());
    var print_base_price = $("#localprint_form input[name='print_base_price']").val();
    print_base_price = print_base_price.replace('¥', '');
    print_base_price = print_base_price.replace('元', '');
    $("#print_pay_form input[name='print_base_price']").val(print_base_price);
    var print_post_price = $("#localprint_form input[name='print_post_price']").val();
    print_post_price = print_post_price.replace('¥', '');
    print_post_price = print_post_price.replace('元', '');
    $("#print_pay_form input[name='print_post_price']").val(print_post_price);
    var print_total_price = $("#localprint_form input[name='print_total_price']").val();
    print_total_price =  print_total_price.replace('¥', '');
    print_total_price = print_total_price.replace('元', '');
    $("#print_pay_form input[name='print_total_price']").val(print_total_price);
    $("#print_pay_form input[name='total_price']").val(print_total_price);
    $('#print_pay_form').attr('action',app_url+'pay/dowap/');
    $('#print_pay_form')[0].submit();
}

<?php }else{ ?>
<!-- PC端 -->
var fetchPrintOrderStatusInterval = null;
$(document).on("click", ".localprint", function(){
    if(!has_logined){
        popLogin();
        return;
    }
    layer.closeAll();
    var loading = commonLoading();
    $.ajax({
        type: "GET",
        url:api_url+"shop/addresslist",
        data: {},
        headers: {'Authorization': 'Bearer '+access_token},
        success: function (res) {
            layer.close(loading);
            if (res.error == 0) {
                layer.open({
                    type: 1, // 1-在content中写html代码， 2-在content中写src路径
                    scrollbar: false,
                    area: 'auto', // 高度自适应
                    title: "在线打印",
                    content:$('#print_box'),
                });
                initAddress(res.data.addressList);
            } else {
                message(res.msg);
            }
        }
    });
})
layui.form.on('submit(addaddress_form)',
    function(data) {
        var loading = commonLoading();
        //提交
        $.ajax({
            type: "POST",
            url:api_url+"shop/createaddress",
            data: data.field,
            headers: {'Authorization': 'Bearer '+access_token},
            success: function (result) {
                layer.close(loading);
                //初始化地址
                $.ajax({
                    type: "GET",
                    url:api_url+"shop/addresslist",
                    data: {},
                    headers: {'Authorization': 'Bearer '+access_token},
                    success: function (res) {
                        if (res.error == 0) {
                            initAddress(res.data.addressList);
                            toPrint();
                        } else {
                            message(res.msg);
                        }
                    }
                });
            }
        });
        return false;
    }
);
layui.form.on('submit(localprint_form)',
    function(data) {
        if(typeof(data.field.address_id)=='undefined')
        {
            message('请选择收货人信息');
            return false;
        }

        if(typeof(data.field.print_num)=='undefined'||parseInt(data.field.print_num)==0||print_num=='')
        {
            message('请填写打印数量');
            return false;
        }

        $("#print_pay_form input[name='print_num']").val(data.field.print_num);
        $("#print_pay_form input[name='address_id']").val(data.field.address_id);
        $("#print_pay_form input[name='print_paper_price']").val(data.field.print_paper_price);
        $("#print_pay_form input[name='print_paper_tit']").val(data.field.print_paper_tit);
        $("#print_pay_form input[name='print_bind_price']").val(data.field.print_bind_price);
        $("#print_pay_form input[name='print_bind_tit']").val(data.field.print_bind_tit);
        data.field.print_base_price = data.field.print_base_price.replace('¥', '');
        data.field.print_base_price = data.field.print_base_price.replace('元', '');
        $("#print_pay_form input[name='print_base_price']").val(data.field.print_base_price);
        data.field.print_post_price = data.field.print_post_price.replace('¥', '');
        data.field.print_post_price = data.field.print_post_price.replace('元', '');
        $("#print_pay_form input[name='print_post_price']").val(data.field.print_post_price);
        data.field.print_total_price = data.field.print_total_price.replace('¥', '');
        data.field.print_total_price = data.field.print_total_price.replace('元', '');
        $("#print_pay_form input[name='print_total_price']").val(data.field.print_total_price);
        $("#print_pay_form input[name='total_price']").val(data.field.print_total_price);
        $('#print_head_price').text(data.field.print_total_price);
        layer.closeAll();
        printpaypop = layer.open({
            type: 1,
            scrollbar: false,
            closeBtn: 1,
            title: '',
            content: $('#print_pay_box'),
            area: 'auto'
        });
        refreshPrintCode();
    }
);

//生成支付码
function refreshPrintCode()
{
    <?php
        if(Yii::$app->controller->module->payconfig['hpwx_pay'])
        {
            $wxpay = 'hpwx_pay';
        }
        if(Yii::$app->controller->module->payconfig['hpali_pay'])
        {
            $alipay = 'hpali_pay';
        }

        if(empty($wxpay)&&Yii::$app->controller->module->payconfig['weixin_pay'])
        {
            $wxpay = 'weixin_pay';
        }

        if(empty($alipay)&&Yii::$app->controller->module->payconfig['apd_pay'])
        {
            $alipay = 'apd_pay';
        }
    ?>

    var data = $('#print_pay_form').serialize()+"&paymethod=<?php echo $wxpay;?>";
    $.post(app_url+'pay/codeimg/',data,function(result){
        if(result.error == 0)
        {
            $('#print_wxpay_code').attr('src',result.data.code_url).show();
            var alidata = $('#print_pay_form').serialize()+"&paymethod=<?php echo $alipay;?>&order_sn="+result.data.order_sn;
            $.post(app_url+'pay/codeimg/',alidata,function(aliresult){
                if(aliresult.error == 0)
                {
                    $('#print_alipay_code').attr('src',aliresult.data.code_url).show();
                }
                else if(aliresult.error==1)
                {
                    message(aliresult.msg);
                }
                else if(aliresult.error==2)
                {
                    if(aliresult.data.order_sn!=$('#print_order_sn').val())
                    {
                        $('#print_order_sn').val(aliresult.data.order_sn);
                        refreshPrintCode();
                    }
                }
            },'json')

        }
        else if(result.error==1)
        {
            message(result.msg);
        }
        else if(result.error==2)
        {
            if(result.data.order_sn!=$('#print_order_sn').val())
            {
                $('#print_order_sn').val(result.data.order_sn);
                refreshPrintCode();
            }
        }

    },'json')

    if(fetchPrintOrderStatusInterval!=null)clearInterval(fetchPrintOrderStatusInterval);
    fetchPrintOrderStatusInterval = setInterval(fetchPrintOrderStatus,2000);
}

function fetchPrintOrderStatus()
{
    var order_sn = $('#print_order_sn').val();
    var return_url = $('#print_return_url').val();
    if(return_url=='') return_url = app_url;
    $.get(app_url+'pay/orderstatus/',{order_sn:order_sn},function(result){
        if(result.error == 0)
        {
            if(fetchPrintOrderStatusInterval!=null)clearInterval(fetchPrintOrderStatusInterval);
            messageGoto('支付成功，请等待处理！',return_url,2000);
        }
        else if(result.error==1)
        {
            message(result.msg);
            if(fetchPrintOrderStatusInterval!=null)clearInterval(fetchPrintOrderStatusInterval);
        }

    },'json')
}


<?php } ?>


//序列化收件地址操作
function initAddress(addressList)
{

    if(addressList.length==0)
    {
        $('#address_options').html("<p class='notip'>暂无收货地址</p>");
    }
    else
    {
        var html = '';
        for(i=0;i<addressList.length;i++)
        {
            html += "<p class='address-option' data-id='"+addressList[i].address_id+"'><input type='radio' name='address_id' value='"+addressList[i].address_id+"'>"+addressList[i].name+addressList[i].title+addressList[i].mobile+"</p>";
        }
        $('#address_options').html(html);
    }

}


function addAddress()
{
    $('#localprint_block').hide();
    $('#addaddress_block').show();
}

function toPrint()
{
    $('#localprint_block').show();
    $('#addaddress_block').hide();
}

function calPrintPrice()
{
    var num = parseInt($('#print_num').val());
    if(isNaN(num))num=0;
    var print_paper_price = parseFloat($('#print_paper_price').val());
    var print_bind_price = parseFloat($('#print_bind_price').val());
    var print_base_price = docPageNum*num*print_paper_price+print_bind_price*num;
    print_base_price = parseFloat(print_base_price.toFixed(2));
    if(print_base_price>=printconfig.freepost_money||num==0)
    {
        var print_post_price = 0;
    }
    else
    {
        var print_post_price = parseFloat(printconfig.postfee);
    }
    var print_total_price = parseFloat(print_post_price+print_base_price);

    $('#print_base_price').val('¥'+parseFloat(print_base_price).toFixed(2)+'元');
    $('#print_post_price').val('¥'+parseFloat(print_post_price).toFixed(2)+'元');
    $('#print_total_price').val('¥'+print_total_price.toFixed(2)+'元');
    $('#show_print_base_price').text('¥'+parseFloat(print_base_price).toFixed(2)+'元');
    $('#show_print_post_price').text('¥'+parseFloat(print_post_price).toFixed(2)+'元');
    $('#show_print_total_price').text('¥'+print_total_price.toFixed(2)+'元');
}

$(function(){
    $(".paperType").click(function(){
        $(".paperType").removeClass('active').eq($(this).index()).addClass('active');
        $('#print_paper_price').val($(this).data('price'));
        $('#print_paper_tit').val($(this).data('tit'));
        $('#print_paper_id').val($(this).data('id'));
        calPrintPrice();
    })
    $(".bindType").click(function(){
        $(".bindType").removeClass('active').eq($(this).index()).addClass('active');
        $('#print_bind_price').val($(this).data('price'));
        $('#print_bind_tit').val($(this).data('tit'));
        $('#print_bind_id').val($(this).data('id'));
        calPrintPrice();
    })
    $('#print_num').bind('input propertychange', function() {
        calPrintPrice();
    })
})





</script>
