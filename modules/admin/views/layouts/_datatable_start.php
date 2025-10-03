<?php
use app\assets\CoreAsset;
$asset = CoreAsset::register($this);
$assetsUrl = $asset->baseUrl;
?>
<!-- DataTables -->
<link href="<?php echo $assetsUrl;?>/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<link href="<?php echo $assetsUrl;?>/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<!-- Responsive datatable examples -->
<link href="<?php echo $assetsUrl;?>/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<link href="<?php echo $assetsUrl;?>/libs/bootstrap-table/bootstrap-table.min.css" rel="stylesheet">
<link href="<?php echo $assetsUrl;?>/libs/jquery-treegrid/css/jquery.treegrid.css" rel="stylesheet">
<link href="<?php echo $assetsUrl;?>/libs/bootstrap-editable/bootstrap-editable.css" rel="stylesheet">
<script src="<?php echo $assetsUrl;?>/libs/bootstrap-table/bootstrap-table.min.js"></script>
<script src="<?php echo $assetsUrl;?>/libs/bootstrap-table/locale/bootstrap-table-<?php echo Yii::$app->params['language'];?>.min.js"></script>
<script src="<?php echo $assetsUrl;?>/libs/jquery-treegrid/js/jquery.treegrid.min.js"></script>
<script src="<?php echo $assetsUrl;?>/libs/bootstrap-table/extensions/treegrid/bootstrap-table-treegrid.min.js"></script>
<script src="<?php echo $assetsUrl;?>/libs/bootstrap-editable/bootstrap-editable.js"></script>
<link href="<?php echo $assetsUrl;?>/libs/bootstrap-table/extensions/fixed-columns2022/bootstrap-table-fixed-columns.min.css" rel="stylesheet">
<script src="<?php echo $assetsUrl;?>/libs/bootstrap-table/extensions/fixed-columns2022/bootstrap-table-fixed-columns.min.js"></script>
<link href="<?php echo $assetsUrl;?>/libs/magnific-popup/magnific-popup.css" rel="stylesheet" type="text/css" />