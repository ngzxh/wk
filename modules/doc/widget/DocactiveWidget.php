<?php

namespace app\modules\doc\widget;
use yii\base\Widget;
use Yii;
class DocactiveWidget extends Widget
{

    public function init()
    {

    }

    public function run()
    {
        return $this->render('docactive');
    }

}