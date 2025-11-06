document.addEventListener('DOMContentLoaded', function() {
    // Auto-cerrar alertas después de 5 segundos
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-20px)';
            setTimeout(() => {
                alert.remove();
            }, 300);
        }, 5000);
    });

    // Modal de confirmación para desactivar
    const deleteButtons = document.querySelectorAll('a[href*="eliminar"]');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const url = this.href;
            const itemName = this.closest('tr')?.querySelector('strong')?.textContent || 'este elemento';

            showConfirmModal(
                '¿Desactivar este producto?',
                `¿Estás seguro de que deseas desactivar <strong>"${itemName}"</strong>?<br><br>
                 El producto quedará inactivo pero podrás reactivarlo más tarde desde la lista de productos.`,
                function() {
                    window.location.href = url;
                }
            );
        });
    });

    // Validación de formularios
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const requiredInputs = form.querySelectorAll('[required]');
            let isValid = true;

            requiredInputs.forEach(input => {
                if (!input.value.trim()) {
                    isValid = false;
                    input.style.borderColor = 'var(--danger-color)';

                    // Quitar el borde rojo al escribir
                    input.addEventListener('input', function() {
                        this.style.borderColor = '';
                    });
                } else {
                    input.style.borderColor = '';
                }
            });

            if (!isValid) {
                e.preventDefault();
                alert('Por favor, complete todos los campos obligatorios.');
            }
        });
    });

    // Formatear inputs de precio
    const priceInputs = document.querySelectorAll('input[name="precio"]');
    priceInputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value) {
                this.value = parseFloat(this.value).toFixed(2);
            }
        });
    });

    // Preview de imágenes
    const photoInputs = document.querySelectorAll('input[name="foto"]');
    photoInputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value) {
                // Validar que sea una URL válida
                try {
                    new URL(this.value);
                } catch (e) {
                    alert('La URL de la imagen no es válida. Por favor, ingrese una URL completa.');
                    this.value = '';
                }
            }
        });
    });

    // Animaciones suaves al cargar
    const cards = document.querySelectorAll('.card');
    cards.forEach((card, index) => {
        setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });

    // Resaltar fila de tabla al hacer hover
    const tableRows = document.querySelectorAll('tbody tr');
    tableRows.forEach(row => {
        row.style.cursor = 'pointer';
    });

    // Confirmación al cambiar estado
    const estadoButtons = document.querySelectorAll('[data-toggle-estado]');
    estadoButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const confirmed = confirm('¿Desea cambiar el estado de este elemento?');
            if (confirmed) {
                window.location.href = this.href;
            }
        });
    });

    // Búsqueda en tiempo real (si existe un campo de búsqueda)
    const searchInput = document.getElementById('search');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('tbody tr');

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }

    // Prevenir envío de formulario con Enter en campos de texto (excepto textarea)
    const textInputs = document.querySelectorAll('input[type="text"], input[type="number"], input[type="url"]');
    textInputs.forEach(input => {
        input.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                // Enfocar el siguiente campo
                const form = this.closest('form');
                const inputs = Array.from(form.querySelectorAll('input, select, textarea'));
                const index = inputs.indexOf(this);
                if (index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
            }
        });
    });

    console.log('✓ EdiCommer cargado correctamente');
});

// Función para mostrar alertas personalizadas
function showAlert(message, type = 'success') {
    const alert = document.createElement('div');
    alert.className = `alert alert-${type} fade-in`;
    alert.innerHTML = `
        <span style="font-size: 1.5rem;">${type === 'success' ? '✓' : '✕'}</span>
        <span>${message}</span>
    `;

    const container = document.querySelector('.container');
    const header = container.querySelector('.header');

    container.insertBefore(alert, header.nextSibling);

    // Auto-cerrar después de 5 segundos
    setTimeout(() => {
        alert.style.opacity = '0';
        alert.style.transform = 'translateY(-20px)';
        setTimeout(() => {
            alert.remove();
        }, 300);
    }, 5000);
}

// Función para confirmar acción
function confirmAction(message) {
    return confirm(message + '\n\n¿Desea continuar?');
}

// Función para mostrar modal de confirmación
function showConfirmModal(title, message, onConfirm) {
    // Crear modal si no existe
    let modal = document.getElementById('confirmModal');
    if (!modal) {
        modal = document.createElement('div');
        modal.id = 'confirmModal';
        modal.className = 'modal';
        modal.innerHTML = `
            <div class="modal-content">
                <button class="modal-close" onclick="closeConfirmModal()">
                    <i class="fas fa-times"></i>
                </button>
                <div class="modal-header">
                    <div class="modal-icon warning">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <h3 id="modalTitle"></h3>
                </div>
                <div class="modal-body" id="modalMessage"></div>
                <div class="modal-footer">
                    <button class="btn btn-danger" id="modalConfirm">
                        <i class="fas fa-check"></i> Sí, desactivar
                    </button>
                    <button class="btn btn-info" onclick="closeConfirmModal()">
                        <i class="fas fa-times"></i> Cancelar
                    </button>
                </div>
            </div>
        `;
        document.body.appendChild(modal);
    }

    // Configurar modal
    document.getElementById('modalTitle').textContent = title;
    document.getElementById('modalMessage').innerHTML = message;

    // Limpiar event listeners anteriores
    const confirmBtn = document.getElementById('modalConfirm');
    const newConfirmBtn = confirmBtn.cloneNode(true);
    confirmBtn.parentNode.replaceChild(newConfirmBtn, confirmBtn);

    // Agregar nuevo event listener
    newConfirmBtn.addEventListener('click', function() {
        closeConfirmModal();
        if (onConfirm) onConfirm();
    });

    // Mostrar modal
    modal.classList.add('active');

    // Cerrar con ESC o click fuera
    document.addEventListener('keydown', function escapeHandler(e) {
        if (e.key === 'Escape') {
            closeConfirmModal();
            document.removeEventListener('keydown', escapeHandler);
        }
    });

    modal.addEventListener('click', function clickOutsideHandler(e) {
        if (e.target === modal) {
            closeConfirmModal();
            modal.removeEventListener('click', clickOutsideHandler);
        }
    });
}

// Función para cerrar modal
function closeConfirmModal() {
    const modal = document.getElementById('confirmModal');
    if (modal) {
        modal.classList.remove('active');
    }
}
