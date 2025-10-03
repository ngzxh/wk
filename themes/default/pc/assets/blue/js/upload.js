$(document).ready(function(){
    //读取栏目扩展属性
    $('#doc-cat_id_block select').change(function()
    {
        if($(this).val()!='')
        {
            var loading = commonLoading();
            var real = parseInt($('#real').val());
            $.get(app_url+'ajax/getextconfig/',{cat_id:$(this).val(),real:real},function(result){
                layer.close(loading);
                if(result.error==0)
                {
                    var html = '';
                    var blockClass = '';
                    $(result.data.formlist).each(function(){
                        blockClass = $(this)[0].type==4?'':'layui-input-block';
                        html +=  '<div class="layui-form-item"><label class="layui-form-label" >'+$(this)[0].label+'</label><div class="'+blockClass+'" >'+$(this)[0].html+'</div></div>';

                    })
                    $('#ext_type_box').html(html).show();
                }
                else
                {
                    message(result.msg);
                }
            },'json')
        }
    })

    //选中免费时候价格变化
    layui.form.on('checkbox(free)', function (data) {

        if(data.elem.checked==true)
        {
            $('#doc-coin_price').val('0').prop('readonly',true);
        }
        else if(data.elem.checked==false)
        {
            $('#doc-coin_price').val('').prop('readonly',false);
        }

    });

    //价格设置限制
    $(document).on("keyup", "#doc-coin_price", function(e){
        var inputNumber = $(e.currentTarget).val();
        if (inputNumber.length == 1) {
            inputNumber = inputNumber.replace(/[^0-9|.]/g, '');
            $("#doc-coin_price").val(inputNumber);
        } else {
            inputNumber = inputNumber.replace(/[^0-9|.]/g, '');
            $("#doc-coin_price").val(inputNumber);
        }
        if(parseInt($("#doc-coin_price").val())>max_price&&max_price>0)
        {
            message("售价不能超过"+max_price);
            $("#doc-coin_price").val(max_price);
        }
    })

    //自动获取标签点击触发
    $(document).on("click", "#auto_get_tags", function(){
        getTags();
    })
    //自动获取标签
    function getTags()
    {
        var title = $.trim($('#doc-title').val());
        var description = $.trim($('#doc-description').val());

        if (title == '') {
            requireAlert("请输入标题");
            return false;
        }
        $.get(api_url+"default/gettag", {title: title,description:description}, function(result) {
            if (result.error == 0) {
                if(result.data.tags!=''){
                    $('#doc-tags').val(result.data.tags);
                }
                else{
                    //message('暂无匹配标签')
                }
            } else {
                message(result.msg)
            }
        });
    }

    //发布文档
    layui.form.on('submit(up-single)',
        function(data) {
            var agree = $('#agree').is(":checked");
            if ($('#docdata-file').val()=='') {
                message("请上传"+docname);
                return false;
            }
            if($('#doc-cat_id').val().length==0)
            {
                message("请选择栏目");
                return false;
            }
            if ($('#doc-title').val() == '') {
                message("请输入"+docname+"标题");
                return false;
            }

            if ($('#doc-coin_price').val() == ''||$('#doc-coin_price').val().length == 0) {
                message("请输入价格");
                return false;
            }
            if($('#doc-ext').val()=='rar'||$('#doc-ext').val()=='zip'||$('#doc-ext').val()=='mp3'||$('#doc-ext').val()=='mp4'||$('#doc-ext').val()=='flv'||$('#doc-ext').val()=='wmv')
            {
                if($("input[name='Doc[thumb]']").val()=='')
                {
                    message('请上传封面图');
                    return false;
                }
            }

            if (!agree) {
                tips("请仔细阅读并接受内容发布协议",'#agree_tips')
                return false;
            }
            var loading = commonLoading();
            //提交
            $.ajax({
                type: "POST",
                url:api_url+"upload/single",
                data:$.extend(data.field, {request_from:request_from}),
                headers: {'Authorization': 'Bearer '+access_token},
                success: function (res) {
                    layer.close(loading);
                    if(res.error==0)
                    {
                        layer.confirm(res.msg, {
                            btn: ['继续上传','前往管理'] //按钮
                        }, function(){
                            window.location.reload();
                        }, function(){
                            window.location.href=res.data.url;
                        });
                    }
                    else
                    {
                        message(res.msg);
                    }
                }
            });

            return false;
        });



    if($('#transer-box').length>0)
    {
        renderTransfer();
        //动态搜索穿梭框
        $(document).on("change", "#transfer_search", function(){
            searchTransfer();
        })

    }

    //发布合辑
    layui.form.on('submit(up-col)',
        function(data) {
            var agree = $('#agree').is(":checked");
            if ($('#doc-title').val() == '') {
                message("请输入"+colname+"标题");
                return false;
            }

            if($('#doc-cat_id').val().length==0)
            {
                message("请选择栏目");
                return false;
            }



            if ($('#doc-coin_price').val() == ''||$('#doc-coin_price').val().length == 0) {
                message("请输入"+colname+"价格");
                return false;
            }

            if($('#real').val()==1)
            {
                if($("input[name='DocReal[thumb]']").val()=='')
                {
                    message('请上传封面图');
                    return false;
                }
            }
            else if($('#real').val()==0)
            {
                if($("input[name='Doc[thumb]']").val()=='')
                {
                    message('请上传封面图');
                    return false;
                }
            }

            if($('#docs').val()==''||$('#docs').val().length==0)
            {
                message('请选择文件');
                return false;
            }

            if (!agree) {
                tips("请仔细阅读并接受内容发布协议",'#agree_tips')
                return false;
            }
            var loading = commonLoading();
            //提交
            $.ajax({
                type: "POST",
                url:api_url+"upload/collect",
                data:$.extend(data.field, {request_from:request_from}),
                headers: {'Authorization': 'Bearer '+access_token},
                success: function (res) {
                    layer.close(loading);
                    if(res.error==0)
                    {
                        layer.confirm(res.msg, {
                            btn: ['继续上传','前往管理'] //按钮
                        }, function(){
                            window.location.reload();
                        }, function(){
                            window.location.href=res.data.url;
                        });
                    }
                    else
                    {
                        message(res.msg);
                    }
                }
            });

            return false;
        });

    //发布资源
    layui.form.on('submit(up-source)',
        function(data) {
            var agree = $('#agree').is(":checked");

            if ($('#doc-title').val() == '') {
                message("请输入资源标题");
                return false;
            }

            if($('#doc-cat_id').val().length==0)
            {
                message("请选择栏目");
                return false;
            }

            if ($('#doc-coin_price').val() == ''||$('#doc-coin_price').val().length == 0) {
                message("请输入资源价格");
                return false;
            }

            if($('#real').val()==1)
            {
                if($("input[name='DocReal[thumb]']").val()=='')
                {
                    message('请上传封面图');
                    return false;
                }
            }
            else if($('#real').val()==0)
            {
                if($("input[name='Doc[thumb]']").val()=='')
                {
                    message('请上传封面图');
                    return false;
                }
            }

            if($('#doc-doc_type').val()==''||$('#doc-doc_type').val().length==0)
            {
                message('请选择资源类型');
                return false;
            }

            if (!agree) {
                tips("请仔细阅读并接受内容发布协议",'#agree_tips')
                return false;
            }
            var loading = commonLoading();
            //提交
            $.ajax({
                type: "POST",
                url:api_url+"upload/source",
                data:$.extend(data.field, {request_from:request_from}),
                headers: {'Authorization': 'Bearer '+access_token},
                success: function (res) {
                    layer.close(loading);
                    if(res.error==0)
                    {
                        layer.confirm(res.msg, {
                            btn: ['继续上传','前往管理'] //按钮
                        }, function(){
                            window.location.reload();
                        }, function(){
                            window.location.href=res.data.url;
                        });
                    }
                    else
                    {
                        message(res.msg);
                    }
                }
            });
            return false;
        });


    // 打开栏目选择弹窗
    $('.batchupload-label').click(function () {
        $('#popchoose_cat').show();
    })
    //关闭栏目分类
    $('.close-popcat').click(function () {
        $('#popchoose_cat').hide();
    })
    //选中栏目
    $(".catitem").click(function(){
        var cat_id = parseInt($(this).data("id"));
        $(".catitem").removeClass('active');
        $(this).addClass('active')
        loading = commonLoading();
        $.get(app_url+'ajax/getextconfig/',{cat_id:cat_id,real:0},function(result){
            layer.close(loading);
            if(result.error==0)
            {
                var html = '';
                var blockClass = '';
                $(result.data.formlist).each(function(){
                    blockClass = $(this)[0].type==4?'':'layui-input-block';
                    html +=  '<div class="layui-form-item"><label class="layui-form-label" >'+$(this)[0].label+'</label><div class="'+blockClass+'" >'+$(this)[0].html+'</div></div>';

                })
                if(html!='')
                {
                    $('#ext_type_box').html(html);
                    $('#extendbox').show();
                    $('#categorybox_left').hide();
                }
                else
                {
                    $('#ext_type_box').html(html);
                    $('#extendbox').hide();
                    $('#categorybox_left').show();
                    $('#popchoose_cat').hide();
                }
                $('#cat_tit').text(result.data.catTitTree);
                $('#cat_tit1').text('当前选择：'+result.data.catTitTree);
                $('#cat_id').val(cat_id);
            }
            else
            {
                message(result.msg);
            }

        },'json')
    })
    //返回栏目选择
    $('#backtocat').click(function(){
        $('#extendbox').hide();
        $('#categorybox_left').show();
    })

    //确认栏目选择
    $(document).on("click", "#pop_confirm_cat", function(){
        for(var i=1;i<=5;i++)
        {
            if($('#doc-ext_type_'+i).length>0)
            {
                if($('#doc-ext_type_'+i).val()==0||$('#doc-ext_type_'+i).val()=='')
                {
                    message("请选择"+$('#doc-ext_type_'+i).parent().siblings('.layui-form-label').text());
                    return;
                }
            }

        }
        $('#extendbox').hide();
        $('#categorybox_left').show();
        $('#popchoose_cat').hide();

    })

    // 文件列表框tab切换
    $('.batchupload-tab li').click(function() {
        $(this).addClass('active').siblings().removeClass('active');
        $('.batchupload-tabcontent').hide();
        $('.batchupload-tabcontent').eq($(this).index()).show();
    })

    //弹出编辑文件标题框
    $(document).on("click", ".batchupload-tabcontent .filelist .edit", function(){
        $("#fileid").val($(this).data('fileid'));
        $('#tmp_file_tit').val($(this).data('title'));
        $('#pop_setting').show();
        $('#doctit_block').show();
    })
    // 弹窗关闭
    $('.close-pop').click(function () {
        $(this).parents('.popup-base-bg').hide();
    })
    //修改文件标题
    $(document).on("click", "#setfiletit", function(){
        var fileid = $("#fileid").val();
        var title = $.trim($('#tmp_file_tit').val());
        if(title=='')
        {
            message('请输入标题');
            return;
        }
        else
        {
            $.get(api_url+"upload/doctitlecheck",{title:title}, function (data) {
                if(data.error==0)
                {
                    $('#li_'+fileid+' .edit').data('title',title);
                    $('#li_'+fileid+' .doctit').val(title);
                    $('#li_'+fileid+' .goonupload').data('lock',0);
                    $('#li_'+fileid+' .reason').text("标题可用，请点击'继续上传'处理").css("color","#19A97B");
                    $('#pop_setting').hide();
                }
                else
                {
                    message(data.msg);
                    return;
                }
            })
        }
    })
    //常见问题
    $('.batchupload-faq-tit').click(function() {
        $(this).children('.iconfont').toggleClass('trn-rotate')
        $(this).next('.batchupload-faq-content').toggle();
    })


})

