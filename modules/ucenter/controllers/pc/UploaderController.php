<?php
namespace app\modules\ucenter\controllers\pc;
use app\common\controllers\UController;
use app\common\components\SiteUrl;
use app\common\helpers\Identify;
use app\modules\cms\models\Page;
use app\modules\doc\models\Doc;
use app\modules\doc\models\DocData;
use app\modules\doc\models\DocReal;
use app\modules\doc\models\DocRealData;
use app\modules\ucenter\models\UserNum;
use yii\data\Pagination;
use Yii;

class UploaderController extends UController
{
    public $pageList;
    public $pubagreements;
    public function init()
    {
        parent::init();
        $this->layout = 'uploader';
        $docConfigResult = \app\modules\admin\models\Config::find()->where("name='doc'")->one();
        $docConfig = string2array($docConfigResult['value']);
        if(!empty($this->userInfo)&&!$this->userInfo['open_upload']&&$docConfig['certuser_upload'])
        {
            $this->showMessage(array('class'=>'error','message'=>'您暂无上传权限，请进行实名认证','url'=>SiteUrl::certindex(),'time'=>2000),1);
        }
        $this->pubagreements = Page::findOne(getSysconfigValue('uploaddoc_agreements_cat_id'));
    }

    public function actionSingle()
    {

        $model = new Doc();
        $modelData = new DocData();
        $init_limit_day = $upload_limit_day = $this->userInfo['group_rights']['doc_uploadnum_day'];
        $userNum = UserNum::find()->where("user_id=".$this->userInfo['user_id']." and date='".get_date(TIMESTAMP,'Y-m-d')."'")->one();
        if(!empty($userNum))
        {
            $upload_limit_day = $upload_limit_day-$userNum->doc_uploadnum;
        }
        $max_price = $this->userInfo['group_rights']['doc_max_price'];
        $this->breadcrumbs[] =  ['label' => '上传'.Yii::$app->controller->module->docconfig['docname'],'url' =>SiteUrl::upload()];
        //文件格式
        $fileTypeList = explode("|",Yii::$app->controller->module->attconfig['file_type']);
        asort($fileTypeList);
        return  $this->render('single',array('title'=>'上传'.Yii::$app->controller->module->docconfig['docname'].' - '.Yii::$app->controller->module->baseconfig['brand'],'init_limit_day'=>$init_limit_day,'upload_limit_day'=>$upload_limit_day,'max_price'=>$max_price,'model'=>$model,'modelData'=>$modelData,'fileTypeList'=>$fileTypeList));
    }

