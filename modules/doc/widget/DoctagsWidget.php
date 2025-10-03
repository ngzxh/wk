<?php

namespace app\modules\doc\widget;
use app\models\Tag;
use yii\base\Widget;
use Yii;
class DoctagsWidget extends Widget
{

    public $doc;
    public function init()
    {

    }

    public function run()
    {
        //推荐标签
        $tagList = Tag::find()->where("recommend=1 and disabled=0")->orderBy(['quote_num'=>SORT_DESC])->limit(10)->all();
        return $this->render('doctags',['tagList'=>$tagList]);
    }



}