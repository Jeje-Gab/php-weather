# Aplicação de Previsão do Tempo

Uma aplicação full-stack de previsão do tempo que permite aos usuários buscar informações meteorológicas por CEP ou nome da cidade, salvar registros climáticos, visualizar histórico e comparar o clima entre duas cidades.

![Demonstração da Aplicação](./demo.gif)

## Índice

- [Tecnologias Utilizadas](#tecnologias-utilizadas)
- [Arquitetura](#arquitetura)
- [Estrutura do Projeto](#estrutura-do-projeto)
- [Padrões de Design e Princípios](#padrões-de-design-e-princípios)
- [Instruções de Instalação](#instruções-de-instalação)
- [Funcionalidades](#funcionalidades)
- [Variáveis de Ambiente](#variáveis-de-ambiente)
- [Esquema do Banco de Dados](#esquema-do-banco-de-dados)
- [Considerações](#considerações)

## Tecnologias Utilizadas

### Backend
- **Laravel 10** - Framework PHP
- **PostgreSQL 16** - Banco de Dados Relacional
- **PHP 8.3** - Linguagem de Programação
- **Guzzle HTTP** - Cliente HTTP para APIs externas
- **Docker** - Containerização

### Frontend
- **React.js** - Biblioteca de Interface
- **Vite** - Ferramenta de Build e Servidor de Desenvolvimento
- **Axios** - Cliente HTTP
- **CSS3** - Estilização (Design Responsivo)

### APIs Externas
- **ViaCEP** - Busca de CEP brasileiro
- **Weatherstack** - API de dados meteorológicos

## Arquitetura

Este projeto segue os princípios da **Arquitetura Limpa (Clean Architecture)** com clara separação de responsabilidades:

### Camadas da Arquitetura Backend

```
app/
├── Domain/                    # Lógica de negócio e entidades
│   ├── Entities/             # Modelos de domínio (City, WeatherSnapshot)
│   └── Contracts/            # Interfaces para repositórios e serviços
│
├── Application/              # Casos de uso e lógica de aplicação
│   └── UseCases/            # Casos de uso de negócio (SearchWeather, SaveSnapshot, etc.)
│
├── Infrastructure/           # Integrações externas e persistência de dados
│   ├── Http/
│   │   └── Clients/         # Clientes de APIs externas (ViaCep, Weatherstack)
│   └── Persistence/
│       └── Repositories/    # Camada de acesso a dados com queries SQL puras
│
└── Http/
    └── Controllers/         # Controladores da API (camada fina)
```

### Principais Decisões Arquiteturais

1. **Separação de Responsabilidades**: Cada camada tem uma única responsabilidade
   - Domínio: Lógica de negócio pura
   - Aplicação: Orquestração de casos de uso
   - Infraestrutura: Implementações técnicas
   - HTTP: Tratamento de Requisições/Respostas

2. **Inversão de Dependência**: Controladores dependem de interfaces, não de implementações concretas
   - Todas as dependências injetadas via Container de Serviços do Laravel
   - Configurado no `AppServiceProvider`

3. **Queries SQL Puras**: Usadas para melhor controle e otimização do PostgreSQL
   - Padrão Repository para acesso a dados
   - Sem dependências pesadas de ORM
   - Operações de banco de dados claras e explícitas

4. **Isolamento de APIs Externas**: Clientes HTTP separados em classes dedicadas
   - Fácil de mockar para testes
   - Tratamento de erros centralizado
   - Configuração via variáveis de ambiente

### Arquitetura Frontend

```
frontend/
├── src/
│   ├── components/           # Componentes React
│   │   ├── WeatherSearch.jsx
│   │   ├── WeatherHistory.jsx
│   │   └── WeatherComparison.jsx
│   ├── services/             # Integração com API
│   │   └── api.js
│   └── styles/               # Estilos CSS
│       └── App.css
```

## Estrutura do Projeto

### Backend

```
.
├── app/
│   ├── Domain/
│   │   ├── Contracts/
│   │   │   ├── CepApiClientInterface.php
│   │   │   ├── CityRepositoryInterface.php
│   │   │   ├── WeatherApiClientInterface.php
│   │   │   ├── WeatherQueryRepositoryInterface.php
│   │   │   └── WeatherSnapshotRepositoryInterface.php
│   │   └── Entities/
│   │       ├── City.php
│   │       └── WeatherSnapshot.php
│   ├── Application/
│   │   └── UseCases/
│   │       ├── CompareWeatherUseCase.php
│   │       ├── GetCitiesUseCase.php
│   │       ├── GetWeatherHistoryUseCase.php
│   │       ├── SaveWeatherSnapshotUseCase.php
│   │       ├── SearchCepUseCase.php
│   │       └── SearchWeatherUseCase.php
│   ├── Infrastructure/
│   │   ├── Http/
│   │   │   └── Clients/
│   │   │       ├── ViaCepClient.php
│   │   │       └── WeatherstackClient.php
│   │   └── Persistence/
│   │       └── Repositories/
│   │           ├── CityRepository.php
│   │           ├── WeatherQueryRepository.php
│   │           └── WeatherSnapshotRepository.php
│   └── Http/
│       └── Controllers/
│           ├── CepController.php
│           └── WeatherController.php
├── database/
│   └── migrations/
│       ├── 2024_11_20_000001_create_cities_table.php
│       ├── 2024_11_20_000002_create_weather_queries_table.php
│       ├── 2024_11_20_000003_create_weather_snapshots_table.php
│       └── 2024_11_20_000004_create_weather_comparisons_table.php
├── docker-compose.yml
├── Dockerfile
└── .env.example
```

### Frontend

```
frontend/
├── src/
│   ├── components/
│   │   ├── WeatherSearch.jsx
│   │   ├── WeatherHistory.jsx
│   │   └── WeatherComparison.jsx
│   ├── services/
│   │   └── api.js
│   ├── styles/
│   │   └── App.css
│   ├── App.jsx
│   └── main.jsx
├── .env
├── .env.example
├── package.json
└── vite.config.js
```

## Padrões de Design e Princípios

### Padrões Aplicados

1. **Padrão Repository**
   - Abstrai a lógica de acesso a dados
   - Torna a aplicação independente do banco de dados
   - Exemplo: `CityRepository`, `WeatherSnapshotRepository`

2. **Injeção de Dependência**
   - Todas as dependências injetadas via construtor
   - Gerenciado pelo container IoC do Laravel
   - Promove testabilidade e baixo acoplamento

3. **Segregação de Interface**
   - Interfaces pequenas e focadas
   - Classes implementam apenas o que precisam

4. **Princípio da Responsabilidade Única**
   - Cada classe tem uma única razão para mudar
   - Controladores apenas lidam com questões HTTP
   - Casos de uso contêm lógica de negócio
   - Repositórios lidam com persistência de dados

5. **Padrão de Camada de Serviço**
   - Casos de uso encapsulam operações de negócio
   - Reutilizáveis em diferentes camadas de apresentação

### Práticas de Código Limpo

- **Nomes Significativos**: Classes, métodos e variáveis têm nomes descritivos
- **Funções Pequenas**: Cada função faz uma única coisa
- **Sem Duplicação de Código**: Princípio DRY seguido
- **Tratamento de Erros**: Blocos try-catch abrangentes com logging
- **Conformidade PSR-12**: Código PHP segue os padrões de codificação PSR-12

## Instruções de Instalação

### Pré-requisitos

- Docker e Docker Compose
- Chave da API Weatherstack ([Obtenha aqui](https://weatherstack.com/))

### Instalação Rápida (Recomendado)

Esta é a forma mais rápida de executar o projeto completo. Todo o ambiente (banco de dados, backend e frontend) será iniciado automaticamente.

#### 1. Clonar o Repositório

```bash
git clone <url-do-repositorio>
cd php-project
```

#### 2. Configurar Variável da API

Crie o arquivo `.env` na raiz do projeto:

```bash
cp .env.example .env
```

Edite o `.env` e adicione sua chave da API Weatherstack:

```env
WEATHERSTACK_API_KEY=sua_chave_api_aqui
```

As demais configurações já estão prontas para uso com Docker.

#### 3. Iniciar a Aplicação Completa

```bash
docker-compose up -d --build
```

Este comando irá:
- Construir e iniciar o banco de dados PostgreSQL
- Construir e iniciar o backend Laravel (com migrações automáticas)
- Construir e iniciar o frontend React

Aguarde alguns instantes para que todos os serviços iniciem completamente.

#### 4. Acessar a Aplicação

- **Frontend**: http://localhost:3000
- **API Backend**: http://localhost:8000/api

### Instalação para Desenvolvimento Local

Se você preferir desenvolver localmente sem Docker para o frontend:

#### 1. Siga os passos 1-3 da instalação rápida

#### 2. Pare apenas o container do frontend

```bash
docker stop weather-app-frontend
```

#### 3. Instale e inicie o frontend localmente

```bash
cd frontend
cp .env.example .env
npm install
npm run dev
```

O frontend estará disponível em `http://localhost:3000` com hot-reload para desenvolvimento.

### Comandos Úteis

```bash
# Ver logs de todos os serviços
docker-compose logs -f

# Ver logs de um serviço específico
docker-compose logs -f app
docker-compose logs -f frontend

# Parar todos os serviços
docker-compose down

# Parar e remover volumes (limpar banco de dados)
docker-compose down -v

# Reconstruir apenas um serviço
docker-compose up -d --build frontend
```

## Funcionalidades

### 1. Busca de Clima por CEP ou Nome da Cidade
- Digite um CEP brasileiro para preencher automaticamente o nome da cidade
- Busque informações climáticas de qualquer cidade
- Visualize temperatura atual, sensação térmica, umidade e velocidade do vento
- Exibe ícones e descrições do clima

### 2. Salvar Registros Climáticos
- Salve informações climáticas atuais no banco de dados
- Construa um histórico de condições meteorológicas

### 3. Histórico Climático
- Visualize todos os registros climáticos salvos anteriormente
- Lista organizada com nome da cidade, data e detalhes do clima
- Fácil de escanear e comparar dados históricos

### 4. Comparar Cidades
- Compare o clima atual entre duas cidades diferentes
- Cards de comparação lado a lado
- Resumo mostrando diferenças de temperatura e umidade
- Identifica qual cidade está mais quente

### 5. Design Responsivo
- Interface amigável para dispositivos móveis
- Funciona em desktop, tablet e dispositivos móveis
- Interface limpa e moderna com gradientes de fundo

## Variáveis de Ambiente

### Backend

| Variável | Descrição | Padrão |
|----------|-----------|--------|
| `DB_CONNECTION` | Driver do banco de dados | `pgsql` |
| `DB_HOST` | Host do banco de dados | `db` |
| `DB_PORT` | Porta do banco de dados | `5432` |
| `DB_DATABASE` | Nome do banco de dados | `weather_app` |
| `DB_USERNAME` | Usuário do banco de dados | `weather_user` |
| `DB_PASSWORD` | Senha do banco de dados | `weather_pass` |
| `VIACEP_BASE_URL` | URL base da API ViaCEP | `https://viacep.com.br/ws` |
| `WEATHERSTACK_API_KEY` | Chave da API Weatherstack | (obrigatório) |
| `WEATHERSTACK_BASE_URL` | URL base da API Weatherstack | `http://api.weatherstack.com` |

### Frontend

| Variável | Descrição | Padrão |
|----------|-----------|--------|
| `VITE_API_URL` | URL da API Backend | `http://localhost:8000/api` |

## Esquema do Banco de Dados

### cities (cidades)
| Coluna | Tipo | Descrição |
|--------|------|-----------|
| id | bigint | Chave primária (auto-incremento) |
| name | varchar(255) | Nome da cidade |
| state | varchar(100) | Estado/região |
| country | varchar(100) | País (padrão: Brazil) |
| cep | varchar(20) | Código postal |
| created_at | timestamp | Data de criação do registro |
| updated_at | timestamp | Data de atualização do registro |

### weather_queries (consultas_climáticas)
| Coluna | Tipo | Descrição |
|--------|------|-----------|
| id | bigint | Chave primária (auto-incremento) |
| city_id | bigint | Chave estrangeira para cities |
| requested_at | timestamp | Data e hora da consulta |
| source | varchar(50) | Origem da consulta (cep/city_input) |

### weather_snapshots (registros_climáticos)
| Coluna | Tipo | Descrição |
|--------|------|-----------|
| id | bigint | Chave primária (auto-incremento) |
| city_id | bigint | Chave estrangeira para cities |
| queried_at | timestamp | Horário de observação do clima |
| temperature | decimal(5,2) | Temperatura em Celsius |
| feels_like | decimal(5,2) | Sensação térmica |
| humidity | integer | Porcentagem de umidade |
| wind_speed | decimal(5,2) | Velocidade do vento em km/h |
| description | text | Descrição do clima |
| weather_icon | text | URL do ícone do clima |
| raw_payload | json | Resposta completa da API |
| created_at | timestamp | Data de criação do registro |
| updated_at | timestamp | Data de atualização do registro |

### weather_comparisons (comparações_climáticas)
| Coluna | Tipo | Descrição |
|--------|------|-----------|
| id | bigint | Chave primária (auto-incremento) |
| first_city_id | bigint | Chave estrangeira para cities |
| second_city_id | bigint | Chave estrangeira para cities |
| comparison_date | date | Data da comparação |
| created_at | timestamp | Data de criação do registro |
| updated_at | timestamp | Data de atualização do registro |


## Considerações

Projeto feito e desenvolvido pensando em possivel escalabilidade, foi escolhido esta forma de arquitetura por atualmente ser a mais familiar em minhas praticas diarias.