<?php

namespace app\modules\doc\models;

use Yii;

/**
 * This is the model class for table "{{%doc_paylog}}".
 *
 * @property int $log_id
 * @property int $user_id
 * @property int $doc_user_id
 * @property int $doc_id
 * @property int $cat_id
 * @property int $doc_type
 * @property int $is_vip
 * @property int $vip_free
 * @property int $is_free
 * @property float $coin_price
 * @property float $coin_num
 * @property int $agent_id 推销人ID
 * @property string $agent_ids 推销人IDs
 * @property string $cat_ids
 * @property int $create_time
 */
class DocPaylog extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%doc_paylog}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'doc_user_id', 'doc_id', 'cat_id', 'doc_type', 'create_time'], 'required'],
            [['user_id', 'doc_user_id', 'doc_id', 'cat_id', 'doc_type', 'is_vip', 'vip_free', 'is_free', 'agent_id', 'create_time'], 'integer'],
            [['coin_price', 'coin_num'], 'number'],
            [['agent_ids', 'cat_ids'], 'string', 'max' => 50],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'log_id' => Yii::t('attr','doc_paylog.log_id'),
            'user_id' => Yii::t('attr','doc_paylog.user_id'),
            'doc_user_id' => Yii::t('attr','doc_paylog.doc_user_id'),
            'doc_id' => Yii::t('attr','doc_paylog.doc_id'),
            'cat_id' => Yii::t('attr','doc_paylog.cat_id'),
            'doc_type' => Yii::t('attr','doc_paylog.doc_type'),
            'is_vip' => Yii::t('attr','doc_paylog.is_vip'),
            'vip_free' =>Yii::t('attr','doc_paylog.vip_free'),
            'is_free' => Yii::t('attr','doc_paylog.is_free'),
            'coin_price' => Yii::t('attr','doc_paylog.coin_price'),
            'coin_num' =>Yii::t('attr','doc_paylog.coin_num'),
            'agent_id' => Yii::t('attr','doc_paylog.agent_id'),
            'agent_ids' =>Yii::t('attr','doc_paylog.agent_ids'),
            'cat_ids' =>Yii::t('attr','doc_paylog.cat_ids'),
            'create_time' => Yii::t('attr','doc_paylog.create_time'),
        ];
    }

    public function getDoc()
    {
        return DocReal::findOne($this->doc_id);
    }
    public function getDocdata()
    {
        return DocRealData::findOne($this->doc_id);
    }



    public function getUser()
    {
        return $this->user_id?\app\modules\ucenter\models\User::findOne($this->user_id):null;
    }

    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);
        //根据条件，更新内容发布时间
        if($insert&&Yii::$app->params['seoupdate']) {
            $doc = DocReal::findOne($this->doc_id);
            if(!empty($doc))
            {
                $doc->create_time = TIMESTAMP;
                $doc->update_time = TIMESTAMP;
                //$doc->is_hot = 1;
                $doc->save();
            }
        } else {
            //这里是更新数据
        }

    }
}
