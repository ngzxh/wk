<?php

namespace app\modules\cms\models;

use Yii;

/**
 * This is the model class for table "{{%category_priv}}".
 *
 * @property int $id ID
 * @property int $cat_id 栏目ID
 * @property int $role_id 角色ID或会员组ID
 * @property int $is_admin 是否为管理员 1：是 0：否
 * @property string $action 动作
 */
class CategoryPriv extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%category_priv}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['cat_id', 'role_id', 'is_admin'], 'integer'],
            [['action'], 'required'],
            [['action'], 'string', 'max' => 30],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('attr','category_priv.id'),
            'cat_id' => Yii::t('attr','category_priv.cat_id'),
            'role_id' => Yii::t('attr','category_priv.role_id'),
            'is_admin' =>Yii::t('attr','category_priv.is_admin'),
            'action' =>Yii::t('attr','category_priv.action'),
        ];
    }
}
