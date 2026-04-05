#!/usr/bin/env python3
"""
Exemplo: Python com requests

Instalar dependências:
    pip install requests
"""

import requests
import json

API_URL = "http://localhost:8001/index.php"

# Dados de entrada
payload = {
    "origin": {
        "lat": -26.3061504,
        "lng": -49.5484928
    },
    "destination": {
        "lat": -25.09911607451267,
        "lng": -50.15834329783144
    }
}

# Fazer requisição
try:
    response = requests.post(API_URL, json=payload)
    response.raise_for_status()  # Lança exceção se status >= 400
    
    routes = response.json()
    
    print(f"✓ Sucesso! Encontradas {len(routes)} rota(s):")
    for i, distance in enumerate(routes, 1):
        print(f"  Rota {i}: {distance} km")
    
except requests.exceptions.RequestException as error:
    print(f"✗ Erro: {error}")
    if hasattr(error.response, 'text'):
        print(error.response.text)
