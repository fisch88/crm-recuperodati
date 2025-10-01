<?php

require_once dirname(__DIR__, 3) . '/vendor/autoload.php';

trait kodePdf{

    public function pdfGenerate($body, $path, $filename){

        // create year dir if not exists
        if( !file_exists($path) ){
            mkdir($path);
        }

        $mpdf = new \Mpdf\Mpdf([
            'tempDir' => dirname(__DIR__, 3) . '/temp',
            'margin_left' => 12.7,
            'margin_right' => 12.7,
            'margin_top' => 35,
            'margin_bottom' => 35,
            'margin_header' => 35,
            'margin_footer' => 35,
            'default_font' => 'DejaVuSans'
        ]);

        $mpdf->SetProtection(array('copy', 'print', 'print-highres'));
        $mpdf->SetTitle($filename);
        $mpdf->SetAuthor($this->configGet('site_name'));
        $mpdf->SetDisplayMode('fullpage');

        $mediaPath = dirname(__DIR__, 3) . '/inc/pdf/';

        $template = '
			<html>
			<head>
			<style>
				body{ color: #000000; }
				h1{ font-size: 11pt; color: #18AEC7; }
				h2{ font-size: 10pt; color: #18AEC7; }
				h3{ font-size: 9pt; color: #18AEC7; }
				h4{ font-size: 8pt; color: #18AEC7; }
			</style>
			</head>
			<body>
			<!--mpdf

			<htmlpageheader name="header">
				<div style="position: absolute; left:0; right: 0; top: 0;">
                    <img src="' . $mediaPath . 'header.svg" 
                         style="width: 210mm; height: 61,41mm; margin: 0;" />
                </div>
			</htmlpageheader>

			<htmlpagefooter name="footer">
			    <div style="position: absolute; left:0; right: 0; bottom: 0;">
                    <img src="' . $mediaPath . 'footer.svg" style="width: 210mm; height: 66,71mm; margin: 0;" />
                </div>
			    <div style="position: absolute; right: 12.7mm; bottom: 25mm; z-index: 10; color: #000000; padding: 1.5mm; font-size: 7pt; width: 100mm; text-align: right;">
                    Pagina {PAGENO} di {nb}
                </div>
			</htmlpagefooter>

			<sethtmlpageheader name="header" value="on" show-this-page="1" />
			<sethtmlpagefooter name="footer" value="on" />

			mpdf-->

			<div style="position: relative; z-index: 30; font-size: 8pt">' . $body . '</div>

			</body>';

        $mpdf->WriteHTML($template);
        $mpdf->Output($path . '/' . $filename, \Mpdf\Output\Destination::FILE);

        return $filename;
    }

    public function pdfGenerateBlank($body, $filename){
        $mpdf = new \Mpdf\Mpdf([
            'tempDir' => dirname(__DIR__, 3) . '/temp',
            'margin_left' => 15,
            'margin_right' => 15,
            'margin_top' => 15,
            'margin_bottom' => 15,
            'default_font' => 'DejaVuSans'
        ]);

        $mpdf->SetProtection(array('copy', 'print', 'print-highres'));
        $mpdf->SetTitle($filename);
        $mpdf->SetAuthor($this->configGet('site_name'));
        $mpdf->SetDisplayMode('fullpage');

        $template = '
			<html>
			<head>
			<style>
				body{ color: #000000; }
				h1{ font-size: 11pt; color: #18AEC7; }
				h2{ font-size: 10pt; color: #18AEC7; }
				h3{ font-size: 9pt; color: #18AEC7; }
				h4{ font-size: 8pt; color: #18AEC7; }
			</style>
			</head>
			<body>

			<div style="position: relative; z-index: 30; font-size: 8pt">' . $body . '</div>

			</body>';

        $mpdf->WriteHTML($template);
        $mpdf->Output();
    }

}
