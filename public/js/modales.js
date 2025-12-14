// modal login
function abrirLoginModal() {
  document.getElementById("loginModal").classList.remove("oculto"); // mostrar modal login
}
function cerrarLoginModal() {
  document.getElementById("loginModal").classList.add("oculto"); // ocultar modal login
}

// modal registro
function abrirRegistroModal() {
  document.getElementById("registroModal").classList.remove("oculto"); // mostrar modal registro
}
function cerrarRegistroModal() {
  document.getElementById("registroModal").classList.add("oculto"); // ocultar modal registro
}

// modal recuperar contraseña
function abrirRecuperarModal() {
  document.getElementById("recuperarModal").classList.remove("oculto"); // mostrar modal recuperar
}
function cerrarRecuperarModal() {
  document.getElementById("recuperarModal").classList.add("oculto"); // ocultar modal recuperar
}

// modal nueva contraseña
function abrirNuevaPasswordModal() {
  document.getElementById("nuevaPasswordModal").classList.remove("oculto"); // mostrar modal nueva contraseña
}
function cerrarNuevaPasswordModal() {
  document.getElementById("nuevaPasswordModal").classList.add("oculto"); // ocultar modal nueva contraseña
}

// menú desplegable
function toggleMenu() {
  const menu = document.getElementById("menuDesplegable");
  menu.classList.toggle("mostrar"); // alternar visibilidad del menú
}

// abrir modal automáticamente según atributo data-modal-open en body
document.addEventListener("DOMContentLoaded", () => {
  const modalToOpen = document.body.dataset.modalOpen;
  if (modalToOpen) {
    switch (modalToOpen) {
      case "login":
        abrirLoginModal();
        break;
      case "registro":
        abrirRegistroModal();
        break;
      case "recuperar":
        abrirRecuperarModal();
        break;
      case "nueva":
        abrirNuevaPasswordModal();
        break;
    }
  }
});

// modal perfil
function abrirPerfilModal() {
  document.getElementById("perfilModal").classList.remove("oculto"); // mostrar modal perfil
}
function cerrarPerfilModal() {
  document.getElementById("perfilModal").classList.add("oculto"); // ocultar modal perfil
}

// modal editar usuarios
function abrirEditarUsuarioModal(id) {
  const modal = document.getElementById("editarUsuarioModal");
  modal.classList.remove("oculto"); // mostrar modal editar usuario

  // cargar formulario dinámico desde php
  fetch("admin_editar_usuario_form.php?id=" + encodeURIComponent(id), { credentials: "same-origin" })
    .then(res => res.text())
    .then(html => {
      modal.querySelector(".modal-contenido").innerHTML = html; // insertar html en el modal
    })
    .catch(err => console.error("error cargando formulario:", err));
}
function cerrarEditarUsuarioModal() {
  document.getElementById("editarUsuarioModal").classList.add("oculto"); // ocultar modal editar usuario
}

// modal borrar usuarios
function abrirBorrarUsuarioModal(id) {
  const modal = document.getElementById("borrarUsuarioModal");
  document.getElementById("borrarUsuarioId").value = id; // asignar id del usuario a borrar
  modal.classList.remove("oculto"); // mostrar modal borrar usuario
}
function cerrarBorrarUsuarioModal() {
  document.getElementById("borrarUsuarioModal").classList.add("oculto"); // ocultar modal borrar usuario
}

// modal crear usuarios
function abrirCrearUsuarioModal() {
  const modal = document.getElementById("crearUsuarioModal");
  modal.classList.remove("oculto"); // mostrar modal crear usuario

  // cargar formulario dinámico desde php
  fetch("admin_crear_usuario_form.php", { credentials: "same-origin" })
    .then(res => res.text())
    .then(html => {
      modal.querySelector(".modal-contenido").innerHTML = html; // insertar html en el modal
    })
    .catch(err => console.error("error cargando formulario:", err));
}
function cerrarCrearUsuarioModal() {
  document.getElementById("crearUsuarioModal").classList.add("oculto"); // ocultar modal crear usuario
}