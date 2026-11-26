<?php
Class User{
    //1ra parte: Atributos
    private $dbh;
    private $user_code;
    private $user_name;
    private $user_lastname;
    private $user_id;
    private $user_email;
    private $user_pass;
    private $user_state;
    
    //2da parte: Metodos


    //2.1 Constructores
    public function __construct()
    {
    try {
      $this->dbh = DataBase::connection();
      $a = func_get_args();
      $i = func_num_args();
      if (method_exists($this, $f = '__construct' . $i)) {
        call_user_func_array(array($this, $f), $a);
      }
    } catch (Exception $e) {
      die($e->getMessage());
    }
    }
    #Constructor: objeto 00
    public function __construct0(){}
    #constructor objeto 02 (inicio sesion)
    public function __construct2($user_email, $user_pass){
    $this->user_email = $user_email;
    $this->user_pass = $user_pass;
    }
    #Constructor: objeto 08
    public function __construct7($user_code, $user_name, $user_lastname, $user_id, $user_email, $user_pass, $user_state){
    $this->user_code = $user_code;
    $this->user_name = $user_name;
    $this->user_lastname = $user_lastname;
    $this->user_id = $user_id;
    $this->user_email = $user_email;
    $this->user_pass = $user_pass;
    $this->user_state = $user_state;
    }

    // 2.2 Setters y Getters
    # Codigo Usuario
    public function setUserCode($user_code)
    {
        $this->user_code = $user_code;
    }
    public function getUserCode()
    {
        return $this->user_code;
    }
    # Nombre Usuario
    public function setUserName($user_name)
    {
        $this->user_name = $user_name;
    }
    public function getUserName()
    {
        return $this->user_name;
    }
    # Apellido Usuario
    public function setUserLastName($user_lastname)
    {
        $this->user_lastname = $user_lastname;
    }
    public function getUserLastName()
    {
        return $this->user_lastname;
    }
  # Identificacion Usuario
    public function setUserId($user_id)
    {
        $this->user_id = $user_id;
    }
    public function getUserId()
    {
        return $this->user_id;
    }
    # Email Usuario
    public function setUserEmail($user_email)
    {
        $this->user_email = $user_email;
    }
    public function getUserEmail()
    {
        return $this->user_email;
    }
    # Contraseña Usuario
    public function setUserPass($user_pass)
    {
        $this->user_pass = $user_pass;
    }
    public function getUserPass()
    {
        return $this->user_pass;
    }
    # Estado Usuario
    public function setUserState($user_state)
    {
        $this->user_state = $user_state;
    }
    public function getUserState()
    {
        return $this->user_state;
    }
    // 2.3 CRUD Persistencia a la base de datos
    

}
?>