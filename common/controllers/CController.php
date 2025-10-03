<?php
namespace app\common\controllers;
use app\modules\cms\models\CategoryPriv;
use Yii;
use yii\web\Controller;
use yii\helpers\Url;
use app\common\helpers\Cookie;

/**
 * 基类
 */
class CController extends Controller
{
    public $imgcodeUrl;
    public $moduleName;
    public $controllerName;
    public $actionName;
    public $adminHomeUrl;
    public $waterMarkPos;//水印位置
    public $mediaTimeTypes;//多媒体时长类型
    public $transferPageTypes;//转换页数类型
    public $loginWays;//登录方式
    public $breadcrumbs;//面包屑
    public function init()
    {
        parent::init();
        $this->adminHomeUrl = APP_URL."kvadmin.php";
        $this->imgcodeUrl =  Url::to(['/site/imgcode','width'=>120,'height'=>40]);
        $this->waterMarkPos = array(
            0=>'随机位置',
            1=>'顶部居左',
            2=>'顶部居中',
            3=>'顶部居右',
            4=>'中部居左',
            5=>'中部居中',
            6=>'中部居右',
            7=>'底部居左',
            8=>'底部居中',
            9=>'底部居右',
            10=>'铺满整页',
        );

        $this->loginWays = array(
            'account' => '账号',
            'fastaccount' => '免密',
            'mp' => '微信公众号',
            'qq' => 'QQ',
            'dingding' => '钉钉',
        );

        $this->mediaTimeTypes = array(
            'percent'=>'百分比',
            'seconds'=>'秒'
        );

        $this->transferPageTypes = array(
            'percent'=>'百分比',
            'page'=>'页数'
        );

        //推荐标识值
        $share_no = Yii::$app->request->get(Yii::$app->params['shareArgName'],'');
        if(!empty($share_no))
        {
            $existCookie = Cookie::getCookie(Yii::$app->params['shareArgName']);
            if(empty($existCookie)||$existCookie!=$share_no)
            {
                Cookie::deleteCookie(Yii::$app->params['shareArgName']);
                Cookie::setCookie(Yii::$app->params['shareArgName'],$share_no,365*24*3600);
                echo "<script>";
                echo "window.location.reload();";
                echo "</script>";
            }
        }
        //来源页面
        $refer_page = Yii::$app->request->get(Yii::$app->params['referPageName'],'');
        if(!empty($refer_page))Cookie::setCookie(Yii::$app->params['referPageName'],$refer_page);
        //百度竞价广告词跟踪
        $higherconfigResult = \app\modules\admin\models\Config::find()->where("name='higherconfig'")->one();
        $higherconfig = string2array($higherconfigResult->value);
        if($higherconfig['opencpc'])
        {
            $bd_vid = Yii::$app->request->get('bd_vid','');
            if(!empty($bd_vid))
            {
                Cookie::setCookie('bd_vid',$bd_vid);
            }
            $baidukw = Yii::$app->request->get(Yii::$app->params['baidukwName'],'');
            if(!empty($baidukw)){
                Cookie::setCookie(Yii::$app->params['baidukwName'],$baidukw);
                $bdlocate = Yii::$app->request->get('bdlocate');
                if($bdlocate==1)
                {
                    $baidukw = str_replace('20大','二十大',$baidukw);
                    echo "<script>";
                    echo "window.location.href='".APP_URL."so/4-".$baidukw."/';";
                    echo "</script>";
                }
            }
        }





    }

    public function behaviors()
    {
        $this->moduleName = Yii::$app->controller->module->id;
        $this->controllerName = Yii::$app->controller->id;
        $this->actionName = Yii::$app->controller->action->id;
    }


    /**
     * 返回后台身份状态信息
     * @param  string $key
     * @return array or string;
     *
     */
    public  function getIdentityInfo($key='')
    {
        $cookieName = defined('IN_ADMIN')?'adminCookieName':'userCookieName';
        $identityInfo = Cookie::getCookie(Yii::$app->params[$cookieName]);
        $identityInfo = string2array(sys_auth($identityInfo,'DECODE'));
        return $result = isset($key)&&isset($identityInfo[$key])?$identityInfo[$key]:$identityInfo;
    }

