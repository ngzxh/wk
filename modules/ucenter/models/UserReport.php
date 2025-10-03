<?php

namespace app\modules\ucenter\models;

use Yii;

/**
 * This is the model class for table "{{%user_report}}".
 *
 * @property int $id ID
 * @property int $type 举报原因：1：广告 2：无意义灌水 3：色情污秽 4：危害国家安全的内容
 * @property string $description 说名
 * @property string $images 截图
 * @property string $table_name 关联表
 * @property int $data_id 信息ID
 * @property int $user_id 举报人
 * @property string $contact 举报者邮箱或QQ
 * @property string $from_url 所在页面
 * @property int $process 处理状态:1:已处理 0：未处理
 * @property int $process_result 处理结果:1 下架
 * @property int $is_delete 1:删除
 * @property int $create_time 举报时间
 */
class UserReport extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%user_report}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['type', 'table_name', 'data_id', 'user_id', 'create_time'], 'required'],
            [['type', 'data_id', 'user_id', 'process', 'process_result', 'is_delete', 'create_time'], 'integer'],
            [['description'], 'string', 'max' => 1000],
            [['images'], 'string', 'max' => 2000],
            [['table_name', 'contact'], 'string', 'max' => 50],
            [['from_url'], 'string', 'max' => 500],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('attr','user_report.id'),
            'type' => Yii::t('attr','user_report.type'),
            'description' => Yii::t('attr','user_report.description'),
            'images' => Yii::t('attr','user_report.images'),
            'table_name' => Yii::t('attr','user_report.table_name'),
            'data_id' => Yii::t('attr','user_report.data_id'),
            'user_id' => Yii::t('attr','user_report.user_id'),
            'contact' => Yii::t('attr','user_report.contact'),
            'from_url' => Yii::t('attr','user_report.from_url'),
            'process' => Yii::t('attr','user_report.process'),
            'process_result' => Yii::t('attr','user_report.process_result'),
            'is_delete' => Yii::t('attr','user_report.is_delete'),
            'create_time' => Yii::t('attr','user_report.create_time'),
        ];
    }
    //类型
    public static function typeOptions($k=null)
    {
        $options = array('1'=>'垃圾广告','2'=>'色情内容','3'=>'违法犯罪','4'=>'欺诈行为','5'=>'不实信息','6'=>'抄袭盗版','7'=>'未经授权','8'=>'其它');
        if(is_numeric($k))return $options[$k];
        return $options;
    }

    public function getUser()
    {
        return User::findOne($this->user_id);
    }

}
