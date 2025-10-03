<?php
namespace app\modules\ucenter\controllers\pc;
use yii\db\Query;
use app\common\controllers\UController;
use app\common\components\SiteUrl;
use app\common\components\FormElements;
use app\modules\cms\models\Category;
use app\modules\doc\models\Doc;
use app\modules\doc\models\DocData;
use app\modules\doc\models\DocReal;
use app\modules\doc\models\DocRealData;
use app\modules\doc\models\DocPaylog;
use app\modules\doc\models\DocAuditlog;
use app\modules\ucenter\models\UserCoinLog;
use app\modules\ucenter\models\UserMoneyLog;
use app\modules\ucenter\models\User;
use Yii;

class WriterController extends UController
{
    public function init()
    {
        parent::init();
        if(!empty($this->userInfo)&&!$this->userInfo['open_upload'])
        {
            $this->showMessage(array('class'=>'error','message'=>'您暂无创作权限','url'=>SiteUrl::home(),'time'=>2000),1);
        }
    }

    public function actionIndex()
    {
        $upage = SiteUrl::uHome($this->userInfo['user_id']);
        $timeList = getTimeList(1);
        //今日金币收益
        $todayCoinIncome = UserCoinLog::find()->where("user_id=".$this->userInfo['user_id']." and change_type=1 and field='coin_income' and (create_time>=".$timeList['dayStart']." and create_time<=".$timeList['dayEnd'].")")->sum('change_num');
        //今日现金收益
        $todayMoneyIncome = UserMoneyLog::find()->where("user_id=".$this->userInfo['user_id']." and change_type=1 and field='money' and (create_time>=".$timeList['dayStart']." and create_time<=".$timeList['dayEnd'].") and status=1")->sum('change_num');
        //今日邀请
        $todayInviteNum = User::find()->where("referer_id=".$this->userInfo['user_id']." and (register_time>=".$timeList['dayStart']." and register_time<=".$timeList['dayEnd'].")")->count();
        //共邀请
        $inviteNum = User::find()->where("referer_id=".$this->userInfo['user_id']."")->count();
        //最新上架
        $newDocList = DocReal::find()->where("user_id=".$this->userInfo['user_id']."")->orderBy(['create_time'=>SORT_DESC])->limit(10)->all();
        //最新出售
        $newPayList = DocPaylog::find()->where("doc_user_id=".$this->userInfo['user_id']."")->orderBy(['create_time'=>SORT_DESC])->limit(10)->all();


        return  $this->render('index',array('title'=>'创作中心 - '.Yii::$app->controller->module->baseconfig['brand'],'upage'=>$upage,'userInfo'=>$this->userInfo,'todayCoinIncome'=>$todayCoinIncome,'todayMoneyIncome'=>$todayMoneyIncome,'todayInviteNum'=>$todayInviteNum,'inviteNum'=>$inviteNum,'newDocList'=>$newDocList,'newPayList'=>$newPayList));
    }

