<?php
namespace app\modules\doc\controllers\backend;
use app\common\controllers\BController;
use app\modules\doc\models\DocReal;
use app\modules\doc\models\DocPaylog;
use app\modules\doc\models\DocRealData;
use app\modules\ucenter\models\User;
use yii\db\Query;
use Yii;
class DataController extends BController
{
    public $layout = 'main';
    public function actionInit()
    {
        parent::init();

    }

    public function actionPaylog()
    {

        if (Yii::$app->request->isAjax) {
            $data = [];
            $subQuery = DocPaylog::find();
            $query = (new Query())
                ->from(['paylog' => $subQuery]) // 在这里使用了子查询
                ->leftJoin(['doc' => DocReal::tableName()], 'paylog.doc_id = doc.id')
                ->select('paylog.*,doc.title,doc.doc_type,doc.ext,doc.id as data_id');
            $params = Yii::$app->request->get('DocReal',[]);
            //加入日期筛选
            $otherParams = [];
            if(Yii::$app->request->get('start_date')&&Yii::$app->request->get('end_date'))
            {
                $otherParams[] = ['between', 'paylog.create_time',str_to_time(Yii::$app->request->get('start_date').' 00:00:00'),str_to_time(Yii::$app->request->get('end_date').' 23:59:59') ];
            }
            //加入用户筛选条件
            $params1 = Yii::$app->request->get('User',[]);
            if($params1['nick_name'])
            {
                $user = User::find()->where("nick_name='".$params1['nick_name']."'")->one();
                if(!empty($user))
                {
                    $otherParams[] = ['=', 'paylog.user_id',$user['user_id']];
                }

            }

            $query = mergeParams($query,$params,[],$otherParams);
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
            //处理用户名
            if(is_array($resultList))foreach($resultList as $result)
            {
                if($result['user_id']>0)$userIds[] = $result['user_id'];
                $docIds[] = $result['doc_id'];
            }
            $userList = \app\modules\ucenter\models\User::findAll($userIds);
            if(is_array($userList))foreach($userList as $user)
            {
                $userNames[$user->user_id] = $user->user_name;
                $nickNames[$user->user_id] = $user->nick_name;
            }
            $docDataResultList = DocRealData::findAll($docIds);
            if(is_array($docDataResultList))foreach($docDataResultList as $docDataResult)
            {
                $fileList[$docDataResult->id] = $docDataResult->file;
                $hashList[$docDataResult->id] = $docDataResult->hash;
            }

            foreach($resultList as $result)
            {

                $url = APP_URL.($result['doc_type']==2?'col':'doc').'/'.$result['data_id'].'/';
                if(Yii::$app->controller->module->higherconfig['htmlrule'])
                {
                    $url = rtrim($url,'/').'.html';
                }
                $ext = $result['ext']?'.'.$result['ext']:'';
                $data[] = array(
                    'log_id'=>$result['log_id'],
                    'title'=>"<a href='".$url."' target='_blank'>".$result['title'].$ext."</a>&nbsp;&nbsp;<a style='color:#3580e6' href='".getFileUrl(sys_auth($fileList[$result['doc_id']],'DECODE',$hashList[$result['doc_id']]))."' target='_blank'><span class='badge badge-soft-primary  font-size-12'>下载</span></a>",
                    'doc_type'=>DocReal::typeOptions($result['doc_type']),
                    'ext'=>$result['ext'],
                    'coin_num'=>$result['coin_num'],
                    'is_vip'=>DocPaylog::boolOptions($result['is_vip']),
                    'vip_free'=>DocPaylog::boolOptions($result['vip_free']),
                    'is_free'=>DocPaylog::boolOptions($result['is_free']),
                    'user_name'=>$result['user_id']>0?$nickNames[$result['user_id']].'('.$userNames[$result['user_id']].')':'',
                    'create_time'=>get_date($result['create_time'],'Y-m-d H:i')
                );
            }
            $result = ["total"=>$countQuery->count(),"totalNotFiltered"=>$countQuery->count(),"rows"=>$data];
            echo_json($result);
        }
        $this->tableTitle = array(
            array('field'=>'title','title'=>'标题','align'=>'left','class'=>'col-md-6'),
            array('field'=>'coin_num','title'=>'售价('.Yii::$app->params['coin']['coin_name'].')','align'=>'center','class'=>'col-md-1'),
            array('field'=>'vip_free','title'=>'VIP免费','align'=>'center','class'=>'col-md-1','sortable'=>true),
            array('field'=>'is_vip','title'=>'VIP专享','align'=>'center','class'=>'col-md-1','sortable'=>true),
            array('field'=>'is_free','title'=>'免费','align'=>'center','class'=>'col-md-1','sortable'=>true),
            array('field'=>'doc_type','title'=>'类型','align'=>'center','class'=>'col-md-1'),
            array('field'=>'user_name','title'=>'购买用户','align'=>'center'),
            array('field'=>'create_time','title'=>DocPaylog::getAttributeName('create_time'),'align'=>'center','sortable'=>true,'class'=>'col-md-2'),
        );
        $this->tableConfig = array('table'=>DocPaylog::shortTableName(),'url'=>$this->createRealUrl(['doc/data/paylog']),'setFieldUrl'=>$this->createRealUrl(['doc/data/setfield']),'idField'=>DocPaylog::modelPrimaryKey(),'checkbox'=>0,'dropmenu'=>1,'pagination'=>true,'pagesize'=>20,'refresh'=>true);
        return $this->render('paylog',array('model'=>new DocReal(),'model1'=>new User()));
    }



}

