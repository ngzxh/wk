<?php

namespace app\modules\doc\widget;
use yii\base\Widget;
use Yii;
class DocrightWidget extends Widget
{

    public $doc;
    public function init()
    {

    }

    public function run()
    {
        return $this->render('docright',['doc'=>$this->doc]);
    }



}