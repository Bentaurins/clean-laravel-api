# Clean Laravel API

Implementação de uma API REST de autenticação de usuários utilizando Laravel, desenvolvida como parte de um Trabalho de Conclusão de Curso (TCC) em Ciência da Computação da Universidade Federal da Paraíba (UFPB).

## 1. Objetivo

Este projeto implementa uma aplicação de referência em Laravel para comparação com uma implementação equivalente desenvolvida em Symfony.

A pesquisa, intitulada **Evolução dos frameworks PHP**, analisa aspectos arquiteturais, organização do código, persistência de dados, autenticação, testes automatizados e métricas quantitativas.

## 2. Tecnologias utilizadas

- PHP 8.2.4
- Laravel 12.70.1
- MongoDB
- MongoDB Laravel Integration 5.11.0
- Firebase PHP-JWT 7.2.1
- PHPUnit
- Composer

## 3. Funcionalidades

A aplicação disponibiliza uma API REST para autenticação de usuários.

**Endpoint:** `POST /api/login`

Exemplo de requisição:

```json
{
  "email": "usuario@exemplo.com",
  "password": "123456"
}
```

Quando as credenciais são válidas, a aplicação retorna um token JWT no campo `accessToken`.

A implementação contempla validação dos dados de entrada, verificação de senhas, consulta ao MongoDB e tratamento de credenciais incorretas ou usuários não cadastrados.

## 4. Estrutura do projeto

| Componente | Responsabilidade |
|---|---|
| `routes/api.php` | Definição da rota de autenticação |
| Controlador de login | Processamento das requisições |
| Modelo `User` | Representação e persistência dos usuários |
| `config/` | Configurações do Laravel |
| `tests/Feature/LoginTest.php` | Testes automatizados da autenticação |
| `composer.json` | Gerenciamento das dependências |

## 5. Requisitos

- PHP compatível com as dependências do projeto
- Composer
- MongoDB
- Extensão MongoDB para PHP
- Extensões PHP exigidas pelo Laravel

## 6. Instalação

Clone o repositório:

```bash
git clone https://github.com/Bentaurins/clean-laravel-api.git
```

Acesse a pasta do projeto:

```bash
cd clean-laravel-api
```

Instale as dependências:

```bash
composer install
```

Crie o arquivo de ambiente a partir do exemplo:

```powershell
Copy-Item .env.example .env
```

Configure a conexão com o MongoDB e as variáveis de autenticação conforme os arquivos de configuração do projeto.

Exemplo ilustrativo, sujeito à configuração efetivamente utilizada:

```dotenv
APP_ENV=local
APP_DEBUG=true
DB_CONNECTION=mongodb
DB_URI=mongodb://127.0.0.1:27017
DB_DATABASE=laravel
JWT_SECRET=substitua-por-uma-chave-local
```

Gere a chave da aplicação:

```bash
php artisan key:generate
```

Inicie o servidor:

```bash
php artisan serve
```

Para realizar uma autenticação bem-sucedida, é necessário cadastrar previamente um usuário no banco de dados.

## 7. Testes automatizados

Para executar os testes de autenticação:

```bash
php artisan test --filter=LoginTest
```

Para executar todos os testes:

```bash
php artisan test
```

Resultados obtidos na implementação analisada:

| Indicador | Resultado |
|---|---:|
| Testes específicos de autenticação | 7 |
| Asserções de autenticação | 15 |
| Testes da suíte completa | 9 |
| Asserções da suíte completa | 17 |

A suíte completa foi executada novamente após a inclusão do teste de autenticação com usuário não cadastrado, apresentando o resultado de 9 testes aprovados e 17 asserções.

## 8. Métricas de código

As métricas foram obtidas com a ferramenta `cloc`, considerando os arquivos selecionados para análise.

| Indicador | Resultado |
|---|---:|
| Linhas efetivas de código funcional | 70 |
| Linhas efetivas de código de testes | 112 |
| Total de linhas efetivas analisadas | 182 |

As métricas representam a versão analisada no TCC. Alterações posteriores no código exigem uma nova medição.

## 9. Relação com o TCC

O projeto integra uma análise comparativa entre Laravel e Symfony, considerando 14 critérios definidos na metodologia.

Os dois repositórios estão disponíveis para consulta:

**Laravel:** https://github.com/Bentaurins/clean-laravel-api

**Symfony:** https://github.com/Bentaurins/clean-symfony-api

O objetivo é identificar diferenças na implementação de uma funcionalidade equivalente, sem pressupor a superioridade geral de um framework.

## 10. Observações

Este projeto possui finalidade acadêmica e experimental, não representando uma solução de autenticação pronta para produção.

As credenciais privadas e chaves secretas devem permanecer fora do repositório público. A reprodução dos testes depende da configuração adequada do ambiente e das dependências necessárias.