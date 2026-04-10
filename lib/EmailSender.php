<?php
require_once '../config/config.php';

function sendApprovalEmail($toEmail, $toName, $categoryName, $pdfPath) {
    $subject = '=?UTF-8?B?' . base64_encode('恭喜！您的激励申请已获得批准') . '?=';
    
    $toName = '=?UTF-8?B?' . base64_encode($toName) . '?=';
    
    $message = '
    <html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <title>申请批准通知</title>
        <style>
            body { font-family: "Microsoft YaHei", Arial, sans-serif; line-height: 1.6; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; text-align: center; border-radius: 10px 10px 0 0; }
            .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
            .highlight { color: #667eea; font-weight: bold; font-size: 1.2em; }
            .btn { display: inline-block; padding: 12px 30px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; margin: 20px 0; }
            .footer { text-align: center; color: #999; margin-top: 20px; font-size: 0.9em; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h1>🎉 申请已批准</h1>
            </div>
            <div class="content">
                <p>亲爱的 <span class="highlight">' . $toName . '</span>，您好！</p>
                <p>非常荣幸地通知您，您提交的 <strong>' . $categoryName . '</strong> 申请已经获得批准！</p>
                <p>您的卓越表现和杰出贡献得到了评审委员会的高度认可。批准证书已作为附件发送给您。</p>
                <p>感谢您的努力和奉献，期待您继续取得更大的成就！</p>
                <p style="text-align: right;">此致<br>激励管理委员会</p>
            </div>
            <div class="footer">
                <p>此邮件由激励管理系统自动发送，请勿回复</p>
            </div>
        </div>
    </body>
    </html>
    ';
    
    $fromName = '=?UTF-8?B?' . base64_encode(SMTP_FROM_NAME) . '?=';
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $headers .= "Content-Transfer-Encoding: 8bit\r\n";
    $headers .= "From: " . $fromName . " <" . SMTP_FROM . ">\r\n";
    $headers .= "Reply-To: " . $fromName . " <" . SMTP_FROM . ">\r\n";
    
    $boundary = md5(time());
    $headers .= "Content-Type: multipart/mixed; boundary=\"" . $boundary . "\"\r\n";
    
    $body = "--" . $boundary . "\r\n";
    $body .= "Content-Type: text/html; charset=utf-8\r\n";
    $body .= "Content-Transfer-Encoding: 8bit\r\n\r\n";
    $body .= $message . "\r\n";
    
    if (file_exists('../' . $pdfPath)) {
        $fileContent = chunk_split(base64_encode(file_get_contents('../' . $pdfPath)));
        $fileName = basename($pdfPath);
        
        $body .= "--" . $boundary . "\r\n";
        $body .= "Content-Type: application/pdf; name=\"" . $fileName . "\"\r\n";
        $body .= "Content-Transfer-Encoding: base64\r\n";
        $body .= "Content-Disposition: attachment; filename=\"" . $fileName . "\"\r\n\r\n";
        $body .= $fileContent . "\r\n";
    }
    
    $body .= "--" . $boundary . "--";
    
    $result = @mail($toEmail, $subject, $body, $headers);
    
    return $result;
}

function sendEmailViaSMTP($toEmail, $toName, $categoryName, $pdfPath) {
    if (!file_exists('../lib/phpmailer/PHPMailer.php')) {
        return sendApprovalEmail($toEmail, $toName, $categoryName, $pdfPath);
    }
    
    require_once '../lib/phpmailer/PHPMailer.php';
    require_once '../lib/phpmailer/SMTP.php';
    require_once '../lib/phpmailer/Exception.php';
    
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    
    try {
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USER;
        $mail->Password = SMTP_PASS;
        $mail->SMTPSecure = 'tls';
        $mail->Port = SMTP_PORT;
        $mail->CharSet = 'UTF-8';
        
        $mail->setFrom(SMTP_FROM, SMTP_FROM_NAME);
        $mail->addAddress($toEmail, $toName);
        
        $mail->isHTML(true);
        $mail->Subject = '恭喜！您的激励申请已获得批准';
        $mail->Body    = '<p>亲爱的 ' . $toName . '：</p><p>您的 ' . $categoryName . ' 申请已获得批准！</p><p>证书详见附件。</p>';
        
        if (file_exists('../' . $pdfPath)) {
            $mail->addAttachment('../' . $pdfPath);
        }
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("邮件发送失败: {$mail->ErrorInfo}");
        return false;
    }
}
?>
