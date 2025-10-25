document.addEventListener('click', (e) => {
  if (e.target.matches('.close')) {
    e.target.closest('.alerta').style.display = 'none';
  }
});
