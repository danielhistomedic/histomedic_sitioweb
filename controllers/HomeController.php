<?php

class HomeController {
    
    /**
     * Render the main landing page
     */
    public function index() {
        $title = "HistoMedic | Sistema Integral de Gestión Hospitalaria";
        $metaDescription = "Optimice y automatice la operación completa de su clínica u hospital con HistoMedic. Expediente Clínico Electrónico, Facturación, Inventarios, Farmacia, IA Médica y más.";
        
        // Load layout and main view
        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/home.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }

    /**
     * Render the Plataforma page
     */
    public function plataforma() {
        $title = "Plataforma Integral | HistoMedic";
        $metaDescription = "Descubra por qué HistoMedic es el ecosistema digital líder en administración hospitalaria y expediente clínico electrónico.";
        
        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/plataforma.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }

    /**
     * Render the Módulos page
     */
    public function modulos() {
        $title = "Módulos y Especialidades | HistoMedic";
        $metaDescription = "Gestión hospitalaria de 360 grados: expedientes clínicos, administración, farmacia, laboratorios y herramientas de IA adaptadas a especialidades.";
        
        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/modulos.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }

    /**
     * Render the Normatividad page
     */
    public function normatividad() {
        $title = "Normatividad y Seguridad | HistoMedic";
        $metaDescription = "Cumplimiento normativo estricto bajo NOM-004-SSA3-2012 y leyes de protección de datos en el sector salud mexicano.";
        
        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/normatividad.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }

    /**
     * Render the Planes page
     */
    public function planes() {
        $title = "Planes y Licenciamiento | HistoMedic";
        $metaDescription = "Esquemas de licenciamiento flexibles adaptados al número de camas de su hospital con usuarios ilimitados. Solicite una cotización.";
        
        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/planes.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }

    /**
     * Render the Contacto page
     */
    public function contacto($promotion = null, $promotionError = '', array $promotionInput = []) {
        $title = "Agendar Demostración y Cotización | HistoMedic";
        $metaDescription = "Póngase en contacto con HistoMedic. Rellene el formulario para agendar una reunión por teams o zoom personalizada y sin compromiso.";

        if ($promotion !== null) {
            $title = 'Promoción 2027 de ' . $promotion['name'] . ' | HistoMedic';
            $metaDescription = 'Complete el formulario de contacto para descargar su cotización promocional.';
        }
        
        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/contacto.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }

    /**
     * Render the Privacy Policy page
     */
    public function privacy() {
        $title = "Aviso de Privacidad | HistoMedic";
        $metaDescription = "Aviso de Privacidad de HistoMedic. Conozca cómo protegemos sus datos personales y la información de su clínica u hospital conforme a la LFPDPPP.";
        
        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/privacy.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }

    /**
     * Render the Terms and Conditions page
     */
    public function terms() {
        $title = "Términos y Condiciones | HistoMedic";
        $metaDescription = "Términos y condiciones de uso de la plataforma y software de gestión hospitalaria HistoMedic.";
        
        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/terms.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }
}
