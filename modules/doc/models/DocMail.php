<?php

namespace app\modules\doc\models;

use Yii;

/**
 * This is the model class for table "{{%doc_mail}}".
 *
 * @property int $id
 * @property int $doc_id
 * @property string $down_code
 * @property string $email
 * @property int $send_time
 * @property int $status
 */
class DocMail extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%doc_mail}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['doc_id'], 'required'],
            [['doc_id', 'send_time', 'status'], 'integer'],
            [['down_code'], 'string', 'max' => 25],
            [['email'], 'string', 'max' => 50],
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
            'down_code' => 'Down Code',
            'email' => 'Email',
            'send_time' => 'Send Time',
            'status' => 'Status',
        ];
    }
}
