<?php
require_once '../config/config.php';

function generateCertificatePDF($application, $formData) {
    require_once 'tcpdf/tcpdf.php';
    
    $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
    
    $pdf->SetCreator(PDF_CREATOR);
    $pdf->SetAuthor('激励管理系统');
    $pdf->SetTitle($application['category_name'] . ' - 批准证书');
    $pdf->SetSubject('激励批准证书');
    
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);
    
    $pdf->SetMargins(20, 20, 20);
    $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
    $pdf->AddPage();
    
    $pdf->SetFont('cid0cs', '', 24);
    $pdf->SetTextColor(102, 126, 234);
    $pdf->Cell(0, 20, '激励批准证书', 0, 1, 'C');
    
    $pdf->SetFont('cid0cs', '', 14);
    $pdf->SetTextColor(100, 100, 100);
    $pdf->Cell(0, 10, 'CERTIFICATE OF AWARD', 0, 1, 'C');
    
    $pdf->Ln(10);
    $pdf->SetDrawColor(102, 126, 234);
    $pdf->SetLineWidth(1);
    $pdf->Line(20, 50, 190, 50);
    
    $pdf->Ln(15);
    $pdf->SetFont('cid0cs', '', 12);
    $pdf->SetTextColor(50, 50, 50);
    
    $pdf->Cell(0, 10, '证书编号: INC-' . date('Y') . '-' . str_pad($application['id'], 5, '0', STR_PAD_LEFT), 0, 1, 'R');
    $pdf->Ln(5);
    
    $pdf->SetFont('cid0cs', '', 14);
    $pdf->Cell(0, 10, '兹证明', 0, 1, 'C');
    $pdf->Ln(5);
    
    $pdf->SetFont('cid0cs', 'B', 20);
    $pdf->SetTextColor(102, 126, 234);
    $pdf->Cell(0, 15, $application['full_name'], 0, 1, 'C');
    $pdf->Ln(5);
    
    $pdf->SetFont('cid0cs', '', 12);
    $pdf->SetTextColor(50, 50, 50);
    $pdf->MultiCell(0, 10, '在 ' . $application['category_name'] . ' 评选中表现优异，经评审委员会审核通过，特颁发此证书，以资鼓励。', 0, 'C');
    
    $pdf->Ln(10);
    $pdf->SetFont('cid0cs', 'B', 12);
    $pdf->Cell(0, 10, '具体信息如下：', 0, 1);
    $pdf->SetFont('cid0cs', '', 11);
    
    foreach ($formData as $key => $value) {
        if (!empty($value)) {
            $pdf->Ln(5);
            $pdf->Cell(50, 8, ucfirst(str_replace('_', ' ', $key)) . ':', 0);
            $pdf->MultiCell(120, 8, $value, 0);
        }
    }
    
    $pdf->Ln(15);
    $pdf->Cell(0, 10, '批准日期: ' . date('Y年m月d日'), 0, 1, 'R');
    $pdf->Ln(5);
    $pdf->Cell(0, 10, '签发机构: 激励管理委员会', 0, 1, 'R');
    
    $pdf->Ln(15);
    $pdf->SetDrawColor(200, 200, 200);
    $pdf->SetLineWidth(0.5);
    $pdf->Line(20, 250, 190, 250);
    $pdf->SetFont('cid0cs', '', 10);
    $pdf->SetTextColor(150, 150, 150);
    $pdf->Cell(0, 10, '此证书由激励管理系统自动生成，编号：' . $application['id'], 0, 1, 'C');
    
    $filename = 'certificate_' . $application['id'] . '_' . time() . '.pdf';
    $filepath = '../uploads/pdfs/' . $filename;
    
    $pdf->Output($filepath, 'F');
    
    return 'uploads/pdfs/' . $filename;
}

function generateSimplePDF($application, $formData) {
    $html = '<!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>Certificate</title>
        <style>
            body { font-family: "Microsoft YaHei", sans-serif; padding: 50px; }
            .certificate { border: 5px solid #667eea; padding: 50px; text-align: center; }
            h1 { color: #667eea; }
        </style>
    </head>
    <body>
        <div class="certificate">
            <h1>激励批准证书</h1>
            <p>证书编号: INC-' . date('Y') . '-' . str_pad($application['id'], 5, '0', STR_PAD_LEFT) . '</p>
            <h2>' . $application['full_name'] . '</h2>
            <p>在 ' . $application['category_name'] . ' 评选中表现优异</p>
            <p>批准日期: ' . date('Y年m月d日') . '</p>
        </div>
    </body>
    </html>';
    
    $filename = 'certificate_' . $application['id'] . '_' . time() . '.html';
    $filepath = '../uploads/pdfs/' . $filename;
    file_put_contents($filepath, $html);
    
    return 'uploads/pdfs/' . $filename;
}

if (!class_exists('TCPDF')) {
    function generateCertificatePDF($application, $formData) {
        return generateSimplePDF($application, $formData);
    }
}
?>
