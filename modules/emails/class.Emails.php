<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\Throwable;

class Emails
{
    private $to;
    private $cc = array();
    private $subject;
    private $template;
    private $from_email;
    private $Data = array();

    public function setTo($_to)
    {
        $this->to = $_to;
    }

    public function getTo()
    {
        return $this->to;
    }

    public function setCc($_cc)
    {
        $this->cc = $_cc;
    }

    public function getCc()
    {
        return $this->cc;
    }

    public function setSubject($_subject)
    {
        $this->subject = $_subject;
    }

    public function getSubject()
    {
        return $this->subject;
    }

    public function setTemplate($_template)
    {
        $this->template = $_template;
    }

    public function getTemplate()
    {
        return $this->template;
    }

    public function setFrom_email($_from_email)
    {
        $this->from_email = $_from_email;
    }

    public function getFrom_email()
    {
        return $this->from_email;
    }

    public function setData($_data = array())
    {
        $this->Data = $_data;
    }

    public function getData()
    {
        return $this->Data;
    }

    public function sendMail()
    {
        $message = $this->getTemplate();
        $from = '';
        $headers = "From: Line O Matic <" . $from . ">\r\n";
        $headers .= "Reply-To: " . $from . "\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=ISO-8859-1\r\n";

        return mail($this->getTo(), $this->getSubject(), $message, $headers);
    }

    public function get_email_template_string()
    {
        global $root_dir;
        $site_url = SITEURL;
        ob_start();
        include($root_dir . 'modules/emails/email_template/' . $this->getTemplate()); // Include your template.
        $output = ob_get_contents(); // This contains the output of yourtemplate.php
        // Manipulate $output...
        ob_end_clean(); // Clear the buffer.
        $output = str_replace('###SITE_URL###', $site_url, $output);
        foreach ($this->getData() as $key => $value) {
            $output = str_replace('###' . trim($key) . '###', trim($value), $output);
        }
        return $output;
    }

    public function sendMailSMTP()
    {
        $ret = array();
        $mail = new PHPMailer();
        try {
            $mail->CharSet = PHPMailer::CHARSET_UTF8;
            $mail->IsSMTP();
            $mail->ContentType = PHPMailer::CONTENT_TYPE_TEXT_HTML;
            $mail->IsHTML(true);

            $mail->SMTPAuth = true;
            // $mail->Username = 'samparker1411@gmail.com';
            // $mail->Password = 'wprxymbwsxjdwkrr';
            $mail->Username = 'inquiry@lineomatic.com';
            $mail->Password = 'Jah27442';
           


            // $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->SMTPSecure = 'tls';
            $mail->SMTPAutoTLS = false;
            // Insecure SSL option enabled
            $mail->SMTPOptions = array(
                'ssl' => array(
                    'verify_peer'       => false,
                    'verify_peer_name'  => false,
                    'allow_self_signed' => true,
                ),
            );

            // $mail->Host = 'smtp.gmail.com';
            // $mail->Port = '465';
            $mail->Host = 'smtp.office365.com';
            $mail->Port = '587';

            $from_name  = "Lineomatic";
            $from_email = $this->getFrom_email();
            $mail->SetFrom($from_email, $from_name, false);
            $mail->addReplyTo($from_email, $from_name);

            // set custome header
            // $mail->addCustomHeader('MIME-Version', '1.0');
            // $mail->addCustomHeader('Content-Type', 'text/html; charset=ISO-8859-1');

            $mail->Subject = $this->getSubject();
            $mail->Body    = $this->get_email_template_string();
            $mail->AddAddress($this->getTo());

            $mail->SMTPDebug   = 0; // Debug Off 
            // $mail->Timeout = 10;

            $mail->Send();
            $mail->ClearAddresses();
            $mail->ClearAllRecipients();
        } catch (\Exception $e) {
            $ret['error'] = $mail->ErrorInfo;
        } catch (\Throwable $e) {
            $ret['error'] = $mail->ErrorInfo;
        }
        return $ret;
        // return true;
    }
}
