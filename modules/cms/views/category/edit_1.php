<?php
use yii\widgets\ActiveForm;
use app\models\ContentModel;
?>
<div class="row">
    <div class="col-12">
        <?php $form = ActiveForm::begin(['options' => ['id'=>'modal-form','class' => 'form-horizontal'], 'enableClientValidation' => true]); ?>
        <ul class="nav nav-tabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" data-bs-toggle="tab" href="#base" role="tab">
                    <span class="d-none d-sm-block">基础信息</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#settings" role="tab">
                    <span class="d-none d-sm-block">高级设置</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#seo" role="tab">
                    <span class="d-none d-sm-block">SEO设置</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#priv" role="tab">
                    <span class="d-none d-sm-block">权限设置</span>
                </a>
            </li>
            <!--<li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#template" role="tab">
                    <span class="d-none d-sm-block">模板设置</span>
                </a>
            </li>-->
        </ul>
        <div class="tab-content p-3 text-muted">
            <div class="tab-pane active" id="base" role="tabpanel">
                <?php
                    echo $form->field($model, 'cat_name', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row '],'inputOptions' =>['class' => 'form-control ','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
                ?>
                <div class="mb-3 row ">
                    <label class="col-md-2 col-form-label" for="resource-name">父级</label>
                    <div class="col-md-10"><?php echo $parentStr;?></div>
                </div>
                <?php
                    echo $form->field($model, 'description', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row '],'inputOptions' =>['class' => 'form-control layui-input','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']])->textarea(['style'=>'height:70px']);
                ?>
                <?php
                    echo $form->field($model, 'cat_dir', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row '],'inputOptions' =>['class' => 'form-control ','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
                ?>
                <?php
                    echo $form->field($model, 'list_order', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row '],'inputOptions' =>['class' => 'form-control ','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
                ?>

                <?php
                    echo $form->field($model, 'disabled', ['template' => '<label class="col-md-2 col-form-label">'.Yii::t('attr','resource.disabled').'</label><div class="col-md-10">{input}{label}</div>','options' =>['class' => 'mb-3 row'],'inputOptions' =>['switch' => 'success','checked'=>$model->disabled?true:false,'type'=>'checkbox','value'=>1],'labelOptions' => ['data-on-label' => '开启','data-off-label' => '关闭']])->label('');
                ?>
            </div>
            <div class="tab-pane " id="settings" role="tabpanel">
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">生成HTML</label>
                    <div class="col-md-10">
                        <input  value="1"  id="switch-category_sethtml" type="checkbox" switch="success" class="row-switch" name="settings[category_sethtml]" <?php if(isset($settings['category_sethtml'])&&$settings['category_sethtml']==1){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-category_sethtml" data-on-label="开启" data-off-label="关闭"></label>
                        <div class="text-muted input-word-aux">提示：开启后，栏目页，列表页，内容页都会生成静态文件到指定目录，该目录由上面父目录和当前目录名称组合而成</div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">文档模糊显示</label>
                    <div class="col-md-10">
                        <input  value="1"  id="switch-doc_dimshow" type="checkbox" switch="success" class="row-switch" name="settings[doc_dimshow]"  <?php if(isset($settings['doc_dimshow'])&&$settings['doc_dimshow']==1){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-doc_dimshow" data-on-label="开启" data-off-label="关闭"></label>
                        <div class="text-muted input-word-aux">提示：开启后，前台该栏目下文档做模糊显示限制</div>
                    </div>

                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">文档全页显示</label>
                    <div class="col-md-10">
                        <input  value="1"  id="switch-doc_fullshow" type="checkbox" switch="success" class="row-switch" name="settings[doc_fullshow]"  <?php if(isset($settings['doc_fullshow'])&&$settings['doc_fullshow']==1){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-doc_fullshow" data-on-label="开启" data-off-label="关闭"></label>
                        <div class="text-muted input-word-aux">提示：开启后，前台该栏目下文档做全页显示</div>
                    </div>

                </div>
            </div>
            <div class="tab-pane " id="seo" role="tabpanel">
                <blockquote class="blockquote font-size-14 mb-4">
                    <h4> <strong class="text-dark">支持占位符，以下为系统自留占位符：</strong></h4>
                    <p>{siteTitle}：网站标题；{brand}:平台名称（品牌）；{cat_name}:栏目名称；</p>
                    <p>{title}:内容标题；{keywords}:内容关键词；{description}:内容摘要；{tags}:内容标签;</p>
                    <p>{ext_type_1}:栏目扩展配置1；{ext_type_2}:栏目扩展配置2；{ext_type_3}:栏目扩展配置3；</p>
                    <p>{ext_type_4}:栏目扩展配置4；{ext_type_5}:栏目扩展配置5；</p>
                </blockquote>
                <div class="accordion " id="accordionFlush">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-heading1">
                            <button class="accordion-button fw-medium " type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse1" aria-expanded="true" aria-controls="flush-collapse1">
                              PC列表页
                            </button>
                        </h2>
                        <div id="flush-collapse1" class="accordion-collapse collapse show" aria-labelledby="flush-heading1" data-bs-parent="#accordionFlush">
                            <div class="accordion-body">
                                <div class="mb-3 row">
                                    <label  class="col-md-2 col-form-label">标题</label>
                                    <div class="col-md-10">
                                        <input type="text" class="form-control" name="settings[meta_title]" autocomplete="off" value="<?php echo $settings['meta_title'];?>">
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label  class="col-md-2 col-form-label">关键词</label>
                                    <div class="col-md-10">
                                        <input type="text" class="form-control" name="settings[meta_keywords]" autocomplete="off" value="<?php echo $settings['meta_keywords'];?>">
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label  class="col-md-2 col-form-label">描述</label>
                                    <div class="col-md-10">
                                        <textarea class="form-control" name="settings[meta_description]"  autocomplete="off" style="height:70px"><?php echo $settings['meta_description'];?></textarea>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-heading2">
                            <button class="accordion-button fw-medium collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse2" aria-expanded="true" aria-controls="flush-collapse2">
                                WAP列表页
                            </button>
                        </h2>
                        <div id="flush-collapse2" class="accordion-collapse collapse " aria-labelledby="flush-heading2" data-bs-parent="#accordionFlush">
                            <div class="accordion-body">
                                <div class="mb-3 row">
                                    <label  class="col-md-2 col-form-label">标题</label>
                                    <div class="col-md-10">
                                        <input type="text" class="form-control" name="settings[wap_meta_title]" autocomplete="off" value="<?php echo $settings['wap_meta_title'];?>">
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label  class="col-md-2 col-form-label">关键词</label>
                                    <div class="col-md-10">
                                        <input type="text" class="form-control" name="settings[wap_meta_keywords]" autocomplete="off" value="<?php echo $settings['wap_meta_keywords'];?>">
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label  class="col-md-2 col-form-label">描述</label>
                                    <div class="col-md-10">
                                        <textarea class="form-control" name="settings[wap_meta_description]"  autocomplete="off" style="height:70px"><?php echo $settings['wap_meta_description'];?></textarea>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-heading5">
                            <button class="accordion-button fw-medium collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse5" aria-expanded="true" aria-controls="flush-collapse5">
                                PC内容页
                            </button>
                        </h2>
                        <div id="flush-collapse5" class="accordion-collapse collapse " aria-labelledby="flush-heading5" data-bs-parent="#accordionFlush">
                            <div class="accordion-body">
                                <div class="mb-3 row">
                                    <label  class="col-md-2 col-form-label">标题</label>
                                    <div class="col-md-10">
                                        <input type="text" class="form-control" name="settings[pccontent_meta_title]" autocomplete="off" value="<?php echo $settings['pccontent_meta_title'];?>">
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label  class="col-md-2 col-form-label">关键词</label>
                                    <div class="col-md-10">
                                        <input type="text" class="form-control" name="settings[pccontent_meta_keywords]" autocomplete="off" value="<?php echo $settings['pccontent_meta_keywords'];?>">
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label  class="col-md-2 col-form-label">描述</label>
                                    <div class="col-md-10">
                                        <textarea class="form-control" name="settings[pccontent_meta_description]"  autocomplete="off" style="height:70px"><?php echo $settings['pccontent_meta_description'];?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-heading6">
                            <button class="accordion-button fw-medium collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse6" aria-expanded="true" aria-controls="flush-collapse6">
                                WAP内容页
                            </button>
                        </h2>
                        <div id="flush-collapse6" class="accordion-collapse collapse " aria-labelledby="flush-heading6" data-bs-parent="#accordionFlush">
                            <div class="accordion-body">
                                <div class="mb-3 row">
                                    <label  class="col-md-2 col-form-label">标题</label>
                                    <div class="col-md-10">
                                        <input type="text" class="form-control" name="settings[wapcontent_meta_title]" autocomplete="off" value="<?php echo $settings['wapcontent_meta_title'];?>">
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label  class="col-md-2 col-form-label">关键词</label>
                                    <div class="col-md-10">
                                        <input type="text" class="form-control" name="settings[wapcontent_meta_keywords]" autocomplete="off" value="<?php echo $settings['wapcontent_meta_keywords'];?>">
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label  class="col-md-2 col-form-label">描述</label>
                                    <div class="col-md-10">
                                        <textarea class="form-control" name="settings[wapcontent_meta_description]"  autocomplete="off" style="height:70px"><?php echo $settings['wapcontent_meta_description'];?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane " id="priv" role="tabpanel">
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label"><?php echo Yii::t('attr','category.priv_role');?></label>
                    <div class="col-md-10">
                        <table class="layui-table" >
                            <thead>
                            <tr>
                                <th><?php echo Yii::t('attr','category.role_name');?></th>
                                <th><?php echo Yii::t('attr','priv_role.init');?></th>
                                <th><?php echo Yii::t('attr','priv_role.add');?></th>
                                <th><?php echo Yii::t('attr','priv_role.edit');?></th>
                                <th><?php echo Yii::t('attr','priv_role.delete');?></th>
                                <th><?php echo Yii::t('attr','priv_role.sort');?></th>
                                <th><?php echo Yii::t('attr','priv_role.push');?></th>
                                <th><?php echo Yii::t('attr','priv_role.move');?></th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            $role_list = $model->roleOptions();
                            foreach($role_list as $key=>$value){
                                $disabled=$key==1?'disabled':'';
                           ?>
                                <tr>
                                    <td><?php echo $value;?></td>
                                    <td><input type="checkbox"  <?php if(isset($role_priv_list)&&is_array($role_priv_list)&&in_array("init,".$key,$role_priv_list)){?> checked  <?php }?>  name="priv_role[]" <?php echo $disabled;?> value="init,<?php echo $key;?>"  ></td>
                                    <td><input type="checkbox" <?php if(isset($role_priv_list)&&is_array($role_priv_list)&&in_array("add,".$key,$role_priv_list)){?> checked  <?php }?> name="priv_role[]" <?php echo $disabled;?> value="add,<?php echo $key;?>" ></td>
                                    <td><input type="checkbox" <?php if(isset($role_priv_list)&&is_array($role_priv_list)&&in_array("edit,".$key,$role_priv_list)){?> checked  <?php }?> name="priv_role[]" <?php echo $disabled;?> value="edit,<?php echo $key;?>" ></td>
                                    <td><input type="checkbox" <?php if(isset($role_priv_list)&&is_array($role_priv_list)&&in_array("delete,".$key,$role_priv_list)){?> checked  <?php }?> name="priv_role[]" <?php echo $disabled;?> value="delete,<?php echo $key;?>" ></td>
                                    <td><input type="checkbox" <?php if(isset($role_priv_list)&&is_array($role_priv_list)&&in_array("sort,".$key,$role_priv_list)){?> checked  <?php }?> name="priv_role[]" <?php echo $disabled;?> value="sort,<?php echo $key;?>"></td>
                                    <td><input type="checkbox" <?php if(isset($role_priv_list)&&is_array($role_priv_list)&&in_array("push,".$key,$role_priv_list)){?> checked  <?php }?> name="priv_role[]" <?php echo $disabled;?> value="push,<?php echo $key;?>" ></td>
                                    <td><input type="checkbox" <?php if(isset($role_priv_list)&&is_array($role_priv_list)&&in_array("move,".$key,$role_priv_list)){?> checked <?php }?> name="priv_role[]" <?php echo $disabled;?> value="move,<?php echo $key;?>"></td>
                                </tr>
                            <?php }?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label"><?php echo Yii::t('attr','category.priv_group');?></label>
                    <div class="col-md-10">
                        <table class="layui-table">
                            <thead>
                            <tr>
                                <th><?php echo Yii::t('attr','category.group_name');?></th>
                                <th><?php echo Yii::t('attr','priv_group.visit');?></th>
                                <th><?php echo Yii::t('attr','priv_group.add');?></th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            $group_list = $model->userGroupOptions();
                            foreach($group_list as $key=>$value){
                                $disabled='';
                            ?>
                                <tr>
                                    <td ><?php echo $value;?></td>
                                    <td ><input type="checkbox" name="priv_group[]" <?php echo $disabled;?> value="init,<?php echo $key;?>" <?php if(isset($group_priv_list)&&is_array($group_priv_list)&&in_array("init,".$key,$group_priv_list)){?>  checked  <?php }?> ></td>
                                    <td ><input type="checkbox" name="priv_group[]" <?php echo $disabled;?> value="add,<?php echo $key;?>"  <?php if(isset($group_priv_list)&&is_array($group_priv_list)&&in_array("add,".$key,$group_priv_list)){?>  checked  <?php }?> ></td>
                                </tr>
                            <?php }?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
            <div class="tab-pane " id="template" role="tabpanel">

            </div>
        </div>
        <?php ActiveForm::end(); ?>
    </div> <!-- end col -->
</div>