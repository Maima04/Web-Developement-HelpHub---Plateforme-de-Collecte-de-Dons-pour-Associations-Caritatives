function switchForm(type) {
    const donorForm = document.getElementById('donateur-form');
    const associationForm = document.getElementById('association-form');
    const donorType = document.getElementById('donateur-type');
    const associationType = document.getElementById('association-type');

    if (type === 'donateur') {
        donorForm.style.display = 'block';
        associationForm.style.display = 'none';
        donorType.classList.add('active');
        associationType.classList.remove('active');
    } else {
        donorForm.style.display = 'none';
        associationForm.style.display = 'block';
        associationType.classList.add('active');
        donorType.classList.remove('active');
    }
}

function showError(elementId, message) {
    const errorDiv = document.getElementById(elementId);
    errorDiv.textContent = message;
    errorDiv.style.display = 'block';
    errorDiv.classList.remove('success');
    errorDiv.classList.add('error');
}

function clearErrors(formPrefix) {
    const errorDiv = document.getElementById(`${formPrefix}-form-message`);
    errorDiv.textContent = '';
    errorDiv.style.display = 'none';
    errorDiv.classList.remove('error', 'success');
}

// Donor Form Validation
document.getElementById('donateur-form').addEventListener('submit', function(e) {
    e.preventDefault();
    clearErrors('donor');

    const password = document.getElementById('donor-password').value;
    const confirmPassword = document.getElementById('donor-confirm-password').value;

    let isValid = true;

    if (password.length < 8) {
        showError('donor-form-message', 'Le mot de passe doit contenir au moins 8 caractères');
        isValid = false;
    }

    if (password !== confirmPassword) {
        showError('donor-form-message', 'Les mots de passe ne correspondent pas');
        isValid = false;
    }

    if (isValid) {
        this.submit();
    }
});

// Association Form Validation
document.getElementById('association-form').addEventListener('submit', function(e) {
    e.preventDefault();
    clearErrors('association');

    const password = document.getElementById('association-password').value;
    const confirmPassword = document.getElementById('association-confirm-password').value;

    let isValid = true;

    if (password.length < 8) {
        showError('association-form-message', 'Le mot de passe doit contenir au moins 8 caractères');
        isValid = false;
    }

    if (password !== confirmPassword) {
        showError('association-form-message', 'Les mots de passe ne correspondent pas');
        isValid = false;
    }

    if (isValid) {
        this.submit();
    }
});