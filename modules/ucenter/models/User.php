<?php

namespace app\modules\ucenter\models;
use app\common\helpers\Identify;
use app\models\ContentModel;
use Yii;

/**
 * This is the model class for table "{{%user}}".
 *
 * @property int $user_id ID
 * @property string $user_name 用户名
 * @property string $user_pwd 密码
 * @property string $pay_pwd 支付密码
 * @property int $content_model_id 模型
 * @property int $group_id 用户组ID
 * @property int $user_group_level 用户组等级
 * @property string $email 电子邮箱
 * @property string $mobile 手机号码
 * @property string $nick_name 昵称
 * @property string $real_name 真实姓名
 * @property int $sex 性别1：男 2：女
 * @property string $birthday 生日
 * @property string $signature 个性签名
 * @property string $qq QQ
 * @property string $weixin 微信号
 * @property int $region_id 地区
 * @property string $address 详细地址
 * @property float $amount 账户金额
 * @property float $coin 虚拟币
 * @property float $point 积分
 * @property float $allpoint 累计积分
 * @property string $avatar 头像
 * @property string $weixin_img 微信二维码
 * @property int $request_from 注册来源
 * @property int $referer_id 推荐人ID
 * @property string $referer_ids 所有推荐ID
 * @property int $register_ip 注册IP
 * @property int $last_login_ip 最后登录IP
 * @property int $register_time 注册时间
 * @property int $last_login_time 最后登录时间
 * @property int $login_num 登录次数
 * @property int $open_home 开启主页
 * @property int $have_message 是否有未读消息
 * @property int $message_num 未读消息数量
 * @property int $is_lock 状态：1，锁定
 * @property int $disabled 1:禁用
 * @property int $is_delete 1:删除
 */
class User extends \app\common\models\EActiveRecord  implements \yii\web\IdentityInterface
{

