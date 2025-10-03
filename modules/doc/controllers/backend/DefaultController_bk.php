<?php
namespace app\modules\doc\controllers\backend;
use app\common\components\FormElements;
use app\common\controllers\BController;
use app\models\TagData;
use app\models\Tag;
use app\modules\admin\models\AttachmentIndex;
use app\modules\admin\models\Attachment;
use app\modules\admin\models\AttachmentTrash;
use app\modules\admin\models\Config;
use app\modules\cms\models\Category;
use app\modules\doc\models\Doc;
use app\modules\doc\models\DocData;
use app\modules\doc\models\DocReal;
use app\modules\doc\models\DocAuditlog;
use app\modules\doc\models\DocRealData;
use app\modules\doc\models\DocPackfile;
use app\modules\doc\models\DocCol;
use Yii;
class DefaultController_bk extends BController
{
    public $layout = 'main';
    public function actionInit()
    {
        parent::init();

    }
    public function actionConfig()
    {

        $configModel = Config::find()->where("name='doc'")->limit(1)->one();
        check_record_exists($configModel);
        $config = string2array($configModel->value);
        if(Yii::$app->request->post()){
            $post = Yii::$app->request->post();
            $post['doc']['fucktime'] = $post['doc']['fucktime']?$post['doc']['fucktime']:0;
            $post['doc']['readnew'] = $post['doc']['readnew']?$post['doc']['readnew']:0;
            $post['doc']['vipicon'] = $post['doc']['vipicon']?$post['doc']['vipicon']:0;
            $post['doc']['logindown'] = $post['doc']['logindown']?$post['doc']['logindown']:0;
            $post['doc']['loginvip'] = $post['doc']['loginvip']?$post['doc']['loginvip']:0;
            $post['doc']['hidecoin'] = $post['doc']['hidecoin']?$post['doc']['hidecoin']:0;
            $post['doc']['hidedowns'] = $post['doc']['hidedowns']?$post['doc']['hidedowns']:0;
            $post['doc']['hidestars'] = $post['doc']['hidestars']?$post['doc']['hidestars']:0;
            $post['doc']['hiderightblock'] = $post['doc']['hiderightblock']?$post['doc']['hiderightblock']:0;
            $post['doc']['hiderecwriter'] = $post['doc']['hiderecwriter']?$post['doc']['hiderecwriter']:0;
            $post['doc']['hideownernick'] = $post['doc']['hideownernick']?$post['doc']['hideownernick']:0;
            $post['doc']['hideownerblock'] = $post['doc']['hideownerblock']?$post['doc']['hideownerblock']:0;
            $post['doc']['hidevipad'] = $post['doc']['hidevipad']?$post['doc']['hidevipad']:0;
            $post['doc']['hiderel'] = $post['doc']['hiderel']?$post['doc']['hiderel']:0;
            $post['doc']['simplerel'] = $post['doc']['simplerel']?$post['doc']['simplerel']:0;
            $post['doc']['hiderec'] = $post['doc']['hiderec']?$post['doc']['hiderec']:0;
            $post['doc']['freebyscan'] = $post['doc']['freebyscan']?$post['doc']['freebyscan']:0;
            $post['doc']['freebyaccount'] = $post['doc']['freebyaccount']?$post['doc']['freebyaccount']:0;
            $post['doc']['forbidden_upload'] = $post['doc']['forbidden_upload']?$post['doc']['forbidden_upload']:0;
            $post['doc']['forbidden_title'] = $post['doc']['forbidden_title']?$post['doc']['forbidden_title']:0;
            $post['doc']['forbidden_content'] = $post['doc']['forbidden_content']?$post['doc']['forbidden_content']:0;
            $post['doc']['certuser_upload'] = $post['doc']['certuser_upload']?$post['doc']['certuser_upload']:0;
            $post['doc']['mobzoom'] = $post['doc']['mobzoom']?$post['doc']['mobzoom']:0;
            $post['doc']['iconthumb'] = $post['doc']['iconthumb']?$post['doc']['iconthumb']:0;
            $post['doc']['forbidden_copy'] = $post['doc']['forbidden_copy']?$post['doc']['forbidden_copy']:0;
            $post['doc']['comment'] = $post['doc']['comment']?$post['doc']['comment']:0;
            $post['doc']['paperdoc'] = $post['doc']['paperdoc']?$post['doc']['paperdoc']:0;
            $configModel->value = array2string($post['doc']);
            if($configModel->save())
            {
                $config = $post['doc'];
                Yii::$app->session->setFlash('success','操作成功');
            }
        }
        return $this->render('config',array('config'=>$config));
    }

    //转换配置
    public function actionTransferconfig()
    {
        $configModel = Config::find()->where("name='transfer'")->limit(1)->one();
        check_record_exists($configModel);
        $config = string2array($configModel->value);
        if(Yii::$app->request->post()){
            $post = Yii::$app->request->post();
            $post['transfer']['cloud'] = $post['transfer']['cloud']?$post['transfer']['cloud']:0;
            $post['transfer']['pptimg'] = $post['transfer']['pptimg']?$post['transfer']['pptimg']:0;
            $post['transfer']['pptimage'] = $post['transfer']['pptimage']?$post['transfer']['pptimage']:0;
            $post['transfer']['fullpage'] = $post['transfer']['fullpage']?$post['transfer']['fullpage']:0;
            $post['transfer']['previewfullpage'] = $post['transfer']['previewfullpage']?$post['transfer']['previewfullpage']:0;
            $post['transfer']['previewfullmedia'] = $post['transfer']['previewfullmedia']?$post['transfer']['previewfullmedia']:0;
            $post['transfer']['gettext'] = $post['transfer']['gettext']?$post['transfer']['gettext']:0;
            $post['transfer']['previewpack'] = $post['transfer']['previewpack']?$post['transfer']['previewpack']:0;
            $configModel->value = array2string($post['transfer']);
            if($configModel->save())
            {
                $config = $post['transfer'];
                Yii::$app->session->setFlash('success','操作成功');
            }
        }
        //$transTypes = ['local'=>'本地','localkiivo'=>'本地+知沃云','tencent'=>'腾讯云'];
        //$transTypes = ['local'=>'本地','ali'=>'阿里云','tencent'=>'腾讯云'];
        $transTypes = ['local'=>'本地','tencent'=>'腾讯云'];
        $distTypes = ['h5'=>'H5','img'=>'图片','all'=>'图片+H5'];
        return $this->render('transferconfig',array('config'=>$config,'transTypes'=>$transTypes,'distTypes'=>$distTypes));
    }

