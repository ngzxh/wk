$(document).ready(function(){
    var layer = layui.layer
        ,form = layui.form;
    form.render();
    form.verify({
        password: [/^[0-9a-zA-Z_!@#$%^&*?]{6,12}$/,'6～12个字符，区分大小写']
    });
    $('.see1').click(function(){
        if($(this).is('.on')){
            $(this).removeClass('on');
            $('#user_pwd').prop("type","text");
        }else{
            $(this).addClass('on');
            $('#user_pwd').prop("type","password");
        }
    });
    $('.see2').click(function(){
        if($(this).is('.on')){
            $(this).removeClass('on');
            $('#confirm_pwd').prop("type","text");
        }else{
            $(this).addClass('on');
            $('#confirm_pwd').prop("type","password");
        }
    });
    form.on('submit(setpwd_step1_btn)',
        function(data) {
            var loading = commonLoading();
            $.post(api_url+"code/checkverifycode", $.extend(data.field, {}),function(res) {
                layer.close(loading);
                if (res.error == 0)
                {
                    $('#step1').hide();
                    $('#step2').show();
                    $('#step3').hide();
                    $('#hash').val(res.data.hash);
                }
                else
                {
                    message(res.msg);
                }
            })
        }
    )

    form.on('submit(setpwd_step2_btn)',
        function(data) {
            var loading = commonLoading();
            $.post(api_url+"user/resetpwd", $.extend(data.field, {}),function(res) {
                layer.close(loading);
                if (res.error == 0)
                {
                    $('#step1').hide();
                    $('#step2').hide();
                    $('#step3').show();
                }
                else
                {
                    message(res.msg);
                }
            })
        }
    )
})