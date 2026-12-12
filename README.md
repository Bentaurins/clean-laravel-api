# Clean Laravel API

Implementação de uma API REST de autenticação de usuários desenvolvida como parte do Trabalho de Conclusão de Curso (TCC) em Ciência da Computação da Universidade Federal da Paraíba (UFPB).

## 1. Contexto acadêmico

- Título: Evolução dos frameworks PHP
- Autor: Ben Taurins Selomé Nouasse
- Instituição: Universidade Federal da Paraíba
- Centro: Centro de Informática

O projeto integra uma análise comparativa entre Laravel e Symfony, considerando uma funcionalidade equivalente de autenticação de usuários, baseada na aplicação de referência Clean Node API.

A avaliação contempla aspectos arquiteturais, mecanismos nativos dos frameworks, organização do código, persistência, testes automatizados e métricas quantitativas.

## 2. Tecnologias utilizadas

| Tecnologia | Versão |
|---|---|
| PHP | 8.2.4 |
| Laravel | 12.70.1 |
| MongoDB Server | 9.0.4 |
| Extensão MongoDB para PHP | 1.21.0 |
| MongoDB Laravel Integration | 5.11.0 |
| Firebase PHP-JWT | 7.2.1 |
| PHPUnit | 11.5.57 |
| Composer | 2.10.3 |
| Blade | Integrado ao Laravel |

## 3. Arquitetura

A implementação utiliza separação de responsabilidades, inversão de dependências e mecanismos nativos de autenticação e injeção de dependências do Laravel.

| Diretório | Responsabilidade |
|---|---|
| app/Domain/Contract | Contratos do domínio |
| app/Application/UseCase | Caso de uso de autenticação |
| app/Models | Modelo de persistência |
| app/Infrastructure/Persistence | Implementação do repositório |
| app/Infrastructure/Security | Adaptadores de senha e JWT |
| app/Security | Provedor personalizado de usuários |
| app/Http/Requests | Validação dos dados de entrada |
| app/Http/Controllers/Auth | Controlador de autenticação |
| app/Providers | Registro de serviços e dependências |
| resources/views | Apresentação com Blade |
| routes | Definição das rotas |
| config | Configuração da aplicação |
| tests | Testes automatizados |

A autenticação utiliza o mecanismo nativo de autenticação do Laravel, com guard, provedor personalizado de usuários e serviço de hashing.

A lógica de aplicação permanece separada dos controladores e dos detalhes de infraestrutura.

## 4. Funcionalidades

| Método | Endpoint | Finalidade |
|---|---|---|
| GET | /login | Renderização do formulário de login |
| POST | /api/login | Autenticação de usuários |

Exemplo de requisição POST:

```json
{
  "email": "benchmark@example.com",
  "password": "Benchmark2026!"
}
```

Respostas esperadas:

| Código HTTP | Situação |
|---|---|
| 200 | Operação bem-sucedida |
| 400 | Dados de entrada inválidos |
| 401 | Credenciais inválidas ou usuário inexistente |

Na autenticação bem-sucedida, a aplicação gera um JWT utilizando HS256, retorna o campo accessToken e executa a lógica de persistência do token no MongoDB.

## 5. Instalação

Requisitos: PHP, Composer, MongoDB e extensões PHP exigidas pelo projeto.

```bash
git clone -b tcc-reimplementacao https://github.com/Bentaurins/clean-laravel-api.git
cd clean-laravel-api
composer install
```

Crie o arquivo de ambiente:

```powershell
Copy-Item .env.example .env
```

Configure as variáveis:

```dotenv
APP_ENV=local
APP_DEBUG=true
DB_CONNECTION=mongodb
DB_URI=mongodb://127.0.0.1:27017
DB_DATABASE=clean_laravel_api
JWT_SECRET=substitua-por-uma-chave-local
BCRYPT_ROUNDS=12
SESSION_DRIVER=file
```

Gere a chave da aplicação:

```bash
php artisan key:generate
```

Configure variables_order=EGPCS no php.ini utilizado pelo PHP CLI.

Inicie o servidor local:

```bash
php -S 127.0.0.1:8001 -t public
```

Para autenticação bem-sucedida, é necessário cadastrar previamente um usuário no MongoDB com senha armazenada mediante hash bcrypt.

