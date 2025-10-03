<?php

namespace app\modules\doc\widget;
use yii\base\Widget;
use Yii;
class DoctitleWidget extends Widget
{

    public $doc;
    public $docData;
    public function init()
    {

    }

    public function run()
    {
        return $this->render('doctitle',['doc'=>$this->doc,'docData'=>$this->docData]);
    }



}