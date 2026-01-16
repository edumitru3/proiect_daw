<?php
namespace PHPMailer\PHPMailer;

class PHPMailer {
    public $isSMTP = false;
    public $Host;
    public $SMTPAuth;
    public $Username;
    public $Password;
    public $SMTPSecure;
    public $Port;
    public $From;
    public $FromName;
    public $CharSet;
    public $Body;
    public $Subject;
    private $addresses = [];
    private $replyTo = [];

    public function __construct($exceptions = true) {}

    public function isSMTP() {
        $this->isSMTP = true;
    }

    public function setFrom($email, $name='') {
        $this->From = $email;
        $this->FromName = $name;
    }

    public function addAddress($email) {
        $this->addresses[] = $email;
    }

    public function addReplyTo($email) {
        $this->replyTo[] = $email;
    }

    public function isHTML($bool) {
        // ignorăm în varianta minimală, dar funcționalitate OK
    }

    public function send() {
        // folosește funcția mail() nativă ca fallback simplu
        $to = implode(',', $this->addresses);
        $subject = $this->Subject;
        $body = $this->Body;
        $headers = "From: {$this->From}\r\nReply-To: ".implode(',', $this->replyTo)."\r\n";
        return mail($to, $subject, $body, $headers);
    }
}
