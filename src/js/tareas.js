(function() { //esto es un IIFE, lo que este dentro de este no estará disponible fuera de ella

    obtenerTareas();

    let tareas = [];
    let filtradas = [];

    //Botón para mostrar el modal de agregar una nueva tarea
    const nuevaTareaBtn = document.querySelector('#agregar-tarea');
    nuevaTareaBtn.addEventListener('click', function() {
        mostrarFormulario();
    });

    //Filtros de Busqueda
    const filtros = document.querySelectorAll('#filtros input[type="radio"]');
    filtros.forEach(radio => {
        radio.addEventListener('input', filtrarTareas)
    });
    function filtrarTareas(e) {
        const filtro = e.target.value;

        if (filtro !== '') {
            filtradas = tareas.filter(tarea => tarea.estado === filtro) //Se filtra por el estado de la tarea
        } else {
            filtradas = [];
        }
        
        mostrarTareas();
    }
    function totalPendientes() { 
        const totalPendientes = tareas.filter(tarea => tarea.estado === "0");
        const pendientesRadio = document.querySelector('#pendientes');

        if(totalPendientes.length === 0) {
            pendientesRadio.disabled = true; //Desactiva la input de pendientes, en caso que no hayan pendientes
        }
        else {
            pendientesRadio.disabled = false;
        }
    }
    function totalCompletas() {
        const totalCompletas = tareas.filter(tarea => tarea.estado === "1");
        const completasRadio = document.querySelector('#completadas');

        if(totalCompletas.length === 0) {
            completasRadio.disabled = true; //Desactiva la input de pendientes, en caso que no hayan pendientes
        }
        else {
            completasRadio.disabled = false;
        }
    }


    async function obtenerTareas() {
        
        try {
            const id = obtenerProyecto(); //Para que tome el id o la url que se encuentra en el GET
            const url = `/api/tareas?url=${id}`; //Con templates string para que tome la constante id
            const respuesta = await fetch(url);
            const resultado = await respuesta.json();

            tareas = resultado.tareas;
            mostrarTareas(tareas);

        } catch (error) {
            console.log(error);
        }
    }
    function limpiarTareas() {
        const listadoTareas = document.querySelector('#listado-tareas'); // Seleccionamos todo lo que esta en el LI
        
        while(listadoTareas.firstChild) {  //Mientras haya elementos
            listadoTareas.removeChild(listadoTareas.firstChild) //Vamos a ir eliminando el primero los va a ir eliminando uno a uno
        }
    }
    function mostrarTareas() {

        limpiarTareas();
        totalPendientes(); //Tareas que estan pendientes
        totalCompletas(); //Tareas que estan completas

        const arrayTareas = filtradas.length ? filtradas : tareas; //si filtradas tiene algo el arrayTareas va a ser igual a y si no tiene nada va ser igual al de tareas

        if (arrayTareas.length === 0) { //Cuando no haya tareas
            const contenedorTareas = document.querySelector('#listado-tareas');

            const textoNoTareas =document.createElement('LI');
            textoNoTareas.textContent = 'No tienes tareas en este proyecto';
            textoNoTareas.classList.add('no-tareas');

            contenedorTareas.appendChild(textoNoTareas);

            return; //Aara que no ejecute mas codigo
        }

        const estados = {  //Diccionario de objetos
            0: 'Pendiente',
            1: 'Completa'
        }

        arrayTareas.forEach(tarea => {
            const contenedorTarea = document.createElement('LI');
            contenedorTarea.dataset.tareaId = tarea.id;
            contenedorTarea.classList.add('tarea');

            const nombreTarea = document.createElement('P');
            nombreTarea.textContent = tarea.nombre;
            nombreTarea.ondblclick = function() {
                mostrarFormulario(true, {...tarea}); //Muestra la ventana modal
            }

            //Muestra los botones de las acciones 
            const opcionesDiv = document.createElement('DIV');
            opcionesDiv.classList.add('opciones');

            //BOTONES
            const btnEstadoTarea = document.createElement('BUTTON');
            btnEstadoTarea.classList.add('estado-tarea');
            btnEstadoTarea.classList.add(`${estados[tarea.estado].toLowerCase( )}`); //toLowerCase las vuelve minusculas
            btnEstadoTarea.textContent = estados[tarea.estado];
            btnEstadoTarea.dataset.estadoTarea = tarea.estado;
            btnEstadoTarea.ondblclick = function() { //Cuando de doble click en este boton, se ejecuta la funcion
                cambiarEstadoTarea({...tarea}); //Saca una copia y esa copia es la que modificamos, no se modifica el arreglo original
            };

            const btnEliminarTarea = document.createElement('BUTTON');
            btnEliminarTarea.classList.add('eliminar-tarea');
            btnEliminarTarea.dataset.idTarea = tarea.id;
            btnEliminarTarea.textContent = 'Eliminar';
            btnEliminarTarea.ondblclick = function() {
                confirmarEliminarTarea({...tarea}); //Crea una copia de tarea y lo toma como objeto 
            }


            //Agregamos las acciones(BOTONES) al DIV
            opcionesDiv.appendChild(btnEstadoTarea);
            opcionesDiv.appendChild(btnEliminarTarea);

            //Este es el que abarca a todos
            contenedorTarea.appendChild(nombreTarea);
            contenedorTarea.appendChild(opcionesDiv);

            const listadoTareas = document.querySelector('#listado-tareas');
            listadoTareas.appendChild(contenedorTarea);
        });
    }


    //Consulta el servidor para añadir una nueva tarea al proyecto actual
    async function agregarTarea(tarea) { //Async detiene la ejecucion para quq bloquee el codigo hasta obtener una respuesta
        //Para enviar datos
        //Construimos la petición
        const datos = new FormData();
        datos.append('nombre', tarea); //es la forma en la que vamos a ir agregando datos PARA enviarlos como peticion
        datos.append('proyectoId', obtenerProyecto()); //es la forma en la que vamos a ir agregando datos PARA enviarlos como peticion

        //En caso de que sno pueda conectar al servidor no detiene la ejecucion
        try {  //AQUI ESTAMOS CONSTRUYENDO LA PETICION
            const url = 'http://localhost:3000/api/tarea'; //Esta la url a  la cual le vamos a enviar la peticion
            const respuesta = await fetch(url, {
                method: 'POST',
                body: datos
            });
            
            const resultado = await respuesta.json();
            //console.log(resultado);

            //Se muestra una alerta de error
            mostrarAlerta(resultado.mensaje, resultado.tipo, document.querySelector('.formulario legend')); //Para que se muestre despues del legend

            if(resultado.tipo === 'exito') {
                const modal = document.querySelector('.modal');
                setTimeout(() => {
                    modal.remove(); //Se quita la ventana mondal despues de que se haya crado la tares exitosamente
                    // window.location.reload(); //Recarga la pagina actual (Automaticamnte)
                }, 2000);

                //Agregamos el objeto de tarea, a la global de tareas
                const tareaObj = {
                    id: String(resultado.id), //Para convertirlo en string
                    nombre: tarea,  //ese tarea viene de (datos.append('nombre', tarea);)
                    estado: "0",
                    proyectoId: resultado.proyectoId
                }

                tareas = [...tareas, tareaObj];  //Para agregar a el global de tareas la nueva tarea, pero se crea una copia, no se modifica el arreglo original
                mostrarTareas(); //Las vuelve a mostrar, como quien dice las recarga
            }

        } catch (error) {
            console.log(error);
        }
    }

    //Para el boton de estado
    function cambiarEstadoTarea(tarea) {
        const nuevoEstado = tarea.estado === "1" ? "0" : "1"; //si el estado de la tarea es igual a 1 pasa 0, y en caso contrari0 pasa a 1
        tarea.estado = nuevoEstado;
        actualizarTarea(tarea);
    }
    async function actualizarTarea(tarea) {
        const {estado, id, nombre, proyectoId} = tarea; //Le aplicamos distroichanir al objeto actual TAREA para extraer lo que se quiere

        const datos = new FormData();
        datos.append('estado', estado);
        datos.append('id', id);
        datos.append('nombre', nombre);
        datos.append('proyectoId', obtenerProyecto());

        // for(let valor of datos.values()) { //Para iterar sobre ese FormData para saber que es lo que estamos enviando
        //     console.log(valor);
        // }
        try {
            const url = 'http://localhost:3000/api/tarea/actualizar';

            const respuesta = await fetch(url, {
                method: 'POST',
                body: datos
            });
            
            const resultado = await respuesta.json(); 
            //console.log(resultado);
            if(resultado.respuesta.tipo === 'exito') {
                //           titulo               Cuerpo          tipo
                Swal.fire('Actualizado!', resultado.respuesta.mensaje, 'success');

                const modal = document.querySelector('.modal');
                if (modal) {
                    modal.remove();
                }

                tareas = tareas.map(tareaMemoria => {  //.map va a iterar en el arreglo de tareas pero crea un nuevo arreglo
                    if (tareaMemoria.id === id) {
                        tareaMemoria.estado = estado;
                        tareaMemoria.nombre = nombre;
                    }

                    return tareaMemoria;
                });  
                mostrarTareas();
                
            }

        } catch (error) {
            console.log(error);
        }
    }

    //Para el boton de eliminar
    function confirmarEliminarTarea(tarea) {
        Swal.fire({
                title: '¿Eliminar Tarea?',
                showCancelButton: true,
                confirmButtonText: "Eliminar",
                cancelButtonText: 'No'
            }).then((result) => {
            /* Read more about isConfirmed, isDenied below */
            if (result.isConfirmed) {
                eliminarTarea(tarea);
            }
        });
    }
    async function eliminarTarea(tarea) {

        const {estado, id, nombre} = tarea; //Le aplicamos distroichanir al objeto actual TAREA para extraer lo que se quiere

        const datos = new FormData();
        datos.append('estado', estado);
        datos.append('id', id);
        datos.append('nombre', nombre);
        datos.append('proyectoId', obtenerProyecto());

        try {
            const url = 'http://localhost:3000/api/tarea/eliminar';
            const respuesta = await fetch(url, {
                method: 'POST',
                body: datos
            });

            const resultado = await respuesta.json();
            if(resultado.resultado) {
                //Con nuestra propia alerta
                //mostrarAlerta(resultado.mensaje, resultado.tipo, document.querySelector('.contenedor-nueva-tarea'));

                //           titulo          cuerpo           tipo
                Swal.fire('Eliminado!', resultado.mensaje, 'success');

                //tareaMemoria.id !== tarea.id lo que hace es traerse todas las que son diferentes a la que se quiere eliminar
                tareas = tareas.filter(tareaMemoria => tareaMemoria.id !== tarea.id) //filter crea un arreglo nuevo
                mostrarTareas(); //Limpia y vuelve a iterar sobre tareas para regenerarlo
            }

        } catch (error) {
            console.log(error);
        }
    }

    //Esta funcion va a leer la url en la que estamos y nos va a retornar la url del proyecto
    function obtenerProyecto() {
        const proyectoParams = new URLSearchParams(window.location.search);
        
        const proyecto = Object.fromEntries(proyectoParams.entries());  //Itera en un objecto, entries se trae los datos que estan el objeto proyectoParamss
        return proyecto.url;
    }


    //Muestra la ventana modal
    function mostrarFormulario(editar = false, tarea = {} ) { //Por defult el objeto de tarea esta vacio
        //console.log(tarea);
        const modal = document.createElement('DIV');
        modal.classList.add('modal');
        modal.innerHTML = `
            <form class="formulario nueva-tarea">
                <legend>${editar ? 'Editar Tarea' : 'Añadir Nueva Tarea'}</legend>
                <div class="campo">
                    <label>Tarea:</label>
                    <input
                        type="text"
                        name="tarea"
                        placeholder="${tarea.nombre ? 'Edita la Tarea' : 'Añadir Tarea al Proyecto Actual'}"
                        value="${tarea.nombre ? tarea.nombre : ''}"
                        id="tarea"
                        autocomplete="off"
                    />
                </div>

                <div class="opciones">
                    <input
                        type="submit"
                        class="submit-nueva-tarea"
                        value="${tarea.nombre ? 'Guardar Cambios' : 'Añadir Tarea'}"
                    />

                    <button type="button" class="cerrar-modal">Cancelar</button>
                </div>
            </form>  
        `; 

        setTimeout(() => {
            const formulario = document.querySelector('.formulario');
            formulario.classList.add('animar');
        }, 0);

        modal.addEventListener('click', function(e) {
            e.preventDefault(); //Para prevenir la accion por defecto

            if (e.target.classList.contains('cerrar-modal') || e.target.classList.contains('modal') ) { //Verifica si contiene esas clases clases, para cerrarlo
                const formulario = document.querySelector('.formulario');
                formulario.classList.add('cerrar');
                setTimeout(() => {
                   modal.remove();
                }, 500);
            }
            
            if (e.target.classList.contains('submit-nueva-tarea')) {
                
                const nombreTarea = document.querySelector('#tarea').value.trim(); //id del input, .value para saber que es lo que escribio en el input, trim elimina los espacios al inicio y al final 
                if (nombreTarea === '') {
                    //Se muestra una alerta de error
                    mostrarAlerta('El nombre de la tarea es obligatorio', 'error', document.querySelector('.formulario legend')); //Para que se muestre despues del legend
                    return; //Para que no se ejecute lo demas en caso que se cumpla esta funcion
                }

                if (editar) { 
                    tarea.nombre = nombreTarea;
                    actualizarTarea(tarea);
                }
                else { //Guarda la tarea siempre y cuando no este editando
                    agregarTarea(nombreTarea);
                }
                
            }

        });
        
        document.querySelector('.dashboard').appendChild(modal);
    }


    //Muestra un mensaje en la interfaz
    function mostrarAlerta(mensaje, tipo, referencia) { //La referencia es, en donde se va a insertar la alerta

        //Previene la creacion de multiples alertas 
        const alertaPrevia = document.querySelector('.alerta');
        if (alertaPrevia) {
            alertaPrevia.remove();
        }

        const alerta = document.createElement('DIV');
        alerta.classList.add('alerta', tipo);
        alerta.textContent = mensaje;

        //Inserta la alerta, antes del legend
        //Inserta un nuevo nodo (alerta) en el DOM como hijo del elemento padre, antes del nodo de referencia (referencia).
        referencia.parentElement.insertBefore(alerta, referencia.nextElementSibling); //Vamos un nivel(elemento) hacia arriba con parentElement nextElementSibling Devuelve el siguiente hermano que sea un elemento (HTMLElement). Siguiente elemento del hijo de la referencia
    
        //Eliminamos la alerta despues de 5 segundos
        setTimeout(() => {
            alerta.remove();
        }, 2000);
    }

})(); //El ultimo parentesis es para que la funcion se ejecute inmediatamente