# CDD — pacote de execução

Cópia enxuta do sistema **CDD — Gestão da Classificação Decimal de Dewey**
(Biblioteca Florestan Fernandes — FFLCH/USP), contendo apenas o necessário para
executar a aplicação em produção ou em desenvolvimento local.

O projeto original (documentação de processo, testes, evidências, CI e artefatos
legados) permanece na pasta `CDD/`, fora deste pacote.

## Conteúdo

```text
app/            código da aplicação (controllers, models, services, middleware)
bootstrap/      bootstrap do Laravel (cache vazio, pronto para regenerar)
config/         configuração da aplicação
database/       migrations e seeders (permissões)
public/         front controller, assets compilados e assets do tema USP
resources/      views Blade e fontes de CSS/JS
routes/         rotas web e de console
storage/        esqueleto de armazenamento (logs, cache, sessões, views)
artisan
composer.json / composer.lock
package.json / package-lock.json / vite.config.js
Dockerfile / docker-compose.yml
.env.example
```

O `vendor/` já vem instalado **somente com as dependências de produção**
(`composer install --no-dev`). `node_modules/`, logs, sessões, caches compilados
e dumps não são incluídos.

## Requisitos

- Docker + Docker Compose (caminho recomendado), ou
- PHP 8.4+, Composer 2, MariaDB 11 e, opcionalmente, Node.js 20+ para recompilar
  os assets.

## Desenvolvimento local (Docker)

```bash
cp .env.example .env

# Gere a chave e cole o valor em APP_KEY= no .env.
# (o container roda como www-data e não consegue alterar o .env do host)
docker compose run --rm app php artisan key:generate --show

docker compose up -d --build
docker compose exec app php artisan migrate
```

Acesse <http://localhost:8000>.

> Se preferir gerar a chave no host (PHP 8.4+ disponível): `php artisan key:generate`.

O `vendor/` de produção já está incluído neste pacote. Se alterar o
`composer.lock`, atualize as dependências:

```bash
composer install --no-dev --optimize-autoloader
# ou, usando o container:
docker compose run --rm app composer install --no-dev --optimize-autoloader
docker compose up -d --build
```

### Login local (Senha Única falsa)

1. Acrescente `127.0.0.1 auth.local` ao `/etc/hosts`.
2. No `.env`, preencha:

   ```dotenv
   SENHAUNICA_KEY=faker
   SENHAUNICA_SECRET=faker
   SENHAUNICA_CALLBACK_ID=1
   SENHAUNICA_ADMINS=<seu codpes>
   SENHAUNICA_DEV=http://auth.local:3141/wsusuario/oauth
   ```

3. O serviço `senhaunica-faker` já sobe em <http://auth.local:3141>.
4. Clique em **Entrar**.

### Permissões iniciais

```bash
docker compose exec app php artisan db:seed
```

Cria apenas as permissões do Spatie (`admin`, `boss`, `manager`, `poweruser`,
`user`). O acesso administrativo é definido por `SENHAUNICA_ADMINS` (codpes) e/ou
pelo campo `nivel` do usuário. Não há usuário padrão nem dados fictícios neste
pacote.

## Produção (Docker)

```bash
docker build -t cdd:latest .
docker run -d --name cdd \
  -p 80:80 \
  -e APP_ENV=production \
  -e APP_DEBUG=false \
  -e APP_KEY='base64:...' \
  -e APP_URL='https://cdd.exemplo.usp.br' \
  -e DB_CONNECTION=mariadb \
  -e DB_HOST='<host>' \
  -e DB_PORT=3306 \
  -e DB_DATABASE='<banco>' \
  -e DB_USERNAME='<usuario>' \
  -e DB_PASSWORD='<senha>' \
  -e SENHAUNICA_KEY='<chave>' \
  -e SENHAUNICA_SECRET='<segredo>' \
  -e SENHAUNICA_CALLBACK_ID='<id>' \
  -e SENHAUNICA_ADMINS='<codpes>' \
  -v cdd-storage:/var/www/html/storage \
  cdd:latest
```

Depois do primeiro start, aplique o schema e otimize os caches:

```bash
docker exec cdd php artisan migrate --force
docker exec cdd php artisan optimize
```

Recomendações:

- Gere `APP_KEY` com `php artisan key:generate --show` antes do deploy.
- Persista `storage/` (logs, sessões e cache) em volume ou disco dedicado.
- Sirva somente `public/` como raiz do site (o Dockerfile já aponta o Apache
  para `public/`).
- Mantenha `APP_DEBUG=false` e `APP_ENV=production`.
- Configure HTTPS no proxy/load balancer da STI.

## Produção/local sem Docker

```bash
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
php artisan migrate --force
php artisan optimize
```

Aponte o servidor web para `public/`. Os assets já estão compilados em
`public/build/`; para recompilar:

```bash
npm ci
npm run build
```

## O que foi deixado de fora deste pacote

- `tests/`, Dusk, PHPUnit, PHPStan, Pint e configurações de teste.
- `.github/`, `Makefile`, `conformance.sh`, `docs/`, `skills/`, plano AIDF e
  relatórios de processo.
- `.env`/`.env.dusk` reais (segredos), caches (`.phpunit.cache`,
  `bootstrap/cache/*.php`), logs, sessões e views compiladas.
- `node_modules/` e dependências de desenvolvimento do Composer (Pint, PHPUnit,
  Dusk, PHPStan, Faker etc.); o `vendor/` incluído tem apenas produção.
- Assets legados sem referência (`public/assets`, `public/img`, imagens antigas)
  e o dump `cdd_biblio_ff.sql`.
- `database/migrations/backup/` (migrations antigas, não carregadas pelo Laravel),
  `database/database.sqlite`, `database/factories/` e o seeder de dados
  fictícios (`CddSeeder`).

Se precisar importar os dados legados, o dump `cdd_biblio_ff.sql` continua
disponível na pasta original do projeto.

## Observações

- O tema USP (`uspdev/laravel-usp-theme`) e a Senha Única
  (`uspdev/senhaunica-socialite`) carregam parte dos assets por CDN; o servidor
  precisa de saída para a internet.
- A versão efetiva das dependências é a do `composer.lock`.
- Este pacote não contém o repositório Git; se for versioná-lo, revise o
  `.gitignore` antes de remover `public/build/` do controle de versão.
