<!-- Planes y Precios Page -->
<section class="planes-section section-padding">
    <div class="container text-center max-w-800">
        <span class="section-badge badge-accent">Esquemas Flexibles</span>
        <h2>Planes adaptados a su capacidad</h2>
        <p class="section-subtitle">Licenciamiento adaptativo según el número de camas operativas de su institución. Todos los planes incluyen usuarios ilimitados.</p>
    </div>
    
    <div class="container table-container reveal">
        <table class="pricing-table">
            <thead>
                <tr>
                    <th>Plan</th>
                    <th>Camas</th>
                    <th>Usuarios</th>
                    <th>Módulos Incluidos</th>
                    <th>Esquema</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="plan-name">Consultorio</td>
                    <td>1 – 5</td>
                    <td><span class="badge-status status-success">Ilimitados</span></td>
                    <td>Expediente Clínico, Agenda Médica, Caja y Recetas</td>
                    <td><a href="index.php?route=contacto&plan=Consultorio&camas=5" class="btn btn-outline" style="padding: 4px 10px; font-size: 0.7rem; min-width: 90px;">Cotizar</a></td>
                </tr>
                <tr>
                    <td class="plan-name">Clínica Básica</td>
                    <td>6 – 20</td>
                    <td><span class="badge-status status-success">Ilimitados</span></td>
                    <td>Módulos administrativos, Facturación SAT, Caja y Compras</td>
                    <td><a href="index.php?route=contacto&plan=Clinica%20Basica&camas=20" class="btn btn-outline" style="padding: 4px 10px; font-size: 0.7rem; min-width: 90px;">Cotizar</a></td>
                </tr>
                <tr>
                    <td class="plan-name">Clínica Mediana</td>
                    <td>21 – 50</td>
                    <td><span class="badge-status status-success">Ilimitados</span></td>
                    <td>Hospitalización, Quirófanos, Farmacia, Inventarios e Imagen</td>
                    <td><a href="index.php?route=contacto&plan=Clinica%20Mediana&camas=50" class="btn btn-outline" style="padding: 4px 10px; font-size: 0.7rem; min-width: 90px;">Cotizar</a></td>
                </tr>
                <tr class="plan-recommended">
                    <td class="plan-name">Hospital <span class="badge-rec">Más Popular</span></td>
                    <td>51 – 100</td>
                    <td><span class="badge-status status-success">Ilimitados</span></td>
                    <td>Todos los módulos clínicos, administrativos + Inteligencia de Negocio</td>
                    <td><a href="index.php?route=contacto&plan=Hospital&camas=100" class="btn btn-primary" style="padding: 4px 10px; font-size: 0.7rem; min-width: 90px; color: white;">Cotizar</a></td>
                </tr>
                <tr>
                    <td class="plan-name">Hospital Plus</td>
                    <td>101 – 200</td>
                    <td><span class="badge-status status-success">Ilimitados</span></td>
                    <td>Todos los módulos + IA, Integraciones y MultiSucursal</td>
                    <td><a href="index.php?route=contacto&plan=Hospital%20Plus&camas=200" class="btn btn-outline" style="padding: 4px 10px; font-size: 0.7rem; min-width: 90px;">Cotizar</a></td>
                </tr>
                <tr>
                    <td class="plan-name">Corporativo</td>
                    <td>Más de 200</td>
                    <td><span class="badge-status status-success">Ilimitados</span></td>
                    <td>Solución y servidores dedicados de alta disponibilidad personalizados</td>
                    <td><a href="index.php?route=contacto&plan=Corporativo&camas=250" class="btn btn-outline" style="padding: 4px 10px; font-size: 0.7rem; min-width: 90px;">Cotizar</a></td>
                </tr>
            </tbody>
        </table>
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
            <a href="index.php?route=contacto" class="btn btn-primary btn-large">Cotizar Plan Ahora</a>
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
                <p>Sí, contamos con un equipo experto en migración de datos capaz de extraer los expedientes clínicos y bases de datos históricas de pacientes desde archivos de Excel u otros sistemas SQL para cargarlos directamente en HistoMedic.</p>
            </div>
        </div>

        <!-- FAQ 2 -->
        <div class="faq-item reveal">
            <button class="faq-question">
                <span>¿Funciona en red local o requiere internet constante?</span>
                <i class="fa-solid fa-chevron-down"></i>
            </button>
            <div class="faq-answer">
                <p>HistoMedic cuenta con arquitecturas híbridas. Puede instalarse en un servidor local dentro de su clínica para funcionar en red local sin depender de internet, o bien desplegarse en servidores en la nube para acceso remoto total. Ambas versiones sincronizan de forma segura.</p>
            </div>
        </div>

        <!-- FAQ 3 -->
        <div class="faq-item reveal">
            <button class="faq-question">
                <span>¿HistoMedic incluye expediente clínico electrónico avalado?</span>
                <i class="fa-solid fa-chevron-down"></i>
            </button>
            <div class="faq-answer">
                <p>Totalmente. HistoMedic cumple al 100% con la norma oficial mexicana <strong>NOM-024-SSA3-2012</strong> de sistemas de información de registro electrónico para la salud y la <strong>NOM-004-SSA3-2012</strong> de expedientes clínicos, asegurando validez jurídica en las firmas electrónicas y en el almacenamiento de notas médicas.</p>
            </div>
        </div>

        <!-- FAQ 4 -->
        <div class="faq-item reveal">
            <button class="faq-question">
                <span>¿Puede integrarse con equipos biomédicos de laboratorio e imagen?</span>
                <i class="fa-solid fa-chevron-down"></i>
            </button>
            <div class="faq-answer">
                <p>Sí, el sistema soporta protocolos HL7 y DICOM para comunicarse directamente con analizadores químicos automáticos de laboratorio y servidores PACS de radiología, cargando automáticamente los reportes e imágenes directo al expediente del paciente.</p>
            </div>
        </div>

        <!-- FAQ 5 -->
        <div class="faq-item reveal">
            <button class="faq-question">
                <span>¿Cómo se realiza el soporte técnico remoto?</span>
                <i class="fa-solid fa-chevron-down"></i>
            </button>
            <div class="faq-answer">
                <p>Ofrecemos soporte técnico a través de canales dedicados de chat, teléfono y conexiones de escritorio remoto. Además, todos los planes de soporte incluyen monitoreo proactivo de la base de datos para prevenir incidentes antes de que afecten la operación.</p>
            </div>
        </div>

        <!-- FAQ 6 -->
        <div class="faq-item reveal">
            <button class="faq-question">
                <span>¿Cuánto tiempo tarda la implementación completa del sistema?</span>
                <i class="fa-solid fa-chevron-down"></i>
            </button>
            <div class="faq-answer">
                <p>Para consultorios y clínicas pequeñas, el sistema se despliega y capacita en 2 a 3 semanas. Para hospitales medianos y grandes con hospitalización e inventario centralizado, el proceso de parametrización y puesta en marcha toma de 4 a 6 semanas.</p>
            </div>
        </div>
    </div>
</section>
