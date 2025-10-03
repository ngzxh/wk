<?php

namespace app\modules\ucenter\models;

use Yii;

/**
 * This is the model class for table "{{%message}}".
 *
 * @property int $m_id ID
 * @property int $sent_user 发送者：前台或者后台用户
 * @property int $to_user 接收者
 * @property int $to_group 接收会员组
 * @property int $have_read 状态 1：已读 0：未读
 * @property int $sent_time 发送时间
 * @property string|null $subject 标题
 * @property string|null $content 内容
 * @property int $reply_id 回复消息ID
 * @property int $message_type 消息类型 1：系统 0 普通
 * @property int $sent_delete 1：删除 0：未删除
 * @property int $to_delete 1:删除 0:未删除
 */
class Message extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%message}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['subject','content'], 'required'],
            [['sent_user', 'to_user', 'to_group', 'have_read', 'sent_time', 'reply_id', 'message_type', 'sent_delete', 'to_delete'], 'integer'],
            [['content'], 'string'],
            [['subject'], 'string', 'max' => 100],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'm_id' => Yii::t('attr','message.m_id'),
            'sent_user' => Yii::t('attr','message.sent_user'),
            'to_user' => Yii::t('attr','message.to_user'),
            'to_group' => Yii::t('attr','message.to_group'),
            'have_read' => Yii::t('attr','message.have_read'),
            'sent_time' => Yii::t('attr','message.sent_time'),
            'subject' => Yii::t('attr','message.subject'),
            'content' => Yii::t('attr','message.content'),
            'reply_id' => Yii::t('attr','message.reply_id'),
            'message_type' => Yii::t('attr','message.message_type'),
            'sent_delete' => Yii::t('attr','message.sent_delete'),
            'to_delete' => Yii::t('attr','message.to_delete'),
        ];
    }
}
