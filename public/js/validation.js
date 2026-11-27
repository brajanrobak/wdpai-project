const EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

function isValidEmail(value) {
    return EMAIL_PATTERN.test(value.trim());
}

function getOrCreateErrorElement(input) {
    const errorId = `${input.id || input.name}-error`;
    let errorElement = document.getElementById(errorId);

    if (!errorElement) {
        errorElement = document.createElement('span');
        errorElement.id = errorId;
        errorElement.className = 'field-error';
        errorElement.setAttribute('role', 'alert');
        input.insertAdjacentElement('afterend', errorElement);
    }

    return errorElement;
}

function setFieldState(input, errorMessage) {
    const errorElement = getOrCreateErrorElement(input);

    if (errorMessage) {
        input.classList.add('input-invalid');
        input.classList.remove('input-valid');
        input.setAttribute('aria-invalid', 'true');
        input.setAttribute('aria-describedby', errorElement.id);
        errorElement.textContent = errorMessage;
        return false;
    }

    input.classList.remove('input-invalid');
    input.classList.add('input-valid');
    input.setAttribute('aria-invalid', 'false');
    input.removeAttribute('aria-describedby');
    errorElement.textContent = '';
    return true;
}

function validateRegisterField(input, form) {
    const value = input.value;

    switch (input.name) {
        case 'name':
            return setFieldState(
                input,
                value.trim() === '' ? 'Please enter your full name.' : ''
            );
        case 'email':
            return setFieldState(
                input,
                !isValidEmail(value) ? 'Please enter a valid email address.' : ''
            );
        case 'password': {
            const ok = setFieldState(
                input,
                value.length < 8 ? 'Password must be at least 8 characters long.' : ''
            );
            const confirmInput = form.querySelector('input[name="passwordConfirmation"]');
            if (confirmInput && confirmInput.value !== '') {
                validateRegisterField(confirmInput, form);
            }
            return ok;
        }
        case 'passwordConfirmation': {
            const passwordInput = form.querySelector('input[name="password"]');
            const matches = passwordInput && value === passwordInput.value;
            return setFieldState(
                input,
                value === '' || !matches ? 'Passwords must match.' : ''
            );
        }
        default:
            return true;
    }
}

function validateLoginField(input) {
    const value = input.value;

    switch (input.name) {
        case 'email':
            return setFieldState(
                input,
                !isValidEmail(value) ? 'Please enter a valid email address.' : ''
            );
        case 'password':
            return setFieldState(
                input,
                value.length === 0 ? 'Please enter your password.' : ''
            );
        default:
            return true;
    }
}

function validateProductField(input) {
    const value = input.value.trim();

    switch (input.name) {
        case 'name':
            if (value === '') {
                return setFieldState(input, 'Product name is required.');
            }
            if (value.length > 120) {
                return setFieldState(input, 'Product name can have at most 120 characters.');
            }
            return setFieldState(input, '');
        case 'expiration':
            return setFieldState(
                input,
                !/^\d{4}-\d{2}-\d{2}$/.test(value) ? 'Please choose a valid expiration date.' : ''
            );
        case 'quantity': {
            const number = Number(value);
            const isValid = Number.isInteger(number) && number >= 1;
            return setFieldState(
                input,
                !isValid ? 'Quantity must be a whole number of at least 1.' : ''
            );
        }
        default:
            return true;
    }
}

function attachFormValidation(form, fieldValidator) {
    const fields = Array.from(
        form.querySelectorAll('input:not([type="hidden"]):not([type="radio"]):not([type="file"])')
    );

    fields.forEach((field) => {
        field.addEventListener('blur', () => fieldValidator(field, form));
        field.addEventListener('input', () => {
            if (field.classList.contains('input-invalid') || field.classList.contains('input-valid')) {
                fieldValidator(field, form);
            }
        });
    });

    form.addEventListener('submit', (event) => {
        let firstInvalid = null;

        fields.forEach((field) => {
            const valid = fieldValidator(field, form);
            if (!valid && firstInvalid === null) {
                firstInvalid = field;
            }
        });

        if (firstInvalid !== null) {
            event.preventDefault();
            firstInvalid.focus();
        }
    });
}

function initFormValidation() {
    const validators = {
        register: validateRegisterField,
        login: validateLoginField,
        product: validateProductField,
    };

    document.querySelectorAll('form[data-validate]').forEach((form) => {
        const type = form.dataset.validate;
        if (type && validators[type]) {
            attachFormValidation(form, validators[type]);
        }
    });
}

initFormValidation();
