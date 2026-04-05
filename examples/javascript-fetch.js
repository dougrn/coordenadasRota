/**
 * Exemplo: JavaScript (Fetch API - navegador)
 * Funciona em qualquer navegador moderno
 */

const API_URL = "http://localhost:8001/index.php";

const payload = {
    origin: {
        lat: -26.3061504,
        lng: -49.5484928
    },
    destination: {
        lat: -25.09911607451267,
        lng: -50.15834329783144
    }
};

// Fazer requisição
fetch(API_URL, {
    method: "POST",
    headers: {
        "Content-Type": "application/json"
    },
    body: JSON.stringify(payload)
})
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        }
        return response.json();
    })
    .then(routes => {
        console.log(`✓ Sucesso! Encontradas ${routes.length} rota(s):`);
        routes.forEach((distance, index) => {
            console.log(`  Rota ${index + 1}: ${distance} km`);
        });
    })
    .catch(error => {
        console.error(`✗ Erro: ${error.message}`);
    });
