<?php
use yii\widgets\ActiveForm;
?>
<div class="card main-wrapper">
    <div class="card-body">
        <div class="accordion accordion-flush" id="accordionFlushExample">
            <div class="accordion-item">
                <h2 class="accordion-header" id="flush-headingOne">
                    <button class="accordion-button fw-medium collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="true" aria-controls="flush-collapseOne">
                        微信支付（微信内置浏览器和网页扫码支付）
                    </button>
                </h2>
                <div id="flush-collapseOne" class="accordion-collapse collapse " aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
                    <div class="accordion-body">
                        <blockquote class="blockquote font-size-14 mb-4">
                            <h4> <strong class="text-dark">JS API网页支付参数</strong></h4>
                            <p>支付授权目录: <?php echo WAP_URL.'pay/dowap/';?></p>
                            <br>
                            <h4><strong class="text-dark">Native原生支付</strong></h4>
                            <p>支付回调URL: <?php echo APP_URL.'pay/weixincallback/';?></p>
                            <br>
                            <h4><strong class="text-dark">日志目录</strong></h4>
                            <p>开启写权限: /components/Payer/logs/</p>
                            <br>
                            <h4><strong class="text-dark">微信平台证书获取</strong></h4>
                            <p>在服务器终端执行命令获取: /www/server/php/73/bin/php -f  <?php echo BASE_PATH;?>vendor/wechatpay/wechatpay/bin/CertificateDownloader.php -- -k <?php echo $config['weixin_v3secret']?$config['weixin_v3secret']:'${apiV3key}';?> -m <?php echo $config['weixin_mchid']?$config['weixin_mchid']:'${mchId}';?> -f <?php echo  $config['weixin_apiclient_key']?Yii::$app->params['wxPayCertPath'].$config['weixin_apiclient_key']:'${mchPrivateKeyFilePath}';?> -s <?php echo $config['weixin_serialnumber']?$config['weixin_serialnumber']:'${mchSerialNo}';?> -o <?php echo Yii::$app->params['wxPayCertPath'];?></p>
                            <p>命令参数请查看：https://github.com/wechatpay-apiv3/wechatpay-php/tree/main/bin </p>
                        </blockquote>
                        <?php  ActiveForm::begin(['options' => ['class' => 'form-horizontal','enctype'=>'multipart/form-data'], 'enableClientValidation' => true]); ?>
                        <input type="hidden" class="form-control" name="pay[weixin_config]" autocomplete="off" value="1">
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">App Id（公众号）</label>
                            <div class="col-md-5">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="pay[weixin_appid]" autocomplete="off" value="<?php echo $config['weixin_appid'];?>" >
                                </div>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">App Secret（公众号）</label>
                            <div class="col-md-5">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="pay[weixin_appsecret]" autocomplete="off" value="<?php echo $config['weixin_appsecret'];?>" >
                                </div>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">Token（公众号）</label>
                            <div class="col-md-5">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="pay[weixin_token]" autocomplete="off" value="<?php echo $config['weixin_token'];?>" >
                                </div>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">Merchant Id</label>
                            <div class="col-md-5">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="pay[weixin_mchid]" autocomplete="off" value="<?php echo $config['weixin_mchid'];?>" >
                                </div>
                            </div>
                            <div class="text-muted col-sm-auto input-word-aux" >提示：请填写商户号</div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">商户名称</label>
                            <div class="col-md-5">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="pay[weixin_mchname]" autocomplete="off" value="<?php echo $config['weixin_mchname'];?>" >
                                </div>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">商品名称</label>
                            <div class="col-md-5">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="pay[weixin_product]" autocomplete="off" value="<?php echo $config['weixin_product'];?>" >
                                </div>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">支付回调URL</label>
                            <div class="col-md-5">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="pay[weixin_notify_url]" autocomplete="off" value="<?php echo $config['weixin_notify_url'];?>" >
                                </div>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">APIv3密钥</label>
                            <div class="col-md-5">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="pay[weixin_v3secret]" autocomplete="off" value="<?php echo $config['weixin_v3secret'];?>" >
                                </div>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">证书序列号</label>
                            <div class="col-md-5">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="pay[weixin_serialnumber]" autocomplete="off" value="<?php echo $config['weixin_serialnumber'];?>" >
                                </div>
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">证书文件</label>
                            <div class="col-md-5">
                                <input name="pay[weixin_apiclient_cert]" value="<?php echo  $config['weixin_apiclient_cert'];?>" type="hidden">
                                <input class="form-control" name="weixin_apiclient_cert"  type="file" >
                            </div>
                            <div class="text-muted col-sm-auto input-word-aux" >
                                <?php if($config['weixin_apiclient_cert']){?> <span class="badge bg-success">已上传</span> <?php } ?>
                                提示：请上传apiclient_cert.pem
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">证书秘钥</label>
                            <div class="col-md-5">
                                <input name="pay[weixin_apiclient_key]" value="<?php echo  $config['weixin_apiclient_key'];?>" type="hidden">
                                <input class="form-control" name="weixin_apiclient_key"  type="file" >
                            </div>
                            <div class="text-muted col-sm-auto input-word-aux" >
                                <?php if($config['weixin_apiclient_key']){?> <span class="badge bg-success">已上传</span> <?php } ?>
                                提示：请上传apiclient_key.pem
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">平台证书</label>
                            <div class="col-md-5">
                                <input name="pay[weixin_cert]" value="<?php echo  $config['weixin_cert'];?>" type="hidden">
                                <input class="form-control" name="weixin_cert"  type="file" >
                            </div>
                            <div class="text-muted col-sm-auto input-word-aux" >
                                <?php if($config['weixin_cert']){?> <span class="badge bg-success">已上传</span> <?php } ?>
                                提示：请上传weixin_cert.pem
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">开启</label>
                            <div class="col-sm-auto">
                                <input  value="1"  id="switch-weixin_pay" type="checkbox" switch="success" class="row-switch" name="pay[weixin_pay]" <?php if($config['weixin_pay']){?> checked <?php }?>>
                                <label class="switch-check-label mt10" for="switch-weixin_pay" data-on-label="开启" data-off-label="关闭"></label>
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
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header" id="flush-headingTwo">
                    <button class="accordion-button fw-medium collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
                       微信H5支付（非微信浏览器）
                    </button>
                </h2>
                <div id="flush-collapseTwo" class="accordion-collapse collapse" aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample">
                    <div class="accordion-body">
                        <blockquote class="blockquote font-size-14 mb-4">
                            <h4><strong class="text-dark">回调地址</strong></h4>
                            <p>支付回调URL: <?php echo APP_URL.'pay/weixincallback/';?></p>
                            <br>
                            <h4><strong class="text-dark">日志目录</strong></h4>
                            <p>开启写权限: /components/Payer/logs/</p>
                        </blockquote>
                        <?php  ActiveForm::begin(['options' => ['class' => 'form-horizontal','enctype'=>'multipart/form-data'], 'enableClientValidation' => true]); ?>
                        <input type="hidden" class="form-control" name="pay[wxh5_config]" autocomplete="off" value="1">
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">APP ID</label>
                            <div class="col-md-5">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="pay[wxh5_appid]" autocomplete="off" value="<?php echo $config['wxh5_appid'];?>" >
                                </div>
                            </div>
                            <div class="text-muted col-sm-auto input-word-aux" >提示：请填写公众号APP ID</div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">Merchant Id</label>
                            <div class="col-md-5">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="pay[wxh5_mchid]" autocomplete="off" value="<?php echo $config['wxh5_mchid'];?>" >
                                </div>
                            </div>
                            <div class="text-muted col-sm-auto input-word-aux" >提示：请填写商户号</div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">证书序列号</label>
                            <div class="col-md-5">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="pay[wxh5_serialnumber]" autocomplete="off" value="<?php echo $config['wxh5_serialnumber'];?>" >
                                </div>
                            </div>
                            <div class="text-muted col-sm-auto input-word-aux" >提示：请填写证书序列号</div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">商品名称</label>
                            <div class="col-md-5">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="pay[wxh5_product]" autocomplete="off" value="<?php echo $config['wxh5_product'];?>" >
                                </div>
                            </div>
                            <div class="text-muted col-sm-auto input-word-aux" >提示：请填写商品名称</div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">支付回调URL</label>
                            <div class="col-md-5">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="pay[wxh5_notify_url]" autocomplete="off" value="<?php echo $config['wxh5_notify_url'];?>" >
                                </div>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">开启</label>
                            <div class="col-sm-auto">
                                <input  value="1"  id="switch-wxh5_pay" type="checkbox" switch="success" class="row-switch" name="pay[wxh5_pay]" <?php if($config['wxh5_pay']){?> checked <?php }?>>
                                <label class="switch-check-label mt10" for="switch-wxh5_pay" data-on-label="开启" data-off-label="关闭"></label>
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
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header" id="flush-headingThree">
                    <button class="accordion-button fw-medium collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                        支付宝（PC）
                    </button>
                </h2>
                <div id="flush-collapseThree" class="accordion-collapse collapse" aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
                    <div class="accordion-body">
                        <blockquote class="blockquote font-size-14 mb-4">
                            <h4> <strong class="text-dark">开通产品</strong></h4>
                            <p>开通电脑网站和手机网站支付</p>
                            <br>
                            <h4> <strong class="text-dark">公钥私钥获取</strong></h4>
                            <p>支付宝开放平台，设置开放平台秘钥，采用普通公钥方式(非上传证书)</p>
                            <br>
                            <h4><strong class="text-dark">回调地址：</strong></h4>
                            <p>NOTIFY URL: <?php echo APP_URL.'pay/alipaydirectnotify/';?></p>
                            <p>RETURN URL: <?php echo APP_URL.'pay/alipaydirectreturn/';?></p>
                            <br>
                            <h4><strong class="text-dark">日志目录</strong></h4>
                            <p>开启写权限: /components/Payer/drivers/alipay/log.txt</p>
                        </blockquote>
                        <?php  ActiveForm::begin(['options' => ['class' => 'form-horizontal','enctype'=>'multipart/form-data'], 'enableClientValidation' => true]); ?>
                        <input type="hidden" class="form-control" name="pay[apd_config]" autocomplete="off" value="1">
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">APP ID</label>
                            <div class="col-md-5">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="pay[apd_appid]" autocomplete="off" value="<?php echo $config['apd_appid'];?>" >
                                </div>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">支付宝公钥</label>
                            <div class="col-md-5">
                                <textarea class="form-control" rows="3" name="pay[apd_alipay_public_key]"><?php echo $config['apd_alipay_public_key'];?></textarea>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">应用私钥</label>
                            <div class="col-md-5">
                                <textarea class="form-control" rows="6" name="pay[apd_merchant_private_key]"><?php echo $config['apd_merchant_private_key'];?></textarea>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">NOTIFY URL</label>
                            <div class="col-md-5">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="pay[apd_notify_url]" autocomplete="off" value="<?php echo $config['apd_notify_url'];?>" >
                                </div>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">RETURN URL</label>
                            <div class="col-md-5">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="pay[apd_return_url]" autocomplete="off" value="<?php echo $config['apd_return_url'];?>" >
                                </div>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">开启</label>
                            <div class="col-sm-auto">
                                <input  value="1"  id="switch-apd_pay" type="checkbox" switch="success" class="row-switch" name="pay[apd_pay]" <?php if($config['apd_pay']){?> checked <?php }?>>
                                <label class="switch-check-label mt10" for="switch-apd_pay" data-on-label="开启" data-off-label="关闭"></label>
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
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header" id="flush-headingFour">
                    <button class="accordion-button fw-medium collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFour" aria-expanded="false" aria-controls="flush-collapseFour">
                        支付宝（WAP）
                    </button>
                </h2>
                <div id="flush-collapseFour" class="accordion-collapse collapse" aria-labelledby="flush-headingFour" data-bs-parent="#accordionFlushExample">
                    <div class="accordion-body">
                        <blockquote class="blockquote font-size-14 mb-4">
                            <h4> <strong class="text-dark">开通产品</strong></h4>
                            <p>开通电脑网站和手机网站支付</p>
                            <br>
                            <h4> <strong class="text-dark">公钥私钥获取</strong></h4>
                            <p>支付宝开放平台，设置开放平台秘钥，采用普通公钥方式(非上传证书)</p>
                            <br>
                            <h4><strong class="text-dark">回调地址：</strong></h4>
                            <p>NOTIFY URL: <?php echo APP_URL.'pay/alipaywapnotify/';?></p>
                            <p>RETURN URL: <?php echo APP_URL.'pay/alipaywapreturn/';?></p>
                            <br>
                            <h4><strong class="text-dark">日志目录</strong></h4>
                            <p>开启写权限: /components/Payer/drivers/alipaywap/log.txt </p>
                        </blockquote>
                        <?php  ActiveForm::begin(['options' => ['class' => 'form-horizontal','enctype'=>'multipart/form-data'], 'enableClientValidation' => true]); ?>
                        <input type="hidden" class="form-control" name="pay[apw_config]" autocomplete="off" value="1">
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">APP ID</label>
                            <div class="col-md-5">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="pay[apw_appid]" autocomplete="off" value="<?php echo $config['apw_appid'];?>" >
                                </div>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">支付宝公钥</label>
                            <div class="col-md-5">
                                <textarea class="form-control" rows="3" name="pay[apw_alipay_public_key]"><?php echo $config['apw_alipay_public_key'];?></textarea>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">应用私钥</label>
                            <div class="col-md-5">
                                <textarea class="form-control" rows="6" name="pay[apw_merchant_private_key]"><?php echo $config['apw_merchant_private_key'];?></textarea>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">NOTIFY URL</label>
                            <div class="col-md-5">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="pay[apw_notify_url]" autocomplete="off" value="<?php echo $config['apw_notify_url'];?>" >
                                </div>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">RETURN URL</label>
                            <div class="col-md-5">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="pay[apw_return_url]" autocomplete="off" value="<?php echo $config['apw_return_url'];?>" >
                                </div>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">开启</label>
                            <div class="col-sm-auto">
                                <input  value="1"  id="switch-apw_pay" type="checkbox" switch="success" class="row-switch" name="pay[apw_pay]" <?php if($config['apw_pay']){?> checked <?php }?>>
                                <label class="switch-check-label mt10" for="switch-apw_pay" data-on-label="开启" data-off-label="关闭"></label>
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
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header" id="flush-headingFive">
                    <button class="accordion-button fw-medium collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFive" aria-expanded="false" aria-controls="flush-collapseFive">
                        虎皮椒个人支付（微信渠道）
                    </button>
                </h2>
                <div id="flush-collapseFive" class="accordion-collapse collapse" aria-labelledby="flush-headingFive" data-bs-parent="#accordionFlushExample">
                    <div class="accordion-body">
                        <blockquote class="blockquote font-size-14 mb-4">
                            <h4> <strong class="text-dark">虎皮椒官网</strong></h4>
                            <p>https://www.xunhupay.com/</p>
                            <br>
                            <h4><strong class="text-dark">回调地址：</strong></h4>
                            <p>NOTIFY URL: <?php echo APP_URL.'pay/hpwxnotify/';?></p>
                            <p>RETURN URL: <?php echo APP_URL.'pay/hpwxreturn/';?></p>
                            <br>
                            <h4><strong class="text-dark">开启此项支付</strong></h4>
                            <p>其他对公支付将默认被关闭</p>
                        </blockquote>
                        <?php  ActiveForm::begin(['options' => ['class' => 'form-horizontal','enctype'=>'multipart/form-data'], 'enableClientValidation' => true]); ?>
                        <input type="hidden" class="form-control" name="pay[hpwx_config]" autocomplete="off" value="1">
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">APP ID</label>
                            <div class="col-md-5">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="pay[hpwx_appid]" autocomplete="off" value="<?php echo $config['hpwx_appid'];?>" >
                                </div>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">APP SECRET</label>
                            <div class="col-md-5">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="pay[hpwx_appsecret]" autocomplete="off" value="<?php echo $config['hpwx_appsecret'];?>" >
                                </div>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">自定义插件ID</label>
                            <div class="col-md-5">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="pay[hpwx_pluginid]" autocomplete="off" value="<?php echo $config['hpwx_pluginid'];?>" >
                                </div>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">NOTIFY URL</label>
                            <div class="col-md-5">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="pay[hpwx_notify_url]" autocomplete="off" value="<?php echo $config['hpwx_notify_url'];?>" >
                                </div>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">RETURN URL</label>
                            <div class="col-md-5">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="pay[hpwx_return_url]" autocomplete="off" value="<?php echo $config['hpwx_return_url'];?>" >
                                </div>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">开启</label>
                            <div class="col-sm-auto">
                                <input  value="1"  id="switch-hpwx_pay" type="checkbox" switch="success" class="row-switch" name="pay[hpwx_pay]" <?php if($config['hpwx_pay']){?> checked <?php }?>>
                                <label class="switch-check-label mt10" for="switch-hpwx_pay" data-on-label="开启" data-off-label="关闭"></label>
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
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header" id="flush-headingSix">
                    <button class="accordion-button fw-medium collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseSix" aria-expanded="false" aria-controls="flush-collapseSix">
                        虎皮椒个人支付（支付宝渠道）
                    </button>
                </h2>
                <div id="flush-collapseSix" class="accordion-collapse collapse" aria-labelledby="flush-headingSix" data-bs-parent="#accordionFlushExample">
                    <div class="accordion-body">
                        <blockquote class="blockquote font-size-14 mb-4">
                            <h4> <strong class="text-dark">虎皮椒官网</strong></h4>
                            <p>https://www.xunhupay.com/</p>
                            <br>
                            <h4><strong class="text-dark">回调地址：</strong></h4>
                            <p>NOTIFY URL: <?php echo APP_URL.'pay/hpalinotify/';?></p>
                            <p>RETURN URL: <?php echo APP_URL.'pay/hpalireturn/';?></p>
                            <br>
                            <h4><strong class="text-dark">开启此项支付</strong></h4>
                            <p>其他对公支付将默认被关闭</p>
                        </blockquote>
                        <?php  ActiveForm::begin(['options' => ['class' => 'form-horizontal','enctype'=>'multipart/form-data'], 'enableClientValidation' => true]); ?>
                        <input type="hidden" class="form-control" name="pay[hpali_config]" autocomplete="off" value="1">
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">APP ID</label>
                            <div class="col-md-5">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="pay[hpali_appid]" autocomplete="off" value="<?php echo $config['hpali_appid'];?>" >
                                </div>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">APP SECRET</label>
                            <div class="col-md-5">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="pay[hpali_appsecret]" autocomplete="off" value="<?php echo $config['hpali_appsecret'];?>" >
                                </div>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">自定义插件ID</label>
                            <div class="col-md-5">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="pay[hpali_pluginid]" autocomplete="off" value="<?php echo $config['hpali_pluginid'];?>" >
                                </div>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">NOTIFY URL</label>
                            <div class="col-md-5">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="pay[hpali_notify_url]" autocomplete="off" value="<?php echo $config['hpali_notify_url'];?>" >
                                </div>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">RETURN URL</label>
                            <div class="col-md-5">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="pay[hpali_return_url]" autocomplete="off" value="<?php echo $config['hpali_return_url'];?>" >
                                </div>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">开启</label>
                            <div class="col-sm-auto">
                                <input  value="1"  id="switch-hpali_pay" type="checkbox" switch="success" class="row-switch" name="pay[hpali_pay]" <?php if($config['hpali_pay']){?> checked <?php }?>>
                                <label class="switch-check-label mt10" for="switch-hpali_pay" data-on-label="开启" data-off-label="关闭"></label>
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
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header" id="flush-headingSeven">
                    <button class="accordion-button fw-medium collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseSeven" aria-expanded="false" aria-controls="flush-collapseSeven">
                        VIP兑换码
                    </button>
                </h2>
                <div id="flush-collapseSeven" class="accordion-collapse collapse" aria-labelledby="flush-headingSeven" data-bs-parent="#accordionFlushExample">
                    <div class="accordion-body">
                        <?php  ActiveForm::begin(['options' => ['class' => 'form-horizontal','enctype'=>'multipart/form-data'], 'enableClientValidation' => true]); ?>
                        <input type="hidden" class="form-control" name="pay[coupon_config]" autocomplete="off" value="1">
                        <div class="mb-3 row">
                            <label  class="col-md-2 col-form-label">开启</label>
                            <div class="col-sm-auto">
                                <input  value="1"  id="switch-open_coupon" type="checkbox" switch="success" class="row-switch" name="pay[open_coupon]" <?php if($config['open_coupon']){?> checked <?php }?>>
                                <label class="switch-check-label mt10" for="switch-open_coupon" data-on-label="开启" data-off-label="关闭"></label>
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
                </div>
            </div>
        </div>
    </div>
    <!-- end card body -->
</div>
