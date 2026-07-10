    <!-- Footer Section (Porto Medical Redesign) -->
    <footer class="main-footer">
        <div class="container footer-grid">
            <!-- Column 1: Location -->
            <div class="footer-col brand-col">
                <h3>Matriz</h3>
                <div class="info-line">
                    <i class="fa-solid fa-location-dot"></i>
                    <p>
                        <strong>HistoMedic</strong><br>
                        Pachuca de Soto, Hidalgo.
                    </p>
                </div>
                <div class="info-line">
                    <i class="fa-solid fa-envelope"></i>
                    <p><a href="mailto:contacto@histomedic.com" style="color: #aaaaaa; text-decoration: none;">contacto@histomedic.com</a></p>
                </div>
            </div>

            <!-- Column 2: Opening Hours -->
            <div class="footer-col">
                <h3>Horarios de Soporte</h3>
                <div class="custom-info">
                    <span>Lunes - Viernes</span>
                    <span>9:00 am a 6:00 pm</span>
                </div>
                <div class="custom-info">
                    <span>Sábado</span>
                    <span>9:00 am a 1:00 pm</span>
                </div>
                <div class="custom-info">
                    <span>Domingo</span>
                    <span>Cerrado</span>
                </div>
            </div>

            <!-- Column 3: Emergency Cases -->
            <div class="footer-col">
                <h3>Atención Urgente</h3>
                <div class="contact-details">
                    <p style="color: #aaaaaa; font-size: 0.85rem; margin-bottom: 8px;">Línea de soporte y demostraciones:</p>
                    <a href="tel:+527714145162">
                        <strong>771 414 5162</strong>
                    </a>
                    <a href="tel:+527717091804">
                        <strong>771 709 1804</strong>
                    </a>
                </div>
            </div>


            <!-- Column 4: Social Media  -->
            <div class="footer-col">
                <h3>Redes Sociales</h3>
                <p style="color: #aaaaaa; font-size: 0.85rem; margin-bottom: 15px;">Siguenos en nuestras redes sociales.</p>
                <div class="social-links">
                    <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" aria-label="X"><i class="fa-brands fa-x-twitter"></i></a>
                    <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-instagram"></i></a>
                    <!-- <a href="#" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a> -->
                </div>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="container footer-bottom-content">
                <p class="copyright">&copy; <?php echo date('Y'); ?> HistoMedic. Todos los derechos reservados.</p>
                <div class="legal-links">
                    <a href="index.php?route=privacidad">Aviso de Privacidad</a>
                    <span class="divider">|</span>
                    <a href="index.php?route=terminos">Términos y Condiciones</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <a href="#" class="back-to-top" id="backToTop" aria-label="Volver arriba">
        <i class="fa-solid fa-arrow-up"></i>
    </a>

    <!-- Toast Notification Container -->
    <div class="toast-container" id="toastContainer"></div>

    <!-- Custom Scripts -->
    <script src="public/js/main.js?v=<?php echo file_exists(__DIR__ . '/../../public/js/main.js') ? filemtime(__DIR__ . '/../../public/js/main.js') : time(); ?>"></script>
    <script src="public/js/leads.js?v=<?php echo file_exists(__DIR__ . '/../../public/js/leads.js') ? filemtime(__DIR__ . '/../../public/js/leads.js') : time(); ?>"></script>
</body>
</html>
