<script>
    var $tableConfig = JSON.parse('<?php echo json_encode(Yii::$app->controller->tableConfig);?>');
    var $tableTitle = JSON.parse('<?php echo json_encode(Yii::$app->controller->tableTitle);?>');
    var $table = $('#table');
    //固定列时候，对部分对象做样式纠正
    if($tableConfig!=null&&$tableConfig.fixed)
    {
        if($(".main-wrapper").length==1)
        {
            var max_width = $(".main-wrapper").width()-25;
        }
        else
        {
            var max_width = $(".main-wrapper").eq(1).width()-25;
        }
        $('#fixed_table_box').css({'max-width':max_width+'px'})
    }

    function reLoad() {
        if($tableConfig.pagination)
        {
            var pageNumber = $table.bootstrapTable('getOptions').pageNumber; // 获取当前页码
            $table.bootstrapTable('refreshOptions',{pageNumber:pageNumber});  // 指定页码
        }
        else
        {
            $table.bootstrapTable('destroy');
        }
        initTable();
    }

    function initTable()
    {
        if($tableConfig.tree)
        {
            $table.bootstrapTable({
                url: $tableConfig.url,
                idField: $tableConfig.idField,
                showColumns: false,
                showHeader:$tableConfig.showHeader!=false?true:false,
                columns: $tableTitle,
                treeShowField: $tableConfig.treeShowField,
                parentIdField: $tableConfig.parentIdField,
                queryParams : function(params) {//上传服务器的参数
                    var temp = {//如果是在服务器端实现分页，limit、offset这两个参数是必须的
                        limit : params.limit, // 每页显示数量
                        offset : params.offset, // SQL语句起始索引
                        page : (params.offset / params.limit) + 1, //当前页码
                        sort: params.sort,      //排序列名
                        sortOrder: params.order //排位命令（desc，asc）
                    };
                    temp = $.extend(temp, getFormJson($("#tsearchform")));
                    return temp;
                },
                onPostBody: function() {
                    var columns = $table.bootstrapTable('getOptions').columns
                    if (columns && columns[0][1].visible) {
                        $table.treegrid({
                            treeColumn:  typeof $tableConfig.treeColumn!='undefined'?$tableConfig.treeColumn:1,
                            initialState: $tableConfig.expand?'expanded':'collapsed',
                            onChange: function() {
                                $table.bootstrapTable('resetView')
                            }
                        })
                    }
                    //编辑单元格
                    $('.editUnit').editable({
                        inputclass:'form-control-sm',
                        params: function(params) {
                            params.table = $tableConfig.table;
                            params.field = params.name;
                            return params;
                        },
                        ajaxOptions: {
                            type: 'get',
                            dataType: 'json'
                        },
                        success: function(result, newValue) {
                            if(result.error==0)
                            {
                                successMsg(result.msg)
                            }
                            else{
                                errorMsg(result.msg)
                            }
                        }
                    });
                    //为了让记录操作菜单全部显示，需要调整表格高度
                    if($(".uctable").length>0){
                        var operUnitLength = $("ul.dropdown-menu").eq(0).children('li').length;
                        var dropmenuHeight = operUnitLength*40;
                        if(dropmenuHeight>0)
                        {
                            var min_height = 160+dropmenuHeight;
                            $(".fixed-table-body").css({'min-height':min_height+'px','overflow-y':'hidden'});
                            $(".bootstrap-table").css({'min-height':$(".fixed-table-container").height()+'px'});
                        }
                    }

                },

                onCheck:function(row){
                    var datas = $table.bootstrapTable('getData');
                    // 勾选子类
                    selectChilds(datas,row,$tableConfig.idField,$tableConfig.parentIdField,true);
                    // 勾选父类
                    selectParentChecked(datas,row,$tableConfig.idField,$tableConfig.parentIdField);
                    $table.bootstrapTable('load', datas);
                },

                onUncheck:function(row){
                    var datas = $table.bootstrapTable('getData');
                    selectChilds(datas,row,$tableConfig.idField,$tableConfig.parentIdField,false);
                    $table.bootstrapTable('load', datas);
                },
                onUncheckAll:function(){
                    var datas = $table.bootstrapTable('getData');
                    checkAll(datas,false)
                },
                onCheckAll:function(){
                    var datas = $table.bootstrapTable('getData');
                    checkAll(datas,true)
                }
            })
        }
        else
        {
            $table.bootstrapTable({
                url: $tableConfig.url,
                idField: $tableConfig.idField,
                showColumns: false,
                showHeader:$tableConfig.showHeader!=false?true:false,
                fixedColumns: $tableConfig.fixed?true:false,
                fixedNumber: +parseInt($tableConfig.fixedNum),
                fixedRightNumber: +parseInt($tableConfig.fixedRightNumber),
                columns: $tableTitle,
                pagination: $tableConfig.pagination,
                sidePagination: "server",
                pageSize:  $tableConfig.pagesize,
                paginationHAlign:"right",
                paginationDetailHAlign:"left",
                queryParams : function(params) {//上传服务器的参数
                    var temp = {//如果是在服务器端实现分页，limit、offset这两个参数是必须的
                        limit : params.limit, // 每页显示数量
                        offset : params.offset, // SQL语句起始索引
                        page : (params.offset / params.limit) + 1, //当前页码
                        sort: params.sort,      //排序列名
                        sortOrder: params.order //排位命令（desc，asc）
                    };
                    temp = $.extend(temp,getFormJson($("#tsearchform")));
                    return temp;
                },
                onLoadSuccess:function(result){
                    $(".no-records-found td").css({'color':'#000'});
                    // $(".no-records-found td").css({'color':'#000'}).html('<div class="noneicon"><span class="icon zwnr">暂无内容</span></div>');
                    if($(".uctable").length>0)
                    {
                        //为了让记录操作菜单全部显示，需要调整表格高度
                        var operUnitLength = $("ul.dropdown-menu").eq(0).children('li').length;
                        var dropmenuHeight = operUnitLength*40;
                        if(dropmenuHeight>0)
                        {
                            var min_height = 110+dropmenuHeight;
                            $(".fixed-table-body").css({'min-height':min_height+'px','overflow-y':'hidden'});
                            $(".bootstrap-table").css({'min-height':$(".fixed-table-container").height()+'px'});
                        }

                        //调整底部分页位置
                        if($tableConfig.fixed!=true)
                        {
                            var heightDiff = $(".fixed-table-container").height()-$(".uctable").height();
                            $(".fixed-table-pagination").css({'margin-top':'-'+(heightDiff-10)+'px'});
                        }

                        //调整固定列时候内容高度(避免遮挡底部滚动条)
                        if(result.total<=1&&$tableConfig.fixed==true)
                        {
                            $('.fixed-columns .fixed-table-body').css({"min-height":($('.fixed-columns .fixed-table-body').height()-20)+'px'});
                        }
                    }
                    //定义固定列时候右侧固定宽度
                    if($(".fixed-columns-right").length>0 && $table.bootstrapTable('getData').length>0)
                    {
                        $(".fixed-columns-right").css({"width":"20%"})
                    }

                    if($(".fixed-columns-right").length>0&&$(".fixed-columns").html()==''){
                        $(".fixed-columns-right").hide();
                    }

                },
                onPostBody: function() {
                    $(".no-records-found td").css({'color':'#fff'});
                    $('.editUnit').editable({
                        inputclass:'form-control-sm',
                        params: function(params) {
                            params.table = $tableConfig.table;
                            params.field = params.name;
                            return params;
                        },
                        ajaxOptions: {
                            type: 'get',
                            dataType: 'json'
                        },
                        success: function(result, newValue) {
                            if(result.error==0)
                            {
                                successMsg(result.msg);
                            }
                            else
                            {
                                errorMsg(result.msg);
                            }
                        }
                    });
                    //表格列表重置样式
                    if($(".uctable").length>0)
                    {
                        $(".fixed-table-loading").css({height:($(".uctable tbody").height())+'px','border-bottom':'none','padding-top':'10px'});
                    }
                }
            })
        }

    }

    //表格加载数据时候的样式
    function loadingTemplate(message) {
        return '<div class="row"><a href="javascript:void(0);" class="text-dark"><i class="bx bx-loader bx-spin font-size-18 align-middle me-2"></i>加载中... </a></div>'
    }

    //格式化可编辑单元格样式
    function editFormatter(value, row, index,field){
        var pk;
        $.each(row, function(key, val) {
            if(key==$tableConfig.idField)
            {
                pk = val;
            }
        });
        return '<a href="javascript:;"  data-pk="'+pk+'"  id="'+field+'"  data-url="'+$tableConfig.setFieldUrl+'"  class="editUnit"  data-title="'+value+'" data-type="text">'+value+'</a>';
    }

    //格式化复选框样式
    function checkboxFormatter(value, row, index,field) {
        var checkedStr = '';
        if (row.check == true) {
            checkedStr = "checked";
        }
        else
        {
            checkedStr = "";
        }
        return '<div class="form-check table-checkbox">'
            + '<input data-index="'+index+'"  class="form-check-input"  '+checkedStr+'  name="btSelectItem" type="checkbox" >'
            +'<label class="form-check-label"></label></div>';
    }

    //序号格式化
    function numberFormatter(value,row,index)
    {
        var pageSize = $table.bootstrapTable('getOptions').pageSize;
        var pageNumber = $table.bootstrapTable('getOptions').pageNumber;
        return pageSize * (pageNumber - 1) + index + 1;
    }

    //开关渲染(仅适用于bool值)
    function switchFormatter(value, row, index,field)
    {
        var pk;
        $.each(row, function(key, val) {
            if(key==$tableConfig.idField)
            {
                pk = val;
            }
        });
        var checkedHtml = value==1?'checked':'';
        return '<div class="form-check switch-check-unit"><input   data-pk="'+pk+'"  data-field="'+field+'"'
            +'  value="'+value+'"  onchange="switchChange(this)" '
            +  checkedHtml
            + ' id="switch-'+field+'-'+index+'" type="checkbox" switch="success" class="row-switch" />'
            + '<label class="switch-check-label" for="switch-'+field+'-'+index+'" data-on-label="开" data-off-label="关"></label></div>';
    }

    //开关事件
    function switchChange(obj)
    {
        var value = obj.checked==true?1:0;
        var table = $tableConfig.table;
        var field = $(obj).data('field');
        var pk = $(obj).data('pk');
        var url = $tableConfig.setFieldUrl;
        var loading = layer.load(2);
        $.get(url,{table:table,pk:pk,field:field,value:value},function(result){
            layer.close(loading);
            if(result.error==0)
            {
                successMsg(result.msg);
            }
            else
            {
                errorMsg(result.msg);
            }
        })
    }

    function operateFormatter(value, row, index) {
        var pk;
        $.each(row, function(key, val) {
            if(key==$tableConfig.idField)
            {
                pk = val;
            }
        });
        if($tableConfig.dropmenu)
        {
            var html =  '<div class="dropdown">';
                html += '<a href="javascript:;" class="dropdown-toggle card-drop" data-bs-toggle="dropdown" aria-expanded="false" > ';
                html += '<i class="mdi mdi-dots-horizontal font-size-18"></i></a>';
                html += '<ul class="dropdown-menu dropdown-menu-end">';
                <?php
                    if(is_array(Yii::$app->controller->operTableMenu))foreach(Yii::$app->controller->operTableMenu as $menu){
                    if(empty($menu['url']))
                    {
                        $params = [];
                         $url = $menu['action']?Yii::$app->controller->createRealUrl($menu['module'].'/'.$menu['controller'].'/'.$menu['action']):'';
                        if(!empty($menu['data']))
                        {
                            $data = $menu['data'];
                            if(@eval("$data;")==false)
                            {
                                $evalResult = $data;
                            }
                            else
                            {
                                $evalResult = @eval("$data;");
                            }
                            $params = explode("&",$evalResult);
                        }
                        $params[] = '1=1';
                        if(!empty($params))
                        {
                            $url = $url.'?'. join('&',$params);
                        }
                    }
                    else
                    {

                        $url = $menu['url'];
                        $params = [];
                        $url = explode("?",$url);
                        if(!empty($url[1]))$params = explode("&",$url[1]);
                        $params[] = '1=1';
                        $url = $url[0]."?".join('&',$params);
                    }

                ?>
                var enable = true;
                <?php if(!empty($menu['show_function'])&&strpos($menu['show_function'],'return')===false){?>
                if(!(<?php echo  $menu['show_function'];?>)) enable = false;
                <?php }?>
                if(enable)
                {
                    html += '<li><a href="javascript:;"  data-title="<?php echo $menu['name'];?>"  data-type="<?php echo $menu['menu_type'];?>" data-url="<?php echo $url;?>&'+$tableConfig.idField+'='+pk+'" data-large="<?php echo $menu['pop_large'];?>" data-api="<?php echo $menu['api'];?>" class="dropdown-item tablebtn"><i class="<?php echo $menu['icon_class'];?> font-size-16 me-1"></i> <?php echo $menu['name'];?></a></li>'
                }
                <?php }?>
                html += '</ul></div>';
                return html;
        }
        else
        {
            var html =  '<div class="">';
            <?php
               if(is_array(Yii::$app->controller->operTableMenu))foreach(Yii::$app->controller->operTableMenu as $menu){
               if(empty($menu['url']))
               {
                    $url = $menu['action']?Yii::$app->controller->createRealUrl($menu['module'].'/'.$menu['controller'].'/'.$menu['action']):'';
                    $params = [];
                    if(!empty($menu['data']))
                    {
                        $data = $menu['data'];
                        if(@eval("$data;")==false)
                        {
                            $evalResult = $data;
                        }
                        else
                        {
                            $evalResult = @eval("$data;");
                        }
                        $params = explode("&",$evalResult);
                    }
                    $params[] = '1=1';
                    if(!empty($params))
                    {
                        $url = $url.'?'. join('&',$params);
                    }
               }
               else
               {
                    $url = $menu['url'];
                    $params = [];
                    $url = explode("?",$url);
                    if(!empty($url[1]))$params = explode("&",$url[1]);
                    $params[] = '1=1';
                    $url = $url[0]."?".join('&',$params);
               }

            ?>
            var disabledTxt= '';
            <?php if(!empty($menu['show_function'])&&strpos($menu['show_function'],'return')===false){?>
            if(!(<?php echo  $menu['show_function'];?>)) disabledTxt = 'disabled';
            <?php }?>
            html += '<button data-title="<?php echo $menu['name'];?>"  data-type="<?php echo $menu['menu_type'];?>" data-url="<?php echo $url;?>&'+$tableConfig.idField+'='+pk+'" '+disabledTxt+' data-large="<?php echo $menu['pop_large'];?>" data-api="<?php echo $menu['api'];?>" type="button" class="tablebtn btn btn-outline-<?php echo $menu['btn_class'];?>  btn-sm waves-effect waves-light me-1">'
            html += '<?php echo $menu['name'];?>'
            html += '</button>'
            <?php }?>
            html += '</div>';
            return html;
        }

    }

    //返回选中的复选框值
    function getIdSelections() {
        if($tableConfig.tree)
        {
            var result = [];
            var datas = $table.bootstrapTable('getData');
            for(i=0;i<datas.length;i++)
            {
                if(datas[i].check)
                {
                    result[result.length] = datas[i][$tableConfig.idField];
                }
            }
            return result;
        }
        else
        {
            return $.map($table.bootstrapTable('getSelections'), function (row) {
                var result;
                $.each(row, function(key, val) {
                    if(key==$tableConfig.idField)
                    {
                        result = val;
                    }
                });
                return result;
            })
        }
    }

    function checkAll(datas,checked)
    {
        for(var i in datas){
            datas[i].check=checked;
        }
    }
    /**
     * 选中父项时，同时选中子项
     * @param datas 所有的数据
     * @param row 当前数据
     * @param id id 字段名
     * @param pid 父id字段名
     */
    function selectChilds(datas,row,id,pid,checked) {
        row.check = checked;
        for(var i in datas){
            if(datas[i][pid] == row[id]){
                datas[i].check=checked;
                selectChilds(datas,datas[i],id,pid,checked);
            };
        }
    }

    function selectParentChecked(datas,row,id,pid){
        row.check = true;
        for(var i in datas){
            if(datas[i][id] == row[pid]){
                datas[i].check=true;
                selectParentChecked(datas,datas[i],id,pid);
            };
        }
    }
    window.operateEvents = {
        'click .like': function (e, value, row, index) {
            alert('You click like action, row: ' + JSON.stringify(row))
        },
        'click .remove': function (e, value, row, index) {
            $table.bootstrapTable('remove', {
                field: 'id',
                values: [row.id]
            })
        }
    }




    $(function(){
        //可编辑单元格设置
        if($('#table').length>0)
        {
            $.fn.editable.defaults.mode = 'inline';
            $.fn.editableform.template = '<form class="form-inline editableform col-sm-auto"><div class="control-group"><div><div class="editable-input"></div><div class="editable-buttons"></div></div><div class="editable-error-block"></div></div></form>';
            $.fn.editableform.buttons = '<button type="submit" class="editable-submit btn btn-success btn-sm"><i class="mdi mdi-check"></i></button><button type="button" class="editable-cancel btn btn-danger btn-sm "><i class="mdi mdi-close"></i></button>';
            initTable();

        }
        $(document).on("click", ".tablebtn", function(){
            var modalType = $(this).data('type');
            var modalTitle = $(this).data('title');
            var apiFlag = $(this).data('api');
            var ids = [];
            if($(this).hasClass('multioper')){
                ids = getIdSelections();
            }
            else
            {
                ids = getIdSelections();
            }
            if($.inArray(modalType,[5,6,7,8,11,12,13,14])!=-1)
            {
                var sizeClass = $.inArray(modalType,[7,8,13,14])!=-1?'modal-fullscreen':($(this).data('large')==1?'modal-lg':'');
                var maxHeight = $.inArray(modalType,[7,8,13,14])!=-1?'':'max-height:500px';
                var haveBtn =  $.inArray(modalType,[5,7,11,13])!=-1?true:false;
                var modalHtml = '';
                modalHtml += '<div class="modal fade" id="mymodal" tabindex="-1" aria-labelledby="mymodalLabel" aria-hidden="true">';
                modalHtml += '<div class="modal-dialog '+sizeClass+' modal-dialog-scrollable">';
                modalHtml += '<div class="modal-content" style="'+maxHeight+'">';
                modalHtml += '<div class="modal-header">';
                modalHtml += '<h5 class="modal-title" id="mymodalLabel">'+modalTitle+'</h5>';
                modalHtml += '<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="layer.closeAll();"></button>';
                modalHtml += '</div>';
                modalHtml += '<div class="modal-body" >';
                modalHtml += '<div class="row"><p class="text-center" style="margin-top:15px;"><i class="fa fa-spinner fa-spin  fa-2x"></i></p></div>';
                modalHtml += '</div>';
                if(haveBtn){
                    modalHtml += '<div class="modal-footer">';
                    modalHtml += '<button type="button" class="btn btn-secondary closeModal" data-bs-dismiss="modal" onclick="layer.closeAll();">关闭</button>';
                    modalHtml += '<button type="button" class="btn btn-primary submitBtn" >提交</button>';
                    modalHtml += '</div>';
                }
                modalHtml += '</div>';
                modalHtml += '</div>';
                modalHtml += '</div>';
                //之前存在模态窗口销毁残留对象
                if ($("#mymodal").length > 0) {
                    //删除之前存在的ueditor
                    $('.kiivoeditor').each(function(){
                           UE.delEditor($(this).attr('id'));
                       }
                    )
                    $("#mymodal").remove();
                    $('.uploadModal').remove();
                    //纠正bootstrap 颜色选择器显示bug
                    if($tableConfig.removesp)$('.sp-container').remove();
                }
                //插入新的模态窗口html
                $('body').append(modalHtml);
                $.get($(this).data('url'),{},function(html){
                    $("#mymodal .modal-body").html(html);
                    //美化下拉框
                    $('select.form-select').each(function()
                    {
                        if(!$(this).hasClass('original')){
                            dselect(this);
                        }
                    })
                })
                //显示模态窗口
                $('#mymodal').modal('show');
                var saveFlag = true;//避免多次提交
                //提交表单
                $('.submitBtn').click(function(){
                    var form = $('#modal-form');
                    var submitId = 'modal-form-submit';
                    var layuiSubmitBtn = $('#'+submitId);
                    var closeBtn = $('.closeModal');
                    //YII2 原生表单验证提交
                    if(!form.hasClass('layui-form'))
                    {
                        form.on('afterValidate',function(){
                            if(form.find(".has-error").length==0)
                            {
                                var loading = layer.load(2);
                                var formAction = $(form).attr('action');
                                if(ids.length==0)
                                {
                                    var data = $(form).serialize();
                                }
                                else
                                {
                                    var data = $(form).serialize()+'&ids='+ids.join(",");
                                }
                                submitForm(apiFlag,formAction,data,loading,closeBtn);
                            }
                        })
                        $(document).on("submit", form, function(e){return false;})
                        form.trigger('submit');
                    }

                    if(form.hasClass('layui-form'))
                    {
                        layui.form.on('submit('+ submitId +')', function(data){
                            var loading  = layer.load(2);
                            var formAction = $(form).attr('action');
                            if(ids.length==0)
                            {
                                var formdata = $(form).serialize();
                            }
                            else
                            {
                                var formdata = $(form).serialize()+'&ids='+ids.join(",");
                            }
                            submitForm(apiFlag,formAction,formdata,loading,closeBtn);
                            return false;
                        })
                        layuiSubmitBtn.trigger('click');
                    }
                })
            }
            else if(modalType==3)//批量操作
            {
                multiOperate($(this).data('url'),ids,apiFlag);
            }
            else if(modalType==4)//批量删除
            {
                multiDelConfirm($(this).data('url'),ids,apiFlag);
            }
            else if(modalType==15)//删除记录
            {

                delConfirm($(this).data('url'),apiFlag);
            }
            else if(modalType==16||modalType==2)//跳转链接
            {

                window.location.href=$(this).data('url');
            }
            else if(modalType==9||modalType==17)//Ajax
            {
                var loading = layer.load(2);
                if(apiFlag==true)
                {
                    $.ajax({
                        type: "GET",
                        url:$(this).data('url'),
                        headers: {'Authorization': 'Bearer '+access_token},
                        success: function (result) {
                            processResult(result,loading,null)
                        }
                    });
                }
                else
                {
                    $.get($(this).data('url'),{},function(result){
                        processResult(result,loading,null)
                    })
                }

            }
            else
            {
                //刷新
                if(modalType==10)
                {
                    reLoad();
                }
            }
        })
        //搜索
        $(document).on("click", "#tsearchform-btn", function(){
             reLoad();
        })
    })

    function processResult(result,loading,closeBtn)
    {
        layer.close(loading);
        if(closeBtn!=null)closeBtn.trigger('click');
        if(result.error==0)
        {
            message(result.msg);
            setTimeout(function(){if($tableConfig.refresh)reLoad();},2000)
        }
        else
        {
            errorMsg(result.msg);
        }
    }

    function submitForm(apiFlag,formAction,data,loading,closeBtn)
    {
        if(apiFlag==1)
        {
            //提交
            $.ajax({
                type: "POST",
                url:formAction,
                data:data,
                headers: {'Authorization': 'Bearer '+access_token},
                success: function (result) {
                    processResult(result,loading,closeBtn)
                }
            });
        }
        else
        {
            $.post(formAction,data,function(result){
                processResult(result,loading,closeBtn)
            })
        }
    }

    function getFormJson(form) {
        var o = {};
        var a = $(form).serializeArray();
        $.each(a, function () {
            if (o[this.name] !== undefined) {
                if (!o[this.name].push) {
                    o[this.name] = [o[this.name]];
                }
                o[this.name].push(this.value || '');
            } else {
                o[this.name] = this.value || '';
            }
        });
        return o;
    }
    //单个删除
    function delConfirm(url,apiFlag)
    {
        layer.confirm('删除后无法恢复，确定删除？', {
            btn: ['确定','取消'] //按钮
        }, function(){
            var loading = layer.load(2);
            if(apiFlag==true)
            {
                $.ajax({
                    type: "GET",
                    url:url,
                    data:[],
                    headers: {'Authorization': 'Bearer '+access_token},
                    success: function (result) {
                        processResult(result,loading,null)
                    }
                });
            }
            else
            {
                $.get(url,{},function(result){
                    processResult(result,loading,null)
                })
            }
        }, function(){

        });
    }

    //批量操作
    function multiOperate(url,ids,apiFlag)
    {
        if(ids.length==0)
        {
            message('您没有选中任何记录');
            return;
        }
        var url = url;
        url = url.split("?");
        var params = [];
        if(url[1]!='')
        {
            params = url[1].split("&");
        }
        params[params.length]="ids="+ids.join(",");
        var newUrl = url[0]+'?'+params.join("&");
        layer.confirm('执行后无法撤回，确定执行？', {
            btn: ['确定','取消'] //按钮
        }, function(){
            var loading = layer.load(2);
            if(apiFlag==true)
            {
                $.ajax({
                    type: "GET",
                    url:newUrl,
                    data:[],
                    headers: {'Authorization': 'Bearer '+access_token},
                    success: function (result) {
                        processResult(result,loading,null)
                    }
                });
            }
            else
            {
                $.get(newUrl,{},function(result){
                    processResult(result,loading,null)
                })
            }
        }, function(){

        });
    }
    //批量删除
    function multiDelConfirm(url,ids,apiFlag)
    {
        if(ids.length==0)
        {
            message('您没有选中任何记录');
            return;
        }
        var url = url;
        url = url.split("?");
        var params = [];
        if(url[1]!='')
        {
            params = url[1].split("&");
        }
        params[params.length]="ids="+ids.join(",");
        var newUrl = url[0]+'?'+params.join("&");
        layer.confirm('删除后无法恢复，确定删除？', {
            btn: ['确定','取消'] //按钮
        }, function(){
            var loading = layer.load(2);
            if(apiFlag==true)
            {
                $.ajax({
                    type: "GET",
                    url:newUrl,
                    data:[],
                    headers: {'Authorization': 'Bearer '+access_token},
                    success: function (result) {
                        processResult(result,loading,null)
                    }
                });
            }
            else
            {
                $.get(newUrl,{},function(result){
                    processResult(result,loading,null)
                })
            }
        }, function(){

        });
    }
</script>