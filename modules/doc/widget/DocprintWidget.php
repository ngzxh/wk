<?php

namespace app\modules\doc\widget;
use yii\base\Widget;
use Yii;
class DocprintWidget extends Widget
{

    public $doc;
    public $printConfig;
    public function init()
    {
        $this->printConfig = Yii::$app->controller->module->printconfig;
    }

    public function run()
    {

        return $this->render('docprint',['doc'=>$this->doc,'printConfig'=>$this->printConfig]);
    }

}