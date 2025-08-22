# 📺 Bids – Plataforma de Jogos e Lances

O **Bids** é uma aplicação  que  combina **Laravel (PHP)** no backend, **React Native (Expo)** no frontend e **PostgreSQL** como banco de dados.  
A plataforma foi desenvolvida para permitir que usuários assistam **jogos, lances e transmissões ao vivo**, usando a api do Jitsu para transmiçoes ao vivo .

---

## Tecnologias Utilizadas
- **Backend:** [Laravel](https://laravel.com/) (PHP)
- **Frontend Mobile:** [React Native](https://reactnative.dev/) com [Expo](https://expo.dev/)
- **Banco de Dados:** [PostgreSQL](https://www.postgresql.org/)
- **Autenticação:** JWT / Laravel Sanctum (dependendo da configuração do Auth)
- **Gerenciamento de dependências:**
  - Composer (PHP)
  - NPM (JavaScript/TypeScript)

---

## 📂 Estrutura do Projeto

bids/
├── bids-backend/ # Backend em Laravel
└── bids-app/ # Aplicativo mobile em React Native (Expo)


## Pré-requisitos
Antes de rodar o projeto, certifique-se de ter instalado:
- [PHP 8+](https://www.php.net/)
- [Composer](https://getcomposer.org/)
- [PostgreSQL](https://www.postgresql.org/download/)
- [Node.js 18+](https://nodejs.org/)
- [Expo CLI](https://docs.expo.dev/get-started/installation/)

---

## Como Rodar o Projeto

### 1. Backend (Laravel)
1. Acesse a pasta do backend:
   ```bash
   cd bids-backend


2.Instale as dependências do Laravel:

composer install



### 3. Configure o arquivo .env com suas credenciais do PostgreSQL:

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=bids
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha

### 4. Rode as migrations:

php artisan migrate

### 5. Inicie o servidor:

php artisan serve --host=0.0.0.0 --port=8000

O backend estará disponível em: http://localhost:8000


### 6. Acesse a pasta do app:

cd bids-app


 ### 7. Instale as dependências do projeto:

  npm install


 ### 8. Inicie o servidor Expo:

npx expo start


 ### 9. Abra o app no Expo Go (Android/iOS) ou rode em emuladores.

Funcionalidades Principais

Autenticação de usuários (login, registro, perfil)

Assistir transmissões e lances esportivos

Painel do usuário (Dashboard moderno e intuitivo)

Integração com PostgreSQL para armazenamento de dados



Próximos Passos

 Sistema de notificações push

 Comentários e curtidas em transmissões

Dashboard para organizadores e times


Integração com Câmeras (Futuro)

O projeto Bids também nasceu com a proposta de permitir a integração de câmeras de segurança para gravação e transmissão automática dos jogos.
Dentro do aplicativo, existe a funcionalidade de cadastrar câmeras vinculadas às transmissões, mas, devido a desafios técnicos, essa parte ainda não foi finalizada.

Essa é uma das melhorias futuras planejadas, que permitirá:

Gravar e salvar jogos automaticamente

Assistir lances captados por câmeras externas em tempo real

Aumentar a segurança e confiabilidade das transmissões

Desenvolvedor

Projeto desenvolvido por Jonathan como parte de estudos e evolução em Laravel + React Native + PostgreSQL.
