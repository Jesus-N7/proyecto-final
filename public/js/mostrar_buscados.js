document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("form-buscador");
  if (!form) return;

  form.addEventListener("submit", (e) => {
    e.preventDefault();
    const texto = e.target.q.value.trim();
    if (!texto) return;

    // Las búsquedas redirigen a resultados.php
    window.location.href = `/proyecto_final/public/resultados.php?q=${encodeURIComponent(texto)}`;
  });
});

// Obtener juegos desde la API
async function obtenerJuegos(texto) {
  try {
    const res = await fetch(`../src/api_buscar.php?q=${encodeURIComponent(texto)}`);
    return await res.json();
  } catch (error) {
    console.error("Error al obtener los juegos", error);
    return [];
  }
}

// Mostrar juegos en resultados.php
function mostrarJuegosPortada(datosJuegos) {

  const listaBuscados = document.querySelector(".lista-buscados");
  if (!listaBuscados) return;

  listaBuscados.innerHTML = "";

  if (datosJuegos.length === 0) {
    const mensaje = document.createElement("p");
    mensaje.className = "mensaje-vacio";
    mensaje.textContent = "No se encontraron resultados.";
    listaBuscados.appendChild(mensaje);
    return;
  }

  const lista = document.createElement("ul");
  lista.className = "lista-buscar";

  datosJuegos.forEach(j => {
    const juego = document.createElement("li");
    juego.className = "game-buscar";

    const link = document.createElement("a");
    link.href = `/proyecto_final/public/index.php?id=${j.id}`;
    link.className = "link-ficha";
    link.title = j.name || "Ver ficha";

    const colIzquierda = document.createElement("div");
    colIzquierda.className = "col-izquierda";
    colIzquierda.style.backgroundImage = `url(${j.portadaUrl || "img/no-cover.png"})`;

    const colDerecha = document.createElement("div");
    colDerecha.className = "col-derecha";

    const nombre = document.createElement("p");
    nombre.className = "nombre-buscar";
    nombre.textContent = j.name || "Sin nombre";

    const fecha = document.createElement("p");
    fecha.className = "fecha-buscar";
    fecha.textContent = j.fecha || "Sin fecha";

    const developer = document.createElement("p");
    developer.className = "developer-buscar";
    developer.textContent = j.developer || "Desarrollador desconocido";

    const plataformas = document.createElement("p");
    plataformas.className = "plataformas-buscar";
    plataformas.textContent = (j.plataformas?.length > 0)
      ? j.plataformas.join(", ")
      : "Sin plataformas";

    link.appendChild(colIzquierda);
    juego.appendChild(link);
    colDerecha.appendChild(nombre);
    colDerecha.appendChild(fecha);
    colDerecha.appendChild(developer);
    colDerecha.appendChild(plataformas);
    juego.appendChild(colDerecha);
    lista.appendChild(juego);
  });

  listaBuscados.appendChild(lista);
}