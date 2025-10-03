<?php

namespace app\modules\ucenter\models;

use Yii;

/**
 * This is the model class for table "{{%user_print_order}}".
 *
 * @property int $order_id
 * @property int $user_id
 * @property int $print_doc_id
 * @property int $print_num
 * @property float $print_paper_price
 * @property string $print_paper_tit
 * @property float $print_bind_price
 * @property string $print_bind_tit
 * @property float $print_base_price
 * @property float $print_post_price
 * @property float $print_total_price
 * @property string $address
 * @property string $express_sn
 * @property string $express_com
 * @property int $create_time
 * @property int $status
 */
class UserPrintOrder extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%user_print_order}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['order_id', 'user_id', 'print_doc_id', 'print_num'], 'required'],
            [['order_id', 'user_id', 'print_doc_id', 'print_num', 'create_time', 'status'], 'integer'],
            [['print_paper_price', 'print_bind_price', 'print_base_price', 'print_post_price', 'print_total_price'], 'number'],
            [['print_paper_tit', 'print_bind_tit', 'express_sn', 'express_com'], 'string', 'max' => 50],
            [['address'], 'string', 'max' => 100],
            [['order_id'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'order_id' => Yii::t('attr','user_print_order.order_id'),
            'user_id' => Yii::t('attr','user_print_order.user_id'),
            'print_doc_id' => Yii::t('attr','user_print_order.print_doc_id'),
            'print_num' => Yii::t('attr','user_print_order.print_num'),
            'print_paper_price' => Yii::t('attr','user_print_order.print_paper_price'),
            'print_paper_tit' => Yii::t('attr','user_print_order.print_paper_tit'),
            'print_bind_price' => Yii::t('attr','user_print_order.print_bind_price'),
            'print_bind_tit' => Yii::t('attr','user_print_order.print_bind_tit'),
            'print_base_price' => Yii::t('attr','user_print_order.print_base_price'),
            'print_post_price' => Yii::t('attr','user_print_order.print_post_price'),
            'print_total_price' => Yii::t('attr','user_print_order.print_total_price'),
            'address' => Yii::t('attr','user_print_order.address'),
            'express_sn' => Yii::t('attr','user_print_order.express_sn'),
            'express_com' => Yii::t('attr','user_print_order.express_com'),
            'create_time' => Yii::t('attr','user_print_order.create_time'),
            'status' => Yii::t('attr','user_print_order.status'),
        ];
    }
}
