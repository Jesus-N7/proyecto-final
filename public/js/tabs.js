document.addEventListener("DOMContentLoaded", () => {
    const botones = document.querySelectorAll(".tab-btn");
    const contenidos = document.querySelectorAll(".tab-content");

    botones.forEach(btn => {
        btn.addEventListener("click", (e) => {
            e.preventDefault();

            // quitar clase activo de todos los botones
            botones.forEach(b => b.classList.remove("activo"));
            // ocultar todos los contenidos
            contenidos.forEach(c => c.classList.add("oculto"));

            // marcar el botón actual como activo
            btn.classList.add("activo");
            // obtener el id de la pestaña
            const tabId = btn.dataset.tab;
            const target = document.getElementById(tabId);

            // mostrar el contenido
            if (target) {
                target.classList.remove("oculto");
            }

            // cargar datos
            if (tabId === "favoritos") cargarFavoritos();
            if (tabId === "pendientes") cargarPendientes();
        });
    });
});

// función para cargar favoritos desde php
async function cargarFavoritos() {
    try {
        const res = await fetch("../src/favoritos.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "accion=consultar"
        });

        // convertir respuesta a json
        const data = await res.json();
        // seleccionar el contenedor de favoritos
        const contenedor = document.getElementById("lista-favoritos");
        contenedor.innerHTML = ""; // limpiar contenido previo

        // si hay favoritos, mostrarlos
        if (data.success && data.favoritos.length > 0) {
            data.favoritos.forEach(id => {
                const item = document.createElement("p");
                item.textContent = `juego id: ${id}`;
                contenedor.appendChild(item);
            });
        } else {
            contenedor.textContent = "no tienes favoritos aún.";
        }
    } catch (error) {
        console.error("error cargando favoritos:", error);
    }
}