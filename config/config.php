<?php
define('VERSION', 'base');//定义系统版本
define('SITE_MODE', 'dev');//用于加载不同环境下的配置文件
SITE_MODE=='dev' and (defined('YII_ENV') or define('YII_ENV', 'dev'));
SITE_MODE=='dev' and (defined('YII_DEBUG') or define('YII_DEBUG',true));
// specify how many levels of call stack should be shown in each log message
defined('YII_TRACE_LEVEL') or define('YII_TRACE_LEVEL',3);
return array(
    'basePath'=>dirname(__FILE__).DIRECTORY_SEPARATOR.'..',//config.php所在目录的上级目录
);
?>