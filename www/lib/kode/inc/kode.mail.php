<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require dirname(__DIR__, 3) . '/vendor/autoload.php';

trait kodeMail{

    public function mailSend($subject, $body, $recipients, $attachments=null, $recovery_id=null){

        $mail = new PHPMailer(true);

        $mail->SMTPDebug = kode_smtp['SMTPDebug'];
        if(kode_smtp['isSMTP']) {
            $mail->isSMTP();
            $mail->Host = kode_smtp['Host'];
            $mail->SMTPAuth = kode_smtp['SMTPAuth'];
            if(kode_smtp['SMTPAuth']) {
                $mail->Username   = kode_smtp['Username'];
                $mail->Password   = kode_smtp['Password'];
            }
            $mail->SMTPSecure = kode_smtp['SMTPSecure'];
            $mail->Port = kode_smtp['Port'];
        }

        $mail->addReplyTo($this->configGet('site_email_replyto'), $this->configGet('site_name'));
        $mail->setFrom($this->configGet('site_email'), $this->configGet('site_name'));

        if ($attachments) {
            foreach ($attachments as $attachment) {
                $mail->addAttachment($attachment['path'], $attachment['filename']);
            }
        }



$body = '<div style="font-size: 14px; line-height: 1.5; font-family: sans-serif; color: #222;">' . $body . '</div>';

$body .= '
<table cellpadding="0" cellspacing="0" style="font-family:\'Roboto\',Helvetica,Arial,sans-serif;font-size:14px;line-height:1.4;color:#222;border-collapse:collapse;margin-top:30px">
  <tbody>
    <tr>
      <!-- LOGO -->
      <td style="padding-right:12px;">
        <img src="https://www.sosinformatica.tech/upload/LogoDataRecovery.png" alt="SOS Informatica" width="110" style="display:block" />
      </td>

      <!-- BARRA COLORATA -->
      <td style="width:4px;background-color:#f28d34;"></td>

      <!-- CONTENUTO -->
      <td style="padding-left:12px;">
        <p style="margin:0;font-family:\'Montserrat\',Helvetica,Arial,sans-serif;font-size:16px;font-weight:600;color:#19b0c8">
          Antonio De Bortoli
        </p>
        <p style="margin:0 0 8px 0;font-size:13px;color:#555">
          Responsabile Tecnico – Data Recovery &amp; Digital Forensics
        </p>

        <p style="margin:0">
          <strong>S.o.S. Informatica</strong> – Centro Recupero Dati &amp; Digital Forensics<br />
          Via Trieste&nbsp;6/B, 32034 Pedavena&nbsp;(BL)
        </p>

        <p style="margin:8px 0 0 0">
          Tel. <a href="tel:+3904391990229" style="color:#222;text-decoration:none">+39&nbsp;0439&nbsp;1990229</a> |
          Cell. <a href="tel:+393423944263" style="color:#222;text-decoration:none">+39&nbsp;342&nbsp;3944263</a><br />
          <a href="https://www.sosinformatica.tech" style="color:#19b0c8;text-decoration:none">www.sosinformatica.tech</a> •
          <a href="mailto:antonio@sosinformatica.tech" style="color:#19b0c8;text-decoration:none">antonio@sosinformatica.tech</a>
        </p>

        <p style="margin:8px 0 0 0">
          <a href="https://recuperodati.sosinformatica.tech" style="background:#f28d34;color:#fff;padding:6px 10px;font-size:12px;text-decoration:none;display:inline-block">
            Verifica lo stato del tuo recupero dati
          </a>
        </p>

        <p style="margin:12px 0 0 0;font-size:11px;color:#666;border-top:1px solid #e0e0e0;padding-top:8px">
          <em>Rispetta l’ambiente: pensa prima di stampare questa e-mail.</em><br />
          Le informazioni contenute in questo messaggio sono riservate e ad uso esclusivo del destinatario. Se avete ricevuto questa e-mail per errore, vi preghiamo di informare il mittente e cancellare il messaggio.
        </p>
      </td>
    </tr>
  </tbody>
</table>';


        $mail->CharSet = 'UTF-8';
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;

        foreach ($recipients as $recipient) {
            if (!isset($recipient['name'])){
                $recipient['name'] = $recipient['email'];
            }
            $mail->addAddress($recipient['email'], $recipient['name']);

            if (!$mail->send()) {
                return false;
                break;
            }

            $logRecipients[] = $recipient['email'];

            $mail->clearAddresses();
        }

        $this->logAdd('<strong>INVIO EMAIL</strong> ' . implode(', ', $logRecipients) . '<br> ' . $subject, $recovery_id);

        return true;
    }

}
