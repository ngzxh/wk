<?php
namespace app\modules\ucenter;
use app\common\modules\EModule;
use Yii;

class Module extends EModule
{
    public function init()
    {
        parent::init();
        if(defined('IN_ADMIN') && IN_ADMIN==true)
        {
            $this->controllerNamespace = 'app\modules\\'.$this->id.'\\controllers\backend';
            $this->setLayoutPath($theme=Yii::getAlias('@app/modules/admin/views/layouts'));
        }
        else
        {
            if(defined('IN_WAP')&&IN_WAP==TRUE)
            {
                $this->controllerNamespace = 'app\modules\\'.$this->id.'\\controllers\h5';
                $layoutPath =  Yii::$app->params['themePath'].$this->wapconfig['theme'].'/h5/views/layouts';
                $viewPath =  Yii::$app->params['themePath'].$this->wapconfig['theme'].'/h5/views/'.$this->id;
            }
            else
            {
                $this->controllerNamespace = 'app\modules\\'.$this->id.'\\controllers\pc';
                $layoutPath =  Yii::$app->params['themePath'].$this->baseconfig['theme'].'/pc/views/layouts';
                $viewPath =  Yii::$app->params['themePath'].$this->baseconfig['theme'].'/pc/views/'.$this->id;
            }
            $this->setLayoutPath($layoutPath);
            $this->setViewPath($viewPath);
        }


    }


}
