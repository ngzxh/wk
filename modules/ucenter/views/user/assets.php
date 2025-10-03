<style>
.scrollTable th,.scrollTable td{text-align: center;}
</style>
<div class="row">
    <div class="col-12">
        <ul class="nav nav-tabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" data-bs-toggle="tab" href="#home" role="tab">
                    <span class="d-block d-sm-none"><i class="fas fa-home"></i></span>
                    <span class="d-none d-sm-block">余额明细</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#profile" role="tab">
                    <span class="d-block d-sm-none"><i class="far fa-user"></i></span>
                    <span class="d-none d-sm-block">金币明细</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#messages" role="tab">
                    <span class="d-block d-sm-none"><i class="far fa-envelope"></i></span>
                    <span class="d-none d-sm-block">金币明细（创作收益）</span>
                </a>
            </li>
        </ul>
        <div class="tab-content p-3 text-muted">
            <div class="tab-pane active" id="home" role="tabpanel">
                <div class="scrollTable">
                    <div>
                        <table class="table table-striped">
                            <thead>
                            <tr>
                                <th>变化前</th>
                                <th>变化</th>
                                <th>变化后</th>
                                <th>备注</th>
                                <th>时间</th>
                            </tr>
                            </thead>
                        </table>
                    </div>
                    <?php if(!empty($moneyLogList)){?>
                        <div class="pre-scrollable" style="height: 280px; margin-top: -22px;overflow-y: scroll">
                            <table class="table table-striped table-hover">
                                <tbody>
                                <?php if(is_array($moneyLogList))foreach($moneyLogList as $moneylog){?>
                                    <tr>
                                        <td><?php echo $moneylog->before_num;?></td>
                                        <td><?php echo $moneylog->change_type==1?'+'.$moneylog->change_num:'-'.$moneylog->change_num;?></td>
                                        <td><?php echo $moneylog->after_num;?></td>
                                        <td><?php echo $moneylog->bak;?></td>
                                        <td><?php echo get_date($moneylog->create_time,'Y-m-d H:i');?></td>
                                    </tr>
                                <?php }?>
                                </tbody>
                            </table>
                        </div>
                    <?php }else{ ?>
                        <p style="text-align: center;">暂无记录</p>
                    <?php }?>
                </div>
            </div>
            <div class="tab-pane" id="profile" role="tabpanel">
                <div class="scrollTable">
                    <div>
                        <table class="table table-striped">
                            <thead>
                            <tr>
                                <th>变化前</th>
                                <th>变化</th>
                                <th>变化后</th>
                                <th>备注</th>
                                <th>时间</th>
                            </tr>
                            </thead>
                        </table>
                    </div>
                    <?php if(!empty($coinLogList)){?>
                        <div class="pre-scrollable" style="height: 280px; margin-top: -22px;overflow-y: scroll">
                            <table class="table table-striped table-hover">
                                <tbody>
                                <?php if(is_array($coinLogList))foreach($coinLogList as $coinlog){?>
                                    <tr>
                                        <td><?php echo $coinlog->before_num;?></td>
                                        <td><?php echo $coinlog->change_type==1?'+'.$coinlog->change_num:'-'.$coinlog->change_num;?></td>
                                        <td><?php echo $coinlog->after_num;?></td>
                                        <td><?php echo $coinlog->bak;?></td>
                                        <td><?php echo get_date($coinlog->create_time,'Y-m-d H:i');?></td>
                                    </tr>
                                <?php }?>
                                </tbody>
                            </table>
                        </div>
                    <?php }else{ ?>
                        <p style="text-align: center;">暂无记录</p>
                    <?php }?>
                </div>
            </div>
            <div class="tab-pane" id="messages" role="tabpanel">
                <div class="scrollTable">
                    <div>
                        <table class="table table-striped">
                            <thead>
                            <tr>
                                <th>变化前</th>
                                <th>变化</th>
                                <th>变化后</th>
                                <th>备注</th>
                                <th>时间</th>
                            </tr>
                            </thead>
                        </table>
                    </div>
                    <?php if(!empty($coinincomeLogList)){?>
                    <div class="pre-scrollable" style="height: 280px; margin-top: -22px;overflow-y: scroll">
                        <table class="table table-striped table-hover">
                            <tbody>
                            <?php if(is_array($coinincomeLogList))foreach($coinincomeLogList as $coinlog){?>
                                <tr>
                                    <td><?php echo $coinlog->before_num;?></td>
                                    <td><?php echo $coinlog->change_type==1?'+'.$coinlog->change_num:'-'.$coinlog->change_num;?></td>
                                    <td><?php echo $coinlog->after_num;?></td>
                                    <td><?php echo $coinlog->bak;?></td>
                                    <td><?php echo get_date($coinlog->create_time,'Y-m-d H:i');?></td>
                                </tr>
                            <?php }?>
                            </tbody>
                        </table>
                    </div>
                    <?php }else{ ?>
                    <p style="text-align: center;">暂无记录</p>
                    <?php }?>
                </div>
            </div>

        </div>
    </div> <!-- end col -->
</div>
