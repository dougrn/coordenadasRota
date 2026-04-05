# 📚 Exemplos de Uso

Aqui você encontra exemplos de como chamar a API em diferentes linguagens e ambientes.

## 🐚 Bash / cURL

```bash
bash curl.sh
```

Teste rápido no terminal (Linux/macOS/Git Bash):
```bash
curl -X POST http://localhost:8001/index.php \
  -H "Content-Type: application/json" \
  -d '{
    "origin": {"lat": -26.3061504, "lng": -49.5484928},
    "destination": {"lat": -25.09911607451267, "lng": -50.15834329783144}
  }'
```

---

## 🐍 Python

**Requisitos:**
```bash
pip install requests
```

**Executar:**
```bash
python python.py
```

---

## 🟨 JavaScript

### No Navegador (Fetch API)
```html
<!-- Colar no console do navegador -->
<script src="javascript-fetch.js"></script>
```

### Node.js
```bash
node nodejs.js
```

---

## ☕ Java

**Compilar:**
```bash
javac java.java
```

**Executar:**
```bash
java Example
```

---

## 🐘 PHP

**Executar:**
```bash
php php.php
```

Ou pode chamar direto pelo navegador:
```
http://localhost:8001/index.php (POST com JSON)
```

---

## 💻 PowerShell (Windows)

**Executar:**
```powershell
powershell -ExecutionPolicy Bypass -File powershell.ps1
```

Ou direto no terminal PowerShell:
```powershell
./powershell.ps1
```

---

## 📋 Formato Universal

Todos os exemplos usam a mesma estrutura JSON:

**Requisição:**
```json
{
  "origin": {
    "lat": -26.3061504,
    "lng": -49.5484928
  },
  "destination": {
    "lat": -25.09911607451267,
    "lng": -50.15834329783144
  }
}
```

**Resposta:**
```json
[196.737, 231.724]
```

---

## 🎯 Dica Prática

Se a API não está respondendo, verifique:
1. ✓ Servidor está rodando: `http://localhost:8001/index.php`
2. ✓ Arquivo `.env` contém chave válida do Google
3. ✓ Routes API está habilitada no Google Cloud Console
4. ✓ Coordenadas estão em formato decimal (ex: `-26.3061504`)

---

## 📦 Adaptar para Outro Host

Se sua API está em outro servidor, edite:
```
http://localhost:8001/index.php
```

Para:
```
https://seu-servidor.com/caminho/index.php
```