//渲染穿梭框
function renderTransfer()
{

    layui.transfer.render({
        elem: '#transer-box'
        ,data: forSelectData
        ,id: 'doc_trans_ids' //定义唯一索引
        ,title: ['已上传'+docname+'(全选)', '加入'+colname+'的'+docname]
        ,showSearch: true
        ,width:540
        ,value:selectedDocData
        ,onchange: function(data, index){
            var getdocdata = layui.transfer.getData('doc_trans_ids');
            var doc_ids = [];
            for(j=0;j<getdocdata.length;j++)
            {
                doc_ids[doc_ids.length] = getdocdata[j].value;
            }
            $('#docs').val(doc_ids.join(','));
        }
    })
}

//动态搜索穿梭框
function searchTransfer()
{
    var keyword = $.trim($('#transfer_search').val());
    var ids = $.trim($('#docs').val());
    if(keyword=='')return;
    var loading = commonLoading();
    //提交
    $.ajax({
        type: "GET",
        url:app_url+"upcollect/",
        data:{keyword:keyword,ids:ids},
        success: function (res) {
            layer.close(loading);
            if(res.error==0)
            {
                forSelectData = res.data.forSelectData;
                if(ids!='')
                {
                    selectedDocData = ids.split(',');
                }
                else
                {
                    selectedDocData = [];
                }
                if(forSelectData.length>0) renderTransfer();
            }
        }
    });
}

