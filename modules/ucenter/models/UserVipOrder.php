<?php

namespace app\modules\ucenter\models;
use app\modules\ucenter\models\User;
use Yii;

/**
 * This is the model class for table "{{%user_vip_order}}".
 *
 * @property int $order_id 订单ID
 * @property int $user_id 用户ID
 * @property int $vip_type VIP套餐类型
 * @property float $money 付款金额
 * @property int $days VIP有效期
 * @property int $coin_num 赠送金币数
 * @property string $settings 权限配置
 * @property int $expire_time 过期时间
 * @property int $create_time 开通日期
 * @property int $status 状态
 */
class UserVipOrder extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%user_vip_order}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['order_id'], 'required'],
            [['order_id', 'user_id', 'vip_type', 'days', 'coin_num',  'create_time', 'status'], 'integer'],
            [['money'], 'number'],
            [['settings'], 'string', 'max' => 1000],
            [['order_id'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'order_id' => Yii::t('attr','user_vip_order.order_id'),
            'user_id' => Yii::t('attr','user_vip_order.user_id'),
            'vip_type' => Yii::t('attr','user_vip_order.vip_type'),
            'money' => Yii::t('attr','user_vip_order.money'),
            'days' => Yii::t('attr','user_vip_order.days'),
            'coin_num' => Yii::t('attr','user_vip_order.coin_num'),
            'settings' => Yii::t('attr','user_vip_order.settings'),
            'expire_time' => Yii::t('attr','user_vip_order.expire_time'),
            'create_time' => Yii::t('attr','user_vip_order.create_time'),
            'status' => Yii::t('attr','user_vip_order.status'),
        ];
    }

    public function getUser()
    {
        return $this->user_id?User::findOne($this->user_id):null;
    }

    public function getVipType()
    {
        return $this->vip_type?UserVipType::findOne($this->vip_type):null;
    }

    public function userVipTypeOptions($k=0)
    {
        $resultList = UserVipType::find()->where("vip_cat='doc_vip_settings' and status=1 and showit=1")->orderBy(['list_order'=>SORT_ASC])->all();
        if(is_array($resultList))foreach($resultList as $result)
        {
            $options[$result->id] = $result->title;
        }
        if($k>0)return $options[$k];
        return $options;

    }
}
