<?php

namespace app\modules\doc\widget;
use yii\base\Widget;
use Yii;
class DocdownWidget extends Widget
{

    public $docConfig;
    public function init()
    {

    }

    public function run()
    {
        return $this->render('docdown',['docConfig'=>$this->docConfig]);
    }



}