    //判断是否登录
    public function hasLogined()
    {
        $cookieName = defined('IN_ADMIN')?'adminCookieName':'userCookieName';
        $identityInfo = $this->getIdentityInfo(Yii::$app->params[$cookieName]);
        if(!empty($identityInfo)&&is_array($identityInfo))
        {
            if(sys_auth($identityInfo['cookieHash'],'DECODE')!=$identityInfo['user_name'])
            {
                return false;
            }
            else
            {
                return true;
            }
        }
        else
        {
            return false;
        }
    }

    //Modal框中的提示信息
    public function showAlertInModal($msg,$class='danger')
    {
        echo '<div class="alert alert-'.$class.'" >'.$msg.'</div>';
    }


   /**
     * 页面提示信息
     * @parame array $data array('message'=>$message,'arguments'=>$arguments,'url'=>$url,'title'=>$title,'time'=>$time,'target'=>$target)
     * @param string  $message 错误信息
     * @parame string $url     页面跳转路径
     * @parame int $time 页面延迟跳转时间
     * @parame string $target 目标窗口
     */
    public function showMessage($data,$exit=0)
    {
        if(is_array($data)) extract($data);
        if(empty($time)) $time =0;//毫秒
        if(empty($target)) $target = 'self';
        if(empty($class))$class='info';//可选类别：danger,success,info,warning
        //获取返回页面
        if(empty($url))
        {
            $url = Yii::$app->request->referrer;
            $tempUrl = explode("/",ltrim($url,SITE_PROTOCOL));
            if(strpos($tempUrl[0],COOKIE_DOMAIN)===false)//其他网站入口,返回首页
            {
                if(defined('IN_WAP')&&IN_WAP==true)//如果是手机端
                {
                    $url = WAP_URL;
                }
                else
                {
                    $url = WEB_URL;
                }
            }
        }
        if(empty($title))
            $title = Yii::t('admin','system alert');
        if(!isset($message))
            $message = '';
        if($time>0)
        {
            echo Yii::$app->view->renderFile('@app/views/alert/info.php', array('message'=>$message,'url'=>$url,'title'=>$title,'time'=>$time,'target'=>$target,'class'=>$class));
        }
        else
        {
            echo "<script>";
            echo "window.location.href='".$url."'";
            echo "</script>";
        }
        if($exit)exit();
    }

    //生成含入口脚本的URL地址
    public function createRealUrl($params)
    {
        return urldecode(Yii::$app->urlManager->createAbsoluteUrl($params)) ;
    }

    //获取URL中传递的ID值(可以自定义参数名)
    protected function getKeyId($keyField='id')
    {
        if(isset($_GET[$keyField]))
        {
            if(is_numeric($_GET[$keyField]))return intval($_GET[$keyField]);
            else return safe_replace($_GET[$keyField]);
        }
        else
        {
            throw new \Exception($keyField.' is required');
        }

    }

    //格式化树结构数据
    public function serializeTreeData($resultList,$keyId,$parentKeyId,$nameKey='name',$langFile='resource')
    {
        $datas = array();
        $results = array();
        $i=0;
        if(!empty($resultList))
        {
            foreach($resultList as $o)
            {
                $results[$i][$keyId] = $o->$keyId;
                $results[$i]['parent_id'] = $o->$parentKeyId;
                $results[$i]['name'] = Yii::t($langFile,$o->$nameKey);
                $i++;
            }
        }
        if (is_array($results)) {
            foreach($results as $r) {
                $datas[$r[$keyId]] = array('id'=>$r[$keyId], 'parent_id'=>$r['parent_id'], 'name'=>$r['name']);
            }
        }
        return $datas;
    }

