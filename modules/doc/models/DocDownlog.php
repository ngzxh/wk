<?php

namespace app\modules\doc\models;
use app\modules\ucenter\models\User;
use Yii;

/**
 * This is the model class for table "{{%doc_downlog}}".
 *
 * @property int $log_id
 * @property int $user_id
 * @property int $doc_id
 * @property int $cat_id
 * @property int $doc_type
 * @property int $count
 * @property int $create_time
 */
class DocDownlog extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%doc_downlog}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'doc_id', 'cat_id', 'doc_type', 'count', 'create_time'], 'integer'],
            [['doc_id', 'doc_type', 'create_time'], 'required'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'log_id' => 'Log ID',
            'user_id' => 'User ID',
            'doc_id' => 'Doc ID',
            'cat_id' => 'Cat ID',
            'doc_type' => 'Doc Type',
            'count' => 'Count',
            'create_time' => 'Create Time',
        ];
    }

    public function getDoc()
    {
        return $this->doc_id?DocReal::findOne($this->doc_id):null;
    }

    public function getUser()
    {
        return $this->user_id?User::findOne($this->user_id):null;
    }
}
