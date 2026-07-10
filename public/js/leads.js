// HistoMedic - Form Validation and AJAX Lead Capture

document.addEventListener('DOMContentLoaded', () => {
    const leadForm = document.getElementById('leadForm');
    if (!leadForm) return;

    const submitBtn = document.getElementById('submitBtn');
    const submitBtnText = submitBtn.querySelector('span');
    const submitBtnIcon = submitBtn.querySelector('i');

    // Fields to validate
    const fields = {
        nombre: {
            el: document.getElementById('nombre'),
            errEl: document.getElementById('err-nombre'),
            validate: val => val.trim().length >= 3 ? '' : 'El nombre debe tener al menos 3 caracteres.'
        },
        empresa: {
            el: document.getElementById('empresa'),
            errEl: document.getElementById('err-empresa'),
            validate: val => val.trim().length >= 2 ? '' : 'Ingrese el nombre de su clínica u hospital.'
        },
        cargo: {
            el: document.getElementById('cargo'),
            errEl: document.getElementById('err-cargo'),
            validate: val => val.trim().length >= 2 ? '' : 'Indique su cargo en la institución.'
        },
        ciudad: {
            el: document.getElementById('ciudad'),
            errEl: document.getElementById('err-ciudad'),
            validate: val => val.trim().length >= 3 ? '' : 'Indique la ciudad y estado.'
        },
        telefono: {
            el: document.getElementById('telefono'),
            errEl: document.getElementById('err-telefono'),
            validate: val => /^[0-9+() -]{10,15}$/.test(val.trim()) ? '' : 'Ingrese un teléfono válido (mínimo 10 dígitos).'
        },
        correo: {
            el: document.getElementById('correo'),
            errEl: document.getElementById('err-correo'),
            validate: val => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val.trim()) ? '' : 'Ingrese un correo electrónico válido.'
        },
        camas: {
            el: document.getElementById('camas'),
            errEl: document.getElementById('err-camas'),
            validate: val => {
                const num = parseInt(val, 10);
                return (!isNaN(num) && num >= 1) ? '' : 'Ingrese el número de camas (1 o más).';
            }
        },
        mensaje: {
            el: document.getElementById('mensaje'),
            errEl: document.getElementById('err-mensaje'),
            validate: val => val.trim().length >= 10 ? '' : 'El mensaje debe tener al menos 10 caracteres.'
        }
    };

    // Attach blur validation to each field
    Object.keys(fields).forEach(key => {
        const field = fields[key];
        if (field.el) {
            field.el.addEventListener('input', () => {
                validateField(field);
            });
            field.el.addEventListener('blur', () => {
                validateField(field);
            });
        }
    });

    // Pre-fill from URL parameters if present
    const urlParams = new URLSearchParams(window.location.search);
    const planParam = urlParams.get('plan');
    const camasParam = urlParams.get('camas');

    if (planParam) {
        const txtArea = document.getElementById('mensaje');
        const camasInput = document.getElementById('camas');
        const tipoSolicitud = document.getElementById('tipoSolicitud');

        if (tipoSolicitud) tipoSolicitud.value = "cotizacion";
        if (txtArea) {
            txtArea.value = `Deseo cotizar el Plan ${decodeURIComponent(planParam)} para mi clínica.`;
            validateField(fields.mensaje);
        }
        if (camasInput && camasParam) {
            camasInput.value = camasParam;
            validateField(fields.camas);
        }
        if (submitBtnText) {
            submitBtnText.textContent = "Solicitar Cotización";
        }
    }

    // Validate a single field
    function validateField(field) {
        const value = field.el.value;
        const errorMsg = field.validate(value);
        const formGroup = field.el.closest('.form-group');

        if (errorMsg) {
            formGroup.classList.remove('success');
            formGroup.classList.add('error');
            field.errEl.textContent = errorMsg;
            return false;
        } else {
            formGroup.classList.remove('error');
            formGroup.classList.add('success');
            field.errEl.textContent = '';
            return true;
        }
    }

    // Attach click event to pricing buttons / header buttons to adjust form values
    document.querySelectorAll('.show-demo-modal, a[href="#contacto"]').forEach(btn => {
        btn.addEventListener('click', () => {
            const planNameAttr = btn.closest('tr')?.querySelector('.plan-name')?.textContent || '';
            const bedsAttr = btn.closest('tr')?.querySelectorAll('td')[1]?.textContent || '';

            const txtArea = document.getElementById('mensaje');
            const camasInput = document.getElementById('camas');
            const tipoSolicitud = document.getElementById('tipoSolicitud');

            if (planNameAttr) {
                tipoSolicitud.value = "cotizacion";
                txtArea.value = `Deseo cotizar el Plan ${planNameAttr.replace('Más Popular', '').trim()} para mi clínica.`;

                // Parse beds
                const cleanBeds = bedsAttr.split('–')[0].split(' ')[0].trim();
                if (!isNaN(parseInt(cleanBeds))) {
                    camasInput.value = parseInt(cleanBeds);
                }

                // Trigger visual update
                validateField(fields.mensaje);
                validateField(fields.camas);

                // Update submit button text
                submitBtnText.textContent = "Solicitar Cotización";
            } else {
                tipoSolicitud.value = "demostracion";
                submitBtnText.textContent = "Agendar Demostración";
            }
        });
    });

    // Form Submit Event
    leadForm.addEventListener('submit', (e) => {
        e.preventDefault();

        // Validate all fields
        let isFormValid = true;
        Object.keys(fields).forEach(key => {
            const isValid = validateField(fields[key]);
            if (!isValid) isFormValid = false;
        });

        if (!isFormValid) {
            showToast('Por favor, complete todos los campos obligatorios correctamente.', 'error');
            return;
        }

        // Prepare Form Data
        const formData = new FormData(leadForm);

        // Update button state (Loading state)
        submitBtn.disabled = true;
        submitBtnText.textContent = 'Enviando...';
        submitBtnIcon.className = 'fa-solid fa-spinner fa-spin';

        // AJAX POST Request
        fetch('index.php?route=submit', {
            method: 'POST',
            body: formData
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    showToast(data.message, 'success');
                    leadForm.reset();

                    // Remove success validation classes
                    Object.keys(fields).forEach(key => {
                        const formGroup = fields[key].el.closest('.form-group');
                        formGroup.classList.remove('success', 'error');
                    });
                } else {
                    showToast(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error submitting form:', error);
                showToast('Ocurrió un error de red. Por favor, verifique su conexión e intente nuevamente.', 'error');
            })
            .finally(() => {
                // Restore button state
                submitBtn.disabled = false;
                const isDemo = document.getElementById('tipoSolicitud').value === 'demostracion';
                submitBtnText.textContent = isDemo ? 'Agendar Demostración' : 'Solicitar Cotización';
                submitBtnIcon.className = 'fa-solid fa-paper-plane';
            });
    });
});
