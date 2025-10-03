<?php
namespace app\modules\datacenter;
use Yii;
/**
 * admin module definition class
 */
class Module extends \yii\base\Module
{


    public function init()
    {
        parent::init();
        $this->controllerNamespace = 'app\modules\\'.$this->id.'\\controllers';
        $this->setLayoutPath($theme=Yii::getAlias('@app/modules/admin/views/layouts'));

    }


}
