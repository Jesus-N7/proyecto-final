 <!-- Derechos de autor -->
 <div class="footer-copy">
     <h3>PIXEL FEAR</h3>
     <small>&copy; <?= date("Y") ?></small>
 </div>

 <footer>
     <div class="footer-container">
         <!-- Enlaces de navegación -->
         <nav class="footer-nav">
             <ul>
                 <li><a href="politica_privacidad.php">Política de privacidad</a></li>
                 <li><a href="terminos_condiciones.php">Términos y condiciones</a></li>
                 <li><a href="sobre_nosotros.php">Sobre nosotros</a></li>
                 <li><a href="preguntas_frecuentes.php">Preguntas frecuentes (FAQ)</a></li>
             </ul>
         </nav>

         <!-- Newsletter -->
         <section class="newsletter-fullwidth">
             <div class="newsletter-content">
                 <h2>Únete a nuestra Newsletter</h2>
                 <p>Subscríbete para recibir actualizaciones, noticias y más.</p>
                 <form action="#" method="post">
                     <label for="name">Nombre:</label>
                     <input type="text" id="name" name="name" placeholder="Tu nombre" required>
                     <label for="email">Email:</label>
                     <input type="email" id="email-newsletter" name="email" placeholder="Tu correo electrónico" required>
                     <button type="submit">Subscríbete</button>
                 </form>
             </div>
         </section>
     </div>

     <!-- Redes sociales -->
     <div class="redes-sociales">
         <a href="#"><i class="fab fa-facebook-f"></i></a>
         <a href="#"><i class="fab fa-twitter"></i></a>
         <a href="#"><i class="fab fa-instagram"></i></a>
     </div>
 </footer>

<a id="btn-fixed" href="mailto:tuemail@ejemplo.com" target="_blank">
  <i class="fas fa-envelope"></i>
</a>