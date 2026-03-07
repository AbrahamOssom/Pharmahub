/**
 * PharmaHub – Login / Register form toggle
 */
function showform(formId) {
    document.querySelectorAll('.form-box').forEach(f => f.classList.remove('active'));
    document.getElementById(formId).classList.add('active');
}