    //上传合辑
    public function actionCollect()
    {

        $id = Yii::$app->request->get('id',0);
        $selectedDoc = [];
        if($id==0)
        {
            $model = new Doc();
            $modelData = new DocData();
        }
        else
        {
            //编辑合辑(仅可以修改审核后的内容)
            $model =  DocReal::findOne($id);
            $modelData = DocRealData::findOne($id);
            if($model->user_id!=$this->userInfo['user_id'])
            {
                $this->showMessage(array('class'=>'danger','message'=>'非法操作'),1);
            }
            $selectedDocInfo = DocReal::findAll(explode(",",$modelData->docs));
            if(is_array($selectedDocInfo))foreach($selectedDocInfo as $unitDoc)
            {
                $selectedDoc[] = $unitDoc['id'];
            }
        }

        $pageSize = 1000;//每页显示数量
        //穿梭框的搜索请求
        if (Yii::$app->request->isAjax) {
            $keyword = Yii::$app->request->get('keyword');
            $ids = Yii::$app->request->get('ids');
            if($this->userInfo['group_rights']['doc_fullsearch']==1)
            {
                if(!empty($ids))
                {
                    $myDocList = DocReal::find()->where('doc_type=1 and title like "%'.$keyword.'%" and status=1 and is_delete=0')->select(['id','title','ext'])->asArray()->limit($pageSize)->orderBy(['id'=>SORT_DESC])->all();
                    $myDocList1 = DocReal::find()->where('doc_type=1 and id in('.$ids.') and status=1 and is_delete=0')->select(['id','title','ext'])->asArray()->limit($pageSize)->orderBy(['id'=>SORT_DESC])->all();
                    $myDocList = array_merge($myDocList,$myDocList1);
                }
                else
                {
                    $myDocList = DocReal::find()->where('doc_type=1 and title like "%'.$keyword.'%"  and status=1 and is_delete=0')->select(['id','title','ext'])->asArray()->limit($pageSize)->orderBy(['id'=>SORT_DESC])->all();
                }


            }
            else
            {
                if(!empty($ids))
                {
                    $myDocList = DocReal::find()->where('user_id='.$this->userInfo['user_id'].' and doc_type=1 and title like "%'.$keyword.'%"  and status=1 and is_delete=0')->select(['id','title','ext'])->asArray()->limit($pageSize)->orderBy(['id'=>SORT_DESC])->all();

                    $myDocList1 = DocReal::find()->where('user_id='.$this->userInfo['user_id'].' and doc_type=1 and id in('.$ids.') and status=1 and is_delete=0')->select(['id','title','ext'])->asArray()->limit($pageSize)->orderBy(['id'=>SORT_DESC])->all();
                    $myDocList = array_merge($myDocList,$myDocList1);


                }
                else
                {
                    $myDocList = DocReal::find()->where('user_id='.$this->userInfo['user_id'].' and doc_type=1 and title like "%'.$keyword.'%" and status=1 and is_delete=0')->select(['id','title','ext'])->asArray()->limit($pageSize)->orderBy(['id'=>SORT_DESC])->all();
                }


            }
            $forSelectData = [];
            if(is_array($myDocList))foreach($myDocList as $unitDoc)
            {
                $forSelectData[] = array('value'=>$unitDoc['id'],'title'=>$unitDoc['title'].'.'.$unitDoc['ext']);
            }

            $result =  [
                'error' => 0,
                'msg' => '操作成功',
                'data'=>['forSelectData'=>$forSelectData]
            ];
            echo_json($result);
        }




        //待选文档
        if($this->userInfo['group_rights']['doc_fullsearch']==1)
        {
            $myDocList = DocReal::find()->where('doc_type=1 and status=1 and is_delete=0')->select(['id','title','ext'])->asArray()->limit($pageSize)->orderBy(['id'=>SORT_DESC])->all();
            $docNum = DocReal::find()->where('doc_type=1 and status=1 and is_delete=0')->count();
        }
        else
        {
            $myDocList = DocReal::find()->where('user_id='.$this->userInfo['user_id'].' and doc_type=1 and status=1 and is_delete=0')->select(['id','title','ext'])->asArray()->limit($pageSize)->orderBy(['id'=>SORT_DESC])->all();
            $docNum = DocReal::find()->where('user_id='.$this->userInfo['user_id'].' and doc_type=1 and status=1 and is_delete=0')->count();
        }

        if(!empty($id)&&!empty($selectedDoc))
        {
          /*  $myDocList1 = DocReal::find()->where('doc_type=1 and status=1 and is_delete=0 and id in('.join(",",$selectedDoc).')')->select(['id','title','ext'])->asArray()->limit($pageSize)->orderBy(['id'=>SORT_DESC])->all();
            $myDocList = array_merge($myDocList,$myDocList1);*/

        }
        $forSelectData = [];
        if(is_array($myDocList))foreach($myDocList as $unitDoc)
        {
            $forSelectData[] = array('value'=>$unitDoc['id'],'title'=>$unitDoc['title'].'.'.$unitDoc['ext']);
        }

        //数量和价格限制信息
        $init_limit_day = $upload_limit_day = $this->userInfo['group_rights']['doc_uploadnum_day'];
        $userNum = UserNum::find()->where("user_id=".$this->userInfo['user_id']." and date='".get_date(TIMESTAMP,'Y-m-d')."'")->one();
        if(!empty($userNum))
        {
            $upload_limit_day = $upload_limit_day-$userNum->doc_uploadnum;
        }
        $max_price = $this->userInfo['group_rights']['doc_max_price'];
        $this->breadcrumbs[] =  ['label' => '上传'.Yii::$app->controller->module->docconfig['colname'],'url' =>SiteUrl::uploadcol()];

        //文件格式
        $fileTypeList = explode("|",Yii::$app->controller->module->attconfig['file_type']);
        asort($fileTypeList);
        $pages = new Pagination([
            'totalCount' => $docNum,
            'pageSize'   => $pageSize,
            'defaultPageSize' => $pageSize //添加默认
        ]);
        $currentPage = Yii::$app->request->get('page',1);
        return  $this->render('collect',array('title'=>'上传'.Yii::$app->controller->module->docconfig['colname'].' - '.Yii::$app->controller->module->baseconfig['brand'],'init_limit_day'=>$init_limit_day,'upload_limit_day'=>$upload_limit_day,'max_price'=>$max_price,'model'=>$model,'modelData'=>$modelData,'selectedDoc'=>$selectedDoc,'forSelectData'=>$forSelectData,'docNum'=>$docNum,'id'=>$id,'fileTypeList'=>$fileTypeList,'count'=>$pages->totalCount,'pageCount'=>$pages->getPageCount(),'currentPage'=>$currentPage,'pageSize'=>$pages->pageSize));

    }

