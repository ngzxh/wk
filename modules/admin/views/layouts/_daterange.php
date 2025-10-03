<div class="col-sm-auto">
    <div class="input-daterange input-group">
        <input type="text" class="form-control datechoose" name="start_date" placeholder="开始时间" value="<?php echo $_GET['start_date'];?>" autocomplete="false" />
        <input type="text" class="form-control datechoose" name="end_date" placeholder="结束时间" value="<?php echo $_GET['end_date'];?>" autocomplete="false"/>
    </div>
</div>
<script>
$(function(){
        $.fn.datepicker.dates['zh-CN'] = {
        days: ["星期日", "星期一", "星期二", "星期三", "星期四", "星期五", "星期六", "星期日"],
        daysShort: ["周日", "周一", "周二", "周三", "周四", "周五", "周六", "周日"],
        daysMin:  ["日", "一", "二", "三", "四", "五", "六", "日"],
        months: ["一月", "二月", "三月", "四月", "五月", "六月", "七月", "八月", "九月", "十月", "十一月", "十二月"],
        monthsShort: ["一月", "二月", "三月", "四月", "五月", "六月", "七月", "八月", "九月", "十月", "十一月", "十二月"],
        today: "今天",
        suffix: [],
        meridiem: ["上午", "下午"]
    }
    $('.datechoose').datepicker({
        format: 'yyyy-mm-dd',
        autoclose: true,
        language: 'zh-CN'
    })
})
</script>