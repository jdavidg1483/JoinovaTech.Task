(function () {

obtenerTareas();
let tareas = [];
let filtradas = [];

// Botón para mostrar el modal de agregar tarea
const nuevaTareaBtn = document.querySelector('#agregar-tarea');
if (!nuevaTareaBtn) return;

nuevaTareaBtn.addEventListener('click', function() {
  mostrarFormulario(false);
});

// Filtros
const filtros = document.querySelectorAll('#filtros input[type="radio"]');
filtros.forEach(radio => {
  radio.addEventListener('input', filtrarTareas);
});

function filtrarTareas(e) {
  const filtro = e.target.value;

  if (filtro !== '') {
    filtradas = tareas.filter(tarea => tarea.estado == filtro);
  } else {
    filtradas = [];
  }

 mostrarTareas();
}

// Obtener tareas del servidor
async function obtenerTareas() {
  try {
    const id = obtenerProyecto();
    const url = `/api/tareas?id=${id}`;
    const respuesta = await fetch(url);
    const resultado = await respuesta.json();
    tareas = resultado.tareas;

    mostrarTareas();
  } catch (error) {
    console.log(error);
  }
}

// Mostrar tareas
function mostrarTareas() {
  limpiarTarea();
  totalPendientes();
  totalCompletadas();

  const arrayTareas = filtradas.length ? filtradas : tareas;

  const contenedorTareas = document.querySelector('#listado-tareas');

  if (arrayTareas.length === 0) {
    const textoNoTareas = document.createElement('LI');
    textoNoTareas.textContent = 'No hay tareas';
    textoNoTareas.classList.add('no-tareas');
    contenedorTareas.appendChild(textoNoTareas);
    return;
  }

  const estados = {
    0: 'Pendiente',
    1: 'Completado'
  };

  arrayTareas.forEach(tarea => {
    const contenedorTarea = document.createElement('LI');
    contenedorTarea.dataset.tareaId = tarea.id;
    contenedorTarea.classList.add('tarea');

    const nombreTarea = document.createElement('P');
    nombreTarea.textContent = tarea.nombre;
    nombreTarea.onclick = function() {
      mostrarFormulario(true, tarea);
    };

    const opcionesDiv = document.createElement('DIV');
    opcionesDiv.classList.add('opciones');

    const btnEstadoTarea = document.createElement('BUTTON');
    btnEstadoTarea.classList.add('estado-tarea', estados[tarea.estado].toLowerCase());
    btnEstadoTarea.textContent = estados[tarea.estado];
    btnEstadoTarea.onclick = function() {
      cambiarEstadoTarea({...tarea});
    };

    const btnEliminarTarea = document.createElement('BUTTON');
    btnEliminarTarea.classList.add('eliminar-tarea');
    btnEliminarTarea.textContent = 'Eliminar';
    btnEliminarTarea.onclick = function() {
      confirmarEliminarTarea({...tarea});
    };

    opcionesDiv.appendChild(btnEstadoTarea);
    opcionesDiv.appendChild(btnEliminarTarea);
    contenedorTarea.appendChild(nombreTarea);
    contenedorTarea.appendChild(opcionesDiv);

    contenedorTareas.appendChild(contenedorTarea);
  });
}



// ✅ Contador de pendientes y bloqueo del filtro si no hay
function totalPendientes() {
  const totalPendientes = tareas.filter(tarea => tarea.estado === "0");
  const pendientesRadio = document.querySelector('#pendientes');

  if (totalPendientes.length === 0) {
    pendientesRadio.disabled = true;
  } else {
    pendientesRadio.disabled =false;
  }
}

function totalCompletadas() {
  const totalCompletadas = tareas.filter(tarea => tarea.estado === "1");
  const completadasRadio = document.querySelector('#completadas');

  // Habilita si hay al menos una tarea completada
  completadasRadio.disabled = totalCompletadas.length === 0;
}


function mostrarFormulario(editar = false, tarea = {}) {
  const modal = document.createElement('DIV');
  modal.classList.add('modal');

  modal.innerHTML = `
    <form class="formulario nueva-tarea">
      <legend>${editar ? 'Editar Tarea' : 'Agrega una Nueva Tarea'}</legend>

      <div class="campo">
        <label for="tarea">Tarea</label>
        <input
          type="text"
          name="tarea"
          id="tarea"
          placeholder="Agrega tarea al proyecto"
          value="${editar ? tarea.nombre : ''}"
        />
      </div>

      <div class="opciones">
        <input type="submit" class="submit-nueva-tarea" value="${editar ? 'Guardar Cambios' : 'Agregar Tarea'}" />
        <button type="button" class="cerrar-modal">Cancelar</button>
      </div>
    </form>
  `;

  document.body.appendChild(modal);
  document.body.classList.add('no-scroll');

  const formulario = modal.querySelector('.formulario');

  setTimeout(() => formulario.classList.add('animar'), 50);

  modal.querySelector('.cerrar-modal').addEventListener('click', () => cerrarModal(modal));
  modal.addEventListener('click', e => { if (e.target === modal) cerrarModal(modal); });

  formulario.addEventListener('submit', async e => {
    e.preventDefault();
    const nombre = formulario.querySelector('#tarea').value.trim();

    if (nombre === '') {
      mostrarAlerta('warning', 'Campo vacío', 'Por favor ingresa una tarea antes de continuar');
      return;
    }

  if (editar) {
       // 🟢 Paso 1: Obtener el estado original de la tarea
       const estadoOriginal = tarea.estado;

       // 🟢 Paso 2: Modificar solo el nombre en el objeto 'tarea'
         tarea.nombre = nombre;
         // 🟢 Paso 3: Llamar a actualizarTarea pasando el estado original
        const exito = await actualizarTarea(tarea, estadoOriginal);
    if (exito) {
                cerrarModal(modal);
                // 🟢 Paso 4: Mostrar el mensaje simple de edición de nombre
                mostrarAlerta('success', 'Tarea actualizada', 'Los cambios se guardaron correctamente');
            }
    } else {
            // 🟢 Crear tarea (sin cambios)
            const exito = await agregarTarea(nombre);
            if (exito) {
                cerrarModal(modal);
                mostrarAlerta('success', 'Tarea agregada', `La tarea "${nombre}" se ha agregado correctamente`);
            }
        }
  });
  
}


  function cerrarModal(modal) {
    const formulario = modal.querySelector('.formulario');
    formulario.classList.remove('animar');
    formulario.classList.add('cerrar');

    setTimeout(() => {
      modal.remove();
      document.body.classList.remove('no-scroll');
    }, 300); // tiempo para animación de salida
  }

  /** 🔹 Alerta reutilizable */
  function mostrarAlerta(tipo = 'info', titulo = '', mensaje = '', opciones = {}) {
    if (typeof Swal === 'undefined') {
      alert(`${titulo}\n${mensaje}`);
      return;
    }

    const configBase = {
      icon: tipo,
      title: titulo,
      text: mensaje,
      confirmButtonColor: '#3085d6',
      ...opciones
    };

    return Swal.fire(configBase);
  }

  /** 🔹 Guardar tarea vía Fetch */
async function agregarTarea(tarea) {
    const proyectoId = obtenerProyecto();
    if (!proyectoId) {
        mostrarAlerta('error', 'Error', 'No se encontró el ID del proyecto');
        return false;
    }

    const datos = new FormData();
    datos.append('nombre', tarea);
    datos.append('proyectoId', proyectoId);

    try {
        const url = `${window.location.origin}/api/tarea`;
        const respuesta = await fetch(url, {
            method: 'POST',
            body: datos,
        });

        const resultado = await respuesta.json();

        // 🟢 1. Verificar el éxito ANTES de actualizar el estado
        if (resultado?.tipo === 'exito') {
            
            // 🟢 2. Crear el objeto de tarea con los datos devueltos por la API
            const tareaObj = {
                // El ID es crucial, debe venir del servidor después de la inserción
                id: String(resultado.id), 
                nombre: tarea,
                estado: "0", 
                // Usar el ID del proyecto devuelto, si es que lo devuelve la API
                proyectoId: String(resultado.proyectoId) 
            }

            // 🟢 3. Actualizar el estado global
            tareas = [...tareas, tareaObj];
            
            // 🟢 4. Renderizar la UI con el nuevo estado
          mostrarTareas();


            
            return true;
        }

        // 🔴 5. Si no fue 'exito', mostrar la alerta de error
        mostrarAlerta('error', 'Error', resultado?.mensaje || 'No se pudo guardar la tarea');
        return false;
        
    } catch (error) {
        console.error(error);
        mostrarAlerta('error', 'Error de conexión', 'No se pudo conectar con el servidor');
        return false;
    }
}

function cambiarEstadoTarea(tarea) {
  
  const nuevoEstado = tarea.estado === "1" ? "0" : "1";
 tarea.estado = nuevoEstado;
 actualizarTarea(tarea);

}

async function actualizarTarea(tarea, estadoOriginal) {
  const proyectoId = obtenerProyecto();
  if (!proyectoId) {
    mostrarAlerta('error', 'Error', 'No se encontró el ID del proyecto');
    return false;
  }

  const datos = new FormData();
  datos.append('id', tarea.id);
  datos.append('nombre', tarea.nombre);
  datos.append('estado', tarea.estado);
  datos.append('proyectoId', proyectoId);

  try {
    const url = `${window.location.origin}/api/tarea/actualizar`;
    const respuesta = await fetch(url, {
      method: 'POST',
      body: datos,
    });

    const resultado = await respuesta.json();

  
    if (resultado?.tipo === 'exito') {
      // 🔹 Actualizamos el array global
      tareas = tareas.map(t => t.id === tarea.id ? { ...t, estado: tarea.estado } : t);
      mostrarTareas();

      // 🔹 Si hay filtro activo, actualizamos también filtradas
      const filtroActivo = document.querySelector('#filtros input[type="radio"]:checked');

      if (filtroActivo) {
        const filtro = filtroActivo.value;

        // Si el nuevo estado no coincide con el filtro actual, la quitamos
        if (tarea.estado !== filtro) {
          filtradas = filtradas.filter(t => t.id !== tarea.id);
        } else {
          // Si sí coincide (por ejemplo, sigue completada), actualizamos la lista
          const existe = filtradas.some(t => t.id === tarea.id);
          if (existe) {
            filtradas = filtradas.map(t => t.id === tarea.id ? { ...t, estado: tarea.estado } : t);
          } else {
            filtradas.push(tarea);
          }
        }
      }

      // 🔹 Refrescar la UI
    mostrarTareas();
    

      // 🔹 Mostrar alerta visual
if (tarea.estado !== estadoOriginal) {
             if (tarea.estado === "1") {
                mostrarAlerta('success', 'Tarea completada', `La tarea "${tarea.nombre}" se marcó como completada.`);
             } else {
                mostrarAlerta('info', 'Tarea pendiente', `La tarea "${tarea.nombre}" volvió a pendiente.`);
             }
        }
        
        // Si solo se editó el nombre, estadoOriginal == tarea.estado, 
        // y el mensaje se mostrará desde mostrarFormulario (Paso 4)

        return true;
    }

  } catch (error) {
    console.error(error);
    mostrarAlerta('error', 'Error de conexión', 'No se pudo conectar con el servidor.');
  }
}


// eliminar Tarea
function confirmarEliminarTarea(tarea) {
  Swal.fire({
    title: "¿Eliminar tarea?",
    text: "Esta acción no se puede deshacer.",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Sí, eliminar",
    cancelButtonText: "Cancelar"
  }).then((result) => {
    if (result.isConfirmed) {
      eliminarTarea(tarea);
    }
  });
}

async function eliminarTarea(tarea) {
  const { estado, id, nombre } = tarea;

  const datos = new FormData();
  datos.append('id', id);
  datos.append('nombre', nombre);
  datos.append('estado', estado);
  datos.append('proyectoId', obtenerProyecto());

  try {
    const url = `${window.location.origin}/api/tarea/eliminar`;
    const respuesta = await fetch(url, {
      method: 'POST',
      body: datos
    });

    const resultado = await respuesta.json();

    if (resultado.tipo === 'exito') {
      // 🔹 1. Eliminar la tarea del arreglo principal
      tareas = tareas.filter(t => t.id !== tarea.id);

      // 🔹 2. Si hay un filtro activo, actualizar también 'filtradas'
      const filtroActivo = document.querySelector('#filtros input[type="radio"]:checked');
      if (filtroActivo) {
        const filtro = filtroActivo.value;
        filtradas = filtradas.filter(t => t.id !== tarea.id);
      }

      // 🔹 3. Refrescar la vista
      mostrarTareas();
      totalPendientes();
      totalCompletadas();

      // 🔹 4. Mostrar alerta
      Swal.fire({
        title: "Eliminada",
        text: "La tarea ha sido eliminada correctamente.",
        icon: "success",
        timer: 1500,
        showConfirmButton: false
      });

    } else {
      Swal.fire({
        title: "Error",
        text: resultado.mensaje || "No se pudo eliminar la tarea.",
        icon: "error"
      });
    }

  } catch (error) {
    console.error(error);
    Swal.fire({
      title: "Error de conexión",
      text: "No se pudo conectar con el servidor.",
      icon: "error"
    });
  }
}

  /** 🔹 Obtener ID del proyecto desde la URL */
  function obtenerProyecto() {
    const params = new URLSearchParams(window.location.search);
    return params.get('id') || '';
  }
 function limpiarTarea() {
    // 🔴 CORRECCIÓN: Usar el selector correcto 'listado-tareas'
    const listadoTarea = document.querySelector('#listado-tareas'); 
    
    // 🟢 Es bueno verificar si el elemento existe antes de intentar manipularlo
    if (listadoTarea) { 
        while(listadoTarea.firstChild) {
            listadoTarea.removeChild(listadoTarea.firstChild);
        }
    }
}
})();
