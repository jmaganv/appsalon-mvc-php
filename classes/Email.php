<?php

namespace Classes;

use PHPMailer\PHPMailer\PHPMailer;

class Email{

    public $email;
    public $nombre;
    public $token;

    public function __construct($email, $nombre, $token){
        $this->email = $email;
        $this->nombre = $nombre;
        $this->token = $token;
    }

    public function enviarConfirmacion(){

        $mail = new PHPMailer();
        
        //Configurar SMTP - Protocolo para envio de emails
        $mail->isSMTP();
        $mail->Host = $_ENV['EMAIL_HOST'];
        $mail->SMTPAuth = true;
        $mail->Username = $_ENV['EMAIL_USER'];
        $mail->Password = $_ENV['EMAIL_PASS'];
        $mail->SMTPSecure = 'tls';
        $mail->Port = $_ENV['EMAIL_PORT'];

        //Configurar el contenido del email
        $mail->setFrom('maganvasquezjose@gmail.com'); // cuenta del dominio
        $mail->addAddress('maganvasquezjose@gmail.com','AppSalon.com');
        $mail->Subject = 'Confirma tu cuenta';

        //Habilitar HTML
        $mail->isHTML(true);
        $mail->CharSet = 'UTF8';
        
        //Definir contenido en HTML
        $contenido  = "<html>";
        $contenido .= "<p>Hola <strong>".$this->nombre."</strong> has creado tu cuenta en AppSalon, solo debes confirmarla presionando el siguiente enlace</p>";
        $contenido .= "<p>Presiona aquí: <a href='".$_ENV['APP_URL']."/confirmar-cuenta?token=".$this->token."'>Confirmar cuenta</a></p>";
        $contenido .= "<p>Si no solicitaste esta cuenta, puedes ignorar el mensaje.</p>";
        $contenido .= "</html>";
        
        $mail->Body = $contenido;
        $mail->AltBody = 'Esto es texto alternativo sin HTML';

        //Enviar email
        if($mail->send()){
            $mensaje = 'Mensaje enviado correctamente';
        }else{
            $mensaje = 'El mensaje no se pudo enviar';
        }

    }

    public function enviarInstrucciones(){
        $mail = new PHPMailer();
        
        //Configurar SMTP - Protocolo para envio de emails
        $mail->isSMTP();
        $mail->Host = $_ENV['EMAIL_HOST'];
        $mail->SMTPAuth = true;
        $mail->Username = $_ENV['EMAIL_USER'];
        $mail->Password = $_ENV['EMAIL_PASS'];
        $mail->SMTPSecure = 'tls';
        $mail->Port = $_ENV['EMAIL_PORT'];

        //Configurar el contenido del email
        $mail->setFrom('maganvasquezjose@gmail.com'); // cuenta del dominio
        $mail->addAddress('maganvasquezjose@gmail.com','AppSalon.com');
        $mail->Subject = 'Reestablece tu password';

        //Habilitar HTML
        $mail->isHTML(true);
        $mail->CharSet = 'UTF8';
        
        //Definir contenido en HTML
        $contenido  = "<html>";
        $contenido .= "<p>Hola <strong>".$this->nombre."</strong> has solicitado reestablecer tu password, sigue el siguiente enlace para hacerlo.</p>";
        $contenido .= "<p>Presiona aquí: <a href='".$_ENV['APP_URL']."/recuperar?token=".$this->token."'>Reestablecer password</a></p>";
        $contenido .= "<p>Si no solicitaste esta cuenta, puedes ignorar el mensaje.</p>";
        $contenido .= "</html>";
        
        $mail->Body = $contenido;
        $mail->AltBody = 'Esto es texto alternativo sin HTML';

        //Enviar email
        if($mail->send()){
            $mensaje = 'Mensaje enviado correctamente';
        }else{
            $mensaje = 'El mensaje no se pudo enviar';
        }

    }
}