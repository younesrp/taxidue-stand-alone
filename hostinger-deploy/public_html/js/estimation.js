// ============================================
// Estimation Form Handler
// ============================================

(function() {
    'use strict';

    const form = document.getElementById('estimationForm');
    const departureInput = document.getElementById('departure');
    const destinationInput = document.getElementById('destination');
    const departureError = document.getElementById('departureError');
    const destinationError = document.getElementById('destinationError');
    const resultDiv = document.getElementById('estimationResult');

    function validateField(input, errorElement) {
        if (!input.value.trim()) {
            input.classList.add('estimation-form__input--error');
            errorElement.textContent = 'Ce champ est requis';
            return false;
        } else {
            input.classList.remove('estimation-form__input--error');
            errorElement.textContent = '';
            return true;
        }
    }

    function handleSubmit(e) {
        e.preventDefault();
        
        const isDepartureValid = validateField(departureInput, departureError);
        const isDestinationValid = validateField(destinationInput, destinationError);

        if (isDepartureValid && isDestinationValid) {
            // Show result message
            resultDiv.style.display = 'block';
            resultDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        } else {
            // Focus on first error
            if (!isDepartureValid) {
                departureInput.focus();
            } else if (!isDestinationValid) {
                destinationInput.focus();
            }
        }
    }

    if (form) {
        form.addEventListener('submit', handleSubmit);

        // Real-time validation
        departureInput.addEventListener('blur', () => {
            validateField(departureInput, departureError);
        });

        destinationInput.addEventListener('blur', () => {
            validateField(destinationInput, destinationError);
        });

        // Clear errors on input
        departureInput.addEventListener('input', () => {
            if (departureInput.classList.contains('estimation-form__input--error')) {
                validateField(departureInput, departureError);
            }
        });

        destinationInput.addEventListener('input', () => {
            if (destinationInput.classList.contains('estimation-form__input--error')) {
                validateField(destinationInput, destinationError);
            }
        });
    }
})();
