# AutoGestão

Sistema de gestão para lavações e oficinas mecânicas.

## Stack

| Camada | Tecnologia |
|--------|------------|
| Front-end | React + TypeScript + Vite |
| Back-end | PHP 8.3+ |
| Banco | PostgreSQL |

## Arquitetura do Back-end

![Architecture Image](architecture.svg)

- **Repository Pattern** — acesso a dados isolado em repositórios
- **Service Layer** — regras de negócio nos serviços
- **DTOs** — transferência de dados entre camadas

## Domínio

- **Cliente** — proprietários dos veículos
- **Veículo** — vinculado a Cliente e Marca
- **OrdemServico** — serviços e peças aplicados ao veículo
- **Agendamento** — data/hora vinculada à OS
- **Servico** / **ServicoOs** — catálogo e itens da OS
- **Item** / **ItemOs** — estoque e peças consumidas na OS
- **Fornecedor** — fornecedores de peças
- **Movimentacao** — entrada/saída manual ou por OS

## Como executar

### 1. Banco de dados

```bash
docker compose up -d
```

### 2. Back-end

```bash
cd backend
cp .env.example .env   # se necessário
composer install
php -S localhost:8080 -t public
```

### 3. Front-end

```bash
cd frontend
npm install
npm run dev
```

Acesse **http://localhost:5173**. O Vite faz proxy de `/api` para `http://localhost:8080`.

## API REST

| Recurso | Endpoint |
|---------|----------|
| Dashboard | `GET /api/dashboard` |
| Clientes | `GET/POST /api/clientes`, `GET/PUT/DELETE /api/clientes/{id}` |
| Marcas | `GET/POST /api/marcas` |
| Veículos | `GET/POST /api/veiculos`, `GET/PUT/DELETE /api/veiculos/{id}` |
| Fornecedores | `GET/POST /api/fornecedores`, `GET/PUT/DELETE /api/fornecedores/{id}` |
| Itens | `GET/POST /api/itens`, `GET /api/itens/estoque-baixo` |
| Serviços | `GET/POST /api/servicos`, `GET/PUT/DELETE /api/servicos/{id}` |
| Ordens de Serviço | `GET/POST /api/ordens-servico`, `PUT /api/ordens-servico/{id}/status` |
| Agendamentos | `GET/POST /api/agendamentos`, `GET/PUT/DELETE /api/agendamentos/{id}` |
| Movimentações | `GET/POST /api/movimentacoes` |
