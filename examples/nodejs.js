#!/usr/bin/env node
/**
 * Exemplo: Node.js (usando módulo http nativo)
 * 
 * Executar:
 *   node nodejs.js
 */

const http = require('http');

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

const options = {
    hostname: 'localhost',
    port: 8001,
    path: '/index.php',
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'Content-Length': Buffer.byteLength(JSON.stringify(payload))
    }
};

const req = http.request(options, (res) => {
    let data = '';

    res.on('data', (chunk) => {
        data += chunk;
    });

    res.on('end', () => {
        try {
            const routes = JSON.parse(data);
            
            console.log(`✓ Sucesso! Encontradas ${routes.length} rota(s):`);
            routes.forEach((distance, index) => {
                console.log(`  Rota ${index + 1}: ${distance} km`);
            });
        } catch (error) {
            console.error(`✗ Erro ao parsear resposta: ${error.message}`);
            console.error(`Resposta: ${data}`);
        }
    });
});

req.on('error', (error) => {
    console.error(`✗ Erro na requisição: ${error.message}`);
});

req.write(JSON.stringify(payload));
req.end();
