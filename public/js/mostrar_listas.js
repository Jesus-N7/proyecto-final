async function cargarFavoritos() {
    try {
        const res = await fetch("favoritos.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "accion=consultar"
        });
        const data = await res.json();

        // Si devuelve array, extraemos los IDs
        const ids = Array.isArray(data) ? data.map(f => f.game_id) : data.favoritos;
        pintarLista(ids, "lista-favoritos");
    } catch (err) {
        console.error("Error cargando favoritos:", err);
    }
}

async function cargarPendientes() {
    try {
        const res = await fetch("pendientes.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "accion=consultar"
        });
        const data = await res.json();

        const ids = Array.isArray(data) ? data.map(p => p.game_id) : data.pendientes;
        pintarLista(ids, "lista-pendientes");
    } catch (err) {
        console.error("Error cargando pendientes:", err);
    }
}

async function pintarLista(ids, contenedorId) {
    const contenedor = document.getElementById(contenedorId);
    contenedor.innerHTML = "";

    if (!ids || ids.length === 0) {
        contenedor.textContent = "No hay juegos en esta lista.";
        return;
    }

    const juegos = await Promise.all(ids.map(id => obtenerJuegoPorId(id)));
    const fragment = document.createDocumentFragment();

    juegos.forEach((juego, index) => {
        if (!juego) return;

        const item = document.createElement("div");
        item.className = "item-lista";

        const link = document.createElement("a");
        link.href = `/proyecto_final/public/index.php?id=${encodeURIComponent(juego.id)}`;
        link.className = "link-ficha";
        link.title = juego.name || "Ver ficha";

        const portada = document.createElement("img");
        portada.src = juego.portadaUrl || "img/no-cover.png";
        portada.className = "portada-mini";
        portada.loading = "lazy";

        link.appendChild(portada);
        item.appendChild(link);
        fragment.appendChild(item);

        // Escalonar la aparición con delay
        setTimeout(() => {
            item.classList.add("visible");
        }, index * 150); // 150ms entre cada portada
    });

    contenedor.appendChild(fragment);
}