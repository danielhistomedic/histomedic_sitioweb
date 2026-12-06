<?php
$isPromotion = isset($promotion);
$canDownload = isset($promotion['downloadUrl']) && $promotionError === '';
$contactValue = static function ($field) use ($promotionInput) {
    $value = $promotionInput[$field] ?? '';
    return is_string($value) ? htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') : '';
};
?>
<!-- Contact and Demo Page -->
<section class="contact-section section-padding" style="min-height: 80vh; display: flex; align-items: center;">
    <div class="container grid-2-col items-center">
        <div class="contact-info reveal">
            <?php if ($isPromotion): ?>
            <span class="badge badge-accent">Promociones HistoMedic 2027</span>
            <h2><?= $promotion['name'] ?></h2>
            <p>Cotización promocional para <?= $promotion['beds'] ?>.</p>
            <a href="index.php?route=planes#promociones-2027">Volver a planes</a>
            <?php else: ?>
            <span class="badge badge-accent">Agendar Demostración & Cotizaciones</span>
            <h2>Impulse la transformación digital de su hospital</h2>
            <p>
                Rellene el formulario para agendar una reunión por teams o zoom sin compromiso y obtener una propuesta económica adaptada al número de camas y necesidades específicas de su clínica.
            </p>
            
            <div class="contact-bullets">
                <div class="c-bullet">
                    <i class="fa-solid fa-check-double text-green"></i>
                    <span>Presentación personalizada del expediente y módulo administrativo.</span>
                </div>
                <div class="c-bullet">
                    <i class="fa-solid fa-check-double text-green"></i>
                    <span>Diagnóstico de licenciamiento según número de camas.</span>
                </div>
                <div class="c-bullet">
                    <i class="fa-solid fa-check-double text-green"></i>
                    <span>Resolución de dudas técnicas.</span>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Lead Form Card -->
        <div class="contact-form-container reveal">
            <div class="form-card">
                <h3><?= $isPromotion ? 'Descargar cotización' : 'Agendar Demostración' ?></h3>
                <?php if ($canDownload): ?>
                <p>Sus datos de contacto ya se registraron.</p>
                <a class="btn btn-secondary" href="<?= htmlspecialchars($promotion['downloadUrl'], ENT_QUOTES, 'UTF-8') ?>">Descargar PDF</a>
                <?php else: ?>
                <?php if ($isPromotion): ?>
                <p>Complete y envíe sus datos de contacto para descargar el PDF.</p>
                <?php if ($promotionError !== ''): ?>
                <p role="alert"><?= htmlspecialchars($promotionError, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
                <?php endif; ?>
                <form method="post" action="<?= htmlspecialchars($promotion['url'], ENT_QUOTES, 'UTF-8') ?>">
                <?php else: ?>
                <p>Nuestros asesores se contactarán lo antes posible.</p>
                <form id="leadForm" novalidate>
                    <!-- Hidden field to specify action origin -->
                    <input type="hidden" name="tipo_solicitud" id="tipoSolicitud" value="demostracion">
                <?php endif; ?>
                    
                    <!-- CSRF Token -->
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token'] ?? ''; ?>">

                    <!-- Honeypot Field (Antispam) -->
                    <div style="display: none !important;">
                        <label for="website">Leave this field blank</label>
                        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="form-grid">
                        <!-- Nombre -->
                        <div class="form-group">
                            <label for="nombre">Nombre Completo *</label>
                            <div class="input-wrapper">
                                <i class="fa-solid fa-user"></i>
                                <input type="text" id="nombre" name="nombre" placeholder="Ej: Dr. Juan Pérez" value="<?= $contactValue('nombre') ?>" required>
                            </div>
                            <span class="error-msg" id="err-nombre"></span>
                        </div>

                        <!-- Empresa -->
                        <div class="form-group">
                            <label for="empresa">Clínica u Hospital *</label>
                            <div class="input-wrapper">
                                <i class="fa-solid fa-hospital"></i>
                                <input type="text" id="empresa" name="empresa" placeholder="Ej: Hospital de Especialidades Médicas" value="<?= $contactValue('empresa') ?>" required>
                            </div>
                            <span class="error-msg" id="err-empresa"></span>
                        </div>

                        <!-- Cargo -->
                        <div class="form-group">
                            <label for="cargo">Su Cargo *</label>
                            <div class="input-wrapper">
                                <i class="fa-solid fa-user-doctor"></i>
                                <input type="text" id="cargo" name="cargo" placeholder="Ej: Director Médico / Administrador" value="<?= $contactValue('cargo') ?>" required>
                            </div>
                            <span class="error-msg" id="err-cargo"></span>
                        </div>

                        <!-- Ciudad -->
                        <div class="form-group">
                            <label for="ciudad">Ciudad y Estado *</label>
                            <div class="input-wrapper">
                                <i class="fa-solid fa-location-dot"></i>
                                <input type="text" id="ciudad" name="ciudad" placeholder="Ej: Querétaro, Qro." value="<?= $contactValue('ciudad') ?>" required>
                            </div>
                            <span class="error-msg" id="err-ciudad"></span>
                        </div>

                        <!-- Telefono -->
                        <div class="form-group">
                            <label for="telefono">Teléfono de Contacto *</label>
                            <div class="input-wrapper">
                                <i class="fa-solid fa-phone"></i>
                                <input type="tel" id="telefono" name="telefono" placeholder="Ej: 5512345678" value="<?= $contactValue('telefono') ?>" required>
                            </div>
                            <span class="error-msg" id="err-telefono"></span>
                        </div>

                        <!-- Correo -->
                        <div class="form-group">
                            <label for="correo">Correo Electrónico *</label>
                            <div class="input-wrapper">
                                <i class="fa-solid fa-envelope"></i>
                                <input type="email" id="correo" name="correo" placeholder="Ej: jperez@hospital.com" value="<?= $contactValue('correo') ?>" required>
                            </div>
                            <span class="error-msg" id="err-correo"></span>
                        </div>

                        <!-- Camas -->
                        <div class="form-group full-width">
                            <label for="camas">Número de Camas Censables *</label>
                            <div class="input-wrapper">
                                <i class="fa-solid fa-bed"></i>
                                <input type="number" id="camas" name="camas" placeholder="Ingrese número de camas (Ej. 10)" min="0" value="<?= $contactValue('camas') ?>" required>
                            </div>
                            <span class="error-msg" id="err-camas"></span>
                        </div>

                        <?php if (!$isPromotion): ?>
                        <!-- Mensaje -->
                        <div class="form-group full-width">
                            <label for="mensaje">¿En qué podemos ayudarle? *</label>
                            <div class="input-wrapper text-area-wrapper">
                                <i class="fa-solid fa-message"></i>
                                <textarea id="mensaje" name="mensaje" placeholder="Cuéntenos sobre sus necesidades de software..." rows="4" required></textarea>
                            </div>
                            <span class="error-msg" id="err-mensaje"></span>
                        </div>
                        <?php endif; ?>
                    </div>

                    <button type="submit" class="btn btn-primary btn-full" id="submitBtn">
                        <span><?= $isPromotion ? 'Enviar y descargar PDF' : 'Agendar Demostración' ?></span>
                        <i class="fa-solid fa-paper-plane"></i>
                    </button>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Direct Contact Details -->
<section class="section-padding bg-light text-center">
    <div class="container max-w-800">
        <span class="section-badge badge-accent">Atención Personalizada</span>
        <h2>Contacto Telefónico y Corporativo</h2>
        <p class="section-subtitle">Comuníquese directamente con nuestra área de ventas y soporte técnico.</p>
        
        <div class="grid-3-col benefits-grid" style="margin-top: 40px;">
            <div class="benefit-card reveal">
                <div class="benefit-icon"><i class="fa-solid fa-phone-volume"></i></div>
                <h3>Línea Telefónica</h3>
                <p style="margin:0px"><a href="tel:+527714145162" style="color: inherit; text-decoration: none; font-weight: 600;">771 414 5162</a></p>
                <p><a href="tel:+527717091804" style="color: inherit; text-decoration: none; font-weight: 600;">771 709 1804</a></p>
            </div>
            
            <div class="benefit-card reveal">
                <div class="benefit-icon"><i class="fa-solid fa-envelope"></i></div>
                <h3>Ventas</h3>
                <p><a href="mailto:ventas@histomedic.mx" style="color: inherit; text-decoration: none; font-weight: 600;">ventas@histomedic.mx</a></p>
            </div>
            
            <div class="benefit-card reveal">
                <div class="benefit-icon"><i class="fa-solid fa-envelope"></i></div>
                <h3>Soporte Sistema</h3>
                <p><a href="mailto:soporte@histomedic.mx" style="color: inherit; text-decoration: none; font-weight: 600;">soporte@histomedic.mx</a></p>
            </div>
        </div>
    </div>
</section>
