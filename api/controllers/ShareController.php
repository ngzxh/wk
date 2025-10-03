<?php
namespace api\controllers;
use app\common\controllers\AController;
use app\common\helpers\Identify;
use app\modules\doc\models\DocReal;
use app\modules\ucenter\models\User;
use Yii;
class ShareController  extends AController
{

    public $sharePath;
    public $sharePathUrl;
    public $font;
    public function init()
    {
        parent::init();
        $this->sharePath = THUMB_PATH."share".DIRECTORY_SEPARATOR;
        $this->sharePathUrl = APP_URL.'thumb/share/';
        dir_create($this->sharePath);
        //字体
        $this->font = BASE_PATH.'/static/fonts/msyh.ttc';
    }

    //生成文档分享海报
    public function actionSharedoc()
    {

        $id = $this->post['id'];
        $commission = intval($this->post['commission']);
        $doc = DocReal::findOne($id);
        if($doc)
        {
            $background = getFileUrl($this->posterconfig['doc']);
            if($this->user)
            {
                $avatar = getFileUrl($this->userInfo['avatar']);
                if(empty($avatar))
                {
                    $avatar = getFileUrl($this->imageconfig['noavatar']);
                }
                $nick_name = $this->userInfo['nick_name'];
            }
            else
            {
                $avatar = getFileUrl($this->imageconfig['wapshortlogo']);
                $nick_name = $this->baseconfig['brand'];
            }

            $title = $doc->title;
            $thumb = Yii::$app->controller->makeThumb($doc->thumb,640,724);
            $thumbinfo = getimagesize($thumb);
            $thumbwidth = $thumbinfo[0];
            $thumbheight = $thumbinfo[1];

            if($thumbheight>$thumbwidth)
            {
                $thumbleft = 132+ intval(abs(371-338)/2);
                $thumbtop = 64+ intval(abs(521-492)/2);
                $thumbCofig = array(
                    'url'=>$thumb,
                    'stream'=>0,
                    'left'=>$thumbleft,
                    'top'=>$thumbtop,
                    'right'=>0,
                    'bottom'=>0,
                    'width'=>338,
                    'height'=>492,
                    'opacity'=>100
                );
            }
            else
            {
                $thumbleft = 132 + intval(abs(371-360)/2);
                $thumbtop = 64 + intval(abs(521-216)/2);
                $thumbCofig = array(
                    'url'=>$thumb,
                    'stream'=>0,
                    'left'=>$thumbleft,
                    'top'=>$thumbtop,
                    'right'=>0,
                    'bottom'=>0,
                    'width'=>360,
                    'height'=>216,
                    'opacity'=>100
                );
            }




            if($background)
            {
                //生成底图
                $bgImg = $this->sharePath.'docshare.png';
                if(!file_exists($bgImg))file_put_contents($bgImg,https_request($background));
                //如果是分销
                if($this->user&&$commission)
                {
                    $shareLog = createShareNo(DocReal::shortTableName(),$id,$this->user->user_id);
                    $shareUrl = safe_replace($this->post['url']).'?'.Yii::$app->params['shareArgName'].'='.$shareLog->share_no;
                }
                else
                {
                    $shareUrl = safe_replace($this->post['url']);
                }
                $qrcode = new \app\components\qrcode\qrcode($shareUrl);
                $qrcodeImg = $this->sharePath.md5($shareUrl).'.png';
                $qrcode->create($qrcodeImg);
                $qrcodeImgUrl =  $this->sharePathUrl.md5($shareUrl).'.png';
                //文案处理
                if(!empty($title))
                {
                    $pos = imagettfbbox(30,0,$this->font,$title);
                    $firstTitle = str_cut($title,0,12,'');
                    $pos1 = imagettfbbox(30,0,$this->font,$firstTitle);
                    $textConfig = array(
                        'text' => $firstTitle,
                        'left' => (640-($pos1[2]-$pos1[0]))/2,
                        'top' => 689,
                        'fontSize' => 30,//字号
                        'fontColor' => '255,255,255', //字体颜色
                        'angle' => 0,
                        'fontPath'=>$this->font,
                    );

                    $text1Config = array(
                        'text'=>'为您推荐，扫一扫立即下载',
                        'left'=>168,
                        'top'=>951,
                        'fontSize'=>16,//字号
                        'fontColor'=>'244,248,251', //字体颜色
                        'angle'=>0,
                        'fontPath'=>$this->font,
                    );
                    $secTitle = str_cut($title,12,12,'');
                    $thirdTitle = str_cut($title,24,12,'');
                    if(!empty($thirdTitle))
                    {
                        $textConfig['top'] = 669;
                        $pos2 = imagettfbbox(30,0,$this->font,$secTitle);
                        $secTitleWith = $pos2[2]-$pos2[0];
                        $text2Config = array(
                            'text' => $secTitle,
                            'left' => (640-$secTitleWith)/2,
                            'top' => 720,
                            'fontSize' => 30,//字号
                            'fontColor' => '255,255,255', //字体颜色
                            'angle' => 0,
                            'fontPath'=>$this->font,
                        );


                        $pos3 = imagettfbbox(30,0,$this->font,$thirdTitle);
                        $thirdTitleWith = $pos3[2]-$pos3[0];
                        $text3Config = array(
                            'text' => $thirdTitle,
                            'left' => (640-$thirdTitleWith)/2,
                            'top' => 770,
                            'fontSize' => 30,//字号
                            'fontColor' => '255,255,255', //字体颜色
                            'angle' => 0,
                            'fontPath'=>$this->font,
                        );
                    }
                    else
                    {
                        if(!empty($secTitle))
                        {
                            $pos2 = imagettfbbox(30,0,$this->font,$secTitle);
                            $secTitleWith = $pos2[2]-$pos2[0];
                            $text2Config = array(
                                'text' => $secTitle,
                                'left' => (640-$secTitleWith)/2,
                                'top' => 740,
                                'fontSize' => 30,//字号
                                'fontColor' => '255,255,255', //字体颜色
                                'angle' => 0,
                                'fontPath'=>$this->font,
                            );

                        }
                        else
                        {
                            $textConfig['top'] = 715;
                        }
                    }


                }
                else
                {
                    $textConfig = array();
                    $text1Config = array();
                    $text2Config = array();
                    $text3Config = array();
                }


                //头像和昵称配置
                $avatarConfig = [];
                $nicknameConfig = [];
                $avatarConfig = array(
                    'url'=>$avatar,
                    'stream'=>0,
                    'left'=>60,
                    'top'=>882,
                    'right'=>0,
                    'bottom'=>0,
                    'width'=>84,
                    'height'=>84,
                    'opacity'=>100
                );
                $nicknameConfig = array(
                    'text'=>$nick_name,
                    'left'=>170,
                    'top'=>915,
                    'fontSize'=>23,       //字号
                    'fontColor'=>'244,248,251', //字体颜色
                    'angle'=>0,
                    'fontPath'=>$this->font,
                );
                //海报目标文件
                $posterImg = $this->sharePath.md5($shareUrl.$this->userInfo['user_id']).'-1.png';
                $noimage = 0;
                $config = array(
                    'image'=>array(
                        array(
                            'url'=>$qrcodeImg,//二维码资源
                            'stream'=>0,
                            'left'=>481,
                            'top'=>859,
                            'right'=>0,
                            'bottom'=>0,
                            'width'=>113,
                            'height'=>113,
                            'opacity'=>100
                        )
                    ),
                    'avatar'=>array(
                        $avatarConfig
                    ),
                    'nickname'=>array(
                        $nicknameConfig
                    ),
                    'text'=>array(
                        $textConfig
                    ),
                    'text1'=>array(
                        $text1Config
                    ),
                    'text2'=>array(
                        $text2Config
                    ),
                    'text3'=>array(
                        $text3Config
                    ),
                    'thumb'=>array(
                        $thumbCofig
                    ),
                    'background'=>$bgImg
                );
                //生成海报
                if(!file_exists($posterImg))
                {
                    createPoster($config,$posterImg);
                }
                $posterUrl = APP_URL.'thumb/'.str_replace(DIRECTORY_SEPARATOR,'/',str_replace(THUMB_PATH,'',$posterImg));
                return [
                    'error' => 0,
                    'msg' => '生成成功',
                    'data' => ['posterUrl'=>$posterUrl,'shareUrl'=>$shareUrl,'qrcodeImgUrl'=>$qrcodeImgUrl,'title'=>$doc->title],
                    'code'=>200
                ];
            }
            else
            {
                return [
                    'error' => 1,
                    'msg' => '未设置海报底图',
                    'data' => [],
                    'code'=>200
                ];
            }
        }
        else
        {
            return [
                'error' => 1,
                'msg' => '系统错误',
                'data' => [],
                'code'=>200
            ];
        }

    }

