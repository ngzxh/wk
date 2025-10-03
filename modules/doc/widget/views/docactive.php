<!--设置评分-->
<div id="starRating" style="display: none;">
    <div class="flexbetwen p20">
        <p class="photo">
            <span><i class="high"></i><i class="nohigh"></i></span>
            <span><i class="high"></i><i class="nohigh"></i></span>
            <span><i class="high"></i><i class="nohigh"></i></span>
            <span><i class="high"></i><i class="nohigh"></i></span>
            <span><i class="high"></i><i class="nohigh"></i></span>
        </p>
        <p class="starNum">0.0分</p>
    </div>
    <div class="bottoms flexaround">
        <a class="garyBtn cancleStar" title="取消评分" >取消评分</a>
        <a class="blueBtn sureStar" title="确认">确认</a>
    </div>
</div>

<!--举报-->
<div class="theme-popover complain-popover" id="complain_box" style="display: none;">
    <form class="layui-form" method="post" id="reportform">
        <div class="column">
            <input hidden="hidden" name="table_name" id="table_name" value="">
            <input hidden="hidden" name="data_id" id="data_id" value="0">
            <div class="jubaoxz">
                <h3>举报选择:</h3>
                <div class="jubaoxzl">
                    <?php
                    $reportTypes = \app\modules\ucenter\models\UserReport::typeOptions();
                    foreach($reportTypes as $k=>$v){
                        echo '<input type="checkbox" name="type" value="'.$k.'" title="'.$v.'" lay-skin="primary">';
                    }?>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-block" for="user-signature">详细描述:</label>
                    <div class="layui-form-item">
                        <textarea id="description" class="layui-textarea" name="description" lay-verify="required" placeholder="请输入您举报的理由" autocomplete="off" aria-invalid="false"></textarea>
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-block" for="user-signature">邮箱:</label>
                    <div class="layui-form-item">
                        <input type="text" id="contact" class="layui-input" name="contact" value="" lay-verify="required|email" placeholder="请输入邮箱" autocomplete="off">
                    </div>
                </div>
            </div>
            <div class="row jcenter mt15">
                <a class="garyup layui-btn cancel cancelreport" href="javascript:;" style="width:100px;">取消</a>
                <a class="blueup layui-btn blue-btn" lay-submit lay-filter="reportform" style="width:100px;">提交</a>
            </div>
        </div>
    </form>
</div>
