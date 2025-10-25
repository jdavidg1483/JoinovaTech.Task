document.addEventListener('DOMContentLoaded', () => {
  console.log('Joinova JS activo ✅');

  // Selecciona todos los botones que tengan clase .toggle-btn
  const toggleButtons = document.querySelectorAll('.toggle-btn');

  toggleButtons.forEach(button => {
    // 🟢 CAMBIO CLAVE: Usa dataset.target para obtener el ID del input
    const inputId = button.dataset.target;
    // 🟢 CAMBIO CLAVE: Encuentra el input usando su ID único
    const input = document.getElementById(inputId); 
    
    const icon = button.querySelector('i');
    
    // Verifica que el input exista y sea un campo de contraseña
    if (input && input.type === 'password') { 
      button.addEventListener('click', () => {
        const isPassword = input.type === 'password';
        
        // 1. Alternar tipo de input (password <-> text)
        input.type = isPassword ? 'text' : 'password';
        
        // 2. Alternar ícono (ojo abierto <-> ojo tachado)
        icon.classList.toggle('fa-eye');
        icon.classList.toggle('fa-eye-slash');
      });
    }
  });
});