    //通用分享
    public function actionSharecom()
    {
        $type = $this->post['type'];
        $url  = $this->post['url'];
        $commission = intval($this->post['commission']);
        if(empty($type)||empty($url))
        {
            return [
                'error' => 1,
                'msg' => '系统错误',
                'data' => [],
                'code'=>200
            ];
        }
        $background = getFileUrl($this->posterconfig['common'.$type]);
        if($this->userInfo['nick_name'])
        {
            $nick_name = '我是'.$this->userInfo['nick_name'];
        }

        $title  = "我为【".$this->baseconfig['brand'].'】代言';
        //生成底图
        $bgImg = $this->sharePath.'common_'.$type.'.png';
        if(!file_exists($bgImg))file_put_contents($bgImg,https_request($background));
        //二维码
        $qrcode = new \app\components\qrcode\qrcode($url);
        $qrcodeImg = $this->sharePath.md5($url).'.png';
        $qrcode->create($qrcodeImg);
        //文案处理
        if($type==1||$type==2||$type==3)
        {
            if($nick_name) {
                //昵称
                $textConfig = array(
                    'text' => $nick_name,
                    'left' => 31,
                    'top' => 940,
                    'fontSize' => 18,//字号
                    'fontColor' => '0,0,0', //字体颜色
                    'angle' => 0,
                    'fontPath' => $this->font,
                );
            }
            //标题
            $text1Config = array(
                'text'=> $title,
                'left'=>31,
                'top'=>970,
                'fontSize'=>18,//字号
                'fontColor'=>'0,0,0', //字体颜色
                'angle'=>0,
                'fontPath'=>$this->font,
            );
            //二维码
            $imageConfig = array(
                'url'=>$qrcodeImg,
                'stream'=>0,
                'left'=>490,
                'top'=>890,
                'right'=>0,
                'bottom'=>0,
                'width'=>110,
                'height'=>110,
                'opacity'=>100
            );

        }else if($type==12){
            $pos = imagettfbbox(18,0,$this->font,$nick_name);
            if($nick_name) {
                //昵称
                $textConfig = array(
                    'text' => $nick_name,
                    'left' => (640 - ($pos[2] - $pos[0])) / 2,
                    'top' => 820,
                    'fontSize' => 18,//字号
                    'fontColor' => '0,0,0', //字体颜色
                    'angle' => 0,
                    'fontPath' => $this->font,
                );
            }
            $pos = imagettfbbox(18,0,$this->font,$title);
            //标题
            $text1Config = array(
                'text'=> $title,
                'left'=>(640-($pos[2]-$pos[0]))/2,
                'top'=>870,
                'fontSize'=>18,//字号
                'fontColor'=>'0,0,0', //字体颜色
                'angle'=>0,
                'fontPath'=>$this->font,
            );
            //二维码
            $imageConfig = array(
                'url'=>$qrcodeImg,
                'stream'=>0,
                'left'=>(640-110)/2,
                'top'=>925,
                'right'=>0,
                'bottom'=>0,
                'width'=>110,
                'height'=>110,
                'opacity'=>100
            );

        }else if($type==13){
            $pos = imagettfbbox(18,0,$this->font,$nick_name);
            if($nick_name) {
                //昵称
                $textConfig = array(
                    'text' => $nick_name,
                    'left' => -($pos[2] - $pos[0] + 45),
                    'top' => 920,
                    'fontSize' => 18,//字号
                    'fontColor' => '0,0,0', //字体颜色
                    'angle' => 0,
                    'fontPath' => $this->font,
                );
            }
            $pos = imagettfbbox(18,0,$this->font,$title);
            //标题
            $text1Config = array(
                'text'=> $title,
                'left'=> -($pos[2]-$pos[0]+45),
                'top'=>966,
                'fontSize'=>18,//字号
                'fontColor'=>'0,0,0', //字体颜色
                'angle'=>0,
                'fontPath'=>$this->font,
            );
            //二维码
            $imageConfig = array(
                'url'=>$qrcodeImg,
                'stream'=>0,
                'left'=>75,
                'top'=>880,
                'right'=>0,
                'bottom'=>0,
                'width'=>127,
                'height'=>127,
                'opacity'=>100
            );
        }else if($type==4){
            $pos = imagettfbbox(18,0,$this->font,$nick_name);
            if($nick_name)
            {
                //昵称
                $textConfig = array(
                    'text' => $nick_name,
                    'left' => (640-($pos[2]-$pos[0]))/2,
                    'top' => 942,
                    'fontSize' => 18,//字号
                    'fontColor' => '255,255,255', //字体颜色
                    'angle' => 0,
                    'fontPath'=>$this->font,
                );
            }

            $pos = imagettfbbox(18,0,$this->font,$title);
            //标题
            $text1Config = array(
                'text'=> $title,
                'left'=>(640-($pos[2]-$pos[0]))/2,
                'top'=>985,
                'fontSize'=>18,//字号
                'fontColor'=>'255,255,255', //字体颜色
                'angle'=>0,
                'fontPath'=>$this->font,
            );
            //二维码
            $imageConfig = array(
                'url'=>$qrcodeImg,
                'stream'=>0,
                'left'=>(640-148)/2,
                'top'=>744,
                'right'=>0,
                'bottom'=>0,
                'width'=>148,
                'height'=>148,
                'opacity'=>100
            );

        }else if($type==5){
            $avatar = getFileUrl($this->userInfo['avatar']);
            if(empty($avatar))
            {
                $avatar = getFileUrl($this->imageconfig['noavatar']);
            }
            $nick_name = $this->userInfo['nick_name'];
            $title = $this->posterconfig['title']?$this->posterconfig['title']:'手机扫一扫立即加入';
            $textConfig = array(
                'text'=>$title,
                'left'=>185,
                'top'=>675,
                'fontSize'=>15,//字号
                'fontColor'=>'0,0,0', //字体颜色
                'angle'=>0,
                'fontPath'=>$this->font
            );
            $textConfig = [];

            $nicknameConfig = array(
                'text'=>$nick_name."推荐",
                'left'=>190,
                'top'=>725,
                'fontSize'=>20,//字号
                'fontColor'=>'0,0,0', //字体颜色
                'angle'=>0,
                'fontPath'=>$this->font
            );

            $nicknameConfig = [];
            $avatarConfig = array(
                'url'=>$avatar,
                'stream'=>0,
                'left'=>120,
                'top'=>685,
                'right'=>0,
                'bottom'=>0,
                'width'=>60,
                'height'=>60,
                'opacity'=>100
            );
            $avatarConfig = [];
            $imageConfig =  array(
                'url'=>$qrcodeImg,//二维码资源
                'stream'=>0,
                'left'=>30,
                'top'=>880,
                'right'=>0,
                'bottom'=>0,
                'width'=>127,
                'height'=>127,
                'opacity'=>100
            );
        }


        $config = array(
            'image'=>array(
                $imageConfig
            ),

            'text'=>array(
                $textConfig
            ),
            'text1'=>array(
                $text1Config
            ),
            'nickname'=>array(
                $nicknameConfig
            ),
            'avatar'=>array(
                $avatarConfig
            ),
            'background'=>$bgImg
        );

        //海报目标文件
        $posterImg = $this->sharePath.md5($url.$type).'-1.png';
        //生成海报

        if(!file_exists($posterImg))
        {
            createPoster($config,$posterImg);
        }
        $posterUrl = APP_URL.'thumb/'.str_replace(DIRECTORY_SEPARATOR,'/',str_replace(THUMB_PATH,'',$posterImg));
        //获取分享文案
        $adText = $this->posterconfig['text'.rand(1,3)];
        if($adText)
        {
            $adText = str_replace('{link}',$url,$adText);
        }
        else
        {
            $adText = $url;
        }


        return [
            'error' => 0,
            'msg' => '生成成功',
            'data' => ['posterUrl'=>$posterUrl,'adText'=>$adText],
            'code'=>200
        ];


    }



}