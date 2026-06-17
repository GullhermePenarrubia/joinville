# Passaporte.io

MVP da plataforma **Passaporte.io** — sistema de descoberta de eventos, inscrições seguras e geração de passaportes digitais (ingressos alfanuméricos).

Projeto desenvolvido conforme a **Aula 18 — Programação Web III** (Atividade Prática Avaliativa).

## Stack

| Tecnologia | Versão |
|---|---|
| PHP | 8.4+ |
| Laravel | 13.x |
| Tailwind CSS | 4.x |
| DaisyUI | 5.x |
| Banco de Dados | SQLite (padrão) ou MySQL/PostgreSQL |
| Node.js | 18+ |

## Funcionalidades

- **Portal público**: vitrine de eventos com filtro por categoria
- **Autenticação**: cadastro com perfil Participante ou Organizador, login e logout
- **Backoffice do organizador**: CRUD de eventos com upload de banner
- **Motor de inscrições**: inscrição, geração de ticket code, histórico e cancelamento
- **ACL**: isolamento de rotas por perfil (403 para acessos indevidos)
- **Regras de negócio**: data retroativa, limite de 2MB no banner, lotação, unicidade de inscrição

## Requisitos de Ambiente

- PHP >= 8.4 com extensões: `pdo`, `sqlite3` (ou driver MySQL/PostgreSQL), `mbstring`, `openssl`, `fileinfo`
- Composer 2.x
- Node.js >= 18 e npm
- Extensão `gd` ou `imagick` (recomendado para manipulação de imagens)

## Instalação

```bash
# 1. Clonar o repositório
git clone https://github.com/SEU_USUARIO/passaporte-io.git
cd passaporte-io

# 2. Instalar dependências PHP
composer install

# 3. Configurar ambiente
cp .env.example .env
php artisan key:generate

# 4. Instalar dependências front-end e compilar assets
npm install
npm run build

# 5. Criar banco e popular dados iniciais
php artisan migrate:fresh --seed

# 6. Link simbólico para uploads (banners)
php artisan storage:link

# 7. Iniciar servidor
php artisan serve
```

Acesse: **http://localhost:8000**

### Usando MySQL (opcional)

No arquivo `.env`, configure:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=passaporte_io
DB_USERNAME=root
DB_PASSWORD=
```

Em seguida execute `php artisan migrate:fresh --seed`.

## Credenciais de Teste

| Perfil | E-mail | Senha |
|---|---|---|
| Organizador | `organizador@passaporte.io` | `senha123` |
| Participante | `participante@passaporte.io` | `senha123` |

## Rotas Principais

| Rota | Descrição | Acesso |
|---|---|---|
| `/` | Vitrine de eventos | Público |
| `/eventos/{id}` | Detalhes do evento | Público |
| `/cadastro` | Registro de conta | Visitante |
| `/login` | Autenticação | Visitante |
| `/admin/eventos` | Painel do organizador | Organizador |
| `/minhas-inscricoes` | Histórico de ingressos | Participante |

## Estrutura do Banco

- `users` — usuários com campo `role` (`participant` | `organizer`)
- `categories` — categorias de eventos (seed: Tecnologia, Música, Negócios)
- `events` — eventos vinculados ao organizador (`user_id`) e categoria
- `event_user` — tabela pivô de inscrições com `ticket_code` e `status`

## Arquitetura de Segurança

- Middleware `organizer` e `participant` para isolamento de perfil
- `EventPolicy` para proteção de propriedade (RN09)
- Senhas com hash bcrypt nativo do Laravel (RNF03)
- CSRF em todas as requisições POST/PUT/DELETE (RNF07)
- Upload de banners com nome ofuscado (UUID) em `storage/app/public/banners` (RNF08/RNF09)
- Eager loading na vitrine (`with(['category', 'organizer'])`) — mitigação N+1 (RNF04/RNF05)

## Desenvolvimento

```bash
# Servidor + Vite em modo dev
composer dev

# Ou separadamente:
php artisan serve
npm run dev
```

## Licença

Projeto acadêmico — Programação Web III.
