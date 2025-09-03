// validation.js
// Funkcija, kas iestata pielāgotus paziņojumus visiem obligātajiem laukiem
function setCustomValidationMessages(message) {
    // Izvēlas visus input un textarea elementus ar required atribūtu
    const requiredFields = document.querySelectorAll('input[required], textarea[required]');
    requiredFields.forEach(field => {
        field.oninvalid = function () {
            this.setCustomValidity(message);
        };
        field.oninput = function () {
            this.setCustomValidity('');
        };
    });
}
// Pielāgoto paziņojumu inicializācija
setCustomValidationMessages('Lūdzu aizpildiet šo lauku!');
