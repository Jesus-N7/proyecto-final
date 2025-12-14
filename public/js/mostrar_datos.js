// Función para obtener un juego por id
async function obtenerJuegoPorId(id) {
    try {
        const res = await fetch(`../src/api_datos.php?id=${encodeURIComponent(id)}`);
        const juego = await res.json();
        return juego;
    } catch (error) {
        console.error("Error al obtener el juego desde PHP:", error);
        return null;
    }
}

// Función para mostrar la ficha de un juego en el DOM
async function mostrarFichaJuego() {
    const params = new URLSearchParams(location.search);
    const id = params.get("id");

    // Si no hay id, no hacemos nada
    if (!id) return;

    // Ocultar secciones principales
    const secciones = [".portada", ".mejor-puntuados", ".lanzamientos", ".opciones"];
    secciones.forEach(sel => {
        const elem = document.querySelector(sel);
        if (elem) elem.style.display = "none";
    });

    const fichaJuego = document.getElementById("ficha-juegos");
    fichaJuego.innerHTML = "";

    try {
        const res = await fetch(`../src/api_datos.php?id=${encodeURIComponent(id)}`);
        const j = await res.json();

        if (!j || Object.keys(j).length === 0) {
            fichaJuego.textContent = "No se encontró información de este juego.";
            return;
        }

        // Contenedor principal
        const contenedor = document.createElement("div");
        contenedor.className = "game-datos";

        // Columnas izquierda/derecha
        const colIzquierda = document.createElement("div");
        colIzquierda.className = "col-izquierda";

        const colDerecha = document.createElement("div");
        colDerecha.className = "col-derecha";

        // Portada + rating
        const portadaWrapper = document.createElement("div");
        portadaWrapper.className = "portada-wrapper";

        const portada = document.createElement("img");
        portada.className = "portada-datos";
        portada.src = j.portadaUrl || "img/no-cover.png";
        portada.alt = `Portada de ${j.name}`;
        portada.onerror = () => portada.src = "img/no-cover.png";

        const spanRate = document.createElement("span");
        spanRate.className = "rate-datos";
        spanRate.textContent = j.rating ? Math.round(j.rating) : "N/A";

        // Asignar data-score
        if (j.rating >= 75) {
            spanRate.dataset.score = "high";
        } else if (j.rating >= 50) {
            spanRate.dataset.score = "medium";
        } else {
            spanRate.dataset.score = "low";
        }

        portadaWrapper.appendChild(portada);
        portadaWrapper.appendChild(spanRate);

        // Datos del juego
        const nombre = document.createElement("p");
        nombre.className = "nombre-datos";
        nombre.textContent = j.name || "Sin nombre";

        const descripcion = document.createElement("p");
        descripcion.className = "descripcion-datos";
        descripcion.textContent = j.summary || "Sin descripción";

        const fecha = document.createElement("p");
        fecha.className = "fecha-datos";
        fecha.textContent = j.fecha ? `Released: ${j.fecha}` : "Sin fecha";

        const developer = document.createElement("p");
        developer.className = "developer-datos";
        developer.textContent = j.developer ? `Developer: ${j.developer}` : "Desarrollador desconocido";

        const genero = document.createElement("p");
        genero.className = "genero-datos";
        genero.textContent = (j.genres && j.genres.length > 0)
            ? `Genres: ${j.genres.join(", ")}`
            : "Sin géneros";

        const plataformas = document.createElement("p");
        plataformas.className = "plataformas-datos";
        plataformas.textContent = (j.plataformas && j.plataformas.length > 0)
            ? `Platforms: ${j.plataformas.join(", ")}`
            : "Sin plataformas";

        // Añadir portada y rating a la izquierda
        colIzquierda.appendChild(portadaWrapper);

        // Botones o aviso según sesión
        if (usuarioLogeado) {
            const btnFavorito = document.createElement("button");
            btnFavorito.className = "btn-favorito";
            const iconFavorito = document.createElement("img");
            iconFavorito.src = "img/ataud.png";
            iconFavorito.alt = "Like";
            iconFavorito.className = "icono";
            btnFavorito.appendChild(iconFavorito);

            const btnPendientes = document.createElement("button");
            btnPendientes.className = "btn-pendientes";
            const iconPendiente = document.createElement("img");
            iconPendiente.src = "img/tiempo.png";
            iconPendiente.alt = "Watchlist";
            iconPendiente.className = "icono";
            btnPendientes.appendChild(iconPendiente);

            const btnContainer = document.createElement("div");
            btnContainer.className = "btn-container";
            btnContainer.appendChild(btnFavorito);
            btnContainer.appendChild(btnPendientes);
            colIzquierda.appendChild(btnContainer);

            // Extraer IDs
            const extraerIds = (data) => {
                if (Array.isArray(data)) return data.map(x => x.game_id ?? x.id ?? x);
                if (data && Array.isArray(data.favoritos)) return data.favoritos;
                if (data && Array.isArray(data.pendientes)) return data.pendientes;
                return [];
            };

            try {
                const [resFav, resPend] = await Promise.all([
                    fetch("favoritos.php", {
                        method: "POST",
                        headers: { "Content-Type": "application/x-www-form-urlencoded" },
                        body: "accion=consultar",
                        credentials: "same-origin"
                    }),
                    fetch("pendientes.php", {
                        method: "POST",
                        headers: { "Content-Type": "application/x-www-form-urlencoded" },
                        body: "accion=consultar",
                        credentials: "same-origin"
                    })
                ]);

                const [dataFav, dataPend] = await Promise.all([resFav.json(), resPend.json()]);
                const idsFav = extraerIds(dataFav);
                const idsPend = extraerIds(dataPend);

                if (idsFav.some(id => String(id) === String(j.id))) {
                    btnFavorito.classList.add("activo");
                }
                if (idsPend.some(id => String(id) === String(j.id))) {
                    btnPendientes.classList.add("activo");
                }
            } catch (error) {
                console.error("Error consultando estado inicial:", error);
            }

            // Alternar insertar/borrar
            btnFavorito.addEventListener("click", async () => {
                const accion = btnFavorito.classList.contains("activo") ? "borrar" : "insertar";
                try {
                    const res = await fetch("favoritos.php", {
                        method: "POST",
                        headers: { "Content-Type": "application/x-www-form-urlencoded" },
                        body: `accion=${accion}&game_id=${encodeURIComponent(j.id)}`,
                        credentials: "same-origin"
                    });
                    const data = await res.json();
                    if (data && data.success) {
                        btnFavorito.classList.toggle("activo");
                        if (typeof cargarFavoritos === "function") cargarFavoritos();
                    } else {
                        console.warn("Favoritos no confirmó éxito:", data);
                    }
                } catch (error) {
                    console.error("Error en favorito:", error);
                }
            });

            btnPendientes.addEventListener("click", async () => {
                const accion = btnPendientes.classList.contains("activo") ? "borrar" : "insertar";
                try {
                    const res = await fetch("pendientes.php", {
                        method: "POST",
                        headers: { "Content-Type": "application/x-www-form-urlencoded" },
                        body: `accion=${accion}&game_id=${encodeURIComponent(j.id)}`,
                        credentials: "same-origin"
                    });
                    const data = await res.json();
                    if (data && data.success) {
                        btnPendientes.classList.toggle("activo");
                        if (typeof cargarPendientes === "function") cargarPendientes();
                    } else {
                        console.warn("Pendientes no confirmó éxito:", data);
                    }
                } catch (error) {
                    console.error("Error en pendiente:", error);
                }
            });
        } else {
            const aviso = document.createElement("p");
            aviso.textContent = "Log in to save your favorites and wishlist.";
            aviso.className = "aviso-login";
            colIzquierda.appendChild(aviso);
        }

        // Añadir datos a la derecha
        colDerecha.appendChild(nombre);
        colDerecha.appendChild(descripcion);
        colDerecha.appendChild(fecha);
        colDerecha.appendChild(developer);
        colDerecha.appendChild(genero);
        colDerecha.appendChild(plataformas);

        // Montar contenedor
        contenedor.appendChild(colIzquierda);
        contenedor.appendChild(colDerecha);

        fichaJuego.appendChild(contenedor);

    } catch (error) {
        console.error("Error cargando ficha:", error);
        fichaJuego.textContent = "No se pudo cargar la ficha.";
    }
}

// Ejecutar al cargar
document.addEventListener("DOMContentLoaded", mostrarFichaJuego);