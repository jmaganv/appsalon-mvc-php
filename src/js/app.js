let paso = 1;
const pasoInicial = 1; //const, porque no cambia nunca su valor
const pasoFinal = 3;
const cita = {
  id: "",
  nombre: "",
  fecha: "",
  hora: "",
  servicios: [],
};

document.addEventListener("DOMContentLoaded", function () {
  iniciarApp();
});

function iniciarApp() {
  mostrarSeccion(); //Muestra y oculta las secciones
  tabs(); //Cambia la seccion al elegir el tab
  botonesPaginador(); //Agrega o quita los botones del paginador
  paginaSiguiente();
  paginaAnterior();

  consultarAPI(); // Consultar la API en el backend de PHP

  idCliente();
  nombreCliente(); //Agrega el nombre del cliente al objeto de cita
  seleccionarFecha(); //Agrega la fecha de la cita en el objeto
  seleccionarHora(); //Agrega la hora de la cita en el objeto

  mostrarResumen();
}

function mostrarSeccion() {
  //Ocultar la seccion anterior
  const seccionAnterior = document.querySelector(".mostrar");
  if (seccionAnterior) {
    seccionAnterior.classList.remove("mostrar");
  }

  //Seleccionar la seccion con el paso
  const pasoSelector = `#paso-${paso}`;
  const seccion = document.querySelector(pasoSelector);
  seccion.classList.add("mostrar");

  //Quita la clase del tab anterior
  const tabAnterior = document.querySelector(".actual");
  if (tabAnterior) {
    tabAnterior.classList.remove("actual");
  }

  //Resalta el tab actual
  const tab = document.querySelector(`[data-paso="${paso}"]`);
  tab.classList.add("actual");
}

function tabs() {
  const botones = document.querySelectorAll(".tabs button");

  botones.forEach((boton) => {
    boton.addEventListener("click", function (e) {
      paso = parseInt(e.target.dataset.paso);
      mostrarSeccion();
      botonesPaginador();
    });
  });
}

function botonesPaginador() {
  const paginaAnterior = document.querySelector("#anterior");
  const paginaSiguiente = document.querySelector("#siguiente");

  if (paso === 1) {
    paginaAnterior.classList.add("ocultar");
    paginaSiguiente.classList.remove("ocultar");
  } else if (paso === 3) {
    paginaAnterior.classList.remove("ocultar");
    paginaSiguiente.classList.add("ocultar");
    mostrarResumen();
  } else if (paso === 2) {
    paginaAnterior.classList.remove("ocultar");
    paginaSiguiente.classList.remove("ocultar");
  }
  mostrarSeccion();
}

function paginaAnterior() {
  const paginaAnterior = document.querySelector("#anterior");
  paginaAnterior.addEventListener("click", function () {
    if (paso <= pasoInicial) return;
    paso--;
    botonesPaginador();
  });
}

function paginaSiguiente() {
  const paginaSiguiente = document.querySelector("#siguiente");
  paginaSiguiente.addEventListener("click", function () {
    if (paso >= pasoFinal) return;
    paso++;
    botonesPaginador();
  });
}

async function consultarAPI() {
  try {
    const url = "/api/servicios";
    //const url = "http://locahost:3000/api/servicios";
    const resultado = await fetch(url);
    const servicios = await resultado.json();

    mostrarServicios(servicios);
  } catch (error) {
    console.log(error);
  }
}

function mostrarServicios(servicios) {
  servicios.forEach((servicio) => {
    const { id, nombre, precio } = servicio;
    //SCripting
    const nombreServicio = document.createElement("P");
    nombreServicio.classList.add("nombre-servicio");
    nombreServicio.textContent = nombre;

    const precioServicio = document.createElement("P");
    precioServicio.classList.add("precio-servicio");
    precioServicio.textContent = `US$ ${precio}`;

    const servicioDiv = document.createElement("DIV");
    servicioDiv.classList.add("servicio");
    servicioDiv.dataset.idServicio = id;

    //** Callback, para que pase solo un registro, si usamos defrente la funcion, pasan todos los registros
    servicioDiv.onclick = function () {
      seleccionarServicio(servicio);
    };

    servicioDiv.appendChild(nombreServicio);
    servicioDiv.appendChild(precioServicio);

    //** Mostrando los datos en la vista (frontend)
    document.querySelector("#servicios").appendChild(servicioDiv);
  });
}

