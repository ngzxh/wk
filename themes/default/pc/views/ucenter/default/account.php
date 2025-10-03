<?php
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use app\common\components\SiteUrl;
use app\assets\PcAsset;
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>
<div class="main-con w1060">
    <div class="row fenxiao shezi">
        <div class="col-xl-12">
        <div class="card">
            <div class="card-body">
                <!-- Nav tabs -->
                <ul class="nav nav-tabs nav-tabs-custom" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link <?php if($tab==1){?> active <?php }?>" href="<?php echo SiteUrl::myaccount(1);?>" role="tab" aria-selected="<?php echo $tab==1?'true':'false';?>">
                            <span class="d-block d-sm-none"><i class="fas fa-home"></i></span>
                            <span class="d-none d-sm-block">个人资料</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php if($tab==2){?> active <?php }?>" href="<?php echo SiteUrl::myaccount(2);?>" role="tab" aria-selected="<?php echo $tab==2?'true':'false';?>">
                            <span class="d-block d-sm-none"><i class="far fa-user"></i></span>
                            <span class="d-none d-sm-block">修改密码</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php if($tab==3){?> active <?php }?>"  href="<?php echo SiteUrl::myaccount(3);?>" role="tab" aria-selected="<?php echo $tab==3?'true':'false';?>">
                            <span class="d-block d-sm-none"><i class="far fa-user"></i></span>
                            <span class="d-none d-sm-block">账号绑定</span>
                        </a>
                    </li>
                </ul>

                <!-- Tab panes -->
                <div class="tab-content fenteam mt20 text-muted">
                    <div class="tab-pane gerenz <?php if($tab==1){?> active <?php }?>" id="home1" role="tabpanel">
                        <div class="row">
                            <div class="col-xl-12">
                                <?php $form = ActiveForm::begin(['options' => ['class' => 'layui-form','onsubmit'=>'return false;'], 'enableClientValidation' => false]); ?>
                                    <?php
                                        echo $form->field($model, 'avatar', ['template' => '{label}<div class="comuppic-1">{input}</div><ol class="tips"><li>1.支持jpg、jpeg、png格式，大小不超过1MB</li>  <li>2.上传文件需完整、清晰、无涂抹</li><li>3.建议宽高尺寸比1:1</li></ol>','options' =>['class' => 'form-group field-user-avatar flexstart'],'labelOptions' => ['class' => 'layui-form-label']])->widget('manks\FileInput', ['clientOptions' => ['pick' => ['multiple' => false],'uploadType'=>6,'buttonDivClass'=>'layui-input-inline toubtn','defaultImage'=>'','fileSingleSizeLimit'=>1024*1024],'containerClass'=>'touupload','imageBlockClass'=>'input-group ','imageClass'=>'img-responsive img-thumbnail cus-img','delIconClass'=>'iconfont icon-jianshao1 cusDelImg','chooseButtonClass'=>['class'=>'layui-btn']])->label('头&nbsp;&nbsp;&nbsp;&nbsp;像');
                                    ?>
                                     <div class="layui-form-item required field-user-sex flexstart">
                                            <label class="layui-form-label">性　别</label>
                                            <div class="layui-input-inline">
                                                <div id="user-sex" class="flexstart" inline role="radiogroup">
                                                    <div class="male">
                                                        <input type="radio" name="User[sex]" value="1" title="男" <?php if($model->sex==1){?> checked <?php }?> >
                                                    </div>
                                                    <div class="female">
                                                        <input type="radio" name="User[sex]" value="2" title="女" <?php if($model->sex==2){?> checked <?php }?>>
                                                    </div>
                                                </div>
                                            </div>
                                      </div>
                                    <?php
                                        echo $form->field($model, 'real_name', ['template' => '{label}<div class="layui-input-inline" >{input}</div>','options' =>['class' => 'layui-form-item required  flexstart'],'inputOptions' =>['class' => 'layui-input','lay-verify'=>'required|real_name','placeholder'=>'请输入姓名','autocomplete'=>'off'],'labelOptions' => ['class' => 'layui-form-label inline-form-label']])->label('姓&nbsp;&nbsp;&nbsp;&nbsp;名');
                                    ?>

                                    <?php
                                        echo $form->field($model, 'nick_name', ['template' => '{label}<div class="layui-input-inline" >{input}</div>','options' =>['class' => 'layui-form-item required  flexstart'],'inputOptions' =>['class' => 'layui-input','lay-verify'=>'required|nick_name','placeholder'=>'请输入昵称','autocomplete'=>'off'],'labelOptions' => ['class' => 'layui-form-label inline-form-label']])->label('昵&nbsp;&nbsp;&nbsp;&nbsp;称');
                                    ?>

                                    <?php
                                        echo $form->field($model, 'qq', ['template' => '{label}<div class="layui-input-inline" >{input}</div>','options' =>['class' => 'layui-form-item required  flexstart'],'inputOptions' =>['class' => 'layui-input','lay-verify'=>'required|number','placeholder'=>'请输入QQ','autocomplete'=>'off'],'labelOptions' => ['class' => 'layui-form-label inline-form-label']])->label('Q&nbsp;&nbsp;&nbsp;&nbsp;Q');
                                    ?>

                                    <?php
                                        echo $form->field($model, 'weixin', ['template' => '{label}<div class="layui-input-inline" >{input}</div>','options' =>['class' => 'layui-form-item required  flexstart'],'inputOptions' =>['class' => 'layui-input','lay-verify'=>'required','placeholder'=>'请输入微信','autocomplete'=>'off'],'labelOptions' => ['class' => 'layui-form-label inline-form-label']])->label('微&nbsp;&nbsp;&nbsp;&nbsp;信');
                                    ?>

                                    <?php
                                        echo $form->field($model, 'signature', ['template' => '{label}<div class="layui-input-inline"  >{input}</div>','options' =>['class' => 'layui-form-item flexstart'],'inputOptions' =>['class' => 'layui-textarea','placeholder'=>'随便说点什么吧','maxlength'=>200,'autocomplete'=>'off'],'labelOptions' => ['class' => 'layui-form-label inline-form-label']])->textarea(['style'=>'height:70px'])->label('个人签名');
                                    ?>
                                    <div class="layui-form-item">
                                        <button class="layui-btn blue-btn" lay-submit lay-filter="changeuserinfo">确认修改</button>
                                    </div>
                                <?php ActiveForm::end(); ?>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane gerenz <?php if($tab==2){?> active <?php }?>"  id="home2"  role="tabpanel">
                        <div class="row">
                            <div class="col-xl-12">
                                <?php if(empty($model->user_pwd)){?>
                                <div class="alert alert-warning">
                                    <h4> <strong class="text-dark">提示信息</strong></h4>
                                    <p>您暂未设置密码，请<a href="<?php echo SiteUrl::myaccount(3);?>">绑定手机或邮箱</a>后进行<a href="<?php echo SiteUrl::forgetpwd();?>">密码重置</a></p>
                                </div>
                                <?php }?>
                                <?php $form = ActiveForm::begin(['options' => ['class' => 'layui-form','id'=>'changepwdform','onsubmit'=>'return false;'], 'enableClientValidation' => false]); ?>
                                    <div class="layui-form-item required ">
                                        <label class="layui-form-label inline-form-label">原密码</label>
                                        <div class="layui-input-inline">
                                            <input type="password" class="layui-input" id="old_pwd" name="old_pwd" lay-verify="required|password" placeholder="请输入原密码" autocomplete="off"></div>
                                    </div>
                                    <div class="layui-form-item required ">
                                        <label class="layui-form-label inline-form-label">新密码</label>
                                        <div class="layui-input-inline">
                                            <input type="password" class="layui-input" id="user_pwd" name="user_pwd" lay-verify="required|password" placeholder="请输入新密码" autocomplete="off"></div>
                                    </div>
                                    <div class="layui-form-item required ">
                                        <label class="layui-form-label inline-form-label">确认密码</label>
                                        <div class="layui-input-inline">
                                            <input type="password" class="layui-input" id="confirm_pwd" name="confirm_pwd" lay-verify="required|password" placeholder="请确认新密码" autocomplete="off"></div>
                                    </div>
                                    <div class="layui-form-item">
                                        <button class="layui-btn blue-btn" lay-submit lay-filter="changepwd">确认修改</button>
                                    </div>
                                <?php ActiveForm::end(); ?>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane <?php if($tab==3){?> active <?php }?>"  id="home3"  role="tabpanel">
                        <div class="row">
                            <div class="col-xl-12">
                                    <div class="bindbox">
                                        <div class="bindbox-item flexbetwen">
                                            <div class="iconl flexstart">
                                                <div class="iconfont icon-shouji1 bind-sj"></div>
                                                <div class="bind-tit">绑定手机号</div>
                                                <div class="bind-tip"><?php echo $model->mobile?'您已绑定手机：'.$model->mobile:'绑定后可使用手机快捷登录，接收重要通知';?></div>
                                            </div>
                                            <?php if($model->mobile){?>
                                            <div class="bind-btn bind-btn-done">已绑定</div>
                                            <?php }else{ ?>
                                            <button type="button" class="btn btn-primary bind-btn waves-effect waves-light" id="triggerBindMobile">立即绑定</button>
                                            <?php }?>
                                        </div>

                                        <div class="bindbox-item flexbetwen">
                                            <div class="iconl flexstart">
                                                <div class="iconfont icon-xiaoxitongzhi bind-yx"></div>
                                                <div class="bind-tit">绑定邮箱</div>
                                                <div class="bind-tip"><?php echo $model->email?'您已绑定邮箱：'.$model->email:'绑定后可使用邮箱快捷登录，接收重要通知';?></div>
                                            </div>
                                            <?php if($model->email){?>
                                                <div class="bind-btn bind-btn-done">已绑定</div>
                                            <?php }else{ ?>
                                                <button type="button" class="btn btn-primary bind-btn waves-effect waves-light" id="triggerBindEmail">立即绑定</button>
                                            <?php }?>
                                        </div>
                                        <?php if(Yii::$app->params['openauth']['openMpLogin']){?>
                                        <div class="bindbox-item flexbetwen">
                                            <div class="iconl flexstart">
                                                <div class="iconfont icon-weixin11 bind-wx"></div>
                                                <div class="bind-tit">绑定微信</div>
                                                <div class="bind-tip"><?php echo $bindWx?'您已绑定微信,可使用微信快捷登录':'绑定后可使用微信快捷登录';?></div>
                                            </div>
                                            <?php if($bindWx){?>
                                             <div class="bind-btn bind-btn-done">已绑定</div>
                                            <?php }else{ ?>
                                             <button type="button" class="btn btn-primary bind-btn waves-effect waves-light" id="triggerBindMpLogin">立即绑定</button>
                                            <?php }?>
                                            <div id="bindWxModal" class="modal fade bs-example-modal-center" tabindex="-1" aria-labelledby="bindWxModalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="bindWxModalLabel">绑定微信</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="mb-3 wxincon">
                                                                <p>绑定微信</p>
                                                                <img src="<?php echo $assetsUrl;?>/images/big-loading.gif" id="mpcode"/>
                                                                <p class="dec">请使用微信扫描二维码绑定</p>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">关闭</button>
                                                            <button type="button" class="btn btn-primary waves-effect waves-light">确定</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php }?>

                                        <?php if(Yii::$app->params['openauth']['openQqLogin']){?>
                                        <div class="bindbox-item flexbetwen">
                                            <div class="iconl flexstart">
                                                <div class="iconfont icon-qq21 bind-qq"></div>
                                                <div class="bind-tit">绑定QQ</div>
                                                <div class="bind-tip"><?php echo $bindQq?'您已绑定QQ,可使用QQ快捷登录':'绑定后可使用QQ快捷登录';?></div>
                                            </div>
                                            <?php if($bindQq){?>
                                            <div class="bind-btn bind-btn-done">已绑定</div>
                                            <?php }else{ ?>
                                            <div onclick="diyLoading('正在通过QQ登录');timeGoto(qqlogin_url,1000);" class="bind-btn">立即绑定</div>
                                            <?php }?>
                                        </div>
                                        <?php }?>
                                        <?php if(Yii::$app->params['mp']['openmsg']){?>
                                        <div class="bindbox-item flexbetwen">
                                            <div class="iconl flexstart">
                                                <div class="iconfont icon-xiaoxi10 bind-wxxi"></div>
                                                <div class="bind-tit">绑定微信消息</div>
                                                <div class="bind-tip"><?php $bindMpmsg?'您已绑定微信,可接收微信消息通知':'绑定后可接收微信消息通知';?></div>
                                            </div>
                                            <?php if($bindMpmsg){?>
                                            <div class="bind-btn bind-btn-done">已绑定</div>
                                            <?php }else{ ?>
                                            <button type="button" class="btn btn-primary bind-btn waves-effect waves-light" id="triggerBindMpMsg">立即绑定</button>
                                            <?php }?>
                                            <?php if(!Yii::$app->params['openauth']['openMpLogin']){?>
                                            <div id="bindWxModal" class="modal fade bs-example-modal-center" tabindex="-1" aria-labelledby="bindWxModalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="bindWxModalLabel">绑定微信</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="mb-3 wxincon">
                                                                <p>绑定微信</p>
                                                                <img src="<?php echo $assetsUrl;?>/images/big-loading.gif" id="mpcode"/>
                                                                <p class="dec">请使用微信扫描二维码绑定</p>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">关闭</button>
                                                            <button type="button" class="btn btn-primary waves-effect waves-light">确定</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php }?>
                                        </div>
                                        <?php }?>

                                    </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    </div>
