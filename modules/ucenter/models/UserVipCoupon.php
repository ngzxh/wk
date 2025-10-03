<?php

namespace app\modules\ucenter\models;

use Yii;

/**
 * This is the model class for table "{{%user_vip_coupon}}".
 *
 * @property int $id ID
 * @property string $coupon_no 券号
 * @property int $vip_type VIP类型
 * @property float $sell_price 售价
 * @property float $payed_money 实付
 * @property int $user_id 用户
 * @property int $platform 核销渠道
 * @property int $used 已使用
 * @property int $create_time 生成时间
 * @property int $use_time 核销时间
 */
class UserVipCoupon extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%user_vip_coupon}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['vip_type'], 'required'],
            [['vip_type', 'user_id', 'platform', 'used', 'create_time', 'use_time'], 'integer'],
            [['sell_price', 'payed_money'], 'number'],
            [['coupon_no'], 'string', 'max' => 32],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('attr','user_vip_coupon.id'),
            'coupon_no' => Yii::t('attr','user_vip_coupon.coupon_no'),
            'vip_type' => Yii::t('attr','user_vip_coupon.vip_type'),
            'sell_price' => Yii::t('attr','user_vip_coupon.sell_price'),
            'platform' => Yii::t('attr','user_vip_coupon.platform'),
            'create_time' => Yii::t('attr','user_vip_coupon.create_time'),
            'used' => Yii::t('attr','user_vip_coupon.used'),
            'payed_money' => Yii::t('attr','user_vip_coupon.payed_money'),
            'user_id' => Yii::t('attr','user_vip_coupon.user_id'),
            'use_time' => Yii::t('attr','user_vip_coupon.use_time'),
        ];
    }
    //返回用户模型
    public function getUser()
    {
        return $this->user_id?User::findOne($this->user_id):null;
    }
}
