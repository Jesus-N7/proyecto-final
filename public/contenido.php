<body>
    <div class="contenedor-central">

        <main class="contenido-principal" id="contenido-principal">
            <section class="portada">
                <h3>Archiva tus pesadillas favoritas</h3>
                <p>Explora los rincones más oscuros del miedo interactivo</p>

                <?php if (empty($_SESSION['usuario']['id'])): ?>
                    <button type="button" class="btn-modal" onclick="abrirRegistroModal()">Enjoy the fear</button>
                <?php endif; ?>
            </section>

            <section class="mejor-puntuados" id="mejor-puntuados">
                <h3>Los juegos de terror mejor puntuados</h3>
                <div class="lista-mejor-puntuados" id="lista-mejor-puntuados"></div>
            </section>

            <section class="lanzamientos" id="lanzamientos">
                <h3>Próximos lanzamientos</h3>
                <div class="lista-lanzamientos" id="lista-lanzamientos"></div>
            </section>

            <section class="opciones" id="opciones">
                <h3>Con PixelFear podrás...</h3>
                <div class="seguimiento" id="seguimiento">
                    <img src="img/vela.png" alt="seguimiento-icon" class="opciones-img">
                    <p>Crear tu grimorio. Registra cada miedo que has enfrentado.</p>
                </div>
                <div class="favoritos" id="favoritos">
                    <img src="img/ataud.png" alt="favoritos-icon" class="opciones-img">
                    <p>Encerrar tus juegos malditos en tu cripta privada.</p>
                </div>
                <div class="pendientes" id="pendientes">
                    <img src="img/tiempo.png" alt="pendientes-icon" class="opciones-img">
                    <p>Marcar los terrores que aún te acechan.</p>
                </div>
            </section>

            <div class="lista-buscados">
            </div>

            <div class="ficha-datos" id="ficha-juegos">
            </div>

        </main>

    </div>

    <script>
        window.addEventListener("scroll", () => {
            const offset = window.scrollY * 0.3;
            document.documentElement.style.setProperty("--parallax-offset", `${offset}px`);
        });
    </script>

</body>