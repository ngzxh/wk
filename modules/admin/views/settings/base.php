<?php
use yii\widgets\ActiveForm;
?>
<div class="card main-wrapper">
    <div class="card-body">
        <!-- Nav tabs -->
        <ul class="nav nav-tabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link <?php if($tab==1){?> active <?php }?>" data-bs-toggle="tab" href="#base" role="tab">
                    <span class="d-none d-sm-block">基础信息</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php if($tab==2){?> active <?php }?>" data-bs-toggle="tab" href="#wap" role="tab">
                    <span class="d-none d-sm-block">手机网站</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link  <?php if($tab==3){?> active <?php }?>" data-bs-toggle="tab" href="#image" role="tab">
                    <span class="d-block d-sm-none"><i class="far fa-envelope"></i></span>
                    <span class="d-none d-sm-block">LOGO&缺省图</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link  <?php if($tab==4){?> active <?php }?>" data-bs-toggle="tab" href="#csr" role="tab">
                    <span class="d-block d-sm-none"><i class="fas fa-cog"></i></span>
                    <span class="d-none d-sm-block">客服设置</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link  <?php if($tab==5){?> active <?php }?>" data-bs-toggle="tab" href="#ueditor" role="tab">
                    <span class="d-block d-sm-none"><i class="fas fa-cog"></i></span>
                    <span class="d-none d-sm-block">富文本框设置</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link  <?php if($tab==6){?> active <?php }?>" data-bs-toggle="tab" href="#baidu" role="tab">
                    <span class="d-block d-sm-none"><i class="fas fa-cog"></i></span>
                    <span class="d-none d-sm-block">百度资源设置</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link  <?php if($tab==7){?> active <?php }?>" data-bs-toggle="tab" href="#withdraw" role="tab">
                    <span class="d-block d-sm-none"><i class="fas fa-cog"></i></span>
                    <span class="d-none d-sm-block">提现设置</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link  <?php if($tab==9){?> active <?php }?>" data-bs-toggle="tab" href="#higher" role="tab">
                    <span class="d-block d-sm-none"><i class="fas fa-cog"></i></span>
                    <span class="d-none d-sm-block">高级配置</span>
                </a>
            </li>
        </ul>

        <!-- Tab panes -->
        <div class="tab-content p-3 text-muted">
            <div class="tab-pane <?php if($tab==1){?> active <?php }?>" id="base" role="tabpanel">
                <?php  ActiveForm::begin(['options' => ['class' => 'form-horizontal'], 'enableClientValidation' => true]); ?>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">平台名称（品牌）</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="baseconfig[brand]" autocomplete="off" value="<?php echo $baseconfig['brand'];?>" >
                        </div>
                    </div>
                    <div class="text-muted col-md-5 input-word-aux" >提示：与"栏目设置 > SEO设置" 中的{brand}占位符对应</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">平台口号</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="baseconfig[slogan]" autocomplete="off" value="<?php echo $baseconfig['slogan'];?>" >
                        </div>
                    </div>
                    <div class="text-muted col-md-5 input-word-aux" >提示：通过微信分享网页时会用到此内容</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">网站域名</label>
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="baseconfig[domain]" autocomplete="off" value="<?php echo $baseconfig['domain'];?>">
                    </div>
                    <div class="text-muted col-md-5 input-word-aux" >提示：格式如:<?php echo SITE_PROTOCOL;?>www.domain.com/, 须以'/'结尾</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">模板</label>
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="baseconfig[theme]" autocomplete="off" value="<?php echo $baseconfig['theme'];?>">
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">风格</label>
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="baseconfig[style]" autocomplete="off" value="<?php echo $baseconfig['style'];?>">
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">用户名前缀</label>
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="baseconfig[username_pre]" autocomplete="off" value="<?php echo $baseconfig['username_pre'];?>">
                    </div>
                    <div class="text-muted col-md-5 input-word-aux" >提示：用于系统自动给新用户分配用户名</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">首页标题</label>
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="baseconfig[title]" autocomplete="off" value="<?php echo $baseconfig['title'];?>">
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">首页关键词</label>
                    <div class="col-md-5">
                        <textarea class="form-control" name="baseconfig[keywords]" placeholder="" autocomplete="off" style="height:70px"><?php echo $baseconfig['keywords'];?></textarea>
                    </div>
                    <div class="text-muted col-md-5 input-word-aux" >提示：关键词之间以英文半角逗号隔开</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">首页描述</label>
                    <div class="col-md-5">
                        <textarea class="form-control" name="baseconfig[description]" placeholder="" autocomplete="off" style="height:70px"><?php echo $baseconfig['description'];?></textarea>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">统计代码</label>
                    <div class="col-md-5">
                        <textarea class="form-control" name="baseconfig[stats]" placeholder="" autocomplete="off" style="height:100px"><?php echo $baseconfig['stats'];?></textarea>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">版权信息</label>
                    <div class="col-md-5">
                        <textarea class="form-control" name="baseconfig[copyright]" placeholder="" autocomplete="off" style="height:100px"><?php echo $baseconfig['copyright'];?></textarea>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">VIP名称</label>
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="baseconfig[viptit]" autocomplete="off" value="<?php echo $baseconfig['viptit'];?>">
                    </div>
                    <div class="text-muted col-md-5 input-word-aux" >提示：VIP的自定义名称</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">VIP广告语</label>
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="baseconfig[vipad]" autocomplete="off" value="<?php echo $baseconfig['vipad'];?>">
                    </div>
                    <div class="text-muted col-md-5 input-word-aux" >提示：手机端VIP开通页宣传语</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">虚拟VIP开通数</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="baseconfig[virtualvips]" autocomplete="off" value="<?php echo $baseconfig['virtualvips'];?>" >
                        </div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">机构(店铺)载体名</label>
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="baseconfig[orgtit]" autocomplete="off" value="<?php echo $baseconfig['orgtit'];?>">
                    </div>
                    <div class="text-muted col-md-5 input-word-aux" >提示：机构的自定义名称</div>
                </div>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">开启实名认证</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-open_cert" type="checkbox" switch="success" class="row-switch" name="baseconfig[open_cert]" <?php if($baseconfig['open_cert']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-open_cert" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后用户中心会显示实名认证入口</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">开启机构(店铺)</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-open_org" type="checkbox" switch="success" class="row-switch" name="baseconfig[open_org]" <?php if($baseconfig['open_org']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-open_org" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">开启收益排行</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-incomerank" type="checkbox" switch="success" class="row-switch" name="baseconfig[incomerank]" <?php if($baseconfig['incomerank']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-incomerank" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：PC站首页默认显示创作排行，开启该项后显示收益排行</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">开启虚拟数据</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-open_virtual" type="checkbox" switch="success" class="row-switch" name="baseconfig[open_virtual]" <?php if($baseconfig['open_virtual']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-open_virtual" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后用户动态及VIP开通数据将读取“运营管理”生成的虚拟数据</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">开启VIP</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-open_vip" type="checkbox" switch="success" class="row-switch" name="baseconfig[open_vip]" <?php if($baseconfig['open_vip']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-open_vip" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后，平台将支持开通VIP功能</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">开启首页资讯</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-readnews" type="checkbox" switch="success" class="row-switch" name="baseconfig[readnews]" <?php if($baseconfig['readnews']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-readnews" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后，首页将读取最新资讯</div>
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
            <div class="tab-pane <?php if($tab==2){?> active <?php }?>" id="wap" role="tabpanel">
                <?php  ActiveForm::begin(['options' => ['class' => 'form-horizontal'], 'enableClientValidation' => true]); ?>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">网站域名</label>
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="wapconfig[domain]" autocomplete="off" value="<?php echo $wapconfig['domain'];?>">
                    </div>
                    <div class="text-muted col-md-5 input-word-aux" >提示：格式如:<?php echo SITE_PROTOCOL;?>www.domain.com/,  须以'/'结尾</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">模板</label>
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="wapconfig[theme]" autocomplete="off" value="<?php echo $wapconfig['theme'];?>">
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">风格</label>
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="wapconfig[style]" autocomplete="off" value="<?php echo $wapconfig['style'];?>">
                    </div>
                </div>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">首页标题</label>
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="wapconfig[title]" autocomplete="off" value="<?php echo $wapconfig['title'];?>">
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">首页关键词</label>
                    <div class="col-md-5">
                        <textarea class="form-control" name="wapconfig[keywords]" placeholder="" autocomplete="off" style="height:70px"><?php echo $wapconfig['keywords'];?></textarea>
                    </div>
                    <div class="text-muted col-md-5 input-word-aux" >提示：关键词之间以英文半角逗号隔开</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">首页描述</label>
                    <div class="col-md-5">
                        <textarea class="form-control" name="wapconfig[description]" placeholder="" autocomplete="off" style="height:70px"><?php echo $wapconfig['description'];?></textarea>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">统计代码</label>
                    <div class="col-md-5">
                        <textarea class="form-control" name="wapconfig[stats]" placeholder="" autocomplete="off" style="height:100px"><?php echo $wapconfig['stats'];?></textarea>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">版权信息</label>
                    <div class="col-md-5">
                        <textarea class="form-control" name="wapconfig[copyright]" placeholder="" autocomplete="off" style="height:100px"><?php echo $wapconfig['copyright'];?></textarea>
                    </div>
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
            <div class="tab-pane <?php if($tab==3){?> active <?php }?>" id="image" role="tabpanel">
                <?php  ActiveForm::begin(['options' => ['class' => 'form-horizontal'], 'enableClientValidation' => true]); ?>
                <div class="row" style="overflow: hidden">
                    <div class="col-md-6">
                        <div class="mb-3 row">
                            <label  class="col-md-3 col-form-label">首页Logo（PC）</label>
                            <div class="col-md-8">
                                <?php
                                echo manks\FileInput::widget(['clientOptions' => ['pick' => ['multiple' => false],'uploadType'=>5],'name'=>'imageconfig[homelogo]','imageBlockClass'=>'','fixStyle'=>'background:#999','value'=>$imageconfig['homelogo'],'helpTips'=>'<ul><li>提示</li><li>1.图片尺寸152px*42px</li><li>2.仅支持JPG,PNG格式</li></ul>']);
                                ?>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-3 col-form-label">内页Logo（PC）</label>
                            <div class="col-md-8">
                                <?php
                                echo manks\FileInput::widget(['clientOptions' => ['pick' => ['multiple' => false],'uploadType'=>5],'name'=>'imageconfig[logo]','imageBlockClass'=>'','fixStyle'=>'background:#999','value'=>$imageconfig['logo'],'helpTips'=>'<ul><li>提示</li><li>1.图片尺寸98px*26px</li><li>2.仅支持JPG,PNG格式</li></ul>']);
                                ?>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-3 col-form-label">登录页左侧广告图（PC）</label>
                            <div class="col-md-8">
                                <?php
                                echo manks\FileInput::widget(['clientOptions' => ['pick' => ['multiple' => false],'uploadType'=>5],'name'=>'imageconfig[loginad]','imageBlockClass'=>'','value'=>$imageconfig['loginad'],'helpTips'=>'<ul><li>提示</li><li>1.图片尺寸462px*391px</li><li>2.仅支持JPG,PNG格式</li></ul>']);
                                ?>
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label  class="col-md-3 col-form-label">平台ICON</label>
                            <div class="col-md-8">
                                <?php
                                echo manks\FileInput::widget(['clientOptions' => ['pick' => ['multiple' => false],'uploadType'=>5],'name'=>'imageconfig[icon]','imageBlockClass'=>'','fixStyle'=>'background:#999','value'=>$imageconfig['icon'],'helpTips'=>'<ul><li>提示</li><li>1.图片尺寸32px*32px或16px*16px</li><li>2.仅支持ico格式</li></ul>']);
                                ?>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-3 col-form-label">缺省图（正方形）</label>
                            <div class="col-md-8">
                                <?php
                                echo manks\FileInput::widget(['clientOptions' => ['pick' => ['multiple' => false],'uploadType'=>5],'name'=>'imageconfig[noimage1]','imageBlockClass'=>'','fixStyle'=>'background:#999','value'=>$imageconfig['noimage1'],'helpTips'=>'<ul><li>提示</li><li>1.用于设定尺寸宽度和高度一样时</li><li>2.推荐尺寸380px * 380px</li></ul>']);
                                ?>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-3 col-form-label">水印</label>
                            <div class="col-md-8">
                                <?php
                                    echo manks\FileInput::widget(['clientOptions' => ['pick' => ['multiple' => false],'uploadType'=>5],'name'=>'imageconfig[watermark]','imageBlockClass'=>'','fixStyle'=>'background:#999','value'=>$imageconfig['watermark'],'helpTips'=>'<ul><li>提示</li><li>推荐尺寸150px*50px</li></ul>']);
                                ?>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-3 col-form-label">授权登录引导图</label>
                            <div class="col-md-8">
                                <?php
                                    echo manks\FileInput::widget(['clientOptions' => ['pick' => ['multiple' => false],'uploadType'=>5],'name'=>'imageconfig[mplogin]','imageBlockClass'=>'','fixStyle'=>'background:#999','value'=>$imageconfig['mplogin'],'helpTips'=>'<ul><li>提示</li><li>推荐尺寸900px*500px</li><li>关注公众号授权登录引导图</li><li>用于公众号扫码关注登录</li></ul>']);
                                ?>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-3 col-form-label">公告页顶部BANNER</label>
                            <div class="col-md-8">
                                <?php
                                echo manks\FileInput::widget(['clientOptions' => ['pick' => ['multiple' => false],'uploadType'=>5],'name'=>'imageconfig[announce]','imageBlockClass'=>'','fixStyle'=>'background:#999','value'=>$imageconfig['announce'],'helpTips'=>'<ul><li>提示</li><li>推荐尺寸590px*210px</li><li>用于公告页顶部BANNER</li></ul>']);
                                ?>
                            </div>
                        </div>


                    </div>
                    <div class="col-md-6">
                        <div class="mb-3 row">
                            <label  class="col-md-3 col-form-label">Logo（手机）</label>
                            <div class="col-md-8">
                                <?php
                                echo manks\FileInput::widget(['clientOptions' => ['pick' => ['multiple' => false],'uploadType'=>5],'name'=>'imageconfig[waplogo]','imageBlockClass'=>'','fixStyle'=>'background:#999','value'=>$imageconfig['waplogo'],'helpTips'=>'<ul><li>提示</li><li>1.图片尺寸185px*50px</li><li>2.仅支持JPG,PNG格式</li></ul>']);
                                ?>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-3 col-form-label">短Logo（手机端）</label>
                            <div class="col-md-8">
                                <?php
                                echo manks\FileInput::widget(['clientOptions' => ['pick' => ['multiple' => false],'uploadType'=>5],'name'=>'imageconfig[wapshortlogo]','imageBlockClass'=>'','fixStyle'=>'background:#999','value'=>$imageconfig['wapshortlogo'],'helpTips'=>'<ul><li>提示</li><li>1.图片尺寸120px*120px</li><li>2.仅支持JPG,PNG格式</li></ul>']);
                                ?>
                            </div>
                        </div>

                    
                        <div class="mb-3 row">
                            <label  class="col-md-3 col-form-label">缺省头像</label>
                            <div class="col-md-8">
                                <?php
                                echo manks\FileInput::widget(['clientOptions' => ['pick' => ['multiple' => false],'uploadType'=>5],'name'=>'imageconfig[noavatar]','imageBlockClass'=>'','fixStyle'=>'background:#999','value'=>$imageconfig['noavatar'],'helpTips'=>'<ul><li>提示</li><li>推荐尺寸200px*200px</li></ul>']);
                                ?>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-3 col-form-label">缺省图（竖屏）</label>
                            <div class="col-md-8">
                                <?php
                                echo manks\FileInput::widget(['clientOptions' => ['pick' => ['multiple' => false],'uploadType'=>5],'name'=>'imageconfig[noimage3]','imageBlockClass'=>'','fixStyle'=>'background:#999','value'=>$imageconfig['noimage3'],'helpTips'=>'<ul><li>提示</li><li>1.用于设定尺寸高度大于宽度的情形</li><li>2.推荐尺寸440px * 570px</li></ul>']);
                                ?>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-3 col-form-label">缺省图（宽屏）</label>
                            <div class="col-md-8">
                                <?php
                                echo manks\FileInput::widget(['clientOptions' => ['pick' => ['multiple' => false],'uploadType'=>5],'name'=>'imageconfig[noimage2]','imageBlockClass'=>'','fixStyle'=>'background:#999','value'=>$imageconfig['noimage2'],'helpTips'=>'<ul><li>提示</li><li>1.用于设定尺寸宽度大于高度的情形</li><li>2.推荐尺寸580px * 320px</li></ul>']);
                                ?>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-3 col-form-label">下载提示(小图)</label>
                            <div class="col-md-8">
                                <?php
                                echo manks\FileInput::widget(['clientOptions' => ['pick' => ['multiple' => false],'uploadType'=>5],'name'=>'imageconfig[downtip]','imageBlockClass'=>'','fixStyle'=>'background:#999','value'=>$imageconfig['downtip'],'helpTips'=>'<ul><li>提示</li><li>1.用于微信端推送的下载链接封面图</li><li>2.推荐尺寸200px * 200px</li></ul>']);
                                ?>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-3 col-form-label">授权登录成功提示图</label>
                            <div class="col-md-8">
                                <?php
                                echo manks\FileInput::widget(['clientOptions' => ['pick' => ['multiple' => false],'uploadType'=>5],'name'=>'imageconfig[mpsuccess]','imageBlockClass'=>'','fixStyle'=>'background:#999','value'=>$imageconfig['mpsuccess'],'helpTips'=>'<ul><li>提示</li><li>推荐尺寸900px*500px</li><li>关注公众号授权登录成功提示</li><li>用于公众号扫码关注登录</li></ul>']);
                                ?>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-3 col-form-label">关于我们页顶部BANNER</label>
                            <div class="col-md-8">
                                <?php
                                echo manks\FileInput::widget(['clientOptions' => ['pick' => ['multiple' => false],'uploadType'=>5],'name'=>'imageconfig[about]','imageBlockClass'=>'','fixStyle'=>'background:#999','value'=>$imageconfig['about'],'helpTips'=>'<ul><li>提示</li><li>推荐尺寸479px*94px</li><li>用于关于我们页顶部BANNER</li></ul>']);
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-end">
                    <div class="col-md-12" style="text-align:right;">
                        <div>
                            <button type="submit" class="btn btn-primary w-md">提交</button>
                        </div>
                    </div>
                </div>

                <?php ActiveForm::end(); ?>
            </div>
            <div class="tab-pane <?php if($tab==4){?> active <?php }?>" id="csr" role="tabpanel">
                <?php  ActiveForm::begin(['options' => ['class' => 'form-horizontal'], 'enableClientValidation' => true]); ?>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">客服QQ</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="csr[qq]" autocomplete="off" value="<?php echo $csr['qq'];?>" >
                        </div>
                    </div>
                </div>
                <div class="mb-3 row" >
                    <label  class="col-md-2 col-form-label">客服电话</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="csr[tel]" autocomplete="off" value="<?php echo $csr['tel'];?>" >
                        </div>
                    </div>
                </div>
                <div class="mb-3 row" style="display:none">
                    <label  class="col-md-2 col-form-label">微信客服链接</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="csr[wxkf_url]" autocomplete="off" value="<?php echo $csr['wxkf_url'];?>" >
                        </div>
                    </div>
                    <div class="text-muted col-md-5 input-word-aux" >提示：该处链接需要到企业微信申请，用于手机站</div>
                </div>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">微信客服二维码</label>
                    <div class="col-md-5 marginleft0">
                    <?php
                        echo manks\FileInput::widget(['clientOptions' => ['pick' => ['multiple' => false],'uploadType'=>5],'name'=>'csr[wx_personcode]','imageBlockClass'=>'','value'=>$csr['wx_personcode'],'helpTips'=>'<ul><li>提示</li><li>此处应上传客服的个人微信二维码</li></ul>']);
                    ?>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">客服在线时间</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="csr[onlinetime]" autocomplete="off" value="<?php echo $csr['onlinetime'];?>" >
                        </div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">官方微信二维码</label>
                    <div class="col-md-5 marginleft0">
                        <?php
                        echo manks\FileInput::widget(['clientOptions' => ['pick' => ['multiple' => false],'uploadType'=>5],'name'=>'csr[wx_mpcode]','imageBlockClass'=>'','value'=>$csr['wx_mpcode'],'helpTips'=>'<ul><li>提示</li><li>上传公众号二维码，如果开启了接口生成二维码，前台二维码将直接由API生成</li></ul>']);
                        ?>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">通过接口生成二维码</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-wx_mpapi" type="checkbox" switch="success" class="row-switch" name="csr[wx_mpapi]" <?php if($csr['wx_mpapi']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-wx_mpapi" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后官方微信二维码将通过公众号接口生成</div>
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
            <div class="tab-pane <?php if($tab==5){?> active <?php }?>" id="ueditor" role="tabpanel">
                <?php  ActiveForm::begin(['options' => ['class' => 'form-horizontal'], 'enableClientValidation' => true]); ?>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">单张最大图片</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="ueditor[imageMaxSize]" autocomplete="off" value="<?php echo $ueditorconfig['imageMaxSize'];?>" >
                            <span class="input-group-text" >MB</span>
                        </div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">允许上传图片格式</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="ueditor[imageAllowFiles]" autocomplete="off" value="<?php echo $ueditorconfig['imageAllowFiles'];?>" >
                        </div>
                    </div>
                    <div class="text-muted col-md-5 input-word-aux" >提示：多种格式请以竖线 | 分隔</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">单张最大涂鸦图片</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="ueditor[scrawlMaxSize]" autocomplete="off" value="<?php echo $ueditorconfig['scrawlMaxSize'];?>" >
                            <span class="input-group-text" >MB</span>
                        </div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">允许涂鸦图片格式</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="ueditor[scrawlAllowFiles]" autocomplete="off" value="<?php echo $ueditorconfig['scrawlAllowFiles'];?>" >
                        </div>
                    </div>
                    <div class="text-muted col-md-5 input-word-aux" >提示：多种格式请以竖线 | 分隔</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">单张最大远程图片</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="ueditor[catcherMaxSize]" autocomplete="off" value="<?php echo $ueditorconfig['catcherMaxSize'];?>" >
                            <span class="input-group-text" >MB</span>
                        </div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">允许远程图片格式</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="ueditor[catcherAllowFiles]" autocomplete="off" value="<?php echo $ueditorconfig['catcherAllowFiles'];?>" >
                        </div>
                    </div>
                    <div class="text-muted col-md-5 input-word-aux" >提示：多种格式请以竖线 | 分隔</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">单个最大视频文件</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="ueditor[videoMaxSize]" autocomplete="off" value="<?php echo $ueditorconfig['videoMaxSize'];?>" >
                            <span class="input-group-text" >MB</span>
                        </div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">允许视频文件格式</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="ueditor[videoAllowFiles]" autocomplete="off" value="<?php echo $ueditorconfig['videoAllowFiles'];?>" >
                        </div>
                    </div>
                    <div class="text-muted col-md-5 input-word-aux" >提示：多种格式请以竖线 | 分隔</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">单个最大附件</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="ueditor[fileMaxSize]" autocomplete="off" value="<?php echo $ueditorconfig['fileMaxSize'];?>" >
                            <span class="input-group-text" >MB</span>
                        </div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">允许附件文件格式</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="ueditor[fileAllowFiles]" autocomplete="off" value="<?php echo $ueditorconfig['fileAllowFiles'];?>" >
                        </div>
                    </div>
                    <div class="text-muted col-md-5 input-word-aux" >提示：多种格式请以竖线 | 分隔</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">内容分页符</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="ueditor[pageBreakTag]" autocomplete="off" value="<?php echo $ueditorconfig['pageBreakTag'];?>" >
                        </div>
                    </div>
                    <div class="text-muted col-md-5 input-word-aux" >提示：对于超长的内容，可以插入分页符，让内容分页显示</div>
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
            <div class="tab-pane <?php if($tab==6){?> active <?php }?>" id="baidu" role="tabpanel">
                <?php  ActiveForm::begin(['options' => ['class' => 'form-horizontal'], 'enableClientValidation' => true]); ?>
                <blockquote class="blockquote font-size-14 mb-4">
                    <h4><strong class="text-dark">提交网址</strong></h4>
                    <p>请求 <?php echo WEB_URL;?>baidu/ 提交网址到百度</p>
                    <p>PC站网站地图 <?php echo WEB_URL;?>web/sitemap.xml</p>
                    <p>手机站网站地图 <?php echo WAP_URL;?>web/sitemap.xml</p>
                </blockquote>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">百度资源提交TOKEN</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="baiduconfig[baidumap_token]" autocomplete="off" value="<?php echo $baiduconfig['baidumap_token'];?>" >
                        </div>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：请在百度资源平台获取该值</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">百度资源提交数量</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="baiduconfig[max_num]" autocomplete="off" value="<?php echo $baiduconfig['max_num'];?>" >
                        </div>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：设置单次提交给百度资源平台的URL数量</div>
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
            <div class="tab-pane <?php if($tab==7){?> active <?php }?>" id="withdraw" role="tabpanel">
                <?php  ActiveForm::begin(['options' => ['class' => 'form-horizontal'], 'enableClientValidation' => true]); ?>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">最低提现金额</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="withdraw[min_money]" autocomplete="off" value="<?php echo $withdrawconfig['min_money'];?>" >
                            <span class="input-group-text" >元</span>
                        </div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">提现手续费</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="withdraw[fee]" autocomplete="off" value="<?php echo $withdrawconfig['fee'];?>" >
                            <span class="input-group-text" >%</span>
                        </div>
                    </div>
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
            <div class="tab-pane <?php if($tab==9){?> active <?php }?>" id="higher" role="tabpanel">
                <blockquote class="blockquote font-size-14 mb-4">
                    <p>以下配置，请在专业技术指导下完成</p>
                </blockquote>
                <?php  ActiveForm::begin(['options' => ['class' => 'form-horizontal'], 'enableClientValidation' => true]); ?>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">文库索引名称</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="higherconfig[doc_index]" autocomplete="off" value="<?php echo $higherconfig['doc_index'];?>" >
                        </div>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：用于sphinx 搜索</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">资讯索引名称</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="higherconfig[news_index]" autocomplete="off" value="<?php echo $higherconfig['news_index'];?>" >
                        </div>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：用于sphinx 搜索</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">开启Sphinx</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-open_sphinx" type="checkbox" switch="success" class="row-switch" name="higherconfig[open_sphinx]" <?php if($higherconfig['open_sphinx']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-open_sphinx" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后搜索请求经由Sphinx处理</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">开启多内容模型搜索</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-multisearch" type="checkbox" switch="success" class="row-switch" name="higherconfig[multisearch]" <?php if($higherconfig['multisearch']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-multisearch" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后搜索将支持多内容模型搜索</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">开启分库分表</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-splitdb" type="checkbox" switch="success" class="row-switch" name="higherconfig[splitdb]" <?php if($higherconfig['splitdb']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-splitdb" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后配置了分库分表的模型将加入特定逻辑，用来应对海量级别数据存储和读取</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">开启HTML后缀</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-htmlrule" type="checkbox" switch="success" class="row-switch" name="higherconfig[htmlrule]" <?php if($higherconfig['htmlrule']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-htmlrule" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后内容列表页和详情页将带"html"后缀</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">百度竞价跟踪TOKEN（支付）</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="higherconfig[cpc_token]" autocomplete="off" value="<?php echo $higherconfig['cpc_token'];?>" >
                        </div>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：用于百度竞价广告OCPC策略，API线索跟踪</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">百度竞价跟踪TOKEN（注册）</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="higherconfig[reg_cpc_token]" autocomplete="off" value="<?php echo $higherconfig['reg_cpc_token'];?>" >
                        </div>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：用于百度竞价广告OCPC策略，API线索跟踪</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">开启百度竞价跟踪</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-opencpc" type="checkbox" switch="success" class="row-switch" name="higherconfig[opencpc]" <?php if($higherconfig['opencpc']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-opencpc" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启百度竞价广告跟踪</div>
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
        </div>

    </div>
    <!-- end card body -->
</div>
