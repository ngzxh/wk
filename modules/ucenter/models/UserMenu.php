<?php

namespace app\modules\ucenter\models;

use Yii;

/**
 * This is the model class for table "{{%user_menu}}".
 *
 * @property string $hash 当前资源HASH
 * @property string $parent_hash 父级资源HASH
 * @property string $name 资源名称
 * @property string $icon_class 图标样式
 * @property string $btn_class 按钮样式
 * @property string $block 菜单所属板块
 * @property string $module 模块名称
 * @property string $controller 控制器名称
 * @property string $action 方法名称
 * @property string $data 附加参数,如type=1
 * @property string $url 外链
 * @property int $menu_type 作为菜单 1:左侧菜单 2：内页菜单 3：内页动作 4：底部菜单 5：隐藏菜单
 * @property int $pop_large 弹出大框
 * @property string $show_function 显示该菜单时，先用此方法判断
 * @property string $name_function 初始化资源名称
 * @property string $title_field 如果存在该值，弹窗标题显示该值
 * @property int $list_order 序号
 * @property int $is_system 系统菜单
 * @property int $disabled 状态 0:启用 1:禁用
 */
class UserMenu extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%user_menu}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['hash', 'name'], 'required'],
            [['block'], 'string'],
            [['menu_type', 'pop_large', 'list_order', 'is_system', 'disabled'], 'integer'],
            [['hash', 'parent_hash'], 'string', 'max' => 32],
            [['name', 'module', 'controller', 'action'], 'string', 'max' => 50],
            [['icon_class', 'btn_class', 'data', 'url', 'title_field'], 'string', 'max' => 255],
            [['show_function', 'name_function'], 'string', 'max' => 1000],
            [['hash'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'hash' => '当前资源HASH',
            'parent_hash' => '父级资源HASH',
            'name' => '资源名称',
            'icon_class' => '图标样式',
            'btn_class' => '按钮样式',
            'block' => '菜单所属板块',
            'module' => '模块名称',
            'controller' => '控制器名称',
            'action' => '方法名称',
            'data' => '附加参数,如type=1',
            'url' => '外链',
            'menu_type' => '作为菜单 1:左侧菜单 2：内页菜单 3：内页动作 4：底部菜单 5：隐藏菜单',
            'pop_large' => '弹出大框',
            'show_function' => '显示该菜单时，先用此方法判断',
            'name_function' => '初始化资源名称',
            'title_field' => '如果存在该值，弹窗标题显示该值',
            'list_order' => '序号',
            'is_system' => '系统菜单',
            'disabled' => '状态 0:启用 1:禁用',
        ];
    }
}
