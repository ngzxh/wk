<div class="mb-3 row" >
    <label class="col-md-2 col-form-label" >地图接口</label>
    <div class=" col-md-10">
        <ul class="list-group">
            <li class='list-group-item'>
                <div class='form-check'>
                    <input type='radio' name='setting[map_type]' value='1' class='form-check-input'  <?php if($setting['map_type']==1) echo 'checked';?>>
                    <label class='form-check-label'>百度地图</label>
                </div>
            </li>
        </ul>
    </div>
</div>
<div class="mb-3 row">
    <label class="col-md-2 col-form-label" >API Key</label>
    <div class="col-md-10">
        <input type="text" name="setting[api_key]" value="<?php echo $setting['api_key'];?>" autocomplete="off" class="form-control" >
    </div>
</div>
<div class="mb-3 row">
    <label class="col-md-2 col-form-label" >默认城市</label>
    <div class="col-md-10">
        <input type="text" name="setting[default_city]" value="<?php echo $setting['default_city'];?>" autocomplete="off" class="form-control" >
        <div class="text-muted input-word-aux">提示：请填写中文城市名称</div>
    </div>
</div>
<div class="mb-3 row">
    <label class="col-md-2 col-form-label" >热门城市</label>
    <div class="col-md-10">
        <input type="text" name="setting[hot_citys]" value="<?php echo $setting['hot_citys'];?>" autocomplete="off" class="form-control" >
        <div class="text-muted input-word-aux">提示：多个城市请使用半角逗号分隔</div>
    </div>
</div>
<div class="mb-3 row">
    <label class="col-md-2 col-form-label">地图尺寸（Px）</label>
    <div class="row col-md-10">
        <div class="col-sm-auto ">
            <label class="visually-hidden" >宽度</label>
            <input type="text"  class="form-control"  name="setting[width]" value="<?php echo $setting['width'];?>" placeholder="宽度" autocomplete="off">
        </div>
        <div class="col-sm-auto">
            <label class="visually-hidden" >高度</label>
            <input type="text"  class="form-control" name="setting[height]" value="<?php echo $setting['height'];?>" placeholder="高度" autocomplete="off">
        </div>
    </div>
</div>
