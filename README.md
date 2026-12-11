# CDD

Sistema da FFLCH-USP em Laravel, seguindo o padrão do
[tutorial Laravel da FFLCH](https://fflch.github.io/tutorial/laravel.html)
(`uspdev/starter-ng`, com `uspdev/laravel-usp-theme` e `uspdev/senhaunica-socialite`).

## Desenvolvimento

No `/etc/hosts` adicione `127.0.0.1 auth.local` (senhaunica-faker).

    cp .env.example .env
    docker compose up --build -d
    docker exec -it cdd composer install
    docker exec -it cdd php artisan key:generate
    docker exec -it cdd php artisan migrate

Serviços:

- Sistema: http://127.0.0.1:8000
- phpMyAdmin: http://127.0.0.1:8081
- Senha única fake: http://auth.local:3141
- Mailpit: http://localhost:8025

Para rodar o sistema na porta 8000 com o login fake, ajuste `APP_URL=http://localhost:8000` no `.env`.

## Imagem Docker

A cada tag publicada, o GitHub Actions gera a imagem
`ghcr.io/fflch/cdd:<tag>`:

    git tag 1.0.0
    git push origin 1.0.0
