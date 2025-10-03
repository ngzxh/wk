<?php
namespace app\modules\admin;
use Yii;

class Module extends \yii\base\Module
{


    public function init()
    {
        parent::init();
        $this->controllerNamespace = 'app\modules\\'.$this->id.'\\controllers';
        $this->setLayoutPath($theme=Yii::getAlias('@app/modules/'.$this->id.'/views/layouts'));

    }





}