</div>
<!-- 绑定手机或邮箱弹框-->
<div id="bindEmailMobile" class="modal fade bs-example-modal-center" tabindex="-1" aria-labelledby="bindEmailMobileTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="bindEmailMobileTitle">绑定手机</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body bangtel">
                <form id="bind_email_mobile_form" method="post" class="layui-form" onsubmit="return false;">
                    <input class="input-text layui-input mb-3" type="text" name="emailorphone" id="emailorphone" data-tips="" autocomplete="off" >
                    <div class="flexbetwen">
                        <input class="input-text code layui-input" lay-verify="required" type="text" name="code"  id="code" placeholder="输入验证码" autocomplete="off">
                        <?php  if(Yii::$app->controller->module->smsconfig['open_imgvalid']){?>
                        <button class="send-code" id="trigger_sendcode_btn"  onclick="sendCode($('#sendcode_btn'),'emailorphone','common','all');" style="display:none">获取验证码</button>
                        <button class="send-code" id="sendcode_btn" >获取验证码</button>
                        <?php }else{ ?>
                        <button class="send-code" id="sendcode_btn" >获取验证码</button>
                        <?php }?>
                        <button class="layui-btn" lay-submit lay-filter="bindEmailMobile" id="bindEmailMobileBtn" style="display:none">确认绑定</button>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">关闭</button>
                <button type="button" class="btn btn-primary waves-effect waves-light" onclick="$('#bindEmailMobileBtn').trigger('click');" >立即绑定</button>
            </div>
        </div>
    </div>

</div>
<?php
if(Yii::$app->controller->module->smsconfig['open_imgvalid']){
    echo \easydowork\rotateCaptcha\CaptchaWidget::widget([
        'id'=>Yii::$app->params['capcha'],
        'name'=>Yii::$app->params['capcha'],
        'captchaOptions' => [
            'theme'                 => '#07f', // 验证码主色调
            'title'                 => '安全验证',
            'desc'                  => '拖动滑块，使图片角度为正',
            'width'                 => 305, // 验证界面的宽度
            'successClose'          => 1500, // 验证成功后页面关闭时间
            'timerProgressBar'      => true, // 验证成功后关闭时是否显示进度条
            'timerProgressBarColor' => '#07f', // 进度条颜色
            'url' => [
                //type参数辨别请求类型
                'create' => Url::to(['/site/captcha', 'type' => 'create'],true),// 获取验证码信息
                'check'  => Url::to(['/site/captcha', 'type' => 'check'],true),// 验证
            ],
            'btnId'=>'sendcode_btn',
            'triggerBtnId'=>'trigger_sendcode_btn',
            'preInputId'=>'emailorphone',
        ],
    ]);
}
?>
<script src="<?php echo $assetsUrl;?>/js/account.js"></script>
