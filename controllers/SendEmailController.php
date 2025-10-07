<?php

require ('./assets/vendor/smtp/PHPMailerAutoload.php');


class SendEmail
{
    protected $mail;

    public function __construct()
    {
        $this->mail = new PHPMailer(); 
        //$mail->SMTPDebug=3;
        $this->mail->IsSMTP(); 
        $this->mail->SMTPAuth = true; 
        $this->mail->SMTPSecure = 'tls'; 
        $this->mail->Host = "smtp.gmail.com";
        $this->mail->Port = 587; 
        $this->mail->IsHTML(true);
        $this->mail->CharSet = 'UTF-8';
        $this->mail->Username = "gqwiklabs@gmail.com";
        $this->mail->Password = 'khutlwwlcioizwez';
        $this->mail->SetFrom("gqwiklabs@gmail.com");

        $this->mail->SMTPOptions=array('ssl'=>array(
            'verify_peer'=>false,
            'verify_peer_name'=>false,
            'allow_self_signed'=>false
        ));
        
    }


    public function sendmail($to,$subject, $msg){

        $this->mail->Subject = $subject;
        $this->mail->Body =$msg;
        $this->mail->AddAddress($to);
        

        if(!$this->mail->Send()){
            return ["error"=>true, "errorMsgs"=>$this->mail->ErrorInfo];

        }else{
            return ["error"=>false, "errorMsgs"=>"Mail sent successfully!"];
        }
    }
}


