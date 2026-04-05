#!/bin/bash
# Exemplo: cURL

# Variáveis
API_URL="http://localhost:8001/index.php"
ORIGIN_LAT="-26.3061504"
ORIGIN_LNG="-49.5484928"
DESTINATION_LAT="-25.09911607451267"
DESTINATION_LNG="-50.15834329783144"

# Fazer requisição POST
curl -X POST "$API_URL" \
  -H "Content-Type: application/json" \
  -d "{
    \"origin\": {
      \"lat\": $ORIGIN_LAT,
      \"lng\": $ORIGIN_LNG
    },
    \"destination\": {
      \"lat\": $DESTINATION_LAT,
      \"lng\": $DESTINATION_LNG
    }
  }" \
  -s | json_pp

# Também funciona com query params:
# curl "$API_URL?origin_lat=$ORIGIN_LAT&origin_lng=$ORIGIN_LNG&destination_lat=$DESTINATION_LAT&destination_lng=$DESTINATION_LNG"
