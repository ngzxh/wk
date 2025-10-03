<?php
namespace app\common\components;
use Yii;
class CacheId 
{
	static function getInitCls()
	{
		static $initCls = NULL;
		if(!isset($initCls)) $initCls = new CacheId();
		return $initCls;
	
	}

    //模型字段缓存文件
    static function modelFieldCacheId($model_id)
    {
        return 'modelfield_'.$model_id;
    }

    //内容模型缓存文件
    static function modelListCacheId()
    {
        return 'modellist';
    }

    //栏目缓存文件ID
    static function categoryCacheId()
    {
        return 'categorys';
    }

    //内容模型下的栏目Item缓存
    static function categoryItemsCacheId($model_id)
    {
        return 'category_items_'.$model_id;
    }

    //来源
    static function copyFromCacheId()
    {
        return 'copyfrom';
    }

    //用户组
    static function groupCacheId()
    {
        return 'grouplist';
    }

    //联动菜单数据缓存
    static function linkMenuCacheId($id)
    {
        return 'linkmenu_'.$id;
    }

    //导航
    static function navCacheId()
    {
        return 'nav';
    }

    //推荐位
    static function positionCacheId()
    {
        return 'position';
    }

    static function typeCacheId()
    {
        return 'typelist';
    }

    //系统配置
    static function siteConfigCacheId()
    {
        return 'siteconfig';
    }

}