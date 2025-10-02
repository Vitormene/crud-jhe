### CRUD JHE

### Configuração

- Crie o arquivo `.env` (Veja .env.example)
- Configure um valor para `APP_KEY` (The only supported ciphers are AES-128-CBC and AES-256-CBC)
- Configure um valor para `DB_PASSWORD` (Senha do root para o MySQL)

## Instalação
- composer install
- npm install && npm run build

### Rodando a aplicação
php artisan serve http://localhost:8000

## Rodar migrations
- php artisan migrate

## Rodar Testes
- php artisan test

## Criar um Cliente
**Endpoint:** POST /clientes

**Body (JSON):**

```json
{
    "nome": "Eliane Gisele Jimenes Jr.",
    "email": "catarina38@rangel.net",
    "cnpj": "11.111.111/0001-11",
    "observacao": "Neque sit ea eos culpa inventore qui in. Dignissimos aperiam commodi saepe in molestiae deserunt.",
    "valor_contrato": 10.5,
    "endereco": {
        "logradouro": "Rua Michael Santiago",
        "numero": "966",
        "cep": "57931-331",
        "complemento": "dignissimos",
        "bairro": "asperiores",
        "cidade": "Porto Teobaldo do Norte"
    }
}

```
### Exemplo curl

```bash
curl -X POST http://localhost:8000/clientes \
-H "Content-Type: application/json" \
-d '{
    "nome": "Eliane Gisele Jimenes Jr.",
    "email": "catarina38@rangel.net",
    "cnpj": "11.111.111/0001-11",
    "observacao": "Neque sit ea eos culpa inventore qui in. Dignissimos aperiam commodi saepe in molestiae deserunt.",
    "valor_contrato": 10.5,
    "endereco": {
        "logradouro": "Rua Michael Santiago",
        "numero": "966",
        "cep": "57931-331",
        "complemento": "dignissimos",
        "bairro": "asperiores",
        "cidade": "Porto Teobaldo do Norte"
    }
}'
```

## Listar Clientes
**Endpoint:** GET /clientes
