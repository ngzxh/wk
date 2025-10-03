<?php
use yii\widgets\ActiveForm;
use app\modules\doc\models\Chapter;
use app\models\ContentModel;
?>
<?php $this->beginContent('@app/modules/admin/views/layouts/_datatable_start.php'); ?><?php $this->endContent(); ?>
<div class="row">
    <div class="col-12">
        <div class="card main-wrapper">
            <div class="card-body">
                <h4 class="card-title mb-4"><?php echo $category->cat_name;?></h4>
                <?php $this->beginContent('@app/modules/admin/views/layouts/_table.php'); ?><?php $this->endContent(); ?>
            </div>
        </div>
    </div>
</div>
<?php $this->beginContent('@app/modules/admin/views/layouts/_datatable_end.php'); ?><?php $this->endContent(); ?>
<?php $this->beginContent('@app/modules/admin/views/layouts/_tablejs.php'); ?><?php $this->endContent(); ?>
