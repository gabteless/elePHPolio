// Contador de caracteres da resenha
const campoResenha = document.getElementById('texto-resenha');

if (campoResenha) {
    const contador = document.getElementById('contador-resenha');

    campoResenha.addEventListener('input', function () {
        contador.textContent = campoResenha.value.length;
    });
}