    //我的上传
    public function actionMyupload()
    {
        if (Yii::$app->request->isAjax) {
            $query = Doc::find();
            $data = [];
            $initParams = ['is_delete'=>0,'user_id'=>$this->userInfo['user_id']];
            $params = Yii::$app->request->get('Doc',[]);
            if(!empty($params['cat_id'])){
                $params['cat_ids']=','.$params['cat_id'].',';
                unset($params['cat_id']);
            }
            $query = mergeParams($query,$params,$initParams);
            $countQuery = clone $query;
            //分页
            if(isset($_GET['limit'])){ $query->limit(intval($_GET['limit']));}
            if(isset($_GET['offset'])){ $query->offset(intval($_GET['offset']));}

            //排序
            if(isset($_GET['sort'])&&isset($_GET['sortOrder']))
            {
                $resultList = $query->orderBy([$_GET['sort']=>($_GET['sortOrder']=='asc'?SORT_ASC:SORT_DESC)])->all();
            }
            else
            {
                $resultList = $query->orderBy(['id'=>SORT_DESC])->all();
            }

            foreach($resultList as $result)
            {
                $ext = $result->ext?'.'.$result->ext:'';
                $iconImg = "<img class='icog' src='".$this->assetsUrl."/images/icon/s-".Doc::getExtImgName($result->ext).".png'>";
                $data[] = array(
                    'id'=>$result->id,
                    'title'=>"<a href='javascript:;' class='doctitle' title='".$result->title."'>".$iconImg.$result->title.$ext."</a>",
                    'ext'=>$result->ext,
                    'filesize'=>$result->filesize>0?sizecount($result->filesize):'',
                    'doc_type'=>$result->typeOptions($result->doc_type),
                    'cat_id'=>Category::getCatTitTree($result->cat_id),
                    'coin_price'=>$result->coin_price,
                    'point_price'=>$result->point_price,
                    'is_vip'=>$result->is_vip,
                    'vip_free'=>$result->vip_free,
                    'status'=>$result->status,
                    'status_txt'=>'<span class="badge badge-pill '.$this->_getStatusClass($result->status).'">'.$result->statusOptions($result->status).'</span>',
                    'trans_status'=>$result->trans_status,
                    'trans_status_txt'=>'<span class="badge badge-pill '.$this->_getTransferClass($result->trans_status).'">'.$result->transOptions($result->trans_status).'</span>',
                    'create_time'=>get_date($result->create_time,'Y-m-d H:i')
                );
            }
            $result = ["total"=>$countQuery->count(),"totalNotFiltered"=>$countQuery->count(),"rows"=>$data];
            echo_json($result);
        }

        $this->tableTitle = array(
            array('field'=>'id','checkbox'=>false,'formatter'=>'checkboxFormatter'),
            array('field'=>'title','title'=>Doc::getAttributeName('title'),'align'=>'center'),
            array('field'=>'coin_price','title'=>Yii::$app->controller->module->coinconfig['coin_name'].'价格','align'=>'center','sortable'=>true),
            //array('field'=>'ext','title'=>Doc::getAttributeName('ext'),'align'=>'center'),
            //array('field'=>'filesize','title'=>Doc::getAttributeName('filesize'),'align'=>'center'),
            array('field'=>'doc_type','title'=>Doc::getAttributeName('doc_type'),'align'=>'center'),
            //array('field'=>'cat_id','title'=>Doc::getAttributeName('cat_id'),'align'=>'center'),
            array('field'=>'is_vip','title'=>Doc::getAttributeName('is_vip'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'vip_free','title'=>Doc::getAttributeName('vip_free'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'status_txt','title'=>Doc::getAttributeName('status'),'align'=>'center'),
            array('field'=>'trans_status_txt','title'=>Doc::getAttributeName('trans_status'),'align'=>'center'),
            array('field'=>'create_time','title'=>Doc::getAttributeName('create_time'),'align'=>'center','sortable'=>true),
            array('field'=>'operate','title'=>Doc::getAttributeName('operate'),'align'=>'center','events'=>'window.operateEvents','formatter'=>'operateFormatter'),
        );
        $this->tableConfig = array('table'=>Doc::shortTableName(),'url'=>$this->createRealUrl(['ucenter/writer/myupload']),'setFieldUrl'=>$this->createRealUrl(['ucenter/writer/setfield']),'idField'=>Doc::modelPrimaryKey(),'checkbox'=>1,'dropmenu'=>1,'pagination'=>true,'pagesize'=>20,'refresh'=>true,'fixed'=>count($this->tableTitle)>10?true:false,'fixedNum'=>3,'fixedRightNumber'=>1);
        Yii::$app->controller->operTableMenu = [
            ['name'=>'预览','module'=>'ucenter','controller'=>'writer','action'=>'previewdraft','icon_class'=>'mdi mdi-file-eye text-info','menu_type'=>14,'show_function'=>'row.trans_status==1'],
            ['name'=>'删除','url'=>API_URL.'writer/deldraftdoc','icon_class'=>'mdi mdi-trash-can text-danger','menu_type'=>15,'api'=>true],
        ];
        Yii::$app->controller->topLeftTableMenu = [
            ['name'=>'刷新','icon_class'=>'bx bx-revision','btn_class'=>'secondary','menu_type'=>10],
            ['name'=>'批量删除','icon_class'=>'bx bx-trash','btn_class'=>'secondary','menu_type'=>4,'url'=>API_URL.'writer/deldraftdoc','api'=>true],
        ];

        //序列化栏目数据
        $categoryList = Category::find()->where("disabled=0 and content_model_id=".Yii::$app->controller->module->docconfig['content_model_id'])->All();
        $datas = $this->serializeTreeData($categoryList,'cat_id','parent_id','cat_name');
        $catStr = FormElements::getInstCls()->tree_select($datas,'',0,'Doc[cat_id]','请选择栏目','',' class=\'form-select \' data-dselect-clearable=\'true\'');

        return  $this->render('myupload',array('title'=>'最新上传 - '.Yii::$app->controller->module->baseconfig['brand'],'model'=>new Doc(),'catStr'=>$catStr));
    }

    //预览草稿
    public function actionPreviewdraft()
    {
        $id = $this->getKeyId();
        $model = Doc::findOne($id);
        check_record_exists($model);
        $modelData = DocData::findOne($id);
        check_record_exists($modelData);
        $this->checkRights($this->userInfo['user_id'],$model);
        $imgcode = string2array($modelData->imgcode);
        $h5code = string2array($modelData->h5code);
        $file = getFileUrl($modelData->file);
        $content = $modelData->content;
        $packfiles = string2array($modelData->packfiles);
        $auditLogList = DocAuditlog::find()->where('doc_id='.$id)->orderBy(['create_time'=>SORT_ASC])->All();
        if($model->doc_type==2)
        {
            $ids = explode(",",$modelData->docs);
            $docList = DocReal::findAll($ids);
            if(is_array($docList))foreach($docList as $v)
            {
                $colfiles[] = $v['title'].'.'.$v['ext'];
            }
        }
        return $this->renderAjax('previewdraft',array('model'=>$model,'modelData'=>$modelData,'imgcode'=>$imgcode,'h5code'=>$h5code,'file'=>$file,'content'=>$content,'auditLogList'=>$auditLogList,'packfiles'=>$packfiles,'colfiles'=>$colfiles));

    }


    //我的文档
    public function actionMydoc()
    {

        if (Yii::$app->request->isAjax) {
            $query = DocReal::find();
            $data = [];
            $initParams = ['is_delete'=>0,'user_id'=>$this->userInfo['user_id']];
            $params = Yii::$app->request->get('DocReal',[]);
            if(!empty($params['cat_id'])){
                $params['cat_ids']=','.$params['cat_id'].',';
                unset($params['cat_id']);
            }
            $query = mergeParams($query,$params,$initParams);
            $countQuery = clone $query;
            //分页
            if(isset($_GET['limit'])){ $query->limit(intval($_GET['limit']));}
            if(isset($_GET['offset'])){ $query->offset(intval($_GET['offset']));}

            //排序
            if(isset($_GET['sort'])&&isset($_GET['sortOrder']))
            {
                $resultList = $query->orderBy([$_GET['sort']=>($_GET['sortOrder']=='asc'?SORT_ASC:SORT_DESC)])->all();
            }
            else
            {
                $resultList = $query->orderBy(['id'=>SORT_DESC])->all();
            }

            foreach($resultList as $result)
            {
                $ext = $result->ext?'.'.$result->ext:'';
                $iconImg = "<img class='icog' src='".$this->assetsUrl."/images/icon/s-".DocReal::getExtImgName($result->ext).".png'>";
                $data[] = array(
                    'id'=>$result->id,
                    'title'=>"<a href='".getDocLink($result)."' target='_blank' class='doctitle' title='".$result->title."'>".$iconImg.$result->title.$ext."</a>",
                    'ext'=>$result->ext,
                    'filesize'=>$result->filesize>0?sizecount($result->filesize):'',
                    'doc_type_real'=>$result->doc_type,
                    'doc_type'=>$result->typeOptions($result->doc_type),
                    'cat_id'=>Category::getCatTitTree($result->cat_id),
                    'coin_price'=>$result->coin_price,
                    'point_price'=>$result->point_price,
                    'views'=>$result->views,
                    'favors'=>$result->favors,
                    'digs'=>$result->digs,
                    'comments'=>$result->comments,
                    'downs'=>$result->downs,
                    'sales'=>$result->sales,
                    'shares'=>$result->shares,
                    'is_vip'=>$result->is_vip,
                    'vip_free'=>$result->vip_free,
                    'is_original'=>$result->is_original,
                    'status'=>$result->status,
                    'status_txt'=>'<span class="badge badge-pill '.$this->_getStatusClass($result->status).'">'.$result->statusOptions($result->status).'</span>',

                    'create_time'=>get_date($result->create_time,'Y-m-d H:i')
                );
            }
            $result = ["total"=>$countQuery->count(),"totalNotFiltered"=>$countQuery->count(),"rows"=>$data];
            echo_json($result);
        }

        $this->tableTitle = array(
            array('field'=>'id','checkbox'=>false,'formatter'=>'checkboxFormatter'),
            array('field'=>'title','title'=>DocReal::getAttributeName('title'),'align'=>'left','class'=>'col-md-5'),
            array('field'=>'coin_price','title'=>Yii::$app->controller->module->coinconfig['coin_name'].'价格','align'=>'center','sortable'=>true),
            //array('field'=>'filesize','title'=>DocReal::getAttributeName('filesize'),'align'=>'center'),
            array('field'=>'doc_type','title'=>DocReal::getAttributeName('doc_type'),'align'=>'center'),
            //array('field'=>'cat_id','title'=>DocReal::getAttributeName('cat_id'),'align'=>'center'),
           // array('field'=>'coin_price','title'=>DocReal::getAttributeName('coin_price'),'align'=>'center','sortable'=>true),
            //array('field'=>'views','title'=>DocReal::getAttributeName('views'),'align'=>'center','sortable'=>true),
            //array('field'=>'favors','title'=>DocReal::getAttributeName('favors'),'align'=>'center','sortable'=>true),
            array('field'=>'downs','title'=>DocReal::getAttributeName('downs'),'align'=>'center','sortable'=>true),
            array('field'=>'sales','title'=>DocReal::getAttributeName('sales'),'align'=>'center','sortable'=>true),
            array('field'=>'is_vip','title'=>DocReal::getAttributeName('is_vip'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'vip_free','title'=>DocReal::getAttributeName('vip_free'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'is_original','title'=>DocReal::getAttributeName('is_original'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'status_txt','title'=>DocReal::getAttributeName('status'),'align'=>'center'),
           // array('field'=>'create_time','title'=>DocReal::getAttributeName('create_time'),'align'=>'center','sortable'=>true),
            array('field'=>'operate','title'=>DocReal::getAttributeName('operate'),'align'=>'center','events'=>'window.operateEvents','formatter'=>'operateFormatter'),
        );

        $this->tableConfig = array('table'=>DocReal::shortTableName(),'url'=>$this->createRealUrl(['ucenter/writer/mydoc']),'setFieldUrl'=>$this->createRealUrl(['ucenter/writer/setfield']),'idField'=>DocReal::modelPrimaryKey(),'checkbox'=>1,'dropmenu'=>1,'pagination'=>true,'pagesize'=>20,'refresh'=>true,'fixed'=>count($this->tableTitle)>10?true:false,'fixedNum'=>3,'fixedRightNumber'=>1);

        Yii::$app->controller->operTableMenu = [
            ['name'=>'预览','module'=>'ucenter','controller'=>'writer','action'=>'previewdoc','icon_class'=>'mdi mdi-file-eye text-info','menu_type'=>14],
            ['name'=>'编辑','module'=>'ucenter','controller'=>'writer','action'=>'editdoc','pop_large'=>1,'icon_class'=>'mdi mdi-pencil text-success','menu_type'=>11,'api'=>true,'show_function'=>'row.doc_type_real!=2'],
            ['name'=>'编辑','module'=>'ucenter','controller'=>'uploader','action'=>'collect','pop_large'=>1,'icon_class'=>'mdi mdi-pencil text-success','menu_type'=>2,'api'=>false,'show_function'=>'row.doc_type_real==2'],
            ['name'=>'删除','url'=>API_URL.'writer/deldoc','icon_class'=>'mdi mdi-trash-can text-danger','menu_type'=>15,'api'=>true],
        ];

        Yii::$app->controller->topLeftTableMenu = [
            ['name'=>'刷新','icon_class'=>'bx bx-revision','btn_class'=>'secondary','menu_type'=>10],
            ['name'=>'批量删除','icon_class'=>'bx bx-trash','btn_class'=>'secondary','menu_type'=>4,'url'=>API_URL.'writer/deldoc','api'=>true],

        ];

        Yii::$app->controller->topRightTableMenu = [
            ['name'=>'批量设置','icon_class'=>'bx bx-cog','btn_class'=>'primary','menu_type'=>5,'module'=>'ucenter','controller'=>'writer','action'=>'multisetdoc'],
            ['name'=>'批量改价','icon_class'=>'bx bx-dollar ','btn_class'=>'primary','menu_type'=>5,'module'=>'ucenter','controller'=>'writer','action'=>'setdocprice'],
        ];


        //序列化栏目数据
        $categoryList = Category::find()->where("disabled=0 and content_model_id=".Yii::$app->controller->module->docconfig['content_model_id'])->All();
        $datas = $this->serializeTreeData($categoryList,'cat_id','parent_id','cat_name');
        $catStr = FormElements::getInstCls()->tree_select($datas,'',0,'DocReal[cat_id]','请选择栏目','',' class=\'form-select \' data-dselect-clearable=\'true\'');
        return  $this->render('mydoc',array('title'=>'管理'.Yii::$app->controller->module->docconfig['docname'].' - '.Yii::$app->controller->module->baseconfig['brand'],'model'=>new DocReal(),'catStr'=>$catStr));
    }

    //预览内容
    public function actionPreviewdoc()
    {
        $id = $this->getKeyId();
        $model = DocReal::findOne($id);
        check_record_exists($model);
        $modelData = DocRealData::findOne($id);
        check_record_exists($modelData);
        $this->checkRights($this->userInfo['user_id'],$model);
        $imgcode = string2array($modelData->imgcode);
        $h5code = string2array($modelData->h5code);
        $file = getFileUrl(sys_auth($modelData->file,'DECODE',$modelData->hash));
        $content = $modelData->content;
        $packfiles = string2array($modelData->packfiles);
        $auditLogList = DocAuditlog::find()->where('doc_real_id='.$id)->orderBy(['create_time'=>SORT_ASC])->All();
        if($model->doc_type==2)
        {
            $ids = explode(",",$modelData->docs);
            $docList = DocReal::findAll($ids);
            if(is_array($docList))foreach($docList as $v)
            {
                $colfiles[] = $v['title'].'.'.$v['ext'];
            }
        }
        return $this->renderAjax('preview',array('model'=>$model,'modelData'=>$modelData,'imgcode'=>$imgcode,'h5code'=>$h5code,'file'=>$file,'content'=>$content,'auditLogList'=>$auditLogList,'packfiles'=>$packfiles,'colfiles'=>$colfiles));
    }

    //编辑文档
    public function actionEditdoc()
    {
        $id = $this->getKeyId();
        $model = DocReal::findOne($id);
        check_record_exists($model);
        $this->checkRights($this->userInfo['user_id'],$model);
        if(Yii::$app->request->isAjax&&$model->load(Yii::$app->request->post())){
            $post = Yii::$app->request->post();
            $model->vip_free = $post['DocReal']['vip_free']?$post['DocReal']['vip_free']:0;
            $model->is_vip = $post['DocReal']['is_vip']?$post['DocReal']['is_vip']:0;
            $model->is_original = $post['DocReal']['is_original']?$post['DocReal']['is_original']:0;
            if(!$model->validate())
            {
                $msgdata = ['error' => 1,'msg' => $model->returnFirstError()];
            }
            else
            {
                if($model->save())
                {
                    if($model->tags)refreshTag($model->tags,$model->shortTableName(),$model->id,$model->user_id);
                    $msgdata = ['error' => 0,'msg' => '操作成功'];
                }
                else
                {
                    $msgdata = ['error' => 1,'msg' => '操作失败'];
                }
            }
            echo_json($msgdata);
        }
        return $this->renderAjax('editdoc',array('model'=>$model));
    }

    //批量设置文档
    public function actionMultisetdoc()
    {
        if(Yii::$app->request->isAjax&&Yii::$app->request->post()){
            $ids = Yii::$app->request->post('ids');
            if(!empty($ids))
            {
                $post = Yii::$app->request->post();
                $fieldname = $post['fieldname'];
                $open = $post['open']?1:0;
                if(empty($fieldname))
                {
                    $msgdata = ['error' => 1,'msg' => '请选择设置项'];
                }
                else
                {
                    if($fieldname=='is_free')
                    {
                        DocReal::updateAll([$fieldname=>$open,'coin_price'=>0,'is_vip'=>0,'vip_free'=>0], ['in', 'id',explode(",",$ids)]);
                    }
                    else
                    {
                        DocReal::updateAll([$fieldname=>$open], ['in', 'id',explode(",",$ids)]);
                    }

                    $msgdata = ['error' => 0,'msg' => '操作成功'];
                }

            }
            else
            {
                $msgdata = ['error' => 1,'msg' => '请选择内容'];
            }
            echo_json($msgdata);
        }
        $model = new DocReal();
        return $this->renderAjax('multisetdoc',array('model'=>$model));
    }

    //批量设置文档价格
    public function actionSetdocprice()
    {
        if(Yii::$app->request->isAjax&&Yii::$app->request->post()){
            $ids = Yii::$app->request->post('ids');
            if(!empty($ids))
            {
                $post = Yii::$app->request->post();
                $coin_price = $post['coin_price'];
                DocReal::updateAll(['coin_price'=>$coin_price], ['in', 'id',explode(",",$ids)]);
                $msgdata = ['error' => 0,'msg' => '操作成功'];
            }
            else
            {
                $msgdata = ['error' => 1,'msg' => '请选择内容'];
            }
            echo_json($msgdata);
        }
        $model = new DocReal();
        return $this->renderAjax('multisetdocprice',array('model'=>$model));
    }

    private function _getTransferClass($status)
    {
        switch($status){
            case 0:
                return 'badge-soft-secondary';
                break;
            case 1:
                return 'badge-soft-success';
                break;
            case 88:
                return 'badge-soft-danger';
                break;
            case 99:
                return 'badge-soft-warning';
                break;
            default:
                return 'badge-soft-secondary';
        }

    }

    private function _getStatusClass($status)
    {
        switch($status){
            case 0:
                return 'badge-soft-success';
                break;
            case 1:
                return 'badge-soft-success';
                break;
            default:
                return 'badge-soft-danger';
        }

    }


    //最新出售
    public function actionMysales()
    {
        $this->breadcrumbs[] =  ['label' => '最新出售','url' =>SiteUrl::mysales()];
        if (Yii::$app->request->isAjax) {
            $data = [];
            $subQuery = DocPaylog::find()
                ->where(['doc_user_id' => $this->userInfo['user_id']]);
            $query = (new Query())
                ->from(['paylog' => $subQuery]) // 在这里使用了子查询
                ->leftJoin(['doc' => DocReal::tableName()], 'paylog.doc_id = doc.id')
                ->select('paylog.*,doc.title,doc.doc_type,doc.ext,doc.id as data_id');
            $params = Yii::$app->request->get('DocReal',[]);
            $query = mergeParams($query,$params);
            $countQuery = clone $query;
            //分页
            if(isset($_GET['limit'])){ $query->limit(intval($_GET['limit']));}
            if(isset($_GET['offset'])){ $query->offset(intval($_GET['offset']));}
            //排序
            if(isset($_GET['sort'])&&isset($_GET['sortOrder']))
            {
                $resultList = $query->orderBy([$_GET['sort']=>($_GET['sortOrder']=='asc'?SORT_ASC:SORT_DESC)])->all();
            }
            else
            {
                $resultList = $query->orderBy(['create_time'=>SORT_DESC])->all();
            }

            foreach($resultList as $result)
            {
                $result['table_name'] = 'doc_real';
                $url = getContentLink($result);
                $ext = $result['ext']?'.'.$result['ext']:'';
                $iconImg = "<img class='icog' src='".$this->assetsUrl."/images/icon/s-".DocReal::getExtImgName($result['ext']).".png'>";
                $data[] = array('log_id'=>$result['log_id'],'title'=>"<a href='".$url."' target='_blank'>".$iconImg.$result['title'].$ext."</a>",'coin_num'=>$result['coin_num'].Yii::$app->controller->module->coinconfig['coin_name'],'doc_type'=>DocReal::typeOptions($result['doc_type']),'ext'=>$result['ext'],'create_time'=>get_date($result['create_time'],'Y-m-d H:i'));
            }
            $result = ["total"=>$countQuery->count(),"totalNotFiltered"=>$countQuery->count(),"rows"=>$data];
            echo_json($result);
        }
        $this->tableTitle = array(
            array('field'=>'title','title'=>'标题','align'=>'left','class'=>'col-md-8'),
            array('field'=>'coin_num','title'=>'售价','align'=>'center','class'=>'col-md-1'),
            array('field'=>'doc_type','title'=>'类型','align'=>'center','class'=>'col-md-1'),
            array('field'=>'create_time','title'=>'售出时间','align'=>'center','sortable'=>true,'class'=>'col-md-2'),
        );
        $this->tableConfig = array('table'=>DocPaylog::shortTableName(),'url'=>$this->createRealUrl(['ucenter/writer/mysales']),'setFieldUrl'=>$this->createRealUrl(['ucenter/writer/setfield']),'idField'=>DocPaylog::modelPrimaryKey(),'checkbox'=>0,'dropmenu'=>1,'pagination'=>true,'pagesize'=>20,'refresh'=>true);
        return $this->render('mysales',array('model'=>new DocReal(),'title'=>'我的下载 - '.Yii::$app->controller->module->baseconfig['brand']));

    }


}
