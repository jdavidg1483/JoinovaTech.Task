<?php namespace Model;

class Usuario extends ActiveRecord {
    // Base de datos
    protected static $tabla = 'usuarios';
    protected static $columnasDB = ['id', 'nombre', 'email', 'password', 'token', 'confirmado'];

    // 💡 DECLARACIÓN DE PROPIEDADES (Obligatorio en PHP 8.2+)
    public $id;
    public $nombre;
    public $email;
    public $password;
    public $password2;
    public $password_actual;
    public $password_nuevo;
    public $token;
    public $confirmado;

    // ... (El resto del constructor o métodos)
    public function __construct($args = [])
    {
        $this->id = $args['id'] ?? null;
        $this->nombre = $args['nombre'] ?? '';
        $this->email = $args['email'] ?? '';
        $this->password = $args['password'] ?? '';
        $this->password2 = $args['password2'] ?? '';
        $this->password_actual = $args['password_actual'] ?? '';
        $this->password_nuevo = $args['password_nuevo'] ?? '';
        $this->token = $args['token'] ?? '';
        $this->confirmado = $args['confirmado'] ?? 0;
    }
    // Validar el login del usuario
    public function validarLogin():array {
          if(!$this->email) {
        self::$alertas['error'][] = 'El Email del Usuario es obligatorio';
      }

      if(!$this->password) {
        self::$alertas['error'][] = 'El Password es obligatorio';
      }

      return self::$alertas;
    }

    // Validar Cuenta Nueva

    public function validarCuentaNueva():array {
      if(!$this->nombre) {
        self::$alertas['error'][] = 'El nombre del Usuario es obligatorio';
      }

       if(!$this->email) {
        self::$alertas['error'][] = 'El Email del Usuario es obligatorio';
      }

      if(!$this->password) {
        self::$alertas['error'][] = 'El Password es obligatorio';
      }

      if (strlen($this->password) < 6) {
        self::$alertas['error'][] = 'El Password debe contener al menos 6 caracteres';
      }

      if($this->password !== $this->password2) {
        self::$alertas['error'][] = 'El Password No Coinciden';
      }

      return self::$alertas;
    }

   public function validarPassword(): array {
    // 1️⃣ Mínimo 6 caracteres
    if(strlen($this->password) < 6) {
        self::$alertas['error'][] = 'El password debe contener al menos 6 caracteres';
    }

    // 2️⃣ Al menos una minúscula
    if(!preg_match('/[a-z]/', $this->password)) { // Añadido: Es un estándar de seguridad
        self::$alertas['error'][] = 'El password debe contener al menos una letra minúscula';
    }

    // 3️⃣ Al menos una mayúscula
    if(!preg_match('/[A-Z]/', $this->password)) {
        self::$alertas['error'][] = 'El password debe contener al menos una letra mayúscula';
    }

    // 4️⃣ Al menos un número
    if(!preg_match('/\d/', $this->password)) { // Uso de \d para dígitos
        self::$alertas['error'][] = 'El password debe contener al menos un número';
    }

    // 5️⃣ Al menos un carácter especial
    // \W busca cualquier NO-alfanumérico. Funciona bien para esto.
    if(!preg_match('/\W/', $this->password)) { 
        self::$alertas['error'][] = 'El password debe contener al menos un carácter especial';
    }

    // 6️⃣ No debe contener números consecutivos (Ascendente o Descendente)
if (preg_match('/012|123|234|345|456|567|678|789|987|876|765|654|543|432|321|210/', $this->password)) {
    $alertas['error'][] = 'La contraseña no puede contener secuencias numéricas consecutivas.';
}


    // ... y podrías añadir la regla de no contener el nombre de usuario o email.
    
    return self::$alertas;
}

// vallidar Perfil
public function validar_perfil():array {
  if(!$this->nombre) {
    self::$alertas['error'][] = 'El Nombre es Obligatorio';
  }

    if(!$this->email) {
    self::$alertas['error'][] = 'El email es Obligatorio';
  }

  return self::$alertas;
}

// cambiar password usuario registrado
public function nuevo_password():array {
  if(!$this->password_actual) {
    self::$alertas['error'][] = 'Ingrese su Password Actual';
  } 

    if(!$this->password_nuevo) {
    self::$alertas['error'][] = 'El password nuevo no puede ir vacio';

     // 1️⃣ Mínimo 6 caracteres
    if(strlen($this->password_nuevo) < 6) {
        self::$alertas['error'][] = 'El password debe contener al menos 6 caracteres';
    }

    // 2️⃣ Al menos una minúscula
    if(!preg_match('/[a-z]/', $this->password_nuevo)) { // Añadido: Es un estándar de seguridad
        self::$alertas['error'][] = 'El password debe contener al menos una letra minúscula';
    }

    // 3️⃣ Al menos una mayúscula
    if(!preg_match('/[A-Z]/', $this->password_nuevo)) {
        self::$alertas['error'][] = 'El password debe contener al menos una letra mayúscula';
    }

    // 4️⃣ Al menos un número
    if(!preg_match('/\d/', $this->password_nuevo)) { // Uso de \d para dígitos
        self::$alertas['error'][] = 'El password debe contener al menos un número';
    }

    // 5️⃣ Al menos un carácter especial
    // \W busca cualquier NO-alfanumérico. Funciona bien para esto.
    if(!preg_match('/\W/', $this->password_nuevo)) { 
        self::$alertas['error'][] = 'El password debe contener al menos un carácter especial';
    }

    // 6️⃣ No debe contener números consecutivos (Ascendente o Descendente)
if (preg_match('/012|123|234|345|456|567|678|789|987|876|765|654|543|432|321|210/', $this->password_nuevo)) {
    $alertas['error'][] = 'La contraseña no puede contener secuencias numéricas consecutivas.';
}

  } 

  return self::$alertas;
}

// Comprobar password
public function comprobar_password():bool {
  return password_verify($this->password_actual, $this->password);
}

// Hashear el password
public  function hashPassword(): void {
  $this->password = password_hash($this->password, PASSWORD_BCRYPT);
}


// Validar un Email
public function validarEmail():array {
    self::$alertas = []; // limpia alertas previas

    if (!$this->email) {
        self::$alertas['error'][] = 'El Email es obligatorio';
    } elseif (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
        self::$alertas['error'][] = 'El Email no es válido';
    }

    return self::$alertas;
}


// Cenerar un token
public function crearToken():void {
   $this->token = md5(uniqid());
}
}