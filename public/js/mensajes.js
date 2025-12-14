document.querySelectorAll('.mensaje.exito, .mensaje.error, .mensaje.info').forEach(mensaje => {
    setTimeout(() => {
        mensaje.style.opacity = '0';
        setTimeout(() => {
            mensaje.style.display = 'none';
        }, 500);
    }, 3000);
});
