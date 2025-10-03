<?php

namespace app\modules\ucenter\widget;
use yii\base\Widget;
use Yii;
class UploadtipWidget extends Widget
{

    public $fileTypeList;
    public $init_limit_day;
    public $upload_limit_day;
    public function init()
    {

    }

    public function run()
    {
        return $this->render('uploadtip',['fileTypeList'=>$this->fileTypeList,'init_limit_day'=>$this->init_limit_day,'upload_limit_day'=>$this->upload_limit_day]);
    }



}