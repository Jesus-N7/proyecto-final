async function obtenerLanzamientos() {
    try {
        const res = await fetch("../src/api_lanzamientos.php");
        const juegos = await res.json();
        console.log("Lanzamientos recibidos:", juegos);
        return juegos;
    } catch (error) {
        console.error("Error al obtener lanzamientos:", error);
        return [];
    }
}

async function mostrarLanzamientos() {
    const juegos = await obtenerLanzamientos();

    const contenedor = document.getElementById("lista-lanzamientos");

    // Si no hay juegos, muestra el mensaje
    if (juegos.length === 0) {
        const mensaje = document.createElement("p");
        mensaje.className = "mensaje-vacio";
        mensaje.textContent = "No hay juegos disponibles en este momento.";
        contenedor.appendChild(mensaje);
        return;
    }

    const lista = document.createElement("ul");
    lista.className = "list-fecha";

    juegos.forEach(j => {
        const juego = document.createElement("li");
        juego.className = "game-fecha fade-in-up";

        const link = document.createElement("a");
        link.href = `/proyecto_final/public/index.php?id=${encodeURIComponent(j.id)}`;
        link.className = "link-ficha";
        link.title = j.name || "Ver ficha";

        const portada = document.createElement("img");
        portada.className = "portada-fecha";
        portada.src = j.portadaUrl || "img/no-cover.png";
        portada.onerror = () => portada.src = "/proyecto_final/public/img/no-cover.png";
        portada.alt = `Juego de terror con fecha de lanzamiento: ${j.fecha}`;

        const fecha = document.createElement("p");
        fecha.textContent = j.fecha;
        fecha.className = "fecha";

        link.appendChild(portada);
        juego.appendChild(link);
        juego.appendChild(fecha);
        lista.appendChild(juego);
    });

    contenedor.appendChild(lista);
}

mostrarLanzamientos();
