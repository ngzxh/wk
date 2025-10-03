<?php
namespace app\modules\doc\controllers\backend;
use app\common\controllers\BController;
use app\modules\doc\models\Chapter;
use app\modules\cms\models\Category;
use app\common\components\FormElements;
use Yii;

class ChapterController extends BController
{
    public $layout = 'main';
    public function actionList()
    {
        $cat_id = $this->getKeyId('cat_id');
        $category = Category::findOne($cat_id);
        $query = Chapter::find();
        if (Yii::$app->request->isAjax) {
            $data = [];
            $initParams = ['cat_id'=>$cat_id];
            $params = Yii::$app->request->get('Chapter')?Yii::$app->request->get('Chapter'):[];
            $otherParams = [];
            $query = mergeParams($query,$params,$initParams,$otherParams);
            $resultList = $query->orderBy(['list_order'=>SORT_ASC])->all();
            foreach($resultList as $result)
            {
                $data[] = array('chapter_id'=>$result->chapter_id,'parent_id'=>$result->parent_id,'name'=>$result->name,'disabled'=>$result->disabled,'list_order'=>$result->list_order);
            }
            echo_json($data);
        }

        $this->tableTitle = array(
            array('field'=>'chapter_id','checkbox'=>false,'formatter'=>'checkboxFormatter'),
            array('field'=>'name','title'=>Chapter::getAttributeName('name'),'align'=>'left'),
            array('field'=>'disabled','title'=>Chapter::getAttributeName('disabled'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'list_order','title'=>Chapter::getAttributeName('list_order'),'align'=>'center','formatter'=>'editFormatter'),
            array('field'=>'operate','title'=>Chapter::getAttributeName('operate'),'align'=>'center','events'=>'window.operateEvents','formatter'=>'operateFormatter'),
        );

        $this->tableConfig = array('table'=>Chapter::shortTableName(),'url'=>$this->createRealUrl([$this->moduleName.'/chapter/list','cat_id'=>$cat_id]),'setFieldUrl'=>$this->createRealUrl(['doc/chapter/setfield']),'idField'=>Chapter::modelPrimaryKey(),'checkbox'=>1,'dropmenu'=>1,'tree'=>1,'parentIdField'=>'parent_id','treeShowField'=>'chapter_id','expand'=>true,'refresh'=>true);
        return $this->render('list',array('model'=>new Chapter(),'category'=>$category));

    }

    //添加
    public function actionAdd()
    {
        $cat_id = $this->getKeyId('cat_id');
        $category = Category::findOne($cat_id);
        check_record_exists($category);
        $chapterList = Chapter::find()->where("disabled=0 and cat_id=".$cat_id)->All();
        $datas = $this->serializeTreeData($chapterList,'chapter_id','parent_id','name');
        $parentStr = FormElements::getInstCls()->tree_select($datas,'',0,'Chapter[parent_id]',Yii::t('admin','as first level resource'),'',' class=\'form-select \' data-dselect-clearable=\'true\'');

        $model = new Chapter();
        if(Yii::$app->request->isAjax&&$model->load(Yii::$app->request->post())){
            $model->cat_id=$cat_id;
            $model->parent_id = intval($model->parent_id);
            if(!$model->validate())
            {
                $msgdata = ['error' => 1,'msg' => $model->returnFirstError()];
            }
            else
            {
                if($model->save())
                {
                    $msgdata = ['error' => 0,'msg' => '操作成功'];
                }
                else
                {
                    $msgdata = ['error' => 1,'msg' => '操作失败'];
                }

            }
            echo_json($msgdata);
        }

        return $this->renderAjax('add',array('model'=>$model,'parentStr'=>$parentStr));
    }

    //编辑
    public function actionEdit()
    {

        $chapter_id = $this->getKeyId('chapter_id');
        $model = Chapter::findOne($chapter_id);
        //父级章节
        $chapterList = Chapter::find()->where("disabled=0 and cat_id=".$model->cat_id)->All();
        $datas = $this->serializeTreeData($chapterList,'chapter_id','parent_id','name');
        $parentStr = FormElements::getInstCls()->tree_select($datas,'',$model->parent_id,'Chapter[parent_id]',Yii::t('admin','as first level resource'),'',' class=\'form-select \' data-dselect-clearable=\'true\'');
        if(Yii::$app->request->isAjax&&$model->load(Yii::$app->request->post())){
            $model->parent_id = intval($model->parent_id);
            if(!$model->validate())
            {
                $msgdata = ['error' => 1,'msg' => $model->returnFirstError()];
            }
            else
            {
                if($model->save())
                {
                    $msgdata = ['error' => 0,'msg' => '操作成功'];
                }
                else
                {
                    $msgdata = ['error' => 1,'msg' => '操作失败'];
                }

            }
            echo_json($msgdata);
        }
        return $this->renderAjax('edit',array('model'=>$model,'parentStr'=>$parentStr));
    }

    //删除
    public function actionDel()
    {
        $chapter_id = $this->getKeyId('chapter_id');
        $model = Chapter::findOne($chapter_id);
        check_record_exists($model);
        if($model->delete())
        {
            $msgdata = ['error' => 0,'msg' => '操作成功！'];
        }
        else
        {
            $msgdata = ['error' => 1,'msg' => '操作失败！'];
        }
        echo_json($msgdata);
    }

}

