<?php include_once __DIR__ . '/header-dashboard.php'; ?>

 <div class="contenedor-sm">
  <?php include_once __DIR__ . '/../template/alertas.php' ;?>

  <a href="/perfil" class="enlace">Volver</a>

  <form action="/cambiar-password" method="POST" class="formulario">
<div class="campo password-container">
  <label for="password_actual">Password Actual</label>
  <input 
    type="password"
    id="password_actual_input" 
    placeholder="Tu Password Actual"
    name="password_actual"
  >
  <button type="button" id="togglePasswordActual" class="toggle-btn" aria-label="Mostrar contraseña" data-target="password_actual_input">
    <i class="fa-solid fa-eye"></i>
  </button>
</div>

<div class="campo password-container">
  <label for="password_nuevo">Password Nuevo</label>
  <input 
    type="password"
    id="password_nuevo_input" 
    placeholder="Tu Password Nuevo"
    name="password_nuevo"
  >
  <button type="button" id="togglePasswordNuevo" class="toggle-btn" aria-label="Mostrar contraseña" data-target="password_nuevo_input">
    <i class="fa-solid fa-eye"></i>
  </button>
</div>


    
    <input type="submit" value="Guardar Cambios">
  </form>
 </div>
 

<?php include_once __DIR__ . '/footer-dashboard.php'; ?>