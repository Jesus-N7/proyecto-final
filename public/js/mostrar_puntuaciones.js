// Función para obtener los juegos desde PHP
async function obtenerJuegos() {
    try {
        const res = await fetch("../src/api_puntuaciones.php");
        const juegos = await res.json();
        console.log("Juegos recibidos:", juegos);
        return juegos;
    } catch (error) {
        console.error("Error al obtener los juegos desde PHP:", error);
        return [];
    }
}

// Función para mostrar los juegos en el DOM
async function mostrarJuegos() {
    const datosJuegos = await obtenerJuegos();

    const mejorPuntuados = document.getElementById("lista-mejor-puntuados");

    // Si no hay juegos, muestra el mensaje
    if (datosJuegos.length === 0) {
        const mensaje = document.createElement("p");
        mensaje.className = "mensaje-vacio";
        mensaje.textContent = "No hay juegos disponibles en este momento.";
        mejorPuntuados.appendChild(mensaje);
        return;
    }

    const lista = document.createElement("ul");
    lista.className = "list-rate";

    datosJuegos.forEach(j => {
        const juego = document.createElement("li");
        juego.className = "game-rate fade-in-up";

        const link = document.createElement("a");
        link.href = `/proyecto_final/public/index.php?id=${j.id}`;
        link.className = "link-ficha";
        link.title = j.name || "Ver ficha";

        const portada = document.createElement("img");
        portada.className = "portada-rate";
        portada.src = j.portadaUrl || "img/no-cover.png";
        portada.onerror = () => portada.src = "/proyecto_final/public/img/no-cover.png";
        portada.alt = `Juego de terror con puntuación ${Math.round(j.rating)}`;

        const spanRate = document.createElement("span");
        spanRate.textContent = Math.round(j.rating);
        spanRate.className = "rate";
        spanRate.dataset.score =
            j.rating >= 80 ? "high" :
                j.rating >= 60 ? "medium" : "low";

        link.appendChild(portada);
        juego.appendChild(link);
        juego.appendChild(spanRate);
        lista.appendChild(juego);
    });

    mejorPuntuados.appendChild(lista);
}

// Ejecutar al cargar
mostrarJuegos();
