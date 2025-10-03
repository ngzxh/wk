<?php
//加上水印
if($school_id>0)
{
    $school = School::findOne($school_id);
    $oss->downLoad($localPdfFile,$pdfPath);
    require_once BASE_PATH."components/pdf_watermark/fpdf/fpdf.php";
    require_once BASE_PATH."components/pdf_watermark/chinese.php";
    //word_watermark
    $pdf = new \PDF_Chinese();
    $pdf->AddGBFont('simhei','黑体');
    // get the page count
    $pageCount = $pdf->setSourceFile($localPdfFile);
    // iterate through all pages
    for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++)
    {
        // import a page
        $templateId = $pdf->importPage($pageNo);
        // get the size of the imported page
        $size = $pdf->getTemplateSize($templateId);
        // create a page (landscape or portrait depending on the imported page size)
        if ($size['w'] > $size['h']) $pdf->AddPage('L', array($size['w'], $size['h']));
        else $pdf->AddPage('P', array($size['w'], $size['h']));
        // use the imported page
        $pdf->useTemplate($templateId);
        $pdf->SetFont('simhei','',20);
        $pdf->SetTextColor(221, 221, 221);//字体颜色
        //$pdf->SetFont('Arial','B','12');
        // sign with current date
        $pdf->SetXY(($size['w']/2.3), ($size['h']/2)); // you should keep testing untill you find out correct x,y values
        $pdf -> Write (5, iconv('utf-8','gbk',$school->name.substr($this->userInfo['mobile'],-4)));
    }
    $pdf->Output($localPdfFile);
}