    //写配置文件
    public static function setConfig($config, $filename="params") {
        if(defined('SITE_MODE'))
        {
            $configfile = BASE_PATH.'config'.DIRECTORY_SEPARATOR.SITE_MODE.DIRECTORY_SEPARATOR.$filename.'.php';
        }
        else
        {
            $configfile = BASE_PATH.'config'.DIRECTORY_SEPARATOR.$filename.'.php';
        }

        if(!is_writable($configfile)) exit('Please chmod '.$configfile.' to 0777 !');
        $pattern = $replacement = array();
        foreach($config as $k=>$v) {
            //if(in_array($k,array('OSS_ACCESS_ID','OSS_ACCESS_KEY','OSS_ENDPOINT','OSS_BUCKET','OPEN_ALIOSS'))) {
            $v = trim($v);
            $configs[$k] = $v;
            $pattern[$k] = "/'".$k."'\s*=>\s*([']?)[^']*([']?)(\s*),/is";
            $replacement[$k] = "'".$k."' => \${1}".$v."\${2}\${3},";
            //}
        }
        $str = file_get_contents($configfile);
        $str = preg_replace($pattern, $replacement, $str);
        return Yii::$app->params['lockEx'] ? file_put_contents($configfile, $str, LOCK_EX) : file_put_contents($configfile, $str);
    }

    //写单个配置文件
    public static function writeConfigFile($config, $filename="params") {
        if(defined('SITE_MODE'))
        {
            $configfile = BASE_PATH.'config'.DIRECTORY_SEPARATOR.SITE_MODE.DIRECTORY_SEPARATOR.$filename.'.php';
        }
        else
        {
            $configfile = BASE_PATH.'config'.DIRECTORY_SEPARATOR.$filename.'.php';
        }

        if(!is_writable($configfile)) exit('Please chmod '.$configfile.' to 0777 !');
        $configStr  =  "<?php".PHP_EOL;
        $configStr .= "return array(".PHP_EOL;
        $configStr .= "\t'params'=>array(".PHP_EOL;
        $configStr .= "\t\t'$filename'=>array(".PHP_EOL;
        if(is_array($config))foreach($config as $k=>$v)
        {
            $configStr .= "\t\t\t'$k'=>'$v',".PHP_EOL;
        }
        $configStr .= "\t\t),".PHP_EOL;
        $configStr .= "\t),".PHP_EOL;
        $configStr .= ");".PHP_EOL;
        $configStr .= "?>";
        return Yii::$app->params['lockEx'] ? file_put_contents($configfile, $configStr, LOCK_EX) : file_put_contents($configfile, $configStr);
    }



    //判断栏目权限
    public static function hasCategoryPirv($obj)
    {

        if($obj->is_admin&&$obj->role_id==1)
        {
            return true;
        }
        else
        {
            $priv_obj = CategoryPriv::find()->where("cat_id=".$obj->cat_id." and role_id=".$obj->role_id." and is_admin=".$obj->is_admin." and action='".$obj->action."'")->one();
            if(!empty($priv_obj))
            {
                return true;
            }
            else
            {

                return false;
            }
        }
    }

    //美化目录树显示
    function beautifulTree($arr, $preview=0,$l = '-|')
    {
        if(empty($preview))
        {
            if(Yii::$app->controller->module->transferconfig['previewpack']==1)$preview=1;
        }

        $attConfigInfo = \app\modules\admin\models\Config::find()->where("name='attachment'")->one();
        $attConfig = string2array($attConfigInfo->value);
        $fileTypeList = explode("|",$attConfig['file_type']);
        static $l = '';
        static $str = '<ul class="file-tree">';
        //遍历刚才得到的目录树
        foreach($arr as $key=>$val) {
            //如果是个数组，也就代表它是个目录，那么就在它的子文件中加入-|来表示是下一级吧
            if(is_array($arr[$key])) {
                $valInfo = explode('/',strval($key));
                $str.="<li data-jstree='{\"opened\":true,\"icon\":\"iconfont icon-wenjianjia1\"}'>&nbsp;".$valInfo[count($valInfo)-1]."<ul>";
                $this->beautifulTree($arr[$key], $preview, $l);
                $str.= "</ul>";
            }else {
                $valInfo = explode('/',strval($val));
                $ext = in_array(fileext($val),$fileTypeList)?fileext($val):'file';
                if($preview>=1)
                {
                    $str.="<li data-jstree='{\"opened\":true,\"icon\":\"iconfont icon-".$ext."\"}' data-md5='".md5($val)."' class='previewpackfile".$preview."' >&nbsp;".$l.$valInfo[count($valInfo)-1]."<span style='margin-left:15px;'>--点击预览</span></li>";
                }
                else
                {
                    $str.="<li data-jstree='{\"opened\":true,\"icon\":\"iconfont icon-".$ext."\"}'>&nbsp;".$l.$valInfo[count($valInfo)-1]."</li>";
                }
            }
        }
        $l = '';
        return $str;
    }

