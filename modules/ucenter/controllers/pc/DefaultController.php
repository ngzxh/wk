<?php
namespace app\modules\ucenter\controllers\pc;
use app\modules\doc\models\DocRealData;
use yii\db\Query;
use app\common\controllers\UController;
use app\modules\doc\models\DocPaylog;
use app\modules\doc\models\DocReal;
use app\modules\shopping\models\ShoppingOrder;
use app\modules\shopping\models\ShoppingAddress;
use app\modules\admin\models\Sysconfig;
use app\common\helpers\Identify;
use app\common\helpers\Cookie;
use app\common\components\SiteUrl;
use app\modules\ucenter\models\User;
use app\modules\ucenter\models\UserApplyCert;
use app\modules\ucenter\models\UserCoinLog;
use app\modules\ucenter\models\UserMoneyLog;
use app\modules\ucenter\models\UserOpenAuth;
use app\modules\ucenter\models\UserPointLog;
use app\modules\ucenter\models\UserFavorite;
use app\modules\ucenter\models\UserHistory;
use app\modules\ucenter\models\Message;
use app\modules\ucenter\models\MessageRead;
use app\modules\ucenter\models\ShareLog;
use app\modules\ucenter\models\UserWithdraw;
use Yii;

class DefaultController extends UController
{
    public $brand;

    public function behaviors()
    {
        $this->brand = Yii::$app->controller->module->baseconfig['brand'];
        return parent::behaviors();

    }


    public function actionIndex()
    {
        $bindMpmsg = UserOpenAuth::find()->where("user_id=".$this->userInfo['user_id']." and app='mpmsg'")->one();
        $cert3 = $this->userInfo['cert_'.getSysconfigValue('user_cert_type_id')];
        $cert4 = $this->userInfo['cert_'.getSysconfigValue('com_cert_type_id')];
        $payLogList = DocPaylog::find()->where('user_id='.$this->userInfo['user_id'])->limit(10)->all();
        return  $this->render('index',array('title'=>'用户中心 - '.$this->brand,'bindMpmsg'=>$bindMpmsg,'cert3'=>$cert3,'cert4'=>$cert4,'payLogList'=>$payLogList));
    }

    public function actionLogin()
    {

        return  $this->renderPartial('login',array('title'=>'登录 - '.$this->brand));
    }

    //用户退出
    public function actionLogout()
    {
        Identify::logout();
        Cookie::deleteCookie(Yii::$app->params['access_token_name']);
        Cookie::deleteCookie(Yii::$app->params['referPageName']);
        Cookie::deleteCookie(Yii::$app->params['shareArgName']);
        if (Yii::$app->request->isAjax) {
            echo json_encode(['error' => 0,'msg' => '您已安全退出','code'=>200]);
        }
        else
        {
            $this->showMessage(array('message'=>'您已安全退出','url'=>SiteUrl::home(),'time'=>3000));
        }

    }

    public function actionRegister()
    {

        return  $this->renderPartial('register',array('title'=>'注册账号 - '.$this->brand));
    }

    //找回密码
    public function actionForgetpwd()
    {
        return  $this->renderPartial('forgetpwd',array('title'=>'找回密码 - '.$this->brand));
    }

    public function actionCertindex()
    {
        $this->breadcrumbs[] =  ['label' => '实名认证','url' =>SiteUrl::certindex()];
        $certModel = UserApplyCert::find()->where("user_id=".$this->userInfo['user_id']." and cert_type=".getSysconfigValue('user_cert_type_id'))->one();
        $certcomModel = UserApplyCert::find()->where("user_id=".$this->userInfo['user_id']." and cert_type=".getSysconfigValue('com_cert_type_id'))->one();
        if($this->userInfo['cert_'.getSysconfigValue('user_cert_type_id')]||$certModel)
        {
            Yii::$app->controller->redirect(SiteUrl::certuser());
        }

        if($this->userInfo['cert_'.getSysconfigValue('com_cert_type_id')]||$certcomModel)
        {
            Yii::$app->controller->redirect(SiteUrl::certorg());
        }

        return  $this->render('certindex',array('title'=>'用户中心 - '.$this->brand));
    }

    public function actionCertuser()
    {

        $this->breadcrumbs[] =  ['label' => '实名认证','url' =>SiteUrl::certindex()];
        $certModel = UserApplyCert::find()->where("user_id=".$this->userInfo['user_id']." and cert_type=".getSysconfigValue('user_cert_type_id'))->one();
        if($certModel)$certInfo = string2array($certModel->cert_info);
        return  $this->render('certuser',array('title'=>'用户中心 - '.$this->brand,'certInfo'=>$certInfo,'certModel'=>$certModel));
    }

    public function actionCertorg()
    {

        $this->breadcrumbs[] =  ['label' => '实名认证','url' =>SiteUrl::certindex()];
        $certModel = UserApplyCert::find()->where("user_id=".$this->userInfo['user_id']." and cert_type=".getSysconfigValue('com_cert_type_id'))->one();
        if($certModel)$certInfo = string2array($certModel->cert_info);
        return  $this->render('certorg',array('title'=>'用户中心 - '.$this->brand,'certInfo'=>$certInfo,'certModel'=>$certModel));
    }


    public function actionAccount()
    {
        $this->breadcrumbs[] =  ['label' => '账号设置','url' =>SiteUrl::myaccount()];
        $tab = Yii::$app->request->get('tab',1);
        $model = User::findOne($this->userInfo['user_id']);
        $bindWx = UserOpenAuth::find()->where("user_id=".$this->userInfo['user_id']." and app='mp'")->one();
        $bindQq = UserOpenAuth::find()->where("user_id=".$this->userInfo['user_id']." and app='qq'")->one();
        $bindMpmsg = UserOpenAuth::find()->where("user_id=".$this->userInfo['user_id']." and app='mpmsg'")->one();
        return  $this->render('account',array('model'=>$model,'title'=>'用户中心 - '.$this->brand,'bindWx'=>$bindWx,'bindQq'=>$bindQq,'bindMpmsg'=>$bindMpmsg,'tab'=>$tab));
    }


