<?php
/**
 * Author: tao
 * Create time: 14-12-26 下午10:39
 * Description: ueditor设置
 */
return array(
 'ueditor'=>array(
        'language'=>array(
            //Yii语言与UEDITOR的语言包映射关系
            'en' => 'en',
            'zh-CN' => 'zh-cn',
        ),
        'ueditorUploadPath'=>BASE_PATH.'web'.DIRECTORY_SEPARATOR.'upload'.DIRECTORY_SEPARATOR.'ueditor'.DIRECTORY_SEPARATOR,//附件上传根目录路径
        /* 上传图片配置项 */
        'imageMaxSize' => 2097152,//单位字节
        'imageAllowFiles' => 'gif|png|jpg|jpeg',//允许文件格式
        /* 涂鸦图片上传配置项 */
        'scrawlMaxSize' => 2097152,
        'scrawlAllowFiles' => 'gif|png|jpg|jpeg',
        /* 抓取远程图片配置 */
        'catcherMaxSize' => 2097152,
        'catcherAllowFiles' => 'gif|png|jpg|jpeg',
        /* 上传视频配置 */
        'videoMaxSize' => 10485760,
        'videoAllowFiles' => 'flv|swf|mkv|avi|rm|rmvb|mpeg|mpg|ogg|ogv|mov|wmv|mp4|webm|mp3|wav|mid',
        /* 上传附件配置 */
        'fileMaxSize' => 20971520,
        'fileAllowFiles' => 'png|jpg|jpeg|gif|bmp|flv|swf|mkv|avi|rm|rmvb|mpeg|mpg|ogg|ogv|mov|wmv|mp4|webm|mp3|wav|mid|rar|zip|tar|gz|7z|bz2|cab|iso|doc|docx|xls|xlsx|ppt|pptx|pdf|txt|md|xml',
        'pageBreakTag' => '_page_break_tag_',//内容分页符
    ),
);
?>