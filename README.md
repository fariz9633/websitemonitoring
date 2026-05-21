## About Website Monitoring App

This application monitors client websites every 15 minutes and sends email alerts when websites are down.

## Features

- Client website monitoring
- Queue-based monitoring system
- Email notifications
- Laravel Blade frontend
- Redis queue support
- Scheduler automation

## Tech Stack

- Laravel 8
- MySQL
- Redis

### Installation Steps

- git clone <repository-url>
- cd project-folder
- Database setup
    Update .env file:
        DB_CONNECTION=mysql
        DB_HOST=127.0.0.1
        DB_PORT=3306
        DB_DATABASE=wumsoftware
        DB_USERNAME=root
        DB_PASSWORD=
- Redis Installation & Configuration
    Redis is required for Laravel Queue processing.
    Without Redis and queue worker, the monitoring jobs will not work properly.
    Download: https://github.com/tporadowski/redis/releases

    ## Redis Setup Commands
        Start Redis server: redis-server
        Run: redis-cli ping
        Expected output: PONG
    - Laravel Redis Configuration
    Update .env:
        QUEUE_CONNECTION=redis
        CACHE_DRIVER=redis
        SESSION_DRIVER=file

        REDIS_HOST=127.0.0.1
        REDIS_PASSWORD=null
        REDIS_PORT=6379
- Start Laravel Development Server
- Queue Worker Setup
- Scheduler Setup
- Production Cron Setup
- Email Configuration
    Update .env mail settings:
        MAIL_MAILER=smtp
        MAIL_HOST=mailhog
        MAIL_PORT=1025
        MAIL_USERNAME=null
        MAIL_PASSWORD=null
        MAIL_ENCRYPTION=null
        MAIL_FROM_ADDRESS=do-not-reply@example.com
        MAIL_FROM_NAME="Website Monitor"

## Setup Commands

- composer install
- php artisan key:generate
- composer require predis/predis
- php artisan migrate
- php artisan db:seed
- php artisan serve
- php artisan queue:work
- php artisan schedule:work
- * * * * * php /path/to/artisan schedule:run

## Application Features Implemented

- Client email dropdown
- Website listing per client
- Website confirmation popup
- Queue-based monitoring
- Redis integration
- Scheduler automation
- Email alert system
- Monitoring logs
- Scalable architecture

## Monitoring Flow

Scheduler
   ↓
Monitoring Command
   ↓
Dispatch Queue Jobs
   ↓
Redis Queue
   ↓
Queue Worker
   ↓
Website Check
   ↓
Email Alert if Website Down
