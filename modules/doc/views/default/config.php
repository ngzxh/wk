<?php
use app\models\ContentModel;
use app\common\components\FormElements;
use yii\widgets\ActiveForm;
?>
<div class="row">
    <div class="col-12">
        <div class="card main-wrapper">
            <div class="card-body">
                <?php $form = ActiveForm::begin(['options' => ['class' => 'form-horizontal'], 'enableClientValidation' => true]); ?>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">关联模型</label>
                    <div class="col-md-5">
                           <?php echo FormElements::select(ContentModel::modelOptions(),$config['content_model_id'],'请选择','class=\'form-select\'  data-dselect-clearable=\'true\' name=\'doc[content_model_id]\'');?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">栏目层级</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="doc[catlevel]" autocomplete="off" value="<?php echo $config['catlevel'];?>" >
                        </div>
                        <div class="text-muted col-sm-auto input-word-aux" >提示：最大支持3级，该设置会影响列表页栏目菜单样式</div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">面包屑名称</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="doc[breadname]" autocomplete="off" value="<?php echo $config['breadname'];?>" >
                        </div>
                        <div class="text-muted col-sm-auto input-word-aux" >提示：填写后前台面包屑导航中显示该名称，留空则不显示</div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">文档名称</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="doc[docname]" autocomplete="off" value="<?php echo $config['docname'];?>" >
                        </div>
                        <div class="text-muted col-sm-auto input-word-aux" >提示：前台"文档"2个字会显示成填写的内容</div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">合辑名称</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="doc[colname]" autocomplete="off" value="<?php echo $config['colname'];?>" >
                        </div>
                        <div class="text-muted col-sm-auto input-word-aux" >提示：前台"合辑"2个字会显示成填写的内容</div>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">虚拟文档数</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="doc[virtualnum]" autocomplete="off" value="<?php echo $config['virtualnum'];?>" >
                        </div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">虚拟昨日新增文档数</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="doc[virtualaddnum]" autocomplete="off" value="<?php echo $config['virtualaddnum'];?>" >
                        </div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">虚拟浏览数</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="doc[virtualviews]" autocomplete="off" value="<?php echo $config['virtualviews'];?>" >
                        </div>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">虚拟下载数</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="doc[virtualdowns]" autocomplete="off" value="<?php echo $config['virtualdowns'];?>" >
                        </div>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">默认列表页标题</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="doc[meta_title]" autocomplete="off" value="<?php echo $config['meta_title'];?>" >
                        </div>
                        <div class="text-muted col-sm-auto input-word-aux" >提示：用于设置未选择栏目时候的列表页</div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">默认列表页关键词</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="doc[meta_keywords]" autocomplete="off" value="<?php echo $config['meta_keywords'];?>" >
                        </div>
                        <div class="text-muted col-sm-auto input-word-aux" >提示：用于设置未选择栏目时候的列表页,词语之间使用半角逗号','分隔</div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">默认列表页摘要</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <textarea class="form-control" name="doc[meta_description]"  autocomplete="off" style="height:70px"><?php echo $config['meta_description'];?></textarea>
                        </div>
                        <div class="text-muted col-sm-auto input-word-aux" >提示：用于设置未选择栏目时候的列表页</div>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">默认合辑列表页标题</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="doc[col_meta_title]" autocomplete="off" value="<?php echo $config['col_meta_title'];?>" >
                        </div>
                        <div class="text-muted col-sm-auto input-word-aux" >提示：用于设置未选择栏目时候的列表页</div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">默认合辑列表页关键词</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="doc[col_meta_keywords]" autocomplete="off" value="<?php echo $config['col_meta_keywords'];?>" >
                        </div>
                        <div class="text-muted col-sm-auto input-word-aux" >提示：用于设置未选择栏目时候的列表页,词语之间使用半角逗号','分隔</div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">默认合辑列表页摘要</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <textarea class="form-control" name="doc[col_meta_description]"  autocomplete="off" style="height:70px"><?php echo $config['col_meta_description'];?></textarea>
                        </div>
                        <div class="text-muted col-sm-auto input-word-aux" >提示：用于设置未选择栏目时候的列表页</div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">默认显示文档预览页数</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="doc[init_preview_num]" autocomplete="off" value="<?php echo $config['init_preview_num'];?>" >
                        </div>
                        <div class="text-muted col-sm-auto input-word-aux" >提示：用于设置文档详情页默认展开预览页数</div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">点击"继续阅读"加载页数</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="doc[step_preview_num]" autocomplete="off" value="<?php echo $config['step_preview_num'];?>" >
                        </div>
                        <div class="text-muted col-sm-auto input-word-aux" >提示：用于设置文档详情页点击"继续阅读"后加载的预览页数</div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">详情页默认摘要</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <textarea class="form-control" name="doc[default_description]"  autocomplete="off" style="height:70px"><?php echo $config['default_description'];?></textarea>
                        </div>
                        <div class="text-muted col-sm-auto input-word-aux" >提示：详情页没有文字摘要时，以此替代，支持占位符({title},{page_num},{ext},{filesize},{link})</div>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">详情页免责声明</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <textarea class="form-control" name="doc[disclaimer]"  autocomplete="off" style="height:70px"><?php echo $config['disclaimer'];?></textarea>
                        </div>
                        <div class="text-muted col-sm-auto input-word-aux" >提示：详情页免责声明，留空不显示</div>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">下载须登录</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-logindown" type="checkbox" switch="success" class="row-switch" name="doc[logindown]" <?php if($config['logindown']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-logindown" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：下载文档强制登录</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">首页最新文档读取最新</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-readnew" type="checkbox" switch="success" class="row-switch" name="doc[readnew]" <?php if($config['readnew']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-readnew" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后首页最新文档取最新</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">首页最新文档slogan</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="doc[newlogan]" autocomplete="off" value="<?php echo $config['newlogan'];?>" >
                        </div>
                        <div class="text-muted col-sm-auto input-word-aux" >提示：显示在首页最新文档旁边</div>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">文档列表页筛选显示</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-dropdown" type="checkbox" switch="success" class="row-switch" name="doc[dropdown]" <?php if($config['dropdown']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-dropdown" data-on-label="下拉" data-off-label="平铺"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：文档列表页的筛选条件默认为平铺显示，开启后切换成下拉显示</div>
                </div>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">VIP权限标记</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-vipicon" type="checkbox" switch="success" class="row-switch" name="doc[vipicon]" <?php if($config['vipicon']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-vipicon" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后文档封面上显示VIP权限</div>
                </div>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">开通VIP须登录</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-loginvip" type="checkbox" switch="success" class="row-switch" name="doc[loginvip]" <?php if($config['loginvip']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-loginvip" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开通VIP强制登录</div>
                </div>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">隐藏价格</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-hidecoin" type="checkbox" switch="success" class="row-switch" name="doc[hidecoin]" <?php if($config['hidecoin']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-hidecoin" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后不显示文档价格</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">隐藏下载量</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-hidedowns" type="checkbox" switch="success" class="row-switch" name="doc[hidedowns]" <?php if($config['hidedowns']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-hidedowns" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后不显示文档下载量</div>
                </div>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">隐藏文档星级</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-hidestars" type="checkbox" switch="success" class="row-switch" name="doc[hidestars]" <?php if($config['hidestars']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-hidestars" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后不显示文档星级</div>
                </div>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">隐藏作者昵称</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-hideownernick" type="checkbox" switch="success" class="row-switch" name="doc[hideownernick]" <?php if($config['hideownernick']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-hideownernick" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后不显示作者昵称</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">隐藏右侧属性</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-hiderightblock" type="checkbox" switch="success" class="row-switch" name="doc[hiderightblock]" <?php if($config['hiderightblock']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-hiderightblock" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后文档详情页不显示属性</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">隐藏作者详情</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-hideownerblock" type="checkbox" switch="success" class="row-switch" name="doc[hideownerblock]" <?php if($config['hideownerblock']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-hideownerblock" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后文档详情页不显示作者详情区块</div>
                </div>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">隐藏右侧VIP广告</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-hidevipad" type="checkbox" switch="success" class="row-switch" name="doc[hidevipad]" <?php if($config['hidevipad']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-hidevipad" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后文档详情页不显示右侧VIP广告区块</div>
                </div>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">隐藏右侧推荐作者</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-hiderecwriter" type="checkbox" switch="success" class="row-switch" name="doc[hiderecwriter]" <?php if($config['hiderecwriter']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-hiderecwriter" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后文档详情页不显示右侧推荐作者</div>
                </div>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">隐藏右侧相关内容</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-hiderel" type="checkbox" switch="success" class="row-switch" name="doc[hiderel]" <?php if($config['hiderel']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-hiderel" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后文档详情页不显示右侧相关内容</div>
                </div>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">右侧相关内容简约化显示</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-simplerel" type="checkbox" switch="success" class="row-switch" name="doc[simplerel]" <?php if($config['simplerel']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-simplerel" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后文档详情页右侧相关内容做简约化显示</div>
                </div>


                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">隐藏底部相关推荐</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-hiderec" type="checkbox" switch="success" class="row-switch" name="doc[hiderec]" <?php if($config['hiderec']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-hiderec" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后文档详情页不显示底部相关推荐</div>
                </div>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">隐藏动态时间</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-fucktime" type="checkbox" switch="success" class="row-switch" name="doc[fucktime]" <?php if($config['fucktime']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-fucktime" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后VIP开通动态隐藏时间，仅显示"刚刚"</div>
                </div>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">免费文档支持扫码下载</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-freebyscan" type="checkbox" switch="success" class="row-switch" name="doc[freebyscan]" <?php if($config['freebyscan']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-freebyscan" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后免费文档可以通过扫码下载，启用前需要先设置好公众号</div>
                </div>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">免费文档支持账号下载</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-freebyaccount" type="checkbox" switch="success" class="row-switch" name="doc[freebyaccount]" <?php if($config['freebyaccount']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-freebyaccount" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后免费文档支持用户账号下载</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">大文件临界值（单位：MB）</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="doc[bigfilesize]" autocomplete="off" value="<?php echo $config['bigfilesize'];?>" >
                        </div>
                        <div class="text-muted col-sm-auto input-word-aux" >提示：前台用户下载文件时候将根据该值采取不同下载方式</div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">大文件留存时间（单位：小时）</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="doc[bigfilesize_time]" autocomplete="off" value="<?php echo $config['bigfilesize_time'];?>" >
                        </div>
                        <div class="text-muted col-sm-auto input-word-aux" >提示：前台用户下载大文件时候，大文件临时存储时间</div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">禁止文档上传</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-forbidden_upload" type="checkbox" switch="success" class="row-switch" name="doc[forbidden_upload]" <?php if($config['forbidden_upload']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-forbidden_upload" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">仅限实名用户上传</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-certuser_upload" type="checkbox" switch="success" class="row-switch" name="doc[certuser_upload]" <?php if($config['certuser_upload']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-certuser_upload" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">启用图标封面</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-iconthumb" type="checkbox" switch="success" class="row-switch" name="doc[iconthumb]" <?php if($config['iconthumb']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-iconthumb" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后手机端文档封面设置为图标形式</div>
                </div>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">禁止上传重名文件</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-forbidden_title" type="checkbox" switch="success" class="row-switch" name="doc[forbidden_title]" <?php if($config['forbidden_title']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-forbidden_title" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后将进行文档重名校验</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">禁止上传相同内容文件</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-forbidden_content" type="checkbox" switch="success" class="row-switch" name="doc[forbidden_content]" <?php if($config['forbidden_content']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-forbidden_content" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后将进行文档内容校验</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">禁止复制内容</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-forbidden_copy" type="checkbox" switch="success" class="row-switch" name="doc[forbidden_copy]" <?php if($config['forbidden_copy']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-forbidden_copy" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后将禁止前台用户选中文本复制</div>
                </div>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">开启手机端预览校正</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-mobzoom" type="checkbox" switch="success" class="row-switch" name="doc[mobzoom]" <?php if($config['mobzoom']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-mobzoom" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后手机端文档显示会启动校正算法</div>
                </div>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">开启评论</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-comment" type="checkbox" switch="success" class="row-switch" name="doc[comment]" <?php if($config['comment']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-comment" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后文档详情页会显示评论功能</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">开启纸质文档售卖</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-paperdoc" type="checkbox" switch="success" class="row-switch" name="doc[paperdoc]" <?php if($config['paperdoc']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-paperdoc" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后支持纸质文档售卖</div>
                </div>
                <div class="row justify-content-end">
                    <div class="col-md-10">
                        <div>
                            <button type="submit" class="btn btn-primary w-md">提交</button>
                        </div>
                    </div>
                </div>
                <?php ActiveForm::end(); ?>
            </div>
            <!-- end card body -->
        </div>
    </div>
</div>

