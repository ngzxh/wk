<?php

namespace app\modules\doc\widget;
use yii\base\Widget;
use Yii;
class DocbarWidget extends Widget
{

    public $doc;
    public $previewConfig;
    public function init()
    {

    }

    public function run()
    {
        return $this->render('docbar',['doc'=>$this->doc,'previewConfig'=>$this->previewConfig]);
    }

}