    //发布资源
    public function actionSource()
    {
        if(!$this->userInfo['group_rights']['doc_upload_source'])
        {
            $this->showMessage(array('class'=>'error','message'=>'您暂无上传权限','url'=>SiteUrl::ucenter(),'time'=>2000),1);
        }
        $id = Yii::$app->request->get('id',0);
        if($id==0)
        {
            $model = new Doc();
            $modelData = new DocData();
        }
        else
        {
            //编辑合辑(仅可以修改审核后的内容)
            $model =  DocReal::findOne($id);
            $modelData = DocRealData::findOne($id);
            if($model->user_id!=$this->userInfo['user_id'])
            {
                $this->showMessage(array('class'=>'danger','message'=>'非法操作'),1);
            }
        }

        //数量和价格限制信息
        $init_limit_day = $upload_limit_day = $this->userInfo['group_rights']['doc_uploadnum_day'];
        $userNum = UserNum::find()->where("user_id=".$this->userInfo['user_id']." and date='".get_date(TIMESTAMP,'Y-m-d')."'")->one();
        if(!empty($userNum))
        {
            $upload_limit_day = $upload_limit_day-$userNum->doc_uploadnum;
        }
        $max_price = $this->userInfo['group_rights']['doc_max_price'];
        $this->breadcrumbs[] =  ['label' => '发布资源','url' =>SiteUrl::uploadsource()];
        //文件格式
        $fileTypeList = explode("|",Yii::$app->controller->module->attconfig['file_type']);
        asort($fileTypeList);
        return  $this->render('source',array('title'=>'发布资源 - '.Yii::$app->controller->module->baseconfig['brand'],'init_limit_day'=>$init_limit_day,'upload_limit_day'=>$upload_limit_day,'max_price'=>$max_price,'model'=>$model,'modelData'=>$modelData,'id'=>$id,'fileTypeList'=>$fileTypeList));
    }

    //批量上传
    public function actionMulti()
    {

        if(!$this->userInfo['group_rights']['doc_multiupload'])
        {
            $this->showMessage(array('class'=>'error','message'=>'您暂无上传权限','url'=>SiteUrl::ucenter(),'time'=>2000),1);
        }
        $categoryList = Yii::$app->getModule('doc')->categoryList;
        //上传常见问题
        $this->pageList = [];
        $faqCatId = getSysconfigValue('doc_faq_cat_id');
        if($faqCatId)
        {
            $pageCat = Yii::$app->controller->module->allCategorys[$faqCatId];
            $pageCatIdList = array_slice(explode(",",$pageCat['arr_child_ids']),1,4);
            $this->pageList = Page::findAll($pageCatIdList);
        }

        //数量和价格限制信息
        $init_limit_day = $upload_limit_day = $this->userInfo['group_rights']['doc_uploadnum_day'];
        $userNum = UserNum::find()->where("user_id=".$this->userInfo['user_id']." and date='".get_date(TIMESTAMP,'Y-m-d')."'")->one();
        if(!empty($userNum))
        {
            $upload_limit_day = $upload_limit_day-$userNum->doc_uploadnum;
        }
        $max_price = $this->userInfo['group_rights']['doc_max_price'];
        $this->breadcrumbs[] =  ['label' => '批量上传','url' =>SiteUrl::multiupload()];
        //文件格式
        $fileTypeList = explode("|",Yii::$app->controller->module->attconfig['file_type']);
        if(is_array($fileTypeList))foreach($fileTypeList as $k=>$v)
        {
            if(in_array($v,['zip','rar','mp3','mp4']))unset($fileTypeList[$k]);
        }
        asort($fileTypeList);
        return  $this->render('multi',array('title'=>'批量上传 - '.Yii::$app->controller->module->baseconfig['brand'],'init_limit_day'=>$init_limit_day,'upload_limit_day'=>$upload_limit_day,'max_price'=>$max_price,'categoryList'=>$categoryList,'fileTypeList'=>$fileTypeList));

    }



}