    //压缩包文件数量
    function packFileNum($arr,$num=0)
    {
        //遍历刚才得到的目录树
        if(is_array($arr))foreach($arr as $key=>$val) {
            //如果是个数组，也就代表它是个目录，那么就在它的子文件中加入-|来表示是下一级吧
            if(is_array($arr[$key])) {
                $this->packFileNum($arr[$key],$num);
            }else {

                $num++;
            }
        }
        return $num;
    }

    //头像
    public function makeAvatar($imagePath,$width,$height)
    {
        $hash = $imagePath?md5($imagePath):'noavatar';
        $img = \app\modules\admin\models\Attachment::find()->where("hash='".$hash."'")->limit(1)->one();
        if(!$img&&is_net_file($imagePath))
        {
            return  str_replace(array('http://','https://'),array(SITE_PROTOCOL,SITE_PROTOCOL),$imagePath);
        }
        else
        {
            return APP_URL.'avt/'.$width.'/'.$height.'/'.$hash.'.jpg';
        }

    }

    //缩略图
    public function makeThumb($imagePath,$width,$height,$cut=0)
    {
        //启用OSS封面图功能
        if(Yii::$app->params['oss']['OPEN_OSS']&&Yii::$app->params['oss']['OSS_THUMB'])
        {
            $fileUrl =  getFileUrl($imagePath);
            if(Yii::$app->params['oss']['OSS_TYPE']=='tencent')
            {
                $thumbUrl =  $fileUrl.'?imageMogr2/thumbnail/'.$width.'x'.$height;
            }
            if(Yii::$app->params['oss']['OSS_TYPE']=='ali')
            {
                $thumbUrl = $fileUrl.'?x-oss-process=image/resize,m_fill,h_'.$height.',w_'.$width;
            }
            if(Yii::$app->params['oss']['OSS_TYPE']=='baidu')
            {
                $thumbUrl = $fileUrl.'?x-bce-process=image/resize,m_fill,w_'.$width.',h_'.$height;
            }
            else
            {
                $thumbUrl = $fileUrl;
            }
        }
        else
        {
            $hash = $imagePath?md5($imagePath):'noimage';
            $thumbUrl = APP_URL.'p/'.$width.'/'.$height.'/'.$hash.'.jpg';
        }

        if($cut==0)
        {
            return $thumbUrl;
        }
        else
        {

            return Yii::$app->params['oss']['OSS_DOMAIN']?$thumbUrl:$thumbUrl.(strpos($thumbUrl,'?')===false?'?':'&').'cut='.$cut;
        }


    }



    //当前用户是否有权限访问和操作所请求的资源
    public function checkRights($user_id,$model,$fild_name='user_id')
    {
        if ($model->$fild_name != $user_id){
            if (Yii::$app->request->isAjax) {
                $msgdata = ['error' => 1,'msg' => '没有操作权限'];
                echo_json($msgdata);
            }
            else
            {
                throw new \yii\web\ForbiddenHttpException('你只能操作你自己创作的数据');
            }
        }
        else
        {
            return true;
        }
    }


    //序列化树状菜单数据
    public function getTreeData($idField,$nameField,$parentField,$resultList,$selects,$parentValue='',$rootName='根节点')
    {
        $nodeList = [
            'id'=>'',
            'text'=>$rootName,
            'children'=> $this->circleTreeChildren($idField,$nameField,$parentField,$resultList,$selects,$parentValue)
        ];
        return $nodeList;
    }

    public function circleTreeChildren($idField,$nameField,$parentField,$resultList,$selects,$parentValue)
    {
        $childs = [];
        if(is_array($resultList))foreach($resultList as $result)
        {
            if($result[$parentField]==$parentValue)
            {
                $childs[] = [
                    'id'=>$result[$idField],
                    'text'=>$result[$nameField],
                    'a_attr'=>['href'=>$result['url']],
                    'state'=>[
                        "selected"=>in_array($result[$idField],$selects)?true:false,
                    ],

                    'children'=> $this->circleTreeChildren($idField,$nameField,$parentField,$resultList,$selects,$result[$idField])
                ];

            }

        }
        return $childs;
    }


}