    //金币充值
    public function actionCoincharge()
    {
        $coin_name = Yii::$app->controller->module->coinconfig['coin_name'];
        $coin_recharge_rate = Yii::$app->controller->module->coinconfig['coin_recharge_rate'];
        $chargenums = explode(",",Yii::$app->controller->module->coinconfig['chargenums']);
        $default_chargenum = Yii::$app->controller->module->coinconfig['default_chargenum'];
        $this->breadcrumbs[] =  ['label' => $coin_name.'充值','url' =>SiteUrl::coincharge()];
        return  $this->render('coincharge',array('title'=>$coin_name.'充值'.' - '.$this->brand,'coin_name'=>$coin_name,'coin_recharge_rate'=>$coin_recharge_rate,'return_url'=>SiteUrl::coinlog(),'chargenums'=>$chargenums,'default_chargenum'=>$default_chargenum));
    }

    //金币日志
    public function actionCoinlog()
    {
       /* Yii::$app->controller->topLeftTableMenu = [
            ['name'=>'测试','module'=>'ucenter','controller'=>'default','action'=>'edit','btn_class'=>'secondary'],
        ];*/
        $type = Yii::$app->request->get('type',1);
        $this->breadcrumbs[] =  ['label' => Yii::$app->controller->module->coinconfig['coin_name'].'明细','url' =>SiteUrl::coinlog()];
        if (Yii::$app->request->isAjax) {
            $query = UserCoinLog::find();
            $data = [];
            $initParams = ['user_id'=>$this->userInfo['user_id']];
            if($type==1)
            {
                $otherParams = [['=', 'field', 'coin']];
            }
            else
            {
                $otherParams = [['=', 'field', 'coin_income']];
            }

            $params = Yii::$app->request->get('UserCoinLog',[]);
            $query = mergeParams($query,$params,$initParams,$otherParams);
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
                $data[] = array('id'=>$result->id,'before_num'=>$result->before_num,'after_num'=>$result->after_num,'change_num'=>($result->change_type==1?'+':'-').$result->change_num,'change_type'=>$result->change_type,'create_time'=>get_date($result->create_time,'Y-m-d H:i'),'bak'=>$result->bak);
            }
            $result = ["total"=>$countQuery->count(),"totalNotFiltered"=>$countQuery->count(),"rows"=>$data];
            echo_json($result);
        }
        $this->tableTitle = array(
            array('field'=>'','title'=>UserCoinLog::getAttributeName('id'),'formatter'=>'numberFormatter','align'=>'center','sortable'=>false,'class'=>'col-md-2'),
            array('field'=>'before_num','title'=>UserCoinLog::getAttributeName('before_num'),'align'=>'center','class'=>'col-md-2'),
            array('field'=>'change_num','title'=>UserCoinLog::getAttributeName('change_num'),'align'=>'center','class'=>'col-md-2'),
            array('field'=>'after_num','title'=>UserCoinLog::getAttributeName('after_num'),'align'=>'center','class'=>'col-md-2'),
            array('field'=>'bak','title'=>UserCoinLog::getAttributeName('bak'),'align'=>'center','class'=>'col-md-2'),
            array('field'=>'create_time','title'=>UserCoinLog::getAttributeName('create_time'),'align'=>'center','sortable'=>true,'class'=>'col-md-2'),
        );
        $this->tableConfig = array('table'=>UserCoinLog::shortTableName(),'url'=>$this->createRealUrl(['ucenter/default/coinlog','type'=>$type]),'setFieldUrl'=>$this->createRealUrl(['ucenter/default/setfield']),'idField'=>UserCoinLog::modelPrimaryKey(),'checkbox'=>0,'dropmenu'=>1,'pagination'=>true,'pagesize'=>20,'refresh'=>true);
        return $this->render('coinlog',array('model'=>new UserCoinLog(),'title'=>Yii::$app->controller->module->coinconfig['coin_name'].'明细'.' - '.$this->brand,'type'=>$type));
    }


    //余额明细
    public function actionMoneylog()
    {

        $this->breadcrumbs[] =  ['label' => '余额明细','url' =>SiteUrl::moneylog()];
        if (Yii::$app->request->isAjax) {
            $query = UserMoneyLog::find();
            $data = [];
            $initParams = ['user_id'=>$this->userInfo['user_id']];
            $otherParams = [['>','status',0]];
            $params = Yii::$app->request->get('UserMoneyLog',[]);
            $query = mergeParams($query,$params,$initParams,$otherParams);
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
                $data[] = array('id'=>$result->id,'before_num'=>$result->before_num,'after_num'=>$result->after_num,'change_num'=>($result->change_type==1?'+':'-').$result->change_num,'change_type'=>$result->change_type,'create_time'=>get_date($result->create_time,'Y-m-d H:i'),'bak'=>$result->bak);
            }
            $result = ["total"=>$countQuery->count(),"totalNotFiltered"=>$countQuery->count(),"rows"=>$data];
            echo_json($result);
        }
        $this->tableTitle = array(
            array('field'=>'','title'=>UserMoneyLog::getAttributeName('id'),'formatter'=>'numberFormatter','align'=>'center','sortable'=>false,'class'=>'col-md-2'),
            array('field'=>'before_num','title'=>UserMoneyLog::getAttributeName('before_num'),'align'=>'center','class'=>'col-md-2'),
            array('field'=>'change_num','title'=>UserMoneyLog::getAttributeName('change_num'),'align'=>'center','class'=>'col-md-2'),
            array('field'=>'after_num','title'=>UserMoneyLog::getAttributeName('after_num'),'align'=>'center','class'=>'col-md-2'),
            array('field'=>'bak','title'=>UserMoneyLog::getAttributeName('bak'),'align'=>'center','class'=>'col-md-2'),
            array('field'=>'create_time','title'=>UserMoneyLog::getAttributeName('create_time'),'align'=>'center','sortable'=>true,'class'=>'col-md-2'),
        );
        $this->tableConfig = array('table'=>UserMoneyLog::shortTableName(),'url'=>$this->createRealUrl(['ucenter/default/moneylog']),'setFieldUrl'=>$this->createRealUrl(['ucenter/default/setfield']),'idField'=>UserMoneyLog::modelPrimaryKey(),'checkbox'=>0,'dropmenu'=>1,'pagination'=>true,'pagesize'=>20,'refresh'=>true);
        return $this->render('moneylog',array('model'=>new UserMoneyLog(),'title'=>'余额明细'.' - '.$this->brand));
    }

    //积分明细
    public function actionPointlog()
    {
        $this->breadcrumbs[] =  ['label' => Yii::$app->controller->module->pointconfig['point_name'].'明细','url' =>SiteUrl::pointlog()];
        if (Yii::$app->request->isAjax) {
            $query = UserPointLog::find();
            $data = [];
            $initParams = ['user_id'=>$this->userInfo['user_id']];
            $params = Yii::$app->request->get('UserPointLog',[]);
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
                $resultList = $query->orderBy(['create_time'=>SORT_DESC])->all();
            }
            foreach($resultList as $result)
            {
                $data[] = array('id'=>$result->id,'before_num'=>$result->before_num,'after_num'=>$result->after_num,'change_num'=>($result->change_type==1?'+':'-').$result->change_num,'change_type'=>$result->change_type,'create_time'=>get_date($result->create_time,'Y-m-d H:i'),'bak'=>$result->bak);
            }
            $result = ["total"=>$countQuery->count(),"totalNotFiltered"=>$countQuery->count(),"rows"=>$data];
            echo_json($result);
        }
        $this->tableTitle = array(
            array('field'=>'','title'=>UserPointLog::getAttributeName('id'),'formatter'=>'numberFormatter','align'=>'center','sortable'=>false,'class'=>'col-md-2'),
            array('field'=>'before_num','title'=>UserPointLog::getAttributeName('before_num'),'align'=>'center','class'=>'col-md-2'),
            array('field'=>'change_num','title'=>UserPointLog::getAttributeName('change_num'),'align'=>'center','class'=>'col-md-2'),
            array('field'=>'after_num','title'=>UserPointLog::getAttributeName('after_num'),'align'=>'center','class'=>'col-md-2'),
            array('field'=>'bak','title'=>UserPointLog::getAttributeName('bak'),'align'=>'center','class'=>'col-md-2'),
            array('field'=>'create_time','title'=>UserPointLog::getAttributeName('create_time'),'align'=>'center','sortable'=>true,'class'=>'col-md-2'),
        );

        $this->tableConfig = array('table'=>UserPointLog::shortTableName(),'url'=>$this->createRealUrl(['ucenter/default/pointlog']),'setFieldUrl'=>$this->createRealUrl(['ucenter/default/setfield']),'idField'=>UserPointLog::modelPrimaryKey(),'checkbox'=>0,'dropmenu'=>1,'pagination'=>true,'pagesize'=>20,'refresh'=>true);
        return $this->render('pointlog',array('model'=>new UserPointLog(),'title'=>Yii::$app->controller->module->pointconfig['point_name'].'明细'.' - '.$this->brand));
    }


    //下载记录
    public function actionDocpaylog()
    {

        $this->breadcrumbs[] =  ['label' => '我的下载','url' =>SiteUrl::docpaylog()];
        if (Yii::$app->request->isAjax) {
            $data = [];
            $subQuery = DocPaylog::find()
                ->where(['user_id' => $this->userInfo['user_id']]);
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

            if(is_array($resultList))foreach($resultList as $result)
            {
                $docIds[] = $result['doc_id'];
            }
            $docDataResultList = DocRealData::findAll($docIds);
            if(is_array($docDataResultList))foreach($docDataResultList as $docDataResult)
            {
                $fileList[$docDataResult->id] = $docDataResult->file;
                $hashList[$docDataResult->id] = $docDataResult->hash;
            }

            foreach($resultList as $result)
            {
                $result['table_name'] = 'doc_real';
                $url = getContentLink($result);
                $ext = $result['ext']?'.'.$result['ext']:'';
                $iconImg = "<img class='icog' src='".$this->assetsUrl."/images/icon/s-".DocReal::getExtImgName($result['ext']).".png'>";
                $data[] = array('log_id'=>$result['log_id'],'title'=>"<a href='".$url."' target='_blank'>".$iconImg.$result['title'].$ext."</a>&nbsp;&nbsp;<a style='color:#3580e6' href='".getFileUrl(sys_auth($fileList[$result['doc_id']],'DECODE',$hashList[$result['doc_id']]))."' target='_blank'><span class='badge badge-soft-primary  font-size-12'>下载</span></a>",'doc_type'=>DocReal::typeOptions($result['doc_type']),'ext'=>$result['ext'],'coin_num'=>$result['coin_num'],'create_time'=>get_date($result['create_time'],'Y-m-d H:i'));
            }
            $result = ["total"=>$countQuery->count(),"totalNotFiltered"=>$countQuery->count(),"rows"=>$data];
            echo_json($result);
        }
        $this->tableTitle = array(
            array('field'=>'title','title'=>'标题','align'=>'left','class'=>'col-md-8'),
            array('field'=>'doc_type','title'=>'类型','align'=>'center','class'=>'col-md-2'),
            array('field'=>'create_time','title'=>DocPaylog::getAttributeName('create_time'),'align'=>'center','sortable'=>true,'class'=>'col-md-2'),
        );
        $this->tableConfig = array('table'=>DocPaylog::shortTableName(),'url'=>$this->createRealUrl(['ucenter/default/docpaylog']),'setFieldUrl'=>$this->createRealUrl(['ucenter/default/setfield']),'idField'=>DocPaylog::modelPrimaryKey(),'checkbox'=>0,'dropmenu'=>1,'pagination'=>true,'pagesize'=>20,'refresh'=>true);
        return $this->render('docpaylog',array('model'=>new DocReal(),'title'=>'我的下载 - '.$this->brand));

    }

    //我的收藏
    public function actionMyfavorite()
    {
        $this->breadcrumbs[] =  ['label' => '我的收藏','url' =>SiteUrl::myfavorite()];
        //定义关联内容
        $searchModelName = 'DocReal';
        $searchModel = new DocReal();
        $table_name = Yii::$app->request->get('table_name','doc_real');
        if (Yii::$app->request->isAjax) {
            $data = [];
            $subQuery = UserFavorite::find()
                ->where(['user_id' => $this->userInfo['user_id'],'table_name'=>$table_name]);
            $query = (new Query())
                ->from(['favorite' => $subQuery]) // 在这里使用了子查询
                ->leftJoin(['content' => Yii::$app->db->tablePrefix.$table_name], 'favorite.data_id = content.id')
                ->select('favorite.id as favorid ,favorite.table_name,favorite.data_id,favorite.create_time as favortime,content.*');
            //配合搜索，这里找了个通用表名
            $params = Yii::$app->request->get($searchModelName,[]);
            $query = mergeParams($query,$params,[],[['!=','table_name','user']]);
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
                $resultList = $query->orderBy(['favortime'=>SORT_DESC])->all();
            }
            foreach($resultList as $result)
            {
                $url = getContentLink($result);
                $ext = $result['ext']?'.'.$result['ext']:'';
                $iconImg = $result['doc_type']?"<img class='icog' src='".$this->assetsUrl."/images/icon/s-".DocReal::getExtImgName($result['ext']).".png'>":'';
                $data[] = array(
                    'id'=>$result['favorid'],
                    'title'=>"<a href='".$url."' target='_blank'>".$iconImg.$result['title'].$ext."</a>",
                    'favortime'=>get_date($result['favortime'],'Y-m-d H:i')
                );
            }
            $result = ["total"=>$countQuery->count(),"totalNotFiltered"=>$countQuery->count(),"rows"=>$data];
            echo_json($result);
        }
        $this->tableTitle = array(
            array('field'=>'title','title'=>'标题','align'=>'left','class'=>'col-md-8'),
            array('field'=>'favortime','title'=>UserFavorite::getAttributeName('create_time'),'align'=>'center','sortable'=>true,'class'=>'col-md-2'),
            array('field'=>'operate','title'=>UserFavorite::getAttributeName('operate'),'align'=>'center','events'=>'window.operateEvents','formatter'=>'operateFormatter','class'=>'col-md-2'),
        );
        $this->tableConfig = array('table'=>UserFavorite::shortTableName(),'url'=>$this->createRealUrl(['ucenter/default/myfavorite']),'setFieldUrl'=>$this->createRealUrl(['ucenter/default/setfield']),'idField'=>UserFavorite::modelPrimaryKey(),'checkbox'=>0,'dropmenu'=>1,'pagination'=>true,'pagesize'=>20,'refresh'=>true);
        Yii::$app->controller->operTableMenu = [
            ['name'=>'删除','module'=>'ucenter','controller'=>'default','action'=>'delfavor','icon_class'=>'mdi mdi-trash-can text-danger','menu_type'=>15],
        ];
        return $this->render('myfavorite',array('model'=>$searchModel,'title'=>'我的收藏 - '.$this->brand));
    }

    //删除收藏
    public function actionDelfavor()
    {
        $id = $this->getKeyId();
        $model = UserFavorite::findOne($id);
        check_record_exists($model);
        $this->checkRights($this->userInfo['user_id'],$model);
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


    //我的关注
    public function actionMyfocus()
    {

        $this->breadcrumbs[] =  ['label' => '我的关注','url' =>SiteUrl::myfocus()];
        //定义关联内容
        $table_name = 'user';
        $searchModelName = 'User';
        $searchModel = new User();
        if (Yii::$app->request->isAjax) {
            $data = [];
            $subQuery = UserFavorite::find()
                ->where(['user_id' => $this->userInfo['user_id'],'table_name'=>$table_name]);
            $query = (new Query())
                ->from(['favorite' => $subQuery]) // 在这里使用了子查询
                ->leftJoin(['content' => Yii::$app->db->tablePrefix.$table_name], 'favorite.data_id = content.user_id')
                ->select('favorite.id as favorid ,favorite.table_name,favorite.data_id,favorite.create_time as favortime,content.*');
            //配合搜索，这里找了个通用表名
            $params = Yii::$app->request->get($searchModelName,[]);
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
                $resultList = $query->orderBy(['favortime'=>SORT_DESC])->all();
            }

            foreach($resultList as $result)
            {
                $upage = Yii::$app->controller->getUpage($result['user_id'],$result['open_home']);
                $avatar = Yii::$app->controller->makeAvatar(Yii::$app->controller->getOwneravatar($result['user_id'],$result['avatar']),200,200);
                $data[] = array(
                    'id'=>$result['favorid'],
                    'title'=>'<a '.$upage.'><div class="avatar-xs" style="margin:0 auto;"><img src="'.$avatar.'" class="avatar-title rounded-circle" style="background:#fff;"></div>'.Yii::$app->controller->getOwnername($result['user_id'],$result['nick_name']).'</a>',
                    'favortime'=>get_date($result['favortime'],'Y-m-d H:i')
                );
            }
            $result = ["total"=>$countQuery->count(),"totalNotFiltered"=>$countQuery->count(),"rows"=>$data];
            echo_json($result);
        }
        $this->tableTitle = array(
            array('field'=>'','title'=>UserFavorite::getAttributeName('id'),'formatter'=>'numberFormatter','align'=>'center','sortable'=>false,'class'=>'col-md-2'),
            array('field'=>'title','title'=>'用户','align'=>'center','class'=>'col-md-6'),
            array('field'=>'favortime','title'=>'关注时间','align'=>'center','sortable'=>true,'class'=>'col-md-2'),
            array('field'=>'operate','title'=>UserFavorite::getAttributeName('operate'),'align'=>'center','events'=>'window.operateEvents','formatter'=>'operateFormatter','class'=>'col-md-2'),
        );
        $this->tableConfig = array('table'=>UserFavorite::shortTableName(),'url'=>$this->createRealUrl(['ucenter/default/myfocus']),'setFieldUrl'=>$this->createRealUrl(['ucenter/default/setfield']),'idField'=>UserFavorite::modelPrimaryKey(),'checkbox'=>0,'dropmenu'=>1,'pagination'=>true,'pagesize'=>10,'refresh'=>true);
        Yii::$app->controller->operTableMenu = [
            ['name'=>'删除','module'=>'ucenter','controller'=>'default','action'=>'delfocus','icon_class'=>'mdi mdi-trash-can text-danger','menu_type'=>15],
        ];
        return $this->render('myfocus',array('model'=>$searchModel,'title'=>'我的关注 - '.$this->brand));
    }

    //删除关注
    public function actionDelfocus()
    {
        $id = $this->getKeyId();
        $model = UserFavorite::findOne($id);
        check_record_exists($model);
        $this->checkRights($this->userInfo['user_id'],$model);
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


    //我的足迹
    public function actionMyhistory()
    {

        $this->breadcrumbs[] =  ['label' => '我的足迹','url' =>SiteUrl::myhistory()];
        //定义关联内容
        $table_name = Yii::$app->request->get('table_name','doc_real');
        $searchModelName = 'DocReal';
        $searchModel = new DocReal();
        if (Yii::$app->request->isAjax) {
            $data = [];
            $subQuery = UserHistory::find()
                ->where(['user_id' => $this->userInfo['user_id'],'table_name'=>$table_name]);
            $query = (new Query())
                ->from(['history' => $subQuery]) // 在这里使用了子查询
                ->leftJoin(['content' => Yii::$app->db->tablePrefix.$table_name], 'history.data_id = content.id')
                ->select('history.table_name,history.data_id,history.create_time as histime,content.*')
                ->groupBy('data_id');
            //搜索
            $params = Yii::$app->request->get($searchModelName,[]);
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
                $resultList = $query->orderBy(['histime'=>SORT_DESC])->all();
            }
            foreach($resultList as $result)
            {
                $url = getContentLink($result);
                $ext = $result['ext']?'.'.$result['ext']:'';
                $iconImg = $result['doc_type']?"<img class='icog' src='".$this->assetsUrl."/images/icon/s-".DocReal::getExtImgName($result['ext']).".png'>":'';
                $data[] = array(
                    'title'=>"<a href='".$url."' target='_blank'>".$iconImg.$result['title'].$ext."</a>",
                    'create_time'=>get_date($result['histime'],'Y-m-d H:i'));
            }
            $result = ["total"=>$countQuery->count(),"totalNotFiltered"=>$countQuery->count(),"rows"=>$data];
            echo_json($result);
        }
        $this->tableTitle = array(
            array('field'=>'title','title'=>DocReal::getAttributeName('title'),'align'=>'left','class'=>'col-md-10'),
            array('field'=>'create_time','title'=>UserHistory::getAttributeName('create_time'),'align'=>'center','sortable'=>true,'class'=>'col-md-2')
        );
        $this->tableConfig = array('table'=>UserHistory::shortTableName(),'url'=>$this->createRealUrl(['ucenter/default/myhistory']),'setFieldUrl'=>$this->createRealUrl(['ucenter/default/setfield']),'idField'=>UserHistory::modelPrimaryKey(),'checkbox'=>0,'dropmenu'=>1,'pagination'=>true,'pagesize'=>20,'refresh'=>true);
        return $this->render('myhistory',array('model'=>$searchModel,'title'=>'我的足迹 - '.$this->brand));

    }


    //购买记录
    public function actionMyorder()
    {
        $this->breadcrumbs[] =  ['label' => '购买记录','url' =>SiteUrl::myorder()];
        if (Yii::$app->request->isAjax) {
            $query = ShoppingOrder::find();
            $data = [];
            $initParams = ['user_id'=>$this->userInfo['user_id'],'parent_order_id'=>0];
            $params = Yii::$app->request->get('ShoppingOrder',[]);
            $otherParams = [
                ['>', 'status', 0],
            ];
            $query = mergeParams($query,$params,$initParams,$otherParams);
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
                $resultList = $query->orderBy(['order_id'=>SORT_DESC])->all();
            }
            foreach($resultList as $result)
            {
                $orderInfo = array(
                    'order_id'=>$result->order_id,
                    'order_sn'=>$result->order_sn,
                    'pay_credit'=>$result->pay_credit,
                    'total_price'=>$result->total_price,
                    'remark'=>$result->remark,
                    'create_time'=>get_date($result->create_time,'Y-m-d H:i'),
                    'pay_time'=>get_date($result->pay_time,'Y-m-d H:i'),
                    'pay_method'=>$result->pay_method,
                    'is_virtual'=>$result->is_virtual,
                    'status'=>$result->status,
                    'typename'=>$result->typename,
                    'goodslist'=>$result->goodslist,
                );
                $data[] = array('html'=>$this->_getOrderHtml($orderInfo));
            }
            $result = ["total"=>$countQuery->count(),"totalNotFiltered"=>$countQuery->count(),"rows"=>$data];
            echo_json($result);
        }
        $this->tableTitle = array(
            array('field'=>'html','title'=>'html','align'=>'center','class'=>'col-md-12'),
        );

        $this->tableConfig = array('table'=>ShoppingOrder::shortTableName(),'url'=>$this->createRealUrl(['ucenter/default/myorder']),'setFieldUrl'=>$this->createRealUrl(['ucenter/default/setfield']),'idField'=>ShoppingOrder::modelPrimaryKey(),'checkbox'=>0,'dropmenu'=>1,'pagination'=>true,'pagesize'=>5,'refresh'=>true,'showHeader'=>false,'tableClass'=>'table mb-0');
        return $this->render('myorder',array('title'=>'购买记录 - '.$this->brand,'model'=>new ShoppingOrder()));
    }

    private function _getOrderHtml($orderInfo)
    {
        $html = '';
        if($orderInfo['is_virtual']==1||$orderInfo['is_virtual']==0)
        {
            $html .= '<div class="dlist">';
            $html .= '<div class="danlist_top flexbetwen">';
            $html .= '<span class="tit">'.$orderInfo['typename'].'</span>';
            $html .= '<span class="payfor">实付款：'.$orderInfo['total_price'].'元（'.getSysconfigValue('pay_method',$orderInfo['pay_method']).'）<button type="button" class="btn btn-light yibtn btn-sm orderstatus'.$orderInfo['status'].'">'.getSysconfigValue('order_status',$orderInfo['status']).'</button></span>';
            $html .= '</div>';
            $html .= '<div class="danlist_desc flexbetwen">';
            $html .= '<span>订单号：'.$orderInfo['order_sn'].'</span>';
            $html .= '<span style="width:400px;text-align:left;">详情：'.$orderInfo['goodslist'][0]['title'].' x '.$orderInfo['goodslist'][0]['num'].'</span>';
            $html .= '<span>'.$orderInfo['create_time'].'</span>';
            $html .= '</div>';
            $html .= '</div>';
        }
        else
        {
            $html .= '<div class="dlist adisp">';
            $html .= '<div class="danlist_top flexbetwen astart">';
            $html .= '<div class="doc">';
            $html .= '<img src="../assets/images/001.jpg"/>';
            $html .= '<img class="ico" src="../assets/images/icon/3.png"/>';
            $html .= '</div>';
            $html .= '<div class="addres">';
            $html .= '<div class="topy flexbetwen">';
            $html .= '<div class="ptop">';
            $html .= '<div class="tit">广东省韶关市曲江区马坝镇东城雅居  19栋2单元9楼</div>';
            $html .= '<div class="time">黎先生  13767476371</div>';
            $html .= '</div>';
            $html .= '<span class="payfor">实付款：'.$orderInfo['total_price'].'元（'.getSysconfigValue('pay_method',$orderInfo['pay_method']).'） <button type="button" class="btn btn-light yibtn btn-sm orderstatus'.$orderInfo['status'].'">'.getSysconfigValue('order_status',$orderInfo['status']).'</button></span>';
            $html .= '</div>';
            $html .= '<div class="danlist_desc flexbetwen astart">';
            $html .= '<div>订单号：'.$orderInfo['order_sn'].'&nbsp时间：'.$orderInfo['pay_time'].'</div>';
            $html .= '<span>';
            $html .= '<div class="dropdown dpplist">';
            $html .= '<a class="text-muted font-size-16" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">';
            $html .= '<i class="mdi mdi-dots-horizontal"></i></a>';
            $html .= '<div class="dropdown-menu dropdown-menu-end">';
            $html .= '<a class="dropdown-item" href="#">编辑</a>';
            $html .= '<div class="dropdown-divider"></div>';
            $html .= '<a class="dropdown-item" href="#">删除</a>';
            $html .= '</div>';
            $html .= '</div>';
            $html .= '</span>';
            $html .= '</div>';
            $html .= '</div>';
            $html .= '</div>';
            $html .= '</div>';
        }
        return $html;

    }

    //收货地址
    public function actionMyaddress()
    {
        $this->breadcrumbs[] =  ['label' => '收货地址','url' =>SiteUrl::myaddress()];
        if (Yii::$app->request->isAjax) {
            $query = ShoppingAddress::find();
            $data = [];
            $initParams = ['user_id'=>$this->userInfo['user_id'],'is_del'=>0];
            $params = Yii::$app->request->get('ShoppingAddress',[]);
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
                $resultList = $query->orderBy(['address_id'=>SORT_DESC])->all();
            }
            foreach($resultList as $result)
            {
                $data[] = array('address_id'=>$result->address_id,'name'=>$result->name,'mobile'=>$result->mobile,'title'=>$result->province.$result->city.$result->area.$result->address,'is_default'=>$result->boolOptions($result->is_default));
            }
            $result = ["total"=>$countQuery->count(),"totalNotFiltered"=>$countQuery->count(),"rows"=>$data];
            echo_json($result);
        }
        $this->tableTitle = array(
            array('field'=>'name','title'=>ShoppingAddress::getAttributeName('name'),'align'=>'center','class'=>'col-md-2'),
            array('field'=>'mobile','title'=>ShoppingAddress::getAttributeName('mobile'),'align'=>'center','formatter'=>'editFormatter','class'=>'col-md-2'),
            array('field'=>'title','title'=>ShoppingAddress::getAttributeName('title'),'align'=>'center','class'=>'col-md-5'),
            array('field'=>'is_default','title'=>ShoppingAddress::getAttributeName('is_default'),'align'=>'center','class'=>'col-md-1'),
            array('field'=>'operate','title'=>ShoppingAddress::getAttributeName('operate'),'align'=>'center','events'=>'window.operateEvents','formatter'=>'operateFormatter','class'=>'col-md-2'),
        );
        $this->tableConfig = array('table'=>ShoppingAddress::shortTableName(),'url'=>$this->createRealUrl(['ucenter/default/myaddress']),'setFieldUrl'=>$this->createRealUrl(['ucenter/default/setfield']),'idField'=>ShoppingAddress::modelPrimaryKey(),'checkbox'=>0,'dropmenu'=>1,'pagination'=>true,'pagesize'=>10,'refresh'=>true);

        Yii::$app->controller->topRightTableMenu = [
            ['name'=>'添加地址','module'=>'ucenter','controller'=>'default','action'=>'addaddress','pop_large'=>1,'icon_class'=>'bx bx-plus','btn_class'=>'primary','menu_type'=>5,'api'=>true]
        ];

        Yii::$app->controller->operTableMenu = [
            ['name'=>'编辑','module'=>'ucenter','controller'=>'default','action'=>'editaddress','pop_large'=>1,'icon_class'=>'mdi mdi-pencil text-success','menu_type'=>11,'api'=>true],
            ['name'=>'删除','url'=>API_URL.'shop/deladdress','icon_class'=>'mdi mdi-trash-can text-danger','menu_type'=>15,'api'=>true],
        ];

        return $this->render('myaddress',array('title'=>'收货地址 - '.$this->brand,'model'=>new ShoppingAddress()));
    }

    //编辑地址
    public function actionEditaddress()
    {
        $address_id = $this->getKeyId('address_id');
        $model = ShoppingAddress::findOne($address_id);
        check_record_exists($model);
        $this->checkRights($this->userInfo['user_id'],$model);
        return $this->renderAjax('editaddress',array('model'=>$model));
    }

    //添加地址
    public function actionAddaddress()
    {
        $model = new ShoppingAddress();
        return $this->renderAjax('editaddress',array('model'=>$model));
    }

    //我的邀请
    public function actionMyinvite()
    {
        $this->breadcrumbs[] =  ['label' => '我的推广','url' =>SiteUrl::myinvite()];
        $table_name = 'user';
        $data_id = $this->userInfo['user_id'];
        $shareLog = createShareNo($table_name,$data_id,$data_id);
        $shareUrl = SiteUrl::home($shareLog->share_no);
        if (Yii::$app->request->isAjax) {
            $query = User::find();
            $data = [];
            $initParams = ['referer_id'=>$this->userInfo['user_id']];
            $params = Yii::$app->request->get('User',[]);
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
                $resultList = $query->orderBy(['register_time'=>SORT_DESC])->all();
            }
            foreach($resultList as $result)
            {
                $avatar = Yii::$app->controller->makeAvatar(Yii::$app->controller->getOwneravatar($result->user_id,$result->avatar),200,200);
                $data[] = array(
                    'user_id'=>$result->user_id,
                    'nick_name'=>$result->nick_name,
                    'avatar'=>$result->avatar,
                    'register_time'=>get_date($result->register_time,'Y-m-d H:i'),
                    'title'=>'<div class="avatar-xs" style="margin:0 auto;"><img src="'.$avatar.'" class="avatar-title rounded-circle" style="background:#fff;"></div>'.Yii::$app->controller->getOwnername($result->user_id,$result->nick_name).'</a>',
                );
            }
            $result = ["total"=>$countQuery->count(),"totalNotFiltered"=>$countQuery->count(),"rows"=>$data];
            echo_json($result);
        }
        $this->tableTitle = array(
            array('field'=>'','title'=>'ID','formatter'=>'numberFormatter','align'=>'center','sortable'=>false,'class'=>'col-md-2'),
            array('field'=>'title','title'=>'用户','align'=>'center','class'=>'col-md-8'),
            array('field'=>'register_time','title'=>User::getAttributeName('register_time'),'align'=>'center','sortable'=>true,'class'=>'col-md-2'),
        );
        $inviteNum = User::find()->where("referer_id = ".$this->userInfo['user_id'])->count();
        $this->tableConfig = array('table'=>User::shortTableName(),'url'=>$this->createRealUrl(['ucenter/default/myinvite']),'setFieldUrl'=>$this->createRealUrl(['ucenter/default/setfield']),'idField'=>User::modelPrimaryKey(),'checkbox'=>0,'dropmenu'=>1,'pagination'=>true,'pagesize'=>10,'refresh'=>true);
        return $this->render('myinvite',array('title'=>'我的推广 - '.$this->brand,'shareUrl'=>$shareUrl,'inviteNum'=>$inviteNum));

    }

    //我的消息
    public function  actionMymsg()
    {
        $type = Yii::$app->request->get('type',0);

        //系统消息数量统计
        $sysmsgCount = Message::find()->where("message_type=1")->count();
        $delsysmsgCount = MessageRead::find()->where("user_id=".$this->userInfo['user_id']." and is_delete=1")->count();
        $sysmsgCount -= $delsysmsgCount;
        //站内信数量统计
        $commsgCount = Message::find()->where("message_type=0 and to_user=".$this->userInfo['user_id']." and to_delete=0")->count();

        //已读站内信
        $comreadedIds = Yii::$app->db->createCommand("SELECT m_id FROM {{%message}} where message_type=0 and to_user=".$this->userInfo['user_id']." and have_read=1 and to_delete=0")->queryColumn();
        //已读系统消息
        $sysreadedIds = Yii::$app->db->createCommand("SELECT m_id FROM {{%message_read}} where user_id=".$this->userInfo['user_id']." and is_delete=0")->queryColumn();
        $readedIds = array_merge($comreadedIds,$sysreadedIds);
        //已删除站内信
        $comdelIds = Yii::$app->db->createCommand("SELECT m_id FROM {{%message}} where message_type=0 and to_user=".$this->userInfo['user_id']." and to_delete=1")->queryColumn();
        //已删除系统消息
        $sysdelIds = Yii::$app->db->createCommand("SELECT m_id FROM {{%message_read}} where user_id=".$this->userInfo['user_id']."  and is_delete=1")->queryColumn();
        $delIds = array_merge($comdelIds,$sysdelIds);


        if (Yii::$app->request->isAjax) {
            $query = Message::find();
            $data = [];
            $initParams = $type==1?[]:['to_user'=>$this->userInfo['user_id']];
            $otherParams = [['=','message_type',$type]];
            if(!empty($delIds))$otherParams[] = ['not in','m_id',$delIds];
            $params = Yii::$app->request->get('Message',[]);
            $query = mergeParams($query,$params,$initParams,$otherParams);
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
                $resultList = $query->orderBy(['sent_time'=>SORT_DESC])->all();
            }
            foreach($resultList as $result)
            {

                $data[] = array(
                    'm_id'=>$result->m_id,
                    'message'=>$this->_initMsg($result,$readedIds),
                    'content'=>$result->content,
                );
            }
            $result = ["total"=>$countQuery->count(),"totalNotFiltered"=>$countQuery->count(),"rows"=>$data];
            echo_json($result);
        }

        $this->tableTitle = array(
            array('field'=>'m_id','checkbox'=>false,'formatter'=>'checkboxFormatter','class'=>'col-md-1'),
            array('field'=>'message','title'=>'消息','align'=>'left','class'=>'col-md-9'),
            array('field'=>'operate','title'=>Message::getAttributeName('operate'),'align'=>'center','events'=>'window.operateEvents','formatter'=>'operateFormatter','class'=>'col-md-2'),
        );

        $this->tableConfig = array('table'=>Message::shortTableName(),'url'=>$this->createRealUrl(['ucenter/default/mymsg','type'=>$type]),'setFieldUrl'=>$this->createRealUrl(['ucenter/default/setfield']),'idField'=>Message::modelPrimaryKey(),'checkbox'=>1,'dropmenu'=>1,'pagination'=>true,'pagesize'=>10,'refresh'=>true);

        Yii::$app->controller->operTableMenu = [
            ['name'=>'标记已读','url'=>API_URL.'user/readmsg','icon_class'=>'mdi mdi-file-edit text-success','menu_type'=>17,'api'=>true],
            ['name'=>'查看详情','module'=>'ucenter','controller'=>'default','action'=>'viewmsg','pop_large'=>0,'icon_class'=>'mdi mdi-file-eye text-info','menu_type'=>12],
            ['name'=>'删除','url'=>API_URL.'user/delmsg','icon_class'=>'mdi mdi-trash-can text-danger','menu_type'=>15,'api'=>true],
        ];

        Yii::$app->controller->topLeftTableMenu = [
            ['name'=>'标记已读','url'=>API_URL.'user/readmsg','icon_class'=>'bx bx-edit-alt','btn_class'=>'secondary','menu_type'=>3,'api'=>true],
            ['name'=>'批量删除','url'=>API_URL.'user/delmsg','icon_class'=>'bx bx-trash','btn_class'=>'secondary','menu_type'=>4,'api'=>true],
        ];

        return $this->render('mymsg',array('title'=>'我的消息 - '.$this->brand,'type'=>$type,'sysmsgCount'=>$sysmsgCount,'commsgCount'=>$commsgCount));

    }

    private function _initMsg($result,$readedIds)
    {
        $style = !in_array($result->m_id,$readedIds)?'style="font-weight:bold;"':'';
        $html = '<h5 class="font-size-13 text-truncate mb-1">';
        $html .= '<a href="javascript: void(0);" class="text-dark" '.$style.'>'.$result->subject.'</a></h5>';
        $html .= '<p class="text-muted mb-0">'.get_date($result->sent_time,'Y-m-d H:i').'</p>';
		return $html;
    }

    //查看消息详情
    public function actionViewmsg()
    {
        $m_id = $this->getKeyId('m_id');
        $model = Message::findOne($m_id);
        check_record_exists($model);
        if($model->message_type==0)
        {
            $this->checkRights($this->userInfo['user_id'],$model,'to_user');
        }
        echo "<div style='line-height:35px;margin-bottom:20px;'>".$model->content."</div>";
        exit;
    }

    //提现账户
    public function actionSetbank()
    {
        if(!$this->userInfo['cert_'.getSysconfigValue('com_cert_type_id')]&&!$this->userInfo['cert_'.getSysconfigValue('user_cert_type_id')])
        {
            $this->showMessage(array('class'=>'error','message'=>'您暂无操作权限，请进行实名认证','url'=>SiteUrl::certindex(),'time'=>2000),1);
        }
        $type = Yii::$app->request->get('type',1);
        //获取认证名称
        $certModel = UserApplyCert::find()->where("user_id=".$this->userInfo['user_id']." and cert_type=".getSysconfigValue('com_cert_type_id'))->one();
        if($certModel)
        {
            $certInfo = string2array($certModel->cert_info);
            $real_name = $certInfo['com_name'];
        }
        else
        {
            $certModel = UserApplyCert::find()->where("user_id=".$this->userInfo['user_id']." and cert_type=".getSysconfigValue('user_cert_type_id'))->one();
            $certInfo = string2array($certModel->cert_info);
            $real_name = $certInfo['real_name'];
        }
        $bankTypes = getSysconfigValue('bank_type');

        return $this->render('setbank',array('title'=>'提现账户 - '.$this->brand,'type'=>$type,'real_name'=>$real_name,'userInfo'=>$this->userInfo,'bankTypes'=>$bankTypes));
    }



    //提现
    public function actionWithdraw()
    {
        if(!$this->userInfo['cert_'.getSysconfigValue('com_cert_type_id')]&&!$this->userInfo['cert_'.getSysconfigValue('user_cert_type_id')])
        {
            $this->showMessage(array('class'=>'error','message'=>'您暂无操作权限，请进行实名认证','url'=>SiteUrl::certindex(),'time'=>2000),1);
        }

        if(!$this->userInfo['alipay_account']&&!$this->userInfo['bank_no'])
        {
            $this->showMessage(array('class'=>'error','message'=>'您暂无操作权限，请设置提现账户','url'=>SiteUrl::setbank(),'time'=>2000),1);
        }
        $tab = Yii::$app->request->get('tab',1);
        $bankTypes = getWithdrawBank($this->userInfo);
        //读取提现记录
        if (Yii::$app->request->isAjax) {
            $query = UserWithdraw::find();
            $data = [];
            $initParams = ['user_id'=>$this->userInfo['user_id']];
            $params = Yii::$app->request->get('UserWithdraw',[]);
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
                $resultList = $query->orderBy(['create_time'=>SORT_DESC])->all();
            }
            foreach($resultList as $result)
            {
                $data[] = array(
                    'id'=>$result->id,
                    'title'=>$result->title,
                    'real_name'=>$result->real_name,
                    'account'=>$result->account,
                    'money'=>$result->money,
                    'fee'=>$result->fee,
                    'real_money'=>$result->real_money,
                    'process_result'=>getSysconfigValue('withdraw_process_result',$result->process_result)?getSysconfigValue('withdraw_process_result',$result->process_result):'待处理',
                    'bak'=>$result->bak,
                    'create_time'=>get_date($result->create_time,'Y-m-d H:i'),
                    'process_time'=>$result->process_time>0?get_date($result->process_time,'Y-m-d H:i'):''
                );
            }
            $result = ["total"=>$countQuery->count(),"totalNotFiltered"=>$countQuery->count(),"rows"=>$data];
            echo_json($result);
        }

        $this->tableTitle = array(
            array('field'=>'title','title'=>UserWithdraw::getAttributeName('title'),'align'=>'center','class'=>'col-md-2'),
            array('field'=>'real_name','title'=>UserWithdraw::getAttributeName('real_name'),'align'=>'center','class'=>'col-md-2'),
            array('field'=>'account','title'=>UserWithdraw::getAttributeName('account'),'align'=>'center','class'=>'col-md-3'),
            array('field'=>'money','title'=>UserWithdraw::getAttributeName('money'),'align'=>'center','class'=>'col-md-1'),
            array('field'=>'fee','title'=>UserWithdraw::getAttributeName('fee'),'align'=>'center','class'=>'col-md-1'),
            array('field'=>'real_money','title'=>UserWithdraw::getAttributeName('real_money'),'align'=>'center','class'=>'col-md-1'),
            array('field'=>'process_result','title'=>UserWithdraw::getAttributeName('process_result'),'align'=>'center','class'=>'col-md-1'),
            array('field'=>'create_time','title'=>UserWithdraw::getAttributeName('create_time'),'align'=>'center','class'=>'col-md-1','sortable'=>true),
        );
        $this->tableConfig = array('table'=>UserWithdraw::shortTableName(),'url'=>$this->createRealUrl(['ucenter/default/withdraw','tab'=>$tab]),'setFieldUrl'=>$this->createRealUrl(['ucenter/default/setfield']),'idField'=>UserWithdraw::modelPrimaryKey(),'checkbox'=>0,'dropmenu'=>1,'pagination'=>true,'pagesize'=>20,'refresh'=>true);
        return $this->render('withdraw',array('title'=>'申请提现 - '.$this->brand,'tab'=>$tab,'bankTypes'=>$bankTypes,'userInfo'=>$this->userInfo));
    }


    //兑换VIP
    public function  actionDuivip()
    {

        return $this->render('duivip',array('title'=>'兑换'.$this->module->baseconfig['viptit'].' - '.$this->brand));

    }
}
