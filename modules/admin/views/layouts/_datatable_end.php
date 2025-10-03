<?php
use app\assets\CoreAsset;
$asset = CoreAsset::register($this);
$assetsUrl = $asset->baseUrl;
?>
<!-- JAVASCRIPT -->
<!-- Required datatable js -->
<script src="<?php echo $assetsUrl;?>/libs/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?php echo $assetsUrl;?>/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
<!-- Responsive examples -->
<script src="<?php echo $assetsUrl;?>/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?php echo $assetsUrl;?>/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>
<script src="<?php echo $assetsUrl;?>/libs/magnific-popup/jquery.magnific-popup.min.js"></script>
