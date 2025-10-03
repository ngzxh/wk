<?php

namespace app\modules\ucenter\models;

use Yii;

/**
 * This is the model class for table "{{%user_vip_type}}".
 *
 * @property int $id ID
 * @property string $title 名称
 * @property string $sub_title 副标题
 * @property string $ad_title 广告语
 * @property int $months 会员月数
 * @property int $days 会员天数
 * @property float $old_price 原价
 * @property float $price 现价
 * @property string|null $settings 特权
 * @property int $is_recommend 是否推荐
 * @property int $status 状态
 * @property int $create_time 创建时间
 * @property int $list_order 排序
 * @property string $vip_cat VIP类别
 * @property int $forever 永久会员
 */
class UserVipType extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%user_vip_type}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['months', 'days', 'is_recommend', 'status', 'showit', 'create_time', 'list_order', 'forever'], 'integer'],
            [['days', 'price', 'vip_cat', 'create_time', 'list_order'], 'required'],
            [['old_price', 'price'], 'number'],
            [['settings'], 'string'],
            [['title', 'sub_title', 'ad_title', 'vip_cat'], 'string', 'max' => 50],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('attr','user_vip_type.id'),
            'title' =>  Yii::t('attr','user_vip_type.title'),
            'sub_title' =>  Yii::t('attr','user_vip_type.sub_title'),
            'ad_title' => Yii::t('attr','user_vip_type.ad_title'),
            'months' =>  Yii::t('attr','user_vip_type.months'),
            'days' =>  Yii::t('attr','user_vip_type.days'),
            'old_price' => Yii::t('attr','user_vip_type.old_price'),
            'price' =>  Yii::t('attr','user_vip_type.price'),
            'settings' =>  Yii::t('attr','user_vip_type.settings'),
            'is_recommend' =>  Yii::t('attr','user_vip_type.is_recommend'),
            'status' =>  Yii::t('attr','user_vip_type.status'),
            'showit' =>  Yii::t('attr','user_vip_type.showit'),
            'create_time' =>  Yii::t('attr','user_vip_type.create_time'),
            'list_order' =>  Yii::t('attr','user_vip_type.list_order'),
            'vip_cat' =>  Yii::t('attr','user_vip_type.vip_cat'),
            'forever' => Yii::t('attr','user_vip_type.forever'),
        ];
    }



}
