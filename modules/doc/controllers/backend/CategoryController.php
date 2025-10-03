<?php
namespace app\modules\doc\controllers\backend;
use app\modules\cms\controllers\backend\CategoryController as parentCategoryController;
use app\modules\admin\models\Config;
use Yii;
class CategoryController extends parentCategoryController
{

   public function init()
   {
       parent::init();
       $this->setViewPath(Yii::getAlias('@app/modules/cms/views/category'));
       $configModel = Config::find()->where("name='doc'")->limit(1)->one();
       $config = string2array($configModel->value);
       if(empty($config['content_model_id']))
       {
           exit('未配置关联模型');
       }
       else
       {
           self::setContentModelId($config['content_model_id']);
       }
   }


}

