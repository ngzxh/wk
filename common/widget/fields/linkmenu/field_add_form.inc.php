<?php $linkMenuList = \app\common\models\EActiveRecord::linkmenuOptions();?>
<div class="mb-3 row">
    <label class="col-md-2 col-form-label" >菜单</label>
    <div class="col-md-10">
        <select class="form-select " name="setting[key_id]" >
            <?php if(is_array($linkMenuList))foreach($linkMenuList as $k=>$v){?>
            <option value="<?php echo $k;?>"><?php echo $v;?></option>
            <?php }?>
        </select>
    </div>
</div>
<div class="mb-3 row" >
    <label class="col-md-2 col-form-label" >风格</label>
    <div class=" col-md-10">
        <ul class="list-group">
            <li class='list-group-item'>
                <div class='form-check'>
                    <input type='radio' name='setting[style]' value='1' class='form-check-input' checked>
                    <label class='form-check-label'>下拉列表联动</label>
                </div>
            </li>
            <li class='list-group-item'>
                <div class='form-check'>
                    <input type='radio' name='setting[style]' value='2' class='form-check-input'>
                    <label class='form-check-label'>弹层联动</label>
                </div>
            </li>
        </ul>
    </div>
</div>

<div class="mb-3 row">
    <label  class="col-md-2 col-form-label">筛选字段</label>
    <div class="col-md-10">
        <input  value="1"  id="switch-filter_type" type="checkbox" switch="success" class="row-switch" name="setting[filter_type]">
        <label class="switch-check-label " for="switch-filter_type" data-on-label="是" data-off-label="否"></label>
    </div>
</div>

<div class="mb-3 row">
    <label class="col-md-2 col-form-label" >显示层级</label>
    <div class="col-md-10">
        <input type="text" name="setting[level]" value="0" autocomplete="off" class="form-control" >
    </div>
</div>



<div class="mb-3 row">
    <label  class="col-md-2 col-form-label">只取开放的记录</label>
    <div class="col-md-10">
        <input  value="1"  id="switch-is_open" type="checkbox" switch="success" class="row-switch" name="setting[is_open]">
        <label class="switch-check-label " for="switch-is_open" data-on-label="是" data-off-label="否"></label>
    </div>
</div>

<div class="mb-3 row">
    <label  class="col-md-2 col-form-label">选中默认值</label>
    <div class="col-md-10">
        <input  value="1"  id="switch-select_default" type="checkbox" switch="success" class="row-switch" name="setting[select_default]">
        <label class="switch-check-label " for="switch-select_default" data-on-label="是" data-off-label="否"></label>
    </div>
</div>