## 6. Testes automatizados

Configure um banco de dados exclusivo para testes, denominado clean_laravel_api_test, conforme as configurações do ambiente de testes.

```bash
php artisan test
```

Resultado registrado na versão experimental:

| Indicador | Resultado |
|---|---:|
| Testes da suíte completa | 23 |
| Asserções | 53 |
| Falhas e erros | 0 |

A suíte contempla testes unitários, integração da autenticação, renderização da página de login e testes de exemplo do framework.

## 7. Métricas estáticas

Ferramentas utilizadas:

- CLOC 2.10
- PHPMetrics 2.12.0
- Deptrac 4.7.3

| Indicador | Resultado |
|---|---:|
| Linhas de código funcional selecionado | 288 |
| Linhas de configuração e injeção de dependências | 207 |
| Linhas de roteamento | 27 |
| Linhas de apresentação | 101 |
| Total da implementação selecionada | 623 |
| Linhas dos testes selecionados | 419 |
| Total analisado pelo CLOC | 1042 |
| Classes analisadas pelo PHPMetrics | 8 |
| Interfaces analisadas | 4 |
| Complexidade ciclomática média por classe | 2,63 |
| Dependências permitidas pelo Deptrac | 32 |
| Violações das regras arquiteturais | 0 |

Os valores correspondem ao escopo selecionado na metodologia do TCC, não à totalidade dos arquivos do repositório.

## 8. Protocolo de desempenho

A avaliação foi realizada com k6 2.4.0, utilizando:

- PHP 8.2.4 e servidor HTTP integrado ao PHP.
- Ambiente de produção com depuração desativada.
- Dependências de produção e autoload otimizado.
- OPcache habilitado e JIT desabilitado.
- Cache de configuração, rotas e visualizações.
- MongoDB local com banco exclusivo para benchmark.
- Bcrypt com fator de custo 12.
- Um usuário virtual.
- 50 requisições de aquecimento antes de cada série.
- Três séries de 1000 requisições por endpoint.
- Nenhuma exclusão de valores extremos.

Preparação do ambiente de produção:

```powershell
$env:APP_ENV = "production"
$env:APP_DEBUG = "false"
$env:DB_CONNECTION = "mongodb"
$env:DB_URI = "mongodb://127.0.0.1:27017"
$env:DB_DATABASE = "clean_laravel_api_benchmark"
$env:JWT_SECRET = "chave-ficticia-exclusiva-benchmark-tcc-2026"
$env:BCRYPT_ROUNDS = "12"

composer install --no-dev --optimize-autoloader --no-interaction
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php -S 127.0.0.1:8001 -t public
```

O banco experimental deve conter um usuário com as credenciais fictícias utilizadas no benchmark.

## 9. Resultados de desempenho

| Métrica | GET /login | POST /api/login |
|---|---:|---:|
| Requisições medidas | 3000 | 3000 |
| Média (ms) | 16,8451 | 264,2347 |
| Mediana (ms) | 10,8225 | 258,3938 |
| Desvio-padrão amostral (ms) | 26,3947 | 17,7981 |
| Mínimo (ms) | 8,4854 | 254,1665 |
| Máximo (ms) | 361,8177 | 525,9485 |
| P95 (ms) | 32,9473 | 290,8719 |
| CV entre médias das séries (%) | 9,5733 | 0,5018 |
| Falhas HTTP | 0 | 0 |

Os resultados são descritivos e restritos às condições experimentais adotadas.

## 10. Rastreabilidade

Commit da implementação utilizada nas medições:

7173c8a2b26e578194d2f2bc7039ab61aec62a90

Implementação equivalente em Symfony:

https://github.com/Bentaurins/clean-symfony-api/tree/tcc-reimplementacao

## 11. Limitações

O experimento considera uma funcionalidade específica, um único ambiente computacional, um usuário virtual e execução sequencial dos frameworks.

A reutilização das mesmas credenciais e a geração determinística do JWT podem limitar a ocorrência de escritas físicas repetidas no banco de dados.

O projeto possui finalidade acadêmica e não constitui uma solução completa de autenticação pronta para produção.

Credenciais privadas e configurações sensíveis não devem ser publicadas.
