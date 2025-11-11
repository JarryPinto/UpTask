<?php 

namespace Classes;
use PHPMailer\PHPMailer\PHPMailer;

class Email {

    protected $email;
    protected $nombre;
    protected $token;

    public function __construct($email, $nombre, $token)
    {
        $this->email = $email;
        $this->nombre = $nombre;
        $this->token = $token;
    }

    public function enviarConfirmacion() {
        
        $mail = new PHPMailer(); //Creamos el objeto del mail
        $mail->isSMTP(); //Protocolo de envio de emails
        $mail->Host = 'sandbox.smtp.mailtrap.io';
        $mail->SMTPAuth = true;
        $mail->Port = 2525;
        $mail->Username = 'edcba4fa37a9b1';
        $mail->Password = 'cdaa9a8083f9b4';

        //Configuramos el contenido del mail
        $mail->setFrom('cuentas@Uptask.com'); //(Quien envia el email)
        $mail->addAddress('cuentas@Uptask.com', 'UpTask.com'); //(A que email va a llegar ese correo)
        $mail->Subject = 'Confirma tu cuenta en UpTask'; //El mensaje (asunto) que va a llegar una ves que tengamos un nuevo email (Lo primero que ek usuario va a leer)

        //Set HTML
        $mail->isHTML(TRUE);
        $mail->CharSet = 'UTF-8';

        $contenido = "<html>"; 
        $contenido .= "<p><strong>Hola " . $this->nombre . "</strong> Has creado tu cuenta en UpTask, solo debes confirmarla presionando el siguiente enlace</p>";
        $contenido .= "<p>Presiona aquí: <a href='http://localhost:3000/confirmar?token=" . $this->token . "'>Confirmar Cuenta</a> </p>";
        $contenido .= "<p>Si tu no solicitaste esta cuenta, solo ignora este mensaje</p>";
        $contenido .= "</html>"; 
        
        $mail->Body = $contenido;
        $mail->send(); //Enviamos el Email
    }

    public function enviarInstrucciones() {

        $mail = new PHPMailer(); //Creamos el objeto del mail
        $mail->isSMTP(); //Protocolo de envio de emails
        $mail->Host = 'sandbox.smtp.mailtrap.io';
        $mail->SMTPAuth = true;
        $mail->Port = 2525;
        $mail->Username = 'edcba4fa37a9b1';
        $mail->Password = 'cdaa9a8083f9b4';

        //Configuramos el contenido del mail
        $mail->setFrom('cuentas@Uptask.com'); //(Quien envia el email)
        $mail->addAddress('cuentas@Uptask.com', 'UpTask.com'); //(A que email va a llegar ese correo)
        $mail->Subject = 'Reestablece tu password en UpTask'; //El mensaje (asunto) que va a llegar una ves que tengamos un nuevo email (Lo primero que ek usuario va a leer)
    
        //Set HTML
        $mail->isHTML(TRUE);
        $mail->CharSet = 'UTF-8';

        $contenido = "<html>"; 
        $contenido .= "<p><strong>Hola " . $this->nombre . "</strong> Has solicitado reestablecer tu password de UpTask, presiona el siguiente enlace para hacerlo</p>";
        $contenido .= "<p>Presiona aquí: <a href='http://localhost:3000/restablecer?token=" . $this->token . "'>Reestablecer Password</a> </p>";
        $contenido .= "<p>Si tu no solicitaste este cambio, solo ignora este mensaje</p>";
        $contenido .= "</html>"; 
        
        $mail->Body = $contenido;
        $mail->send(); //Enviamos el Email
    }
}