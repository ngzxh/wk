<?php

namespace app\modules\ucenter\models;

use app\modules\doc\models\DocReal;
use Yii;

/**
 * This is the model class for table "{{%user_virtual}}".
 *
 * @property int $user_id
 * @property string $nick_name 昵称
 * @property string $avatar 头像
 * @property int $vip_type 开通VIP类型
 * @property int $open_time 开通VIP时间
 */
class UserVirtual extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%user_virtual}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['vip_type', 'open_time','doc_id', 'down_time'], 'integer'],
            [['nick_name'], 'string', 'max' => 50],
            [['avatar'], 'string', 'max' => 500],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'user_id' => Yii::t('attr','user_virtual.user_id'),
            'nick_name' => Yii::t('attr','user_virtual.nick_name'),
            'avatar' => Yii::t('attr','user_virtual.avatar'),
            'vip_type' => Yii::t('attr','user_virtual.vip_type'),
            'open_time' => Yii::t('attr','user_virtual.open_time'),
            'doc_id' => Yii::t('attr','user_virtual.doc_id'),
            'down_time' => Yii::t('attr','user_virtual.down_time'),
        ];
    }

    public function getVipInfo()
    {
        return UserVipType::find()->where("id='".$this->vip_type."'")->one();
    }

    public function getDocInfo()
    {
        return DocReal::find()->where("id='".$this->doc_id."'")->one();
    }

}