    public  $access_token;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%user}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['content_model_id', 'group_id', 'user_group_level', 'sex', 'region_id', 'request_from', 'referer_id', 'register_ip', 'last_login_ip', 'register_time', 'last_login_time', 'login_num', 'open_home', 'open_upload', 'have_message', 'message_num', 'is_lock', 'disabled', 'is_delete'], 'integer'],
            [['birthday'], 'safe'],
            [['money', 'coin', 'point', 'allpoint','amount_money_income', 'coin_income', 'amount_coin_income'], 'number'],
            [['user_name', 'nick_name', 'real_name'], 'string', 'max' => 50],
            [['user_pwd', 'pay_pwd'], 'string', 'max' => 100],
            [['email', 'qq', 'weixin'], 'string', 'max' => 40],
            [['mobile'], 'string', 'max' => 11],
            [['signature', 'avatar', 'weixin_img'], 'string', 'max' => 500],
            [['address'], 'string', 'max' => 200],
            [['referer_ids'], 'string', 'max' => 1000],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'user_id' => 'ID',
            'user_name' => '用户名',
            'user_pwd' => '密码',
            'pay_pwd' => '支付密码',
            'content_model_id' => '用户模型',
            'group_id' => '用户组',
            'user_group_level' => '用户等级',
            'email' => '电子邮箱',
            'mobile' => '手机号码',
            'nick_name' => '昵称',
            'real_name' => '真实姓名',
            'sex' => '性别',
            'birthday' => '生日',
            'signature' => '个性签名',
            'qq' => 'QQ',
            'weixin' => '微信号',
            'region_id' => '地区',
            'address' => '详细地址',
            'money' => '账户金额',
            'coin' => '金币',
            'point' => '积分',
            'allpoint' => '累计积分',
            'amount_money_income' => '累计现金收益',
            'coin_income' => '金币收益',
            'amount_coin_income' => '累计金币收益',
            'avatar' => '头像',
            'weixin_img' => '微信二维码',
            'request_from' => '注册来源',
            'referer_id' => '推荐人',
            'referer_ids' => '所有推荐ID',
            'register_ip' => '注册IP',
            'last_login_ip' => '最后登录IP',
            'register_time' => '注册时间',
            'last_login_time' => '最后登录时间',
            'login_num' => '登录次数',
            'open_home' => '开启主页',
            'open_upload' => '允许上传',
            'have_message' => '是否有未读消息',
            'message_num' => '未读消息数量',
            'is_lock' => '状态：1，锁定',
            'disabled' => '1:禁用',
            'is_delete' => '1:删除',
        ];
    }


    /**
     * 生成 access_token
     */
    public function generateAccessToken($user,$request_from)
    {
        $this->access_token = randString();
        $existToken = UserToken::find()->where('token = :token and request_from = :request_from', [':token' => $this->access_token,':request_from' => $request_from])->one();
        if(!empty($existToken))//如果存在重复token
        {
            return $this->generateAccessToken($user,$request_from);
        }
        else
        {
            $tokenObj = new UserToken();
            $tokenObj->user_id = $user->user_id;
            $tokenObj->request_from = $request_from;
            $tokenObj->token = $this->access_token;
            $tokenObj->create_time = TIMESTAMP;
            $tokenObj->save();
            return $tokenObj;
        }

    }


    /**
     * 判断当前用户api_token是否有效
     */
    public  function validateAccessToken($user,$request_from)
    {

        $existToken = UserToken::find()->where('user_id = :user_id and request_from= :request_from', [':user_id' => $user->user_id,':request_from' => $request_from])->orderBy(['id' => SORT_DESC])->one();
        if(empty($existToken))
        {
            return false;
        }
        $token = $existToken->token;
        $timestamp = $existToken->create_time;
        $expire = Yii::$app->params['apiTokenExpire'];
        if(TIMESTAMP>=$timestamp+$expire)
        {
            return false;
        }
        else
        {
            $this->access_token = $token;
            return true;
        }
    }

    /**
     * 刷新生成token
     */
    public  function refreshAccessToken($user,$request_from)
    {
        $existToken = UserToken::find()->where('user_id = :user_id and request_from= :request_from', [':user_id' => $user->user_id,':request_from' => $request_from])->orderBy(['id' => SORT_DESC])->one();
        if(empty($existToken))
        {
            return false;
        }
        $timestamp = $existToken->create_time;
        $expire = Yii::$app->params['apiTokenExpire'];
        if(TIMESTAMP-300>=$timestamp+$expire)//提前5分钟
        {
            $existToken->status = 0;
            $existToken->save();
            $this->generateAccessToken($user,$request_from);
        }
        return true;
    }


    /**
     * 校验api_token是否有效
     */
    public static function isValidToken($token)
    {

        $existToken = UserToken::find()->where('token = :token', [':token' => $token])->orderBy(['id' => SORT_DESC])->one();
        if(empty($existToken))
        {
            return false;
        }
        $timestamp = $existToken->create_time;
        $expire = Yii::$app->params['apiTokenExpire'];
        if(TIMESTAMP>=$timestamp+$expire)
        {
            return false;
        }
        else
        {
            return true;
        }
    }

    /**
     * 根据api token 获取用户
     * @param $token
     * @return array|null|ActiveRecord
     */
    public static function findByApiToken($token)
    {
        $existToken = UserToken::find()->where('token = :token', [':token' => $token])->orderBy(['id' => SORT_DESC])->one();
        return static::findOne(['user_id' => $existToken->user_id]);
    }


    //获取用户最新的TOKEN
    public static function getToken($user_id,$request_from)
    {
        $tokenModel = UserToken::find()->where('user_id = :user_id and request_from= :request_from', [':user_id' => $user_id,':request_from' => $request_from])->orderBy(['id' => SORT_DESC])->limit(1)->one();
        return $tokenModel;
    }


    /**
     * 根据用户名查询用户
     * @param $username
     * @return array|null|ActiveRecord
     */
    public static function findByUsername($user_name)
    {
        return static::find()->where('user_name = :user_name', [':user_name' => $user_name])->one();
    }

    /**
     * @inheritdoc
     */

    public static function findIdentity($user_id)
    {
        return static::findOne(['user_id' => $user_id]);
    }



    /**
     * @inheritdoc
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        $existToken = UserToken::find()->where('token = :token', [':token' => $token])->orderBy(['id' => SORT_DESC])->one();
        if(empty($existToken))
        {
            return null;
        }
        // 如果token无效的话
        if(!static::isValidToken($token)) {
            return null;
        }
        return static::findOne(['user_id' => $existToken->user_id]);
    }

    /**
     * @inheritdoc
     */
    public function getId()
    {
        return $this->user_id;
    }
    /**
     * 生成 "remember me" 认证key
     */
    public function generateAuthKey()
    {
        $this->auth_key = randString();
    }
    /**
     * @inheritdoc
     */
    public function getAuthKey()
    {
        return $this->authKey;
    }

    /**
     * @inheritdoc
     */
    public function validateAuthKey($authKey)
    {
        return $this->authKey === $authKey;
    }

    //返回用户组
    public function getGroup()
    {
        return $this->group_id?UserGroup::findOne($this->group_id):null;
    }

    //返回用户组等级
    public function getGroupLevel()
    {
        return $this->user_group_level?UserGroupLevel::findOne($this->user_group_level):null;
    }

    //返回用户模型
    public function getModel()
    {
        return $this->content_model_id?ContentModel::findOne($this->content_model_id):null;
    }



    public  function vipInfo($vip_cat = 'doc_vip_settings'){
        $viptypeList = \app\modules\ucenter\models\UserVipType::find()->where("vip_cat='".$vip_cat."' and status=1")->all();
        $typeIds  = [];
        if(is_array($viptypeList))foreach($viptypeList as $vipType)
        {
            $typeIds[] = $vipType->id;
        }
        if(empty($typeIds))return false;
        $vipInfo = \app\modules\ucenter\models\UserVipOrder::find()->where("user_id='".$this->user_id."' and vip_type in(".join(',',$typeIds).") and status=1 and (expire_time>=".TIMESTAMP." or expire_time=0)")->orderBy(['order_id'=>SORT_DESC])->limit(1)->one();
        if(empty($vipInfo)){
            return false;
        }
        else
        {
            return $vipInfo;
        }
    }


    //当前用户的VIP特权
    public  function vipSettings($vip_cat = 'doc_vip_settings'){
        $vipInfo = $this->vipInfo($vip_cat);
        if(empty($vipInfo)){
            return false;
        }
        else
        {
            return string2array($vipInfo->settings);
        }
    }

    //获取VIP名称

    public  function vipName($vip_cat = 'doc_vip_settings'){
        $vipInfo = $this->vipInfo($vip_cat);
        if(empty($vipInfo)){
            return '';
        }
        else
        {
            $vipType = \app\modules\ucenter\models\UserVipType::find()->where('id='.$vipInfo->vip_type)->one();
            return $vipType->title;
        }
    }


    public function getDetail()
    {
        $tableName =  userDetailTable($this->content_model_id);
        //查询附表内容
        $sql = "select * from $tableName a  where a.user_id = ".$this->user_id."";
        $connection = Yii::$app->db;
        $data=$connection->createCommand($sql)->queryOne();
        return $data;
    }

    //更新用户的关联数量
    public static  function refreshData($user_id=0)
    {
        if(empty($user_id))
        {
            $user_id = Identify::getUserInfo(null,'user_id');
        }
        $user = User::findOne($user_id);
        $tableName =  userDetailTable($user->content_model_id);
        //文档数量（所有类型）
        $doc_num = \app\modules\doc\models\DocReal::find()->where("user_id=".$user['user_id']." and status=1 and is_delete = 0")->count();
        //合辑数量
        $collection_num = \app\modules\doc\models\DocReal::find()->where("user_id=".$user['user_id']." and status=1 and is_delete = 0 and doc_type=2")->count();
        $sql = "update $tableName set doc_num=$doc_num,collection_num=$collection_num  where user_id = ".$user_id."";
        $connection = Yii::$app->db;
        $connection->createCommand($sql)->execute();
        //$collection_num =  \app\modules\content\models\DocReal::find()->where("user_id=".$pageUser['user_id']." and status=1 ")->sum('downs');

    }

}
