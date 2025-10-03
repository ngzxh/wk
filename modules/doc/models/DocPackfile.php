<?php

namespace app\modules\doc\models;

use Yii;

/**
 * This is the model class for table "{{%doc_packfile}}".
 *
 * @property int $id
 * @property int $doc_id
 * @property string $path
 * @property string $path_md5
 * @property string $name
 * @property string $ext
 * @property string|null $imgcode
 * @property string|null $h5code
 * @property int|null $trans_status
 * @property int|null $transfer_start_time
 * @property int|null $transfer_end_time
 * @property int $doc_real_id
 * @property string $realpath
 */
class DocPackfile extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%doc_packfile}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['doc_id', 'trans_status', 'transfer_start_time', 'transfer_end_time', 'doc_real_id'], 'integer'],
            [['imgcode', 'h5code'], 'string'],
            [['path', 'path_md5', 'name'], 'string', 'max' => 500],
            [['ext'], 'string', 'max' => 15],
            [['realpath'], 'string', 'max' => 1000],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('attr','doc_packfile.id'),
            'doc_id' => Yii::t('attr','doc_packfile.doc_id'),
            'path' => Yii::t('attr','doc_packfile.path'),
            'path_md5' => Yii::t('attr','doc_packfile.path_md5'),
            'name' => Yii::t('attr','doc_packfile.name'),
            'ext' => Yii::t('attr','doc_packfile.ext'),
            'imgcode' => Yii::t('attr','doc_packfile.imgcode'),
            'h5code' => Yii::t('attr','doc_packfile.h5code'),
            'trans_status' => Yii::t('attr','doc_packfile.trans_status'),
            'transfer_start_time' => Yii::t('attr','doc_packfile.transfer_start_time'),
            'transfer_end_time' => Yii::t('attr','doc_packfile.transfer_end_time'),
            'doc_real_id' => Yii::t('attr','doc_packfile.doc_real_id'),
            'realpath' => Yii::t('attr','doc_packfile.realpath'),
        ];
    }


    //转码状态
    public static function transOptions($k=null)
    {

        $options = array('0'=>'待转码','1'=>'已转码','88'=>'转码失败','99'=>'转码中');
        if(is_numeric($k))return $options[$k];
        return $options;
    }

    public function getDoc()
    {
        return $this->doc_real_id?DocReal::findOne($this->doc_real_id):Doc::findOne($this->doc_id);
    }


}
