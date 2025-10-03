<?php

namespace app\modules\doc\widget;
use yii\base\Widget;
use Yii;
class DocvipWidget extends Widget
{

    public $doc;
    public function init()
    {

    }

    public function run()
    {
        return $this->render('docvip',['doc'=>$this->doc]);
    }



}