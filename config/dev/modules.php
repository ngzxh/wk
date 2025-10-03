<?php

return  array(
    'admin' => array(
        'class' => 'app\modules\admin\Module',
    ),

    'datacenter' => array(
        'class' => 'app\modules\datacenter\Module',
    ),

    'operating' => array(
        'class' => 'app\modules\operating\Module',
    ),

    'ad' => array(
        'class' => 'app\modules\ad\Module',
    ),

    //CMS模块
    'cms' => array(
        'class' => 'app\modules\cms\Module',
    ),

    //组件模块
    'plugins' => array(
        'class' => 'app\modules\plugins\Module',
    ),

    //文库模块
    'doc' => array(
        'class' => 'app\modules\doc\Module',
    ),

    //商城模块
    'shopping' => array(
        'class' => 'app\modules\shopping\Module',
    ),

    //用户中心模块
    'ucenter' => array(
        'class' => 'app\modules\ucenter\Module',
    ),

    //前台模块
    'web' => array(
        'class' => 'app\modules\web\Module',
    ),
);