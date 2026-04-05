# 🗺️ API de Rotas - Google Maps Routes v2

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)
[![PHP: 8.0+](https://img.shields.io/badge/PHP-8.0%2B-777BB4.svg?logo=php)](https://www.php.net/)
[![Google Maps: Routes API v2](https://img.shields.io/badge/Google%20Maps-Routes%20API%20v2-EA4335.svg)](https://developers.google.com/maps/documentation/routes)

Endpoint **PHP puro** que calcula distâncias entre coordenadas usando a **Google Maps Routes API v2**, retornando um array com todas as rotas alternativas encontradas em quilômetros.

**Ideal para:** Sistemas de entrega, planejamento de rotas, cálculo de distâncias, integrações com mapas.

---

## 📁 Estrutura do Projeto

```
.
├── index.php                 # API principal (endpoint)
├── .env                      # Configurações (não versionado)
├── .env.example              # Template de configuração
├── .gitignore                # Git ignore rules
├── README.md                 # Este arquivo
├── LICENSE                   # MIT License
├── CHANGELOG.md              # Histórico de versões
├── CONTRIBUTING.md           # Guia de contribuição
└── examples/                 # Exemplos em várias linguagens
    ├── README.md
    ├── curl.sh               # cURL / Bash
    ├── python.py             # Python
    ├── javascript-fetch.js   # JavaScript (navegador)
    ├── nodejs.js             # Node.js
    ├── php.php               # PHP
    ├── java.java             # Java
    └── powershell.ps1        # PowerShell
```

---

## ⚙️ Configuração Inicial

### 1️⃣ Preparar o arquivo de configuração

```bash
copy .env.example .env
```

### 2️⃣ Adicionar a Chave da API

Edite o arquivo `.env` e insira sua chave:

```env
GOOGLE_MAPS_API_KEY=sua_chave_aqui
```

#### 🔑 Como obter a chave do Google:

1. Acesse [Google Cloud Console](https://console.cloud.google.com/)
2. Crie um novo projeto
3. Vá para **APIs & Services** → **Enabled APIs**
4. Ative a **Routes API** (v2)
5. Vá para **Credentials** → **Create Credential** → **API Key**
6. Copie a chave e cole no `.env`

---

## 🚀 Como Usar

### Opção 1: Com XAMPP (Servidor Embutido)

```bash
C:\xampp\php\php.exe -S localhost:8001
```

A API estará disponível em: `http://localhost:8001/index.php`

### Opção 2: Com XAMPP Apache

1. Copie esta pasta para `C:\xampp\htdocs\coordenadasRota`
2. Acesse: `http://localhost/coordenadasRota/index.php`

---

## 📋 Formato de Entrada

### Requisição JSON (Recomendado)

```bash
curl -X POST http://localhost:8001/index.php \
  -H "Content-Type: application/json" \
  -d '{
    "origin": { "lat": -26.3061504, "lng": -49.5484928 },
    "destination": { "lat": -25.09911607451267, "lng": -50.15834329783144 }
  }'
```

### Formatos Alternativos Aceitos

**Query Parameters:**
```
GET /index.php?origin_lat=-26.3061504&origin_lng=-49.5484928&destination_lat=-25.09&destination_lng=-50.15
```

**Form Data:**
```bash
curl -X POST http://localhost:8001/index.php \
  -d "origin_lat=-26.3061504&origin_lng=-49.5484928&destination_lat=-25.09&destination_lng=-50.15"
```

---

## 📤 Exemplo de Resposta

```json
[196.736, 231.722]
```

**O que significa:**
- Array com as distâncias (km) de cada rota alternativa
- Primeira posição: Rota principal sugerida
- Demais posições: Rotas alternativas (até 3 rotas no total)

**Exemplo com 3 rotas:**
```json
[437.413, 444.3, 503.392]
```

---

## � Exemplos Rápidos

### 🐍 Python

```python
import requests

response = requests.post('http://localhost:8001/index.php', json={
    'origin': {'lat': -26.3061504, 'lng': -49.5484928},
    'destination': {'lat': -25.0991, 'lng': -50.1583}
})

routes = response.json()
print(f"Encontradas {len(routes)} rota(s): {routes}")
```

### 🟨 JavaScript (Node.js)

```javascript
const payload = {
    origin: {lat: -26.3061504, lng: -49.5484928},
    destination: {lat: -25.0991, lng: -50.1583}
};

fetch('http://localhost:8001/index.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify(payload)
})
.then(r => r.json())
.then(routes => console.log(`Rotas: ${routes}`));
```

### 💻 PowerShell

```powershell
$body = @{origin = @{lat = -26.3061504; lng = -49.5484928}; destination = @{lat = -25.0991; lng = -50.1583}} | ConvertTo-Json
Invoke-RestMethod -Method Post -Uri 'http://localhost:8001/index.php' -ContentType 'application/json' -Body $body
```

**➜ [Mais exemplos em `/examples`](examples/README.md)** — Encontre exemplos em:
- 🐚 Bash/cURL
- 🐍 Python  
- ☕ Java
- 🐘 PHP
- E mais!

---

## �🔧 Detalhes Técnicos

| Aspecto | Descrição |
|--------|-----------|
| **API** | Google Maps Routes v2 |
| **PHP** | 8.0+ |
| **Método** | POST (recomendado) |
| **Autenticação** | Chave API via header `X-Goog-Api-Key` |
| **Rotas Máximas** | Até 3 (1 principal + até 2 alternativas) |
| **Cache** | Sem cache (requisição direta ao Google) |

---

## ⚠️ Observações Importantes

- A API retorna **até 3 rotas alternativas** quando disponíveis
- Nem todo trajeto tem 3 rotas; a API retorna apenas as alternativas viáveis
- Certifique-se de que a **Routes API** está habilitada no Google Cloud
- Tenha **crédito suficiente** na sua conta Google Cloud (API é paga)
- Coordenadas devem estar em formato decimal (latitude, longitude)

---

## 📚 Recursos

- [Google Maps Routes API Documentation](https://developers.google.com/maps/documentation/routes)
- [Google Cloud Console](https://console.cloud.google.com/)
- [Exemplos de Codes](/examples/) - Múltiplas linguagens
- [CHANGELOG.md](CHANGELOG.md) - Histórico de versões
- [CONTRIBUTING.md](CONTRIBUTING.md) - Como contribuir

---

## 🤝 Contribuindo

Tem uma ideia de melhoria? Encontrou um bug? 

1. Consulte [CONTRIBUTING.md](CONTRIBUTING.md)
2. Faça um Fork do repositório
3. Crie uma Pull Request com sua contribuição

**Ideias de contribuição:**
- Novos exemplos em outras linguagens
- Otimizações
- Melhorias na documentação
- Correção de bugs

---

## 📄 Licença

Este projeto está licenciado sob a **Licença MIT** - veja o arquivo [LICENSE](LICENSE) para detalhes.

Resumo: Você pode usar, modificar e distribuir este código livremente, desde que inclua o aviso de copyright e licença.

---

## 📧 Dúvidas ou Sugestões?

- 💬 Abra uma **Issue** no repositório
- 📩 Ou entre em contato diretamente

---

**Desenvolvido com ❤️**

⭐ Se este projeto foi útil, considere deixar uma estrela no GitHub!

---

*Última atualização: Abril de 2026* ✨