    //最新上传
    public function actionDraftlist()
    {
        $query = Doc::find();
        if (Yii::$app->request->isAjax) {
            $data = [];
            $initParams = ['is_delete'=>0];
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

                $data[] = array(
                    'id'=>$result->id,
                    'title'=>str_cut($result->title,0,30,''),//'title'=>"<div style='width:400px;'>".$result->title."</div>",
                    'ext'=>$result->ext,
                    'file'=>"<a href='".getFileUrl($result->data->file)."' target='_blank'>下载</a>",
                    'filesize'=>$result->filesize>0?sizecount($result->filesize):'',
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
                    'is_new'=>$result->is_new,
                    'is_hot'=>$result->is_hot,
                    'is_original'=>$result->is_original,
                    'is_recommend'=>$result->is_recommend,
                    'is_template'=>$result->is_template,
                    'status'=>$result->status,
                    'status_txt'=>'<span class="badge badge-pill '.$this->_getStatusClass($result->status).'">'.$result->statusOptions($result->status).'</span>',
                    'trans_status'=>$result->trans_status,
                    'trans_status_txt'=>'<span class="badge badge-pill '.$this->_getTransferClass($result->trans_status).'">'.$result->transOptions($result->trans_status).'</span>',
                    'user_name'=>$result->user_id>0?$result->user->nick_name.'('.$result->user_name.')':'',
                    'create_time'=>get_date($result->create_time,'Y-m-d H:i')
                );
            }
            $result = ["total"=>$countQuery->count(),"totalNotFiltered"=>$countQuery->count(),"rows"=>$data];
            echo_json($result);
        }

