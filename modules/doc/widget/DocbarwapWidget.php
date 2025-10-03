<?php
namespace app\modules\doc\widget;
use yii\base\Widget;
use Yii;
class DocbarwapWidget extends Widget
{

    public $doc;
    public $docConfig;
    public function init()
    {

    }

    public function run()
    {
        return $this->render('docbarwap',['doc'=>$this->doc,'docConfig'=>$this->docConfig]);
    }

}