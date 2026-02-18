# API - Gerenciador de Leitos Hospitalares

## O que é este projeto?
Este sistema é uma API desenvolvida com o objetivo de gerenciar a ocupação de leitos hospitalares. Não foi solicitada a implementação de interface visual, tampouco operações de CRUD completo para leitos ou pacientes, focando estritamente na lógica de ocupação e movimentação.

<br>

## Especificação Técnica

### 1. Requisitos Funcionais (RF)
- **RF01:** Incluir um paciente em um leito.
- **RF02:** Desocupar um leito utilizando o identificador do leito.
- **RF03:** Transferir um paciente para um novo leito usando CPF e ID do destino.
- **RF04:** Localizar o leito de um paciente via CPF.
- **RF05:** Consultar status (livre/ocupado) de um leito específico.
- **RF06:** Listar todos os leitos e seus respectivos estados.

### 2. Requisitos Não Funcionais (RNF)
- **RNF01:** PHP >= 8.2 + Laravel 11.
- **RNF02:** Banco de Dados Relacional (SQLite escolhido nesse caso).
- **RNF03:** Comunicação exclusiva via JSON.
- **RNF04:** Sem necessidade de autenticação ou tokenização.

### 3. Regras de Negócio (RN)
- **RN01:** Um CPF não pode constar em dois leitos ativos simultaneamente.
- **RN02:** Um leito não pode ser ocupado por mais de um CPF por vez.
- **RN03:** A desocupação é realizada pelo ID do leito para precisão operacional.
<br>
### Endpoints da API
A API opera exclusivamente via método `GET`. Utilize os endereços abaixo para interagir com o sistema:

| Operação | Finalidade | Endpoint | Exemplo de Uso |
| :--- | :--- | :--- | :--- |
| **Listar** | Listagem geral de leitos | `/all/` | `.../all/` |
| **Adicionar** | Ocupar leito com paciente | `/add/{id}/{cpf}` | `.../add/A01/123.456.789-01` |
| **Mover** | Transferir paciente de leito | `/mov/{id}/{cpf}` | `.../mov/B02/12345678901` |
| **Remover** | Desocupar um leito | `/rem/{id}` | `.../rem/A01` |
| **Situação** | Status por Leito ou CPF | `/sit/{id_cpf}` | `.../sit/123.456.789-01` |

> **ID (Leito):**  Deve seguir o padrão  `LNN`  (Ex: A01, B05, C10).
> **CPF (Paciente):** A API aceita os formatos `12345678901` ou `123.456.789-01`.

<br>

## Como rodar o projeto

### Pré-requisitos
- Git
- Docker / Docker Desktop
- SQLite (Não requer instalação, o Laravel utiliza um arquivo local).

### 1. Via Docker (Recomendado)
```bash
git clone https://github.com/nome/api-projeto
cd api-projeto
docker build -t api-leitos-img .
docker run -p 8000:8000 --name api-leitos-container api-leitos-img
```

### 1. Via Instalação Local (PHP)
```bash
git clone https://github.com/nome/api-projeto
cd api-projeto
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
```
----------
 **Acesso:**  Em ambas as formas, ao final utilize um cliente REST (Postman/Insomnia) ou navegador em:  `http://localhost:8000/`

<br><br>

>✅  **Projeto pronto para uso.**  Esperamos que a ferramenta atenda às necessidades de gestão hospitalar propostas. 
> **Bom proveito!**