function seleccionarServicio(servicio) {
  //** Estamos extrayendo servicios del objeto de cita */
  const { servicios } = cita;
  const { id } = servicio;

  //** Identificar el servicio seleccionado */
  const divServicio = document.querySelector(`[data-id-servicio="${id}"]`);

  //** Comprobar si un servicio ya fue agregado o quitado */
  //** servicios.some, va a verificar si un servicio ya existe en el arreglo */
  //** agregado.id es lo que esta en memoria vs servicio.id=id lo que viene del formulario */
  if (servicios.some((agregado) => agregado.id === id)) {
    //console.log("ya esta agregado");
    //** Eliminacion del elemento */
    cita.servicios = servicios.filter((agregado) => agregado.id != id);
    divServicio.classList.remove("seleccionado");
  } else {
    //console.log("Art no estaba agregado");
    //** Agregando el elemento */
    cita.servicios = [...servicios, servicio];
    divServicio.classList.add("seleccionado");
  }
}

function idCliente() {
  cita.id = document.querySelector("#id").value;
}

function nombreCliente() {
  const nombre = document.querySelector("#nombre").value;
  cita.nombre = nombre;
}

function seleccionarFecha() {
  const inputFecha = document.querySelector("#fecha");

  inputFecha.addEventListener("input", function (e) {
    const dia = new Date(e.target.value).getUTCDay();

    if ([6, 0].includes(dia)) {
      e.target.value = "";
      //console.log("Sab y Dom no se atiende");
      mostrarAlerta("Fines de semana no atendemos", "error", "#paso-2 p");
    } else {
      //console.log("Ok");
      cita.fecha = inputFecha.value;
    }
  });
}

function seleccionarHora() {
  const inputHora = document.querySelector("#hora");
  inputHora.addEventListener("input", function (e) {
    const horaCita = e.target.value;
    const hora = horaCita.split(":")[0];
    if (hora < 10 || hora > 18) {
      e.target.value = "";
      mostrarAlerta("Fuera de Horario de atención", "error", "#paso-2 p");
    } else {
      cita.hora = e.target.value;
      //console.log(cita);
    }
  });
}

function mostrarAlerta(mensaje, tipo, elemento, desaparece = true) {
  //** Previene que se genere mas de una alerta */
  const alertaPrevia = document.querySelector(".alerta");
  if (alertaPrevia) {
    alertaPrevia.remove();
  }

  //** Scripting para crear la alerta */
  const alerta = document.createElement("DIV");
  alerta.textContent = mensaje;
  alerta.classList.add("alerta");
  alerta.classList.add(tipo);

  //** Mostrar la alerta en el formulario del frontend */
  const referencia = document.querySelector(elemento); // msg aparece en la parte superior
  //const formulario = document.querySelector(".formulario"); //msg aparece en la parte inferior
  referencia.appendChild(alerta);

  //** Eliminar la alerta */
  if (desaparece) {
    setTimeout((handler) => {
      alerta.remove();
    }, 3000); // despues de 3 segundos desaparece
  }
}

