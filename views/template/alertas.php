<?php if (!empty($alertas)) : ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  <?php foreach ($alertas as $tipo => $mensajes): ?>
    <?php foreach ($mensajes as $mensaje): ?>
      Swal.fire({
        icon: '<?php echo $tipo === "error" ? "error" : "success"; ?>',
        title: '<?php echo ucfirst($tipo); ?>',
        text: '<?php echo $mensaje; ?>',
        confirmButtonColor: '#3085d6',
        confirmButtonText: 'Aceptar'
      });
    <?php endforeach; ?>
  <?php endforeach; ?>
</script>
<?php endif; ?>