        $this->tableTitle = array(
            array('field'=>'id','checkbox'=>false,'formatter'=>'checkboxFormatter'),
            array('field'=>'id','title'=>Doc::getAttributeName('id'),'align'=>'center','sortable'=>true),
            array('field'=>'title','title'=>Doc::getAttributeName('title'),'align'=>'left'),
            array('field'=>'ext','title'=>Doc::getAttributeName('ext'),'align'=>'center'),
            array('field'=>'file','title'=>'文件','align'=>'center'),
            array('field'=>'filesize','title'=>Doc::getAttributeName('filesize'),'align'=>'center'),
            array('field'=>'doc_type','title'=>Doc::getAttributeName('doc_type'),'align'=>'center'),
            array('field'=>'cat_id','title'=>Doc::getAttributeName('cat_id'),'align'=>'center'),
            array('field'=>'coin_price','title'=>Doc::getAttributeName('coin_price'),'align'=>'center','sortable'=>true),
            array('field'=>'point_price','title'=>Doc::getAttributeName('point_price'),'align'=>'center','sortable'=>true),
            array('field'=>'views','title'=>Doc::getAttributeName('views'),'align'=>'center','sortable'=>true),
            array('field'=>'favors','title'=>Doc::getAttributeName('favors'),'align'=>'center','sortable'=>true),
            array('field'=>'digs','title'=>Doc::getAttributeName('digs'),'align'=>'center','sortable'=>true),
            array('field'=>'comments','title'=>Doc::getAttributeName('comments'),'align'=>'center','sortable'=>true),
            array('field'=>'downs','title'=>Doc::getAttributeName('downs'),'align'=>'center','sortable'=>true),
            array('field'=>'sales','title'=>Doc::getAttributeName('sales'),'align'=>'center','sortable'=>true),
            array('field'=>'shares','title'=>Doc::getAttributeName('shares'),'align'=>'center','sortable'=>true),
            array('field'=>'is_vip','title'=>Doc::getAttributeName('is_vip'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'vip_free','title'=>Doc::getAttributeName('vip_free'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'is_new','title'=>Doc::getAttributeName('is_new'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'is_hot','title'=>Doc::getAttributeName('is_hot'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'is_original','title'=>Doc::getAttributeName('is_original'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'is_recommend','title'=>Doc::getAttributeName('is_recommend'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'status_txt','title'=>Doc::getAttributeName('status'),'align'=>'center'),
            array('field'=>'trans_status_txt','title'=>Doc::getAttributeName('trans_status'),'align'=>'center'),
            array('field'=>'user_name','title'=>Doc::getAttributeName('user_name'),'align'=>'center'),
            array('field'=>'create_time','title'=>Doc::getAttributeName('create_time'),'align'=>'center','sortable'=>true),
            array('field'=>'operate','title'=>Doc::getAttributeName('operate'),'align'=>'center','events'=>'window.operateEvents','formatter'=>'operateFormatter'),
        );
        $categoryList = Category::find()->where("disabled=0 and content_model_id=".Yii::$app->controller->module->docconfig['content_model_id'])->All();
        $datas = $this->serializeTreeData($categoryList,'cat_id','parent_id','cat_name');
        $catStr = FormElements::getInstCls()->tree_select($datas,'',0,'Doc[cat_id]','请选择栏目','',' class=\'form-select \' data-dselect-clearable=\'true\'');
        $this->tableConfig = array('table'=>Doc::shortTableName(),'url'=>$this->createRealUrl(['doc/default/draftlist']),'setFieldUrl'=>$this->createRealUrl(['doc/default/setfield']),'idField'=>Doc::modelPrimaryKey(),'checkbox'=>1,'dropmenu'=>1,'pagination'=>true,'pagesize'=>20,'refresh'=>true,'fixed'=>count($this->tableTitle)>16?true:false,'fixedNum'=>3,'fixedRightNumber'=>1);
        return $this->render('draftlist',array('model'=>new Doc(),'catStr'=>$catStr));
    }


    //重置转码
    public function actionResetalltrans()
    {
        $ids = Yii::$app->request->get('ids');
        if(!empty($ids))
        {
            Doc::updateAll(['trans_status' => 0,'transfer_start_time'=>null,'transfer_end_time'=>null], ['in', 'id',explode(",",$ids)]);
            $msgdata = ['error' => 0,'msg' => '操作成功'];
        }
        else
        {
            $msgdata = ['error' => 1,'msg' => '请选择操作记录'];
        }
        echo_json($msgdata);
    }


    //删除草稿箱内容
    public function actionDeldraft()
    {
        $id = $this->getKeyId();
        $model = Doc::findOne($id);
        check_record_exists($model);
        $modelData = DocData::findOne($id);
        check_record_exists($modelData);
        $imgcode = string2array($modelData->imgcode);
        $h5code = string2array($modelData->h5code);
        $file = $modelData->file;
        $path = getFileWorkPath($file);
        if($model->delete()&&$modelData->delete())
        {
            Attachment::releaseAttachmentByTable($id,$model->shortTableName(),'thumb');
            Attachment::releaseAttachmentByTable($id,$modelData->shortTableName(),'file');
            $trash = new AttachmentTrash();
            $trash->file_path = $path;
            $trash->is_oss = Yii::$app->params['oss']['OPEN_OSS'];
            $trash->create_time = TIMESTAMP;
            $trash->save();
            if(is_array($imgcode))foreach($imgcode as $img)
            {
                $trash = new AttachmentTrash();
                $trash->file_path = $img;
                $trash->is_oss = Yii::$app->params['oss']['OPEN_OSS'];
                $trash->create_time = TIMESTAMP;
                $trash->save();
            }
            if(is_array($h5code))foreach($h5code as $h5)
            {
                $trash = new AttachmentTrash();
                $trash->file_path = $h5;
                $trash->is_oss = Yii::$app->params['oss']['OPEN_OSS'];
                $trash->create_time = TIMESTAMP;
                $trash->save();
            }
            $packFileList = DocPackfile::find()->where("doc_id=$id")->all();
            if(is_array($packFileList))foreach($packFileList as $packFile)
            {
                $trash = new AttachmentTrash();
                $trash->file_path = $packFile->path;
                $trash->is_oss = Yii::$app->params['oss']['OPEN_OSS'];
                $trash->create_time = TIMESTAMP;
                $trash->save();
            }
            $msgdata = ['error' => 0,'msg' => '操作成功！'];
        }
        else
        {
            $msgdata = ['error' => 1,'msg' => '操作失败！'];
        }
        echo_json($msgdata);
    }


    //批量删除
    public function actionMultideldraft()
    {
        $ids = Yii::$app->request->get('ids');
        if(!empty($ids))
        {
            $idList = explode(",",$ids);
            if(is_array($idList))foreach($idList as $id)
            {
                $model = Doc::findOne($id);
                check_record_exists($model);
                $modelData = DocData::findOne($id);
                check_record_exists($modelData);
                $imgcode = string2array($modelData->imgcode);
                $h5code = string2array($modelData->h5code);
                $file = $modelData->file;
                $path = getFileWorkPath($file);
                if($model->delete()&&$modelData->delete())
                {
                    Attachment::releaseAttachmentByTable($id,$model->shortTableName(),'thumb');
                    Attachment::releaseAttachmentByTable($id,$modelData->shortTableName(),'file');
                    $trash = new AttachmentTrash();
                    $trash->file_path = $path;
                    $trash->is_oss = Yii::$app->params['oss']['OPEN_OSS'];
                    $trash->create_time = TIMESTAMP;
                    $trash->save();
                    if(is_array($imgcode))foreach($imgcode as $img)
                    {
                        $trash = new AttachmentTrash();
                        $trash->file_path = $img;
                        $trash->is_oss = Yii::$app->params['oss']['OPEN_OSS'];
                        $trash->create_time = TIMESTAMP;
                        $trash->save();
                    }
                    if(is_array($h5code))foreach($h5code as $h5)
                    {
                        $trash = new AttachmentTrash();
                        $trash->file_path = $h5;
                        $trash->is_oss = Yii::$app->params['oss']['OPEN_OSS'];
                        $trash->create_time = TIMESTAMP;
                        $trash->save();
                    }
                    $packFileList = DocPackfile::find()->where("doc_id=$id")->all();
                    if(is_array($packFileList))foreach($packFileList as $packFile)
                    {
                        $trash = new AttachmentTrash();
                        $trash->file_path = $packFile->path;
                        $trash->is_oss = Yii::$app->params['oss']['OPEN_OSS'];
                        $trash->create_time = TIMESTAMP;
                        $trash->save();
                    }
                }

            }
            //Doc::updateAll(['is_delete' => 1], ['in', 'id',explode(",",$ids)]);
            $msgdata = ['error' => 0,'msg' => '操作成功'];
        }
        else
        {
            $msgdata = ['error' => 1,'msg' => '请选择操作记录'];
        }
        echo_json($msgdata);
    }


    //预览内容
    public function actionPreviewdraft()
    {
        $id = $this->getKeyId();
        $model = Doc::findOne($id);
        check_record_exists($model);
        $modelData = DocData::findOne($id);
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

    //审核文档
    public function actionAuditlist()
    {
        $query = Doc::find();
        if (Yii::$app->request->isAjax) {
            $data = [];
            $initParams = ['is_delete'=>0,'trans_status'=>1];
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

                $data[] = array(
                    'id'=>$result->id,
                    'title'=>str_cut($result->title,0,30,''),
                    'ext'=>$result->ext,
                    'file'=>"<a href='".getFileUrl($result->data->file)."' target='_blank'>下载</a>",
                    'filesize'=>$result->filesize>0?sizecount($result->filesize):'',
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
                    'is_new'=>$result->is_new,
                    'is_hot'=>$result->is_hot,
                    'is_original'=>$result->is_original,
                    'is_recommend'=>$result->is_recommend,
                    'status'=>$result->status,
                    'status_txt'=>'<span class="badge badge-pill '.$this->_getStatusClass($result->status).'">'.$result->statusOptions($result->status).'</span>',
                    'trans_status'=>$result->trans_status,
                    'trans_status_txt'=>'<span class="badge badge-pill '.$this->_getTransferClass($result->trans_status).'">'.$result->transOptions($result->trans_status).'</span>',
                    'user_name'=>$result->user_id>0?$result->user->nick_name.'('.$result->user_name.')':'',
                    'create_time'=>get_date($result->create_time,'Y-m-d H:i')
                );
            }
            $result = ["total"=>$countQuery->count(),"totalNotFiltered"=>$countQuery->count(),"rows"=>$data];
            echo_json($result);
        }

        $this->tableTitle = array(
            array('field'=>'id','checkbox'=>false,'formatter'=>'checkboxFormatter'),
            array('field'=>'id','title'=>Doc::getAttributeName('id'),'align'=>'center','sortable'=>true),
            array('field'=>'title','title'=>Doc::getAttributeName('title'),'align'=>'left'),
            array('field'=>'ext','title'=>Doc::getAttributeName('ext'),'align'=>'center'),
            array('field'=>'file','title'=>'文件','align'=>'center'),
            array('field'=>'filesize','title'=>Doc::getAttributeName('filesize'),'align'=>'center'),
            array('field'=>'doc_type','title'=>Doc::getAttributeName('doc_type'),'align'=>'center'),
            array('field'=>'cat_id','title'=>Doc::getAttributeName('cat_id'),'align'=>'center'),
            array('field'=>'coin_price','title'=>Doc::getAttributeName('coin_price'),'align'=>'center','sortable'=>true),
            array('field'=>'point_price','title'=>Doc::getAttributeName('point_price'),'align'=>'center','sortable'=>true),
            array('field'=>'views','title'=>Doc::getAttributeName('views'),'align'=>'center','sortable'=>true),
            array('field'=>'favors','title'=>Doc::getAttributeName('favors'),'align'=>'center','sortable'=>true),
            array('field'=>'digs','title'=>Doc::getAttributeName('digs'),'align'=>'center','sortable'=>true),
            array('field'=>'comments','title'=>Doc::getAttributeName('comments'),'align'=>'center','sortable'=>true),
            array('field'=>'downs','title'=>Doc::getAttributeName('downs'),'align'=>'center','sortable'=>true),
            array('field'=>'sales','title'=>Doc::getAttributeName('sales'),'align'=>'center','sortable'=>true),
            array('field'=>'shares','title'=>Doc::getAttributeName('shares'),'align'=>'center','sortable'=>true),
            array('field'=>'is_vip','title'=>Doc::getAttributeName('is_vip'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'vip_free','title'=>Doc::getAttributeName('vip_free'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'is_new','title'=>Doc::getAttributeName('is_new'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'is_hot','title'=>Doc::getAttributeName('is_hot'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'is_original','title'=>Doc::getAttributeName('is_original'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'is_recommend','title'=>Doc::getAttributeName('is_recommend'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'status_txt','title'=>Doc::getAttributeName('status'),'align'=>'center'),
            array('field'=>'trans_status_txt','title'=>Doc::getAttributeName('trans_status'),'align'=>'center'),
            array('field'=>'user_name','title'=>Doc::getAttributeName('user_name'),'align'=>'center'),
            array('field'=>'create_time','title'=>Doc::getAttributeName('create_time'),'align'=>'center','sortable'=>true),
            array('field'=>'operate','title'=>Doc::getAttributeName('operate'),'align'=>'center','events'=>'window.operateEvents','formatter'=>'operateFormatter'),
        );
        $categoryList = Category::find()->where("disabled=0 and content_model_id=".Yii::$app->controller->module->docconfig['content_model_id'])->All();
        $datas = $this->serializeTreeData($categoryList,'cat_id','parent_id','cat_name');
        $catStr = FormElements::getInstCls()->tree_select($datas,'',0,'Doc[cat_id]','请选择栏目','',' class=\'form-select \' data-dselect-clearable=\'true\'');
        $this->tableConfig = array('table'=>Doc::shortTableName(),'url'=>$this->createRealUrl(['doc/default/auditlist']),'setFieldUrl'=>$this->createRealUrl(['doc/default/setfield']),'idField'=>Doc::modelPrimaryKey(),'checkbox'=>1,'dropmenu'=>1,'pagination'=>true,'pagesize'=>20,'refresh'=>true,'fixed'=>count($this->tableTitle)>16?true:false,'fixedNum'=>3,'fixedRightNumber'=>1);
        return $this->render('auditlist',array('model'=>new Doc(),'catStr'=>$catStr));
    }

    //批量审核上架
    public function actionMultiaudit($params1=null)
    {

        $ids = $params1?$params1:Yii::$app->request->get('ids');
        if(!empty($ids))
        {
            $ids = explode(",",$ids);
            if(is_array($ids))foreach($ids as $id)
            {
                $model = Doc::findOne($id);
                check_record_exists($model);
                $modelData = DocData::findOne($id);
                check_record_exists($modelData);
                $realModel = new DocReal();
                $realModelData = new DocRealData();
                //把表从草稿表复制到正式表
                $attributes = $model->attributes();
                if(is_array($attributes))foreach($attributes as $field)
                {
                    if($field=='id')continue;
                    $realModel->$field = $model->$field;
                }
                $realModel->status = 1;
                //文档摘要处理
                if((empty($model->description)||$model->title==$model->description)&&!empty($modelData->content))
                {
                    $length = Yii::$app->controller->module->transferconfig['desclength']>0?Yii::$app->controller->module->transferconfig['desclength']:'350';
                    $description = str_cut(removeHtml($modelData->content,0),0,$length);
                    $realModel->description = $description;
                }
                $realModel->create_time = TIMESTAMP;
                if($realModel->save())
                {
                    $attributes = $modelData->attributes();
                    if(is_array($attributes))foreach($attributes as $field)
                    {
                        if($field=='id'||$field=='hash')continue;
                        if($field=='file'&&$model->doc_type==1)
                        {
                            $hash = randString(8);
                            $realModelData->hash = $hash;
                            $realModelData->file = sys_auth($modelData->file,'ENCODE',$hash);
                        }
                        else
                        {
                            $realModelData->$field = $modelData->$field;
                        }
                    }
                    $realModelData->id = $realModel->id;
                    if($model->doc_type==1&&!in_array($model->ext,['rar','zip','mp3','mp4']))$realModelData->content = '';
                    if($realModelData->save())
                    {
                        //更新附件关联信息,将草稿表的记录改成正式表
                        AttachmentIndex::updateAll(['data_id' => $realModel->id,'table_name'=>DocReal::shortTableName()],['data_id'=>$model->id,'table_name' =>Doc::shortTableName(),'field' => 'thumb']);
                        AttachmentIndex::updateAll(['data_id' => $realModel->id,'table_name'=>DocRealData::shortTableName()],['data_id'=>$modelData->id,'table_name' =>DocData::shortTableName(),'field' => 'file']);
                        //更新tag标签.将草稿表的记录改成正式表
                        $tagDataList = TagData::find()->where("table_name='".Doc::shortTableName()."' and data_id=".$model->id)->all();
                        if(is_array($tagDataList))foreach($tagDataList as $tagData)
                        {
                            $tagData->table_name = DocReal::shortTableName();
                            $tagData->data_id = $realModel->id;
                            $tagData->save();
                            $quote_num = TagData::find()->where("tag_id='".$tagData->tag_id."'")->count();
                            $tagObj = Tag::findOne($tagData->tag_id);
                            $tagObj->quote_num = $quote_num;
                            $tagObj->save();
                        }
                        //更新审核记录表
                        DocAuditlog::updateAll(['doc_real_id' => $realModel->id],['doc_id'=>$model->id]);
                        //更新压缩包细节目录
                        DocPackfile::updateAll(['doc_real_id' => $realModel->id],['doc_id'=>$model->id]);
                        //更新合辑ID
                        if($model->doc_type==2)
                        {
                            DocCol::updateAll(['col_id' => $realModel->id],['col_id'=>$model->id]);
                        }
                        //把草稿重置为删除
                        if(!$model->delete()||!$modelData->delete())
                        {

                            echo_json(['error' => 1,'msg' => '操作失败']);
                        }
                    }
                    else
                    {
                        echo_json(['error' => 1,'msg' => '操作失败']);
                    }
                }
                else
                {
                    echo_json(['error' => 1,'msg' => '操作失败']);
                }


            }
            $msgdata = ['error' => 0,'msg' => '操作成功'];
        }
        else
        {
            $msgdata = ['error' => 1,'msg' => '请选择操作记录'];
        }
        if($params1)
        {
            return $msgdata;
        }
        else
        {
            echo_json($msgdata);
        }

    }


    //管理文档
    public function actionReallist()
    {
        $query = DocReal::find();
        if (Yii::$app->request->isAjax) {
            $data = [];
            $initParams = ['is_delete'=>0];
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
                $url = APP_URL.($result['doc_type']==2?'col':'doc').'/'.$result['id'].'/';
                $data[] = array(
                    'id'=>$result->id,
                    'title'=>"<a href='".$url."' target='_blank'>".str_cut($result->title,0,30,'')."</a>",
                    'ext'=>$result->ext,
                    'file'=>"<a href='".getFileUrl(sys_auth($result->data->file,'DECODE',$result->data->hash))."' target='_blank'>下载</a>",
                    'filesize'=>$result->filesize>0?sizecount($result->filesize):'',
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
                    'is_new'=>$result->is_new,
                    'is_hot'=>$result->is_hot,
                    'is_original'=>$result->is_original,
                    'is_recommend'=>$result->is_recommend,
                    'is_template'=>$result->is_template,
                    'is_elected'=>$result->is_elected,
                    'is_free'=>$result->is_free,
                    'status'=>$result->status,
                    'status_txt'=>'<span class="badge badge-pill '.$this->_getStatusClass($result->status).'">'.$result->statusOptions($result->status).'</span>',
                    'user_name'=>$result->user_id>0?$result->user->nick_name.'('.$result->user_name.')':'',
                    'create_time'=>get_date($result->create_time,'Y-m-d H:i')
                );
            }
            $result = ["total"=>$countQuery->count(),"totalNotFiltered"=>$countQuery->count(),"rows"=>$data];
            echo_json($result);
        }

        $this->tableTitle = array(
            array('field'=>'id','checkbox'=>false,'formatter'=>'checkboxFormatter'),
            array('field'=>'id','title'=>Doc::getAttributeName('id'),'align'=>'center','sortable'=>true),
            array('field'=>'title','title'=>Doc::getAttributeName('title'),'align'=>'left'),
            array('field'=>'ext','title'=>Doc::getAttributeName('ext'),'align'=>'center'),
            array('field'=>'file','title'=>'文件','align'=>'center'),
            array('field'=>'filesize','title'=>Doc::getAttributeName('filesize'),'align'=>'center'),
            array('field'=>'doc_type','title'=>Doc::getAttributeName('doc_type'),'align'=>'center'),
            array('field'=>'cat_id','title'=>Doc::getAttributeName('cat_id'),'align'=>'center'),
            array('field'=>'coin_price','title'=>Doc::getAttributeName('coin_price'),'align'=>'center','sortable'=>true),
            array('field'=>'point_price','title'=>Doc::getAttributeName('point_price'),'align'=>'center','sortable'=>true),
            array('field'=>'views','title'=>Doc::getAttributeName('views'),'align'=>'center','sortable'=>true),
            array('field'=>'favors','title'=>Doc::getAttributeName('favors'),'align'=>'center','sortable'=>true),
            array('field'=>'digs','title'=>Doc::getAttributeName('digs'),'align'=>'center','sortable'=>true),
            array('field'=>'comments','title'=>Doc::getAttributeName('comments'),'align'=>'center','sortable'=>true),
            array('field'=>'downs','title'=>Doc::getAttributeName('downs'),'align'=>'center','sortable'=>true),
            array('field'=>'sales','title'=>Doc::getAttributeName('sales'),'align'=>'center','sortable'=>true),
            array('field'=>'shares','title'=>Doc::getAttributeName('shares'),'align'=>'center','sortable'=>true),
            array('field'=>'is_vip','title'=>Doc::getAttributeName('is_vip'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'vip_free','title'=>Doc::getAttributeName('vip_free'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'is_new','title'=>Doc::getAttributeName('is_new'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'is_hot','title'=>Doc::getAttributeName('is_hot'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'is_original','title'=>Doc::getAttributeName('is_original'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'is_recommend','title'=>Doc::getAttributeName('is_recommend'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'is_template','title'=>Doc::getAttributeName('is_template'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'is_elected','title'=>Doc::getAttributeName('is_elected'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'is_free','title'=>Doc::getAttributeName('is_free'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'status_txt','title'=>Doc::getAttributeName('status'),'align'=>'center'),
            array('field'=>'user_name','title'=>Doc::getAttributeName('user_name'),'align'=>'center'),
            array('field'=>'create_time','title'=>Doc::getAttributeName('create_time'),'align'=>'center','sortable'=>true),
            array('field'=>'operate','title'=>Doc::getAttributeName('operate'),'align'=>'center','events'=>'window.operateEvents','formatter'=>'operateFormatter'),
        );
        $categoryList = Category::find()->where("disabled=0 and content_model_id=".Yii::$app->controller->module->docconfig['content_model_id'])->All();
        $datas = $this->serializeTreeData($categoryList,'cat_id','parent_id','cat_name');
        $catStr = FormElements::getInstCls()->tree_select($datas,'',0,'DocReal[cat_id]','请选择栏目','',' class=\'form-select \' data-dselect-clearable=\'true\'');
        $this->tableConfig = array('table'=>DocReal::shortTableName(),'url'=>$this->createRealUrl(['doc/default/reallist']),'setFieldUrl'=>$this->createRealUrl(['doc/default/setfield']),'idField'=>DocReal::modelPrimaryKey(),'checkbox'=>1,'dropmenu'=>1,'pagination'=>true,'pagesize'=>20,'refresh'=>true,'fixed'=>count($this->tableTitle)>16?true:false,'fixedNum'=>3,'fixedRightNumber'=>1);
        return $this->render('reallist',array('model'=>new DocReal(),'catStr'=>$catStr));


    }

    //编辑文档
    public function actionEdit()
    {
        $id = $this->getKeyId();
        $model = DocReal::findOne($id);
        check_record_exists($model);
        if(Yii::$app->request->isAjax&&$model->load(Yii::$app->request->post())){
            $post = Yii::$app->request->post();
            $model->vip_free = $post['DocReal']['vip_free']?$post['DocReal']['vip_free']:0;
            $model->is_vip = $post['DocReal']['is_vip']?$post['DocReal']['is_vip']:0;
            $model->is_new = $post['DocReal']['is_new']?$post['DocReal']['is_new']:0;
            $model->is_hot = $post['DocReal']['is_hot']?$post['DocReal']['is_hot']:0;
            $model->is_original = $post['DocReal']['is_original']?$post['DocReal']['is_original']:0;
            $model->is_recommend = $post['DocReal']['is_recommend']?$post['DocReal']['is_recommend']:0;
            $model->is_template = $post['DocReal']['is_template']?$post['DocReal']['is_template']:0;
            $model->view_ad = $post['DocReal']['view_ad']?$post['DocReal']['view_ad']:0;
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
        return $this->renderAjax('edit',array('model'=>$model));
    }

    //预览内容
    public function actionPreview()
    {
        $id = $this->getKeyId();
        $model = DocReal::findOne($id);
        check_record_exists($model);
        $modelData = DocRealData::findOne($id);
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

    //删除
    public function actionDel()
    {
        $id = $this->getKeyId();
        $model = DocReal::findOne($id);
        check_record_exists($model);
        $model->is_delete = 1;
        if($model->save())
        {
            $msgdata = ['error' => 0,'msg' => '操作成功！'];
        }
        else
        {
            $msgdata = ['error' => 1,'msg' => '操作失败！'];
        }
        echo_json($msgdata);
    }

    //批量删除
    public function actionMultidel()
    {
        $ids = Yii::$app->request->get('ids');
        if(!empty($ids))
        {
            DocReal::updateAll(['is_delete' => 1], ['in', 'id',explode(",",$ids)]);
            $msgdata = ['error' => 0,'msg' => '操作成功'];
        }
        else
        {
            $msgdata = ['error' => 1,'msg' => '请选择操作记录'];
        }
        echo_json($msgdata);
    }

    public function actionChangecat()
    {
        if(Yii::$app->request->isAjax&&Yii::$app->request->post()){
            $ids = Yii::$app->request->post('ids');
            if(!empty($ids))
            {
                $post = Yii::$app->request->post();
                $cat_id = $post['DocReal']['cat_id'];
                $category = Category::findOne($cat_id);
                $parent_cat_ids = explode(",",$category->arr_parent_ids);
                $parent_cat_id = intval($parent_cat_ids[1]);
                $root_cat_id = intval($parent_cat_ids[count($parent_cat_ids)-1]);
                $cat_ids = ",".join(",",array_reverse($parent_cat_ids)).",";
                if(!empty($cat_id))
                {
                    DocReal::updateAll(['cat_id'=>$cat_id,'parent_cat_id' => $parent_cat_id,'root_cat_id' => $root_cat_id,'cat_ids' => $cat_ids], ['in', 'id',explode(",",$ids)]);
                    $msgdata = ['error' => 0,'msg' => '操作成功'];
                }
                else
                {
                    $msgdata = ['error' => 1,'msg' => '请选择栏目'];
                }

            }
            else
            {
                $msgdata = ['error' => 1,'msg' => '请选择内容'];
            }
            echo_json($msgdata);
        }
        $categoryList = Category::find()->where("disabled=0 and content_model_id=".Yii::$app->controller->module->docconfig['content_model_id'])->All();
        $datas = $this->serializeTreeData($categoryList,'cat_id','parent_id','cat_name');
        $catStr = FormElements::getInstCls()->tree_select($datas,'',0,'DocReal[cat_id]','请选择栏目','',' class=\'form-select \' data-dselect-clearable=\'true\'');
        return $this->renderAjax('changecat',array('catStr'=>$catStr));
    }

    //设置文档为VIP专享
    public function actionSetvip()
    {
        if(Yii::$app->request->isAjax&&Yii::$app->request->post()){
            $ids = Yii::$app->request->post('ids');
            if(!empty($ids))
            {
                $post = Yii::$app->request->post();
                $is_vip = $post['DocReal']['is_vip']?1:0;
                DocReal::updateAll(['is_vip'=>$is_vip], ['in', 'id',explode(",",$ids)]);
                $msgdata = ['error' => 0,'msg' => '操作成功'];
            }
            else
            {
                $msgdata = ['error' => 1,'msg' => '请选择内容'];
            }
            echo_json($msgdata);
        }
        $model = new DocReal();
        return $this->renderAjax('setvip',array('model'=>$model));
    }
    //设置文档为VIP免费
    public function actionSetvipfree()
    {
        if(Yii::$app->request->isAjax&&Yii::$app->request->post()){
            $ids = Yii::$app->request->post('ids');
            if(!empty($ids))
            {
                $post = Yii::$app->request->post();
                $vip_free = $post['DocReal']['vip_free']?1:0;
                DocReal::updateAll(['vip_free'=>$vip_free], ['in', 'id',explode(",",$ids)]);
                $msgdata = ['error' => 0,'msg' => '操作成功'];
            }
            else
            {
                $msgdata = ['error' => 1,'msg' => '请选择内容'];
            }
            echo_json($msgdata);
        }
        $model = new DocReal();
        return $this->renderAjax('setvipfree',array('model'=>$model));
    }
    //设置文档为热门
    public function actionSethot()
    {
        if(Yii::$app->request->isAjax&&Yii::$app->request->post()){
            $ids = Yii::$app->request->post('ids');
            if(!empty($ids))
            {
                $post = Yii::$app->request->post();
                $is_hot = $post['DocReal']['is_hot']?1:0;
                DocReal::updateAll(['is_hot'=>$is_hot], ['in', 'id',explode(",",$ids)]);
                $msgdata = ['error' => 0,'msg' => '操作成功'];
            }
            else
            {
                $msgdata = ['error' => 1,'msg' => '请选择内容'];
            }
            echo_json($msgdata);
        }
        $model = new DocReal();
        return $this->renderAjax('sethot',array('model'=>$model));
    }

    //设置文档为最新
    public function actionSetnew()
    {
        if(Yii::$app->request->isAjax&&Yii::$app->request->post()){
            $ids = Yii::$app->request->post('ids');
            if(!empty($ids))
            {
                $post = Yii::$app->request->post();
                $is_new = $post['DocReal']['is_new']?1:0;
                DocReal::updateAll(['is_new'=>$is_new], ['in', 'id',explode(",",$ids)]);
                $msgdata = ['error' => 0,'msg' => '操作成功'];
            }
            else
            {
                $msgdata = ['error' => 1,'msg' => '请选择内容'];
            }
            echo_json($msgdata);
        }
        $model = new DocReal();
        return $this->renderAjax('setnew',array('model'=>$model));
    }

    //设置文档为推荐
    public function actionSetrecommend()
    {
        if(Yii::$app->request->isAjax&&Yii::$app->request->post()){
            $ids = Yii::$app->request->post('ids');
            if(!empty($ids))
            {
                $post = Yii::$app->request->post();
                $is_recommend = $post['DocReal']['is_recommend']?1:0;
                DocReal::updateAll(['is_recommend'=>$is_recommend], ['in', 'id',explode(",",$ids)]);
                $msgdata = ['error' => 0,'msg' => '操作成功'];
            }
            else
            {
                $msgdata = ['error' => 1,'msg' => '请选择内容'];
            }
            echo_json($msgdata);
        }
        $model = new DocReal();
        return $this->renderAjax('setrecommend',array('model'=>$model));
    }
    //回收站
    public function actionTrash()
    {
        $query = DocReal::find();
        if (Yii::$app->request->isAjax) {
            $data = [];
            $initParams = ['is_delete'=>1];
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

                $data[] = array(
                    'id'=>$result->id,
                    'title'=>str_cut($result->title,0,30,''),
                    'ext'=>$result->ext,
                    'file'=>"<a href='".getFileUrl(sys_auth($result->data->file,'DECODE',$result->data->hash))."' target='_blank'>下载</a>",
                    'filesize'=>$result->filesize>0?sizecount($result->filesize):'',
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
                    'is_new'=>$result->is_new,
                    'is_hot'=>$result->is_hot,
                    'is_original'=>$result->is_original,
                    'is_recommend'=>$result->is_recommend,
                    'is_template'=>$result->is_template,
                    'status'=>$result->status,
                    'status_txt'=>'<span class="badge badge-pill '.$this->_getStatusClass($result->status).'">'.$result->statusOptions($result->status).'</span>',
                    'user_name'=>$result->user_id>0?$result->user->nick_name.'('.$result->user_name.')':'',
                    'create_time'=>get_date($result->create_time,'Y-m-d H:i')
                );
            }
            $result = ["total"=>$countQuery->count(),"totalNotFiltered"=>$countQuery->count(),"rows"=>$data];
            echo_json($result);
        }

        $this->tableTitle = array(
            array('field'=>'id','checkbox'=>false,'formatter'=>'checkboxFormatter'),
            array('field'=>'id','title'=>Doc::getAttributeName('id'),'align'=>'center','sortable'=>true),
            array('field'=>'title','title'=>Doc::getAttributeName('title'),'align'=>'left'),
            array('field'=>'ext','title'=>Doc::getAttributeName('ext'),'align'=>'center'),
            array('field'=>'file','title'=>'文件','align'=>'center'),
            array('field'=>'filesize','title'=>Doc::getAttributeName('filesize'),'align'=>'center'),
            array('field'=>'doc_type','title'=>Doc::getAttributeName('doc_type'),'align'=>'center'),
            array('field'=>'cat_id','title'=>Doc::getAttributeName('cat_id'),'align'=>'center'),
            array('field'=>'coin_price','title'=>Doc::getAttributeName('coin_price'),'align'=>'center','sortable'=>true),
            array('field'=>'point_price','title'=>Doc::getAttributeName('point_price'),'align'=>'center','sortable'=>true),
            array('field'=>'views','title'=>Doc::getAttributeName('views'),'align'=>'center','sortable'=>true),
            array('field'=>'favors','title'=>Doc::getAttributeName('favors'),'align'=>'center','sortable'=>true),
            array('field'=>'digs','title'=>Doc::getAttributeName('digs'),'align'=>'center','sortable'=>true),
            array('field'=>'comments','title'=>Doc::getAttributeName('comments'),'align'=>'center','sortable'=>true),
            array('field'=>'downs','title'=>Doc::getAttributeName('downs'),'align'=>'center','sortable'=>true),
            array('field'=>'sales','title'=>Doc::getAttributeName('sales'),'align'=>'center','sortable'=>true),
            array('field'=>'shares','title'=>Doc::getAttributeName('shares'),'align'=>'center','sortable'=>true),
            array('field'=>'is_vip','title'=>Doc::getAttributeName('is_vip'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'vip_free','title'=>Doc::getAttributeName('vip_free'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'is_new','title'=>Doc::getAttributeName('is_new'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'is_hot','title'=>Doc::getAttributeName('is_hot'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'is_original','title'=>Doc::getAttributeName('is_original'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'is_recommend','title'=>Doc::getAttributeName('is_recommend'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'is_template','title'=>Doc::getAttributeName('is_template'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'status_txt','title'=>Doc::getAttributeName('status'),'align'=>'center'),
            array('field'=>'user_name','title'=>Doc::getAttributeName('user_name'),'align'=>'center'),
            array('field'=>'create_time','title'=>Doc::getAttributeName('create_time'),'align'=>'center','sortable'=>true),
            array('field'=>'operate','title'=>Doc::getAttributeName('operate'),'align'=>'center','events'=>'window.operateEvents','formatter'=>'operateFormatter'),
        );
        $categoryList = Category::find()->where("disabled=0 and content_model_id=".Yii::$app->controller->module->docconfig['content_model_id'])->All();
        $datas = $this->serializeTreeData($categoryList,'cat_id','parent_id','cat_name');
        $catStr = FormElements::getInstCls()->tree_select($datas,'',0,'DocReal[cat_id]','请选择栏目','',' class=\'form-select \' data-dselect-clearable=\'true\'');
        $this->tableConfig = array('table'=>DocReal::shortTableName(),'url'=>$this->createRealUrl(['doc/default/trash']),'setFieldUrl'=>$this->createRealUrl(['doc/default/setfield']),'idField'=>DocReal::modelPrimaryKey(),'checkbox'=>1,'dropmenu'=>1,'pagination'=>true,'pagesize'=>20,'refresh'=>true,'fixed'=>count($this->tableTitle)>16?true:false,'fixedNum'=>3,'fixedRightNumber'=>1);
        return $this->render('trash',array('model'=>new DocReal(),'catStr'=>$catStr));


    }

    //恢复
    public function actionReback()
    {
        $ids = Yii::$app->request->get('ids');
        if(!empty($ids))
        {
            DocReal::updateAll(['is_delete' => 0], ['in', 'id',explode(",",$ids)]);
            $msgdata = ['error' => 0,'msg' => '操作成功'];
        }
        else
        {
            $msgdata = ['error' => 1,'msg' => '请选择操作记录'];
        }
        echo_json($msgdata);
    }

    //彻底删除
    public function actionCleartrash()
    {
        $ids = Yii::$app->request->get('ids');
        if(!empty($ids))
        {
            $ids = explode(",",$ids);
            if(is_array($ids))foreach($ids as $id)
            {
                $model = DocReal::findOne($id);
                check_record_exists($model);
                $modelData = DocRealData::findOne($id);
                $imgcode = string2array($modelData->imgcode);
                $h5code = string2array($modelData->h5code);
                $file = sys_auth($modelData->file,'DECODE',$modelData->hash);
                $path = getFileWorkPath($file);
                if($model->delete()&&$modelData->delete())
                {
                    Attachment::releaseAttachmentByTable($id,$model->shortTableName(),'thumb');
                    Attachment::releaseAttachmentByTable($id,$modelData->shortTableName(),'file');
                    $trash = new AttachmentTrash();
                    $trash->file_path = $path;
                    $trash->is_oss = Yii::$app->params['oss']['OPEN_OSS'];
                    $trash->create_time = TIMESTAMP;
                    $trash->save();
                    if(is_array($imgcode))foreach($imgcode as $img)
                    {
                        $trash = new AttachmentTrash();
                        $trash->file_path = $img;
                        $trash->is_oss = Yii::$app->params['oss']['OPEN_OSS'];
                        $trash->create_time = TIMESTAMP;
                        $trash->save();
                    }
                    if(is_array($h5code))foreach($h5code as $h5)
                    {
                        $trash = new AttachmentTrash();
                        $trash->file_path = $h5;
                        $trash->is_oss = Yii::$app->params['oss']['OPEN_OSS'];
                        $trash->create_time = TIMESTAMP;
                        $trash->save();
                    }
                    $packFileList = DocPackfile::find()->where("doc_real_id=$id")->all();
                    if(is_array($packFileList))foreach($packFileList as $packFile)
                    {
                        $trash = new AttachmentTrash();
                        $trash->file_path = $packFile->path;
                        $trash->is_oss = Yii::$app->params['oss']['OPEN_OSS'];
                        $trash->create_time = TIMESTAMP;
                        $trash->save();
                    }
                }
                else
                {
                    echo_json(['error' => 1,'msg' => '操作失败']);
                }
            }


            $msgdata = ['error' => 0,'msg' => '操作成功'];
        }
        else
        {
            $msgdata = ['error' => 1,'msg' => '请选择操作记录'];
        }
        echo_json($msgdata);
    }

    //批量设置文档
    public function actionMultiset()
    {
        if(Yii::$app->request->isAjax&&Yii::$app->request->post()){
            $post = Yii::$app->request->post();
            $all = $post['all']?1:0;

            if($all==1)
            {
                $ids = [];
            }
            else
            {
                $ids = $post['ids'];
                if(empty($ids))
                {
                    $msgdata = ['error' => 1,'msg' => '请选择内容'];
                    echo_json($msgdata);
                }
            }

            if(empty($post['fieldname']))
            {
                $msgdata = ['error' => 1,'msg' => '请选择设置项'];
                echo_json($msgdata);
            }
            else
            {
                $fieldname = $post['fieldname'];
            }

            if(empty($post['open'])&&$fieldname!='set_coin_price')
            {
                $msgdata = ['error' => 1,'msg' => '请选择状态'];
                echo_json($msgdata);
            }
            else
            {
                $open = $post['open']==1?1:0;
            }

            if($fieldname=='is_free')
            {
                if(!empty($ids))
                {
                    DocReal::updateAll([$fieldname=>$open,'coin_price'=>0,'is_free'=>1,'vip_free'=>0,'is_vip'=>0], ['in', 'id',explode(",",$ids)]);
                }
                else
                {
                    DocReal::updateAll([$fieldname=>$open,'coin_price'=>0,'is_free'=>1,'vip_free'=>0,'is_vip'=>0]);
                }

            }
            else if($fieldname=='set_coin_price')
            {
                $coin_price = $post['coin_price']?intval($post['coin_price']):0;
                if($coin_price>0)
                {
                    if(!empty($ids))
                    {
                        DocReal::updateAll(['coin_price'=>$coin_price,'is_free'=>0], ['in', 'id',explode(",",$ids)]);
                    }
                    else
                    {
                        DocReal::updateAll(['coin_price'=>$coin_price,'is_free'=>0]);
                    }

                }
                else
                {
                    if(!empty($ids))
                    {
                        DocReal::updateAll(['coin_price'=>$coin_price], ['in', 'id',explode(",",$ids)]);
                    }
                    else
                    {
                        DocReal::updateAll(['coin_price'=>$coin_price]);
                    }

                }

            }
            else
            {
                if(!empty($ids))
                {
                    DocReal::updateAll([$fieldname=>$open], ['in', 'id',explode(",",$ids)]);
                }
                else
                {
                    DocReal::updateAll([$fieldname=>$open]);
                }

            }
            $msgdata = ['error' => 0,'msg' => '操作成功'];
            echo_json($msgdata);
        }
        $model = new DocReal();
        return $this->renderAjax('multiset',array('model'=>$model));
    }

    //清理垃圾文件
    public function actionClearattachment()
    {
        $count = AttachmentTrash::find()->count();
        if(Yii::$app->request->get('do')) {
            $trash = AttachmentTrash::find()->one();
            if($trash->is_oss)
            {
                $ossConfigResult = Yii::$app->db->createCommand("select * from {{%config}} where name='oss'")->queryOne();
                $ossConfig = string2array($ossConfigResult['value']);
                if($ossConfig['OPEN_OSS'])
                {
                    $oss = new \app\common\components\Oss();
                    $initResult = $oss->init($ossConfig['OPEN_INTERNAL']);
                    if($initResult['error'])
                    {
                        $msgdata = ['error' => 1,'msg' => 'OSS初始化出错'];
                    }
                    else
                    {
                        if(is_file($trash->file_path))
                        {
                            $result = $oss->delete($trash->file_path);
                            if($result['error'])$msgdata = $result;
                        }

                    }

                }

            }
            else
            {
                if(is_file($trash->file_path)) {
                    $filePath = UPLOAD_PATH . $trash->file_path;
                    unlink($filePath);
                }
            }
            $trash->delete();
            $count = AttachmentTrash::find()->count();
            $msgdata = ['error' => 0,'msg' => '清理成功','data'=>['count'=>$count]];
            echo_json($msgdata);
        }
        else
        {

            return $this->renderAjax('clearattachment',array('count'=>$count));
        }

    }


    //同步敏感词
    public function actionSynbadwords()
    {
        $badWords1 = getBadWords(1);
        $badWords2 = getBadWords(2);
        $badWords3 = getBadWords(3);
        $units1 = [];
        if(is_array($badWords1))foreach($badWords1 as $badword)
        {
            $units1[] = " title like '%$badword%' ";
        }
        if(!empty($units1))
        {
            $sql1 = join(' or ',$units1);
            Yii::$app->db->createCommand("update {{%doc_real}} set is_badcom=1 where $sql1")->execute();
        }
        $units2 = [];
        if(is_array($badWords2))foreach($badWords2 as $badword)
        {
            $units2[] = " title like '%$badword%' ";
        }
        if(!empty($units2))
        {
            $sql2 = join(' or ',$units2);
            Yii::$app->db->createCommand("update {{%doc_real}} set is_badlogin=1 where $sql2")->execute();
        }
        $units3 = [];
        if(is_array($badWords3))foreach($badWords3 as $badword)
        {
            $units3[] = " title like '%$badword%' ";
        }
        if(!empty($units3))
        {
            $sql3 = join(' or ',$units3);
            Yii::$app->db->createCommand("update {{%doc_real}} set is_badvip=1 where $sql3")->execute();
        }
        $msgdata = ['error' => 0,'msg' => '操作成功'];
        echo_json($msgdata);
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

}

