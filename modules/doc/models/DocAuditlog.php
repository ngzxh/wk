<?php

namespace app\modules\doc\models;

use Yii;

/**
 * This is the model class for table "{{%doc_auditlog}}".
 *
 * @property int $id
 * @property int $doc_id
 * @property int $doc_real_id
 * @property string $log
 * @property int $create_time
 */
class DocAuditlog extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%doc_auditlog}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['doc_id', 'doc_real_id', 'create_time'], 'integer'],
            [['create_time'], 'required'],
            [['log'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'doc_id' => 'Doc ID',
            'doc_real_id' => 'Doc Real ID',
            'log' => 'Log',
            'create_time' => 'Create Time',
        ];
    }
}
