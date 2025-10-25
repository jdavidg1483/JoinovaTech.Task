<div class="contenedor login">
  <?php include_once __DIR__ . '/../template/mombre-sitio.php' ;?>
  <div class="contenedor-sm">
    <p class="descripcion-pagina">Iniciar Sesion</p>
     <?php include_once __DIR__ . '/../template/alertas.php' ;?>
    <form action="/"class="formulario" method="POST">
      <div class="campo">
        <label for="email">Email</label>
        <input 
            type="email"
            id="email"
            placeholder="Tu Email"
            name="email"
            value=""
        >
      </div>

<div class="campo password-container">
    <label for="password">Password</label>
    <input 
      type="password"
      id="login_password_input" placeholder="Tu Password"
      name="password"
      value=""
    >
    <button 
      type="button" 
      id="togglePassword" 
      class="toggle-btn" 
      aria-label="Mostrar contraseña"
      data-target="login_password_input" >
      <i class="fa-solid fa-eye"></i>
    </button>
</div>

      <input type="submit" class="boton" value="Iniciar Sesion">
    </form>
   <div class="acciones">
    <a href="/crear" rel="nofollow">Crear una Cuenta Nueva</a>
    <a href="/olvide" rel="nofollow">¿Olvidaste tu Contraseña?</a>
</div>
  </div> 
</div>