function mostrarResumen() {
  const resumen = document.querySelector(".contenido-resumen");

  //** Limpiar el contenido de resumen */
  while (resumen.firstChild) {
    resumen.removeChild(resumen.firstChild); // limpia cada vez que se llame a la funcion mostrarResumen
  }

  //** Aqui se verifica que todos los datos de la cita esten completos */
  if (Object.values(cita).includes("") || cita.servicios.length === 0) {
    mostrarAlerta(
      "Faltan datos de servicios, fecha u hora",
      "error",
      ".contenido-resumen",
      false
    );
    return;
  }

  //Formatear el div de resumen
  const { nombre, fecha, hora, servicios } = cita;

  //** Heading para servicios en resumen */
  const headingServicios = document.createElement("H3");
  headingServicios.textContent = "Resumen de Servicios";
  resumen.appendChild(headingServicios);

  //** Iterando y mostrando los servicios */
  servicios.forEach((servicio) => {
    const { id, nombre, precio } = servicio;
    const contenedorServicio = document.createElement("DIV");
    contenedorServicio.classList.add("contenedor-servicio");

    const textoServicio = document.createElement("P");
    textoServicio.textContent = nombre;

    const precioServicio = document.createElement("P");
    precioServicio.innerHTML = `<span>Precio: </span>US$ ${precio}`;

    contenedorServicio.appendChild(textoServicio);
    contenedorServicio.appendChild(precioServicio);

    resumen.appendChild(contenedorServicio);
  });

  //** Heading para datos de la Cita en resumen */
  const headingCita = document.createElement("H3");
  headingCita.textContent = "Resumen de la Cita";
  resumen.appendChild(headingCita);

  const nombreCliente = document.createElement("P");
  nombreCliente.innerHTML = `<span>Nombre: </span>${nombre}`;

  //** Formatear la fecha en español */
  const fechaObj = new Date(fecha);
  const mes = fechaObj.getMonth();
  const dia = fechaObj.getDate() + 2;
  const year = fechaObj.getFullYear();

  const fechaUTC = new Date(Date.UTC(year, mes, dia));

  const opciones = {
    weekday: "long",
    year: "numeric",
    month: "long",
    day: "numeric",
  };
  const fechaFormateada = fechaUTC.toLocaleDateString("es-ES", opciones);

  const fechaCita = document.createElement("P");
  fechaCita.innerHTML = `<span>Fecha: </span>${fechaFormateada}`;

  const horaCita = document.createElement("P");
  horaCita.innerHTML = `<span>Hora: </span>${hora} Horas`;

  //** Boton para reservar una cita */
  const botonReservar = document.createElement("BUTTON");
  botonReservar.classList.add("boton");
  botonReservar.textContent = "Reservar Cita";

  //** Funcion sin necesidad de enviar parametro */
  botonReservar.onclick = reservarCita;

  //** Function cn caso necesite pasarle parametro */
  //botonReservar.onclick = function () {
  //  reservarCita(id);
  //};

  resumen.appendChild(nombreCliente);
  resumen.appendChild(fechaCita);
  resumen.appendChild(horaCita);
  resumen.appendChild(botonReservar);
}

async function reservarCita() {
  const { nombre, fecha, hora, servicios, id } = cita;

  const idServicios = servicios.map((servicio) => servicio.id); //con MAP, itera y ubica el id del servicio

  const datos = new FormData();
  datos.append("fecha", fecha);
  datos.append("hora", hora);
  datos.append("usuarioid", id);
  datos.append("servicios", idServicios); // ** AQUI se almacenan los servicios elegidos en la vista, el idServicios se generan por el MAP!!!

  //console.log([...datos]);
  //return;
  try {
    //** Peticion hacia la API */
    const url = "/api/citas";

    const respuesta = await fetch(url, {
      method: "POST",
      body: datos,
    });

    const resultado = await respuesta.json();
    console.log(resultado);

    if (resultado.resultado) {
      Swal.fire({
        icon: "success",
        title: "Cita Creada",
        text: "Tu cita fue creada correctamente",
        button: "OK",
      }).then(() => {
        setTimeout(() => {
          window.location.reload();
        }, 3000);
      });
    }
  } catch (error) {
    Swal.fire({
      icon: "error",
      title: "Error",
      text: "Hubo un error al guardar la cita!",
    });
  }

  //** Usar esta sintaxis (solo cuando se usa FormData) para poder ver el contenido de datos previo a grabarlo en BD */
  //console.log([...datos]);
}
