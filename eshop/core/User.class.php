<?php
class User {
    private $login;
    private $password;
    private $email;
    
    public function __construct($login, $password, $email) {
        $this->login = $login;
        $this->password = $password;
        $this->email = $email;
    }
    
    public function getLogin() { return $this->login; }
    public function getPassword() { return $this->password; }
    public function getEmail() { return $this->email; }
    
    public function isValid() {
        return !empty($this->login) && 
               !empty($this->password) && 
               !empty($this->email) &&
               filter_var($this->email, FILTER_VALIDATE_EMAIL);
    }
}
?>