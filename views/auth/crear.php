<div class="contenedor crear">
   <?php include_once __DIR__ . '/../template/mombre-sitio.php' ;?>
  <div class="contenedor-sm">
    <p class="descripcion-pagina">Crea tu cuenta con Nosotros</p>
    <?php include_once __DIR__ . '/../template/alertas.php' ;?>
    <form action="/crear"class="formulario" method="POST">

     <div class="campo">
        <label for="nombre">Nombre</label>
        <input 
            type="text"
            id="nombre"
            placeholder="Tu Nombre"
            name="nombre"
            value="<?php echo $usuario->nombre; ?>"
        >
      </div>

      <div class="campo">
        <label for="email">Email</label>
        <input 
            type="email"
            id="email"
            placeholder="Tu Email"
            name="email"
              value="<?php echo $usuario->email; ?>"
        >
      </div>

       <div class="campo">
        <label for="password">Password</label>
        <input 
            type="password"
            id="password"
            placeholder="Tu Password"
            name="password"
            value=""
        >
      </div>

        <div class="campo">
        <label for="password2">Repite tu Password</label>
        <input 
            type="password"
            id="password2"
            placeholder="Repite tu Password"
            name="password2"
            value=""
        >
      </div>
      <input type="submit" class="boton" value="Crear Cuenta">
    </form>
   <div class="acciones">
    <a href="/" rel="nofollow">Iniciar Sesion</a>
    <a href="/olvide" rel="nofollow">¿Olvidaste tu Contraseña?</a>
</div>
  </div> 
</div>