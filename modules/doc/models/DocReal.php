<?php

namespace app\modules\doc\models;

use app\common\components\Wallet;
use Yii;

/**
 * This is the model class for table "{{%doc_real}}".
 *
 * @property int $id
 * @property int $parent_cat_id
 * @property int $root_cat_id
 * @property int $cat_id
 * @property int $type_id
 * @property int $doc_type
 * @property string $title
 * @property string $keywords
 * @property string $description
 * @property string $tags
 * @property string $thumb
 * @property int $is_link
 * @property string $url
 * @property int $is_position
 * @property string $ext_type_1
 * @property string $ext_type_2
 * @property string $ext_type_3
 * @property string $ext_type_4
 * @property string $ext_type_5
 * @property string $md5
 * @property string $ext
 * @property int $filesize
 * @property int $preview_num
 * @property int $page_num
 * @property int $trans_status
 * @property int|null $transfer_start_time
 * @property int|null $transfer_end_time
 * @property int $vip_free
 * @property int $is_vip
 * @property string $pan_url
 * @property string $pan_pwd
 * @property float $coin_price
 * @property int $doc_num
 * @property int $point_price
 * @property string $audit_bak
 * @property string $user_name
 * @property int $status
 * @property int $is_new
 * @property int $is_hot
 * @property int $is_original
 * @property int $is_recommend
 * @property int $views
 * @property int $favors
 * @property int $digs
 * @property int $comments
 * @property int $downs
 * @property int $sales
 * @property float $stars
 * @property int $is_ad
 * @property int $shares
 * @property int $is_delete
 * @property int $create_time
 * @property int $update_time
 * @property int $view_ad
 * @property int $list_order
 * @property int $sys_add
 * @property string $theme
 * @property string $cat_ids
 * @property int $user_id
 */
class DocReal extends \app\modules\doc\models\Doc
{

    public function events() {
        return [
            //\app\common\models\EActiveRecord::EVENT_BEFORE_VALIDATE => 'beforeValidate',
            \app\common\models\EActiveRecord::EVENT_AFTER_INSERT => 'afterSave',
            //\app\common\models\EActiveRecord::EVENT_AFTER_UPDATE => 'afterSave',
            //\app\common\models\EActiveRecord::EVENT_BEFORE_DELETE => 'beforeDelete',
        ];
    }

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%doc_real}}';
    }

    public function getData()
    {
        return $this->id?DocRealData::findOne($this->id):null;
    }

    public function afterSave($insert, $changedAttributes){

        if($this->user_id)
        {
            //上传积分奖励
            $pointConfigResult = Yii::$app->db->createCommand("select * from {{%config}} where name='point'")->queryOne();
            $pointConfig = string2array($pointConfigResult['value']);
            if($pointConfig['upload_prize'])
            {
                Wallet::pointChange($this->user_id,$pointConfig['upload_prize'],'发布'.DocReal::typeOptions($this->doc_type),1,'point',DocReal::shortTableName(),$this->id);
            }
        }
        return true;
    }

}
