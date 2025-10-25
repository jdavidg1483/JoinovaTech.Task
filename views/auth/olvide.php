<div class="contenedor olvide">
  <?php include_once __DIR__ . '/../template/mombre-sitio.php' ;?>
  <div class="contenedor-sm">
    <p class="descripcion-pagina">Recupera tu Password</p>
  <?php include_once __DIR__ . '/../template/alertas.php' ;?>
    <form action="/olvide"class="formulario" method="POST">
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

      <input type="submit" class="boton" value="Enviar">
    </form>
   <div class="acciones">
     <a href="/" rel="nofollow">Iniciar Sesion</a>
    <a href="/crear" rel="nofollow">Crear una Cuenta Nueva</a>
</div>
  </div> 
</div>