<div class="comment">
    <div class="comment-greybg row acenter jcenter mt20">
        <p>请登录，再发表你的看法</p>
        <a href="javascript:;" class="font-blue ml10 poplogin">登录/注册</a>
    </div>
    <div class="comment-block">
        <div class="hd1 flexbetwen">
            <div class="title flexstart"><h2>评论(0)</h2></div>
            <!-- <div class="more">
                <a href="/html/docs/" title="更多" target="_blank">更多<span class="iconfont icon-right-line"></span></a>
            </div> -->
        </div>
        <!-- 无数据时 -->
        <div class='tips'>没有更多评论了哦～</div>
        <div class="layui-form layui-form-pane layui-tab-item mt10" id="commentform" style="display: block">
            <form method="post">
                <input type="hidden" name="info_id" value="1219">
                <input type="hidden" name="info_type" value="1">
                <input type="hidden" name="relId" value="0">
                <input type="hidden" name="page_sn" value="1_1219_1">
                <input type="hidden" name="table_id" value="1">
                <input type="hidden" name="table_name" value="comment_data_1">
                <div class="layui-form-item layui-form-text">
                    <div class="layui-input-block">
                        <textarea placeholder="文明上网，理性发言" name="content" autocomplete="off" class="layui-textarea" lay-verify="required" lay-vertype="tips"></textarea>
                    </div>
                </div>
                <button class="layui-btn layui-btn-primary layui-btn-sm" lay-filter="commentform" lay-submit="">提交</button>
            </form>
        </div>
    </div>
</div>
