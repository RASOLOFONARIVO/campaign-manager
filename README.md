# Campaign Manager

## Installation

## Backend
1. `composer install`
2. `cp .env.example .env`
3. `php artisan key:generate`
4. `php artisan migrate --seed`
5. `php artisan serve`

## Frontend
1. `npm install`

## Lancer la queue (optionnel)
`php artisan queue:work`

## Endpoints API
- `POST /api/webhooks/whatsapp`
 ```json
{
  "campaign_message_id": 3,
  "status": "delivered"
}
```

## Choix techniques

- Laravel 11/12, Sanctum, SQLite, Vue 3 (Composition API)
- Queue: sync/database
- Database: SQLite

## Architecture

- Backend: Laravel (API REST)
- Frontend: Vue.js (SPA)


## Login
email: admin@example.com
mot de passe: admin

## Lancement Job
`php artisan queue:listen`

## Base url
http://localhost:8000

