<?php

namespace addons\qrcode\controller;

use Endroid\QrCode\Color\Color;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelLow;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Label\Label;
use Endroid\QrCode\Logo\Logo;
use Endroid\QrCode\RoundBlockSizeMode\RoundBlockSizeModeMargin;
use Endroid\QrCode\Writer\PngWriter;

use think\addons\Controller;

/**
 * 二维码生成
 *
 */
class Index extends Controller
{

    protected $model = null;

    public function _initialize()
    {
        parent::_initialize();
    }

    public function index()
    {
        return $this->view->fetch();
    }

    // 生成二维码
    public function build()
    {
        $text = $this->request->get('text', 'hello world');
        $size = $this->request->get('size', 250);
        $padding = $this->request->get('padding', 15);
        $errorcorrection = $this->request->get('errorcorrection', 'medium');
        $foreground = $this->request->get('foreground', "#ffffff");
        $background = $this->request->get('background', "#000000");
        $logo = $this->request->get('logo');
        $logosize = $this->request->get('logosize');
        $label = $this->request->get('label');
        $labelfontsize = $this->request->get('labelfontsize');
        $labelhalign = $this->request->get('labelhalign');
        $labelvalign = $this->request->get('labelvalign');

        // 前景色
        list($r, $g, $b) = sscanf($foreground, "#%02x%02x%02x");
        $foregroundcolor = ['r' => $r, 'g' => $g, 'b' => $b];

        // 背景色
        list($r, $g, $b) = sscanf($background, "#%02x%02x%02x");
        $backgroundcolor = ['r' => $r, 'g' => $g, 'b' => $b];

        $qrCode = QrCode::create($text)
            ->setEncoding(new Encoding('UTF-8'))
            ->setErrorCorrectionLevel(new ErrorCorrectionLevelLow())
            ->setSize($size)
            ->setMargin($padding)
            ->setRoundBlockSizeMode(new RoundBlockSizeModeMargin())
            ->setForegroundColor(new Color(0, 0, 0))
            ->setBackgroundColor(new Color(255, 255, 255));
        if ($logo) {
            $logo = Logo::create($logo)
                ->setResizeToWidth($logosize);
        }
        if ($label) {
            $label = Label::create($label)
                ->setTextColor(new Color(255, 0, 0));
        }

        $writer = new PngWriter();
        $result = $writer->write($qrCode, $logo, $label);
        return \response($result->getString(), 200, ['Content-Type' => $result->getMimeType()]);

//        $qrCode = new QrCode();
//        $qrCode
//            ->setText($text)
//            ->setSize($size)
//            ->setPadding($padding)
//            ->setErrorCorrection($errorcorrection)
//            ->setForegroundColor($foregroundcolor)
//            ->setBackgroundColor($backgroundcolor)
//            ->setLogoSize($logosize)
//            ->setLabel($label)
//            ->setLabelFontSize($labelfontsize)
//            ->setLabelHalign($labelhalign)
//            ->setLabelValign($labelvalign)
//            ->setImageType(QrCode::IMAGE_TYPE_PNG);
//        $fontPath = app()->getRootPath() . 'public/assets/fonts/SourceHanSansK-Regular.ttf';
//        if (file_exists($fontPath)) {
//            $qrCode->setLabelFontPath($fontPath);
//        }
//        if ($logo) {
//            $qrCode->setLogo(app()->getRootPath() . 'public/assets/img/qrcode.png');
//        }
        //也可以直接使用render方法输出结果
        //$qrCode->render();
//        return \response($qrCode->get(), 200, ['Content-Type' => $qrCode->getContentType()]);
    }

}
