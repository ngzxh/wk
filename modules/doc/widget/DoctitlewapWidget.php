<?php
namespace app\modules\doc\widget;
use yii\base\Widget;
use Yii;
class DoctitlewapWidget extends Widget
{
    public $doc;
    public $docData;
    public function init()
    {

    }

    public function run()
    {
        return $this->render('doctitlewap',['doc'=>$this->doc,'docData'=>$this->docData]);
    }
}