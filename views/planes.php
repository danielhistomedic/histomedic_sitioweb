<!-- Planes y Precios Page -->
<section class="planes-section section-padding">
    <div class="container text-center max-w-800">
        <span class="section-badge badge-accent">Esquemas Flexibles</span>
        <h2>Planes adaptados a su capacidad</h2>
        <p class="section-subtitle">Licenciamiento adaptativo según el número de camas operativas de su institución. Todos los planes incluyen usuarios ilimitados. <br>Precios No Incluyen IVA</p>
    </div>
    
    <div class="container text-center max-w-800">
        <p>Todos los planes de HistoMedic incluyen el 100 % de las funcionalidades del sistema, sin restricciones de módulos, usuarios o accesos. La única diferencia entre los planes es la capacidad operativa recomendada, basada en el número de camas de la institución para garantizar un rendimiento óptimo.</p>

    </div>
    <div class="container">
        <section class="promotion-banner" aria-labelledby="promociones-2027">
            <div class="promotion-banner-copy">
                <h3 id="promociones-2027">Promociones HistoMedic <span>2027</span></h3>
                <p>Descarga tu promoción de la lista.</p>
                <p class="promotion-banner-plans">
                    <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                    Disponible para Clínica Básica y Clínica Estándar
                </p>
            </div>
            <div class="promotion-banner-art" aria-hidden="true">
                <span class="promotion-banner-document"><i class="fa-solid fa-file-arrow-down"></i></span>
            </div>
        </section>
    </div>

    <?php
    $plans = [
        ['name' => 'Clínica Básica', 'beds' => '1 – 5', 'contact' => 'Clinica Basica', 'price' => '$10,000.00', 'promotion' => 'basica'],
        ['name' => 'Clínica Estándar', 'beds' => '6 – 10', 'contact' => 'Clinica Estandar', 'price' => '$13,000.00', 'promotion' => 'estandar', 'recommended' => true],
        ['name' => 'Clínica Mediana', 'beds' => '11 – 20', 'contact' => 'Clinica Mediana', 'price' => '$17,000.00', 'contactBeds' => 20],
        ['name' => 'Hospital', 'beds' => '21 – 35', 'contact' => 'Hospital'],
        ['name' => 'Hospital Plus', 'beds' => '36 – 50', 'contact' => 'Hospital Plus'],
        ['name' => 'Corporativo', 'beds' => 'Grupo de Hospitales', 'contact' => 'Corporativo'],
    ];
    ?>
    <div class="container reveal">
        <div class="table-container">
            <table class="pricing-table" role="table" aria-label="Comparación de planes HistoMedic">
                <thead role="rowgroup">
                    <tr role="row">
                        <th scope="col" role="columnheader">Plan</th>
                        <th scope="col" role="columnheader">Camas</th>
                        <th scope="col" role="columnheader">Usuarios</th>
                        <th scope="col" role="columnheader">Mensualidad</th>
                    </tr>
                </thead>
                <tbody role="rowgroup">
                    <?php foreach ($plans as $plan): ?>
                        <?php
                        $contactParams = ['route' => 'contacto', 'plan' => $plan['contact']];
                        if (isset($plan['contactBeds'])) {
                            $contactParams['camas'] = $plan['contactBeds'];
                        }
                        $contactUrl = htmlspecialchars('index.php?' . http_build_query($contactParams, '', '&', PHP_QUERY_RFC3986), ENT_QUOTES, 'UTF-8');
                        ?>
                        <tr role="row"<?= !empty($plan['recommended']) ? ' class="plan-recommended"' : '' ?>>
                            <th scope="row" role="rowheader" class="plan-name">
                                <div class="pricing-plan-title">
                                    <?= $plan['name'] ?>
                                    <?php if (!empty($plan['recommended'])): ?>
                                        <span class="badge-rec">Más Popular</span>
                                    <?php endif; ?>
                                </div>
                            </th>
                            <td role="cell" class="pricing-beds">
                                <span class="pricing-mobile-label" aria-hidden="true">Camas</span>
                                <?= $plan['beds'] ?>
                            </td>
                            <td role="cell" class="pricing-users">
                                <span class="pricing-mobile-label" aria-hidden="true">Usuarios</span>
                                <span class="pricing-unlimited"><i class="fa-solid fa-check" aria-hidden="true"></i> Ilimitados</span>
                            </td>
                            <td role="cell" class="pricing-actions">
                                <?php if (isset($plan['price'])): ?>
                                    <span class="pricing-mobile-label" aria-hidden="true">Mensualidad</span>
                                <?php endif; ?>
                                <div class="pricing-action-links">
                                    <a href="<?= $contactUrl ?>" class="btn <?= isset($plan['price']) ? 'pricing-price' : 'pricing-quote' ?>"><?= $plan['price'] ?? 'Cotizar' ?></a>
                                    <?php if (isset($plan['promotion'])): ?>
                                        <a href="index.php?route=promocion&amp;plan=<?= $plan['promotion'] ?>" class="btn btn-secondary pricing-download" aria-label="Descargar promoción de <?= $plan['name'] ?>">
                                            <i class="fa-solid fa-download" aria-hidden="true"></i> Descargar
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="container text-center pricing-details-box max-w-800 reveal" style="margin-top: 40px;">
        <p><strong>Cada uno de nuestros planes incluye:</strong></p>
        <div class="included-grid">
            <span><i class="fa-solid fa-check text-green"></i> Capacitación Inicial</span>
            <span><i class="fa-solid fa-check text-green"></i> Instalación en Servidor</span>
            <span><i class="fa-solid fa-check text-green"></i> Actualizaciones sin costo</span>
            <span><i class="fa-solid fa-check text-green"></i> Soporte técnico prioritario</span>
            <span><i class="fa-solid fa-check text-green"></i> Respaldos diarios</span>
            <span><i class="fa-solid fa-check text-green"></i> Configuración inicial</span>
        </div>
        <div class="pricing-cta-box" style="margin-top: 30px;">
            <a href="index.php?route=contacto" class="btn btn-primary btn-large">Contáctanos</a>
        </div>
    </div>
</section>

<!-- FAQs Section -->
<section class="faq-section section-padding bg-light">
    <div class="container text-center max-w-800">
        <span class="section-badge badge-accent">Preguntas Frecuentes</span>
        <h2>Resolvemos sus dudas</h2>
        <p class="section-subtitle">Información clave sobre el funcionamiento de HistoMedic.</p>
    </div>
    
    <div class="container max-w-800 faq-accordion-container">
        <!-- FAQ 1 -->
        <div class="faq-item reveal">
            <button class="faq-question">
                <span>¿Puede migrarse mi información de otros sistemas?</span>
                <i class="fa-solid fa-chevron-down"></i>
            </button>
            <div class="faq-answer">
                <p>Sí, se cargan los datos de pacientes desde archivos de Excel para cargarlos directamente en HistoMedic.</p>
            </div>
        </div>

        <!-- FAQ 2 -->
        <div class="faq-item reveal">
            <button class="faq-question">
                <span>¿Funciona en red local o requiere internet constante?</span>
                <i class="fa-solid fa-chevron-down"></i>
            </button>
            <div class="faq-answer">
                <p>HistoMedic cuenta con arquitecturas híbridas. Puede instalarse en un servidor local dentro de su clínica para funcionar en red local sin depender de internet.</p>
            </div>
        </div>

        <!-- FAQ 3 -->
        <div class="faq-item reveal">
            <button class="faq-question">
                <span>¿HistoMedic cumple con la Norma del Expediente Clínico?</span>
                <i class="fa-solid fa-chevron-down"></i>
            </button>
            <div class="faq-answer">
                <p>Totalmente. HistoMedic cumple al 100% con la norma oficial mexicana <strong>NOM-004-SSA3-2012</strong> Del expediente clínico.</p>
            </div>
        </div>

        <!-- FAQ 4 -->
        <!-- <div class="faq-item reveal">
            <button class="faq-question">
                <span>¿Puede integrarse con equipos biomédicos de laboratorio e imagen?</span>
                <i class="fa-solid fa-chevron-down"></i>
            </button>
            <div class="faq-answer">
                <p>Sí, el sistema soporta protocolos HL7 y DICOM para comunicarse directamente con analizadores químicos automáticos de laboratorio y servidores PACS de radiología, cargando automáticamente los reportes e imágenes directo al expediente del paciente.</p>
            </div>
        </div> -->

        <!-- FAQ 5 -->
        <div class="faq-item reveal">
            <button class="faq-question">
                <span>¿Cómo se realiza el soporte técnico remoto?</span>
                <i class="fa-solid fa-chevron-down"></i>
            </button>
            <div class="faq-answer">
                <p>Ofrecemos soporte técnico a través de teléfono y conexiones de escritorio remoto (Teamviewer). Además, todos los planes de soporte incluyen monitoreo proactivo de la base de datos para prevenir incidentes antes de que afecten la operación.</p>
            </div>
        </div>

        <!-- FAQ 6 -->
        <div class="faq-item reveal">
            <button class="faq-question">
                <span>¿Cuánto tiempo tarda la implementación completa del sistema?</span>
                <i class="fa-solid fa-chevron-down"></i>
            </button>
            <div class="faq-answer">
                <p>Para clínicas pequeñas y estándar, el sistema se despliega y capacita en 2 meses. Para hospitales medianos y grandes con hospitalización e inventario centralizado, el proceso de parametrización y puesta en marcha toma de 3 a 5 meses.</p>
            </div>
        </div>
    </div>
</section>
