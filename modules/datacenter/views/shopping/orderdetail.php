<div class="row">
    <div class="col-12">
        <p class="mb-2">订单号: <span class="text-primary"><?php echo $order->order_sn;?></span></p>
        <p class="mb-2">订单类型: <span class="text-primary"><?php echo $order->typename;?></span></p>
        <?php if($order->user){?>
        <p class="mb-2">用户ID: <span class="text-primary"><?php echo $order->user->user_id;?></span></p>
        <p class="mb-2">用户昵称: <span class="text-primary"><?php echo $order->user->nick_name;?></span></p>
        <?php if($order->user->mobile){?>
        <p class="mb-2">用户手机号: <span class="text-primary"><?php echo $order->user->mobile;?></span></p>
        <?php }?>
        <?php if($order->user->email){?>
        <p class="mb-2">用户邮箱: <span class="text-primary"><?php echo $order->user->email;?></span></p>
        <?php }}?>
        <?php if($order->address){ ?>
        <p class="mb-2">收货地址: <span class="text-primary"> <?php echo $order->address;?></span></p>
        <?php }?>
        <div class="table-responsive">
            <table class="table align-middle table-nowrap">
                <thead>
                    <tr>
                        <th scope="col">商品图片</th>
                        <th scope="col">商品名称</th>
                        <th scope="col">价格</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($order->goodslist as $goods){
                            $productMoney += $goods['total_price'];
                            $shipping += $goods['shipping'];
                    ?>
                    <tr>
                        <th scope="row">
                            <div>
                                <img   src="<?php echo Yii::$app->params['oss']['OSS_DOMAIN']?Yii::$app->controller->makeThumb($goods['thumb'],200,200):Yii::$app->controller->makeThumb($goods['thumb'],200,200).(strpos(Yii::$app->controller->makeThumb($goods['thumb'],200,200),'?')===false?'?':'&').'cut=2';?>" class="avatar-sm">
                            </div>
                        </th>
                        <td>
                            <div>
                                <h5 class="text-truncate font-size-14"><?php echo $goods['title'];?></h5>
                                <p class="text-muted mb-0">¥ <?php echo $goods['unit_price'];?> x <?php echo $goods['num'];?>&nbsp;<?php echo $goods['link']?$goods['link']:'';?></p>
                            </div>
                        </td>
                        <td>¥ <?php echo $goods['total_price'];?></td>
                    </tr>
                    <?php }?>

                    <?php if($printOrder){ ?>
                    <tr>
                        <td colspan="2">
                            <h6 class="m-0 text-right">纸张类型:</h6>
                        </td>
                        <td>
                            <?php echo $printOrder['print_paper_tit'];?>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <h6 class="m-0 text-right">装订类型:</h6>
                        </td>
                        <td>
                            <?php echo $printOrder['print_bind_tit'];?>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <h6 class="m-0 text-right">打印数量:</h6>
                        </td>
                        <td>
                            <?php echo $printOrder['print_num'];?>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <h6 class="m-0 text-right">源文件:</h6>
                        </td>
                        <td>
                            <a href="<?php echo getFileUrl(sys_auth($docData->file,'DECODE',$docData->hash));?>" target="_blank">下载</a>
                        </td>
                    </tr>

                    <?php }?>
                    <tr>
                        <td colspan="2">
                            <h6 class="m-0 text-right">商品总价:</h6>
                        </td>
                        <td>
                            ¥ <?php echo $productMoney;?>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <h6 class="m-0 text-right">运费:</h6>
                        </td>
                        <td>
                           <?php echo $shipping>0?'¥ '.$shipping:'免费';?>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <h6 class="m-0 text-right">订单总额:</h6>
                        </td>
                        <td>
                            ¥ <?php echo $productMoney+$shipping;?>
                        </td>
                    </tr>
                    <?php if($order->express_com){  ?>
                    <tr>
                        <td colspan="2">
                            <h6 class="m-0 text-right">物流公司:</h6>
                        </td>
                        <td>
                            <?php echo $order->express_com;?>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <h6 class="m-0 text-right">物流单号:</h6>
                        </td>
                        <td>
                            <?php echo $order->express_sn;?>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <h6 class="m-0 text-right">发货时间:</h6>
                        </td>
                        <td>
                            <?php echo get_date($order->send_time,'Y-m-d H:i');?>
                        </td>
                    </tr>
                    <?php }?>

                </tbody>
            </table>
        </div>
     </div>
</div>