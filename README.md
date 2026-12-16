# EstateConnect Laravel

A real estate backend integration and management platform designed for the UAE property market. Built with Laravel, EstateConnect focuses on secure REST APIs, reliable third-party integrations, asynchronous processing and production-ready backend engineering practices.

![PHP](https://img.shields.io/badge/PHP-8.5-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?logo=mysql&logoColor=white)
![Status](https://img.shields.io/badge/Status-In%20Development-orange)

## Overview

EstateConnect aims to centralize property listings, agent assignments, client records, incoming leads and reservation payments. It is a portfolio engineering project inspired by the operational needs of real estate companies in Abu Dhabi and Dubai.

The project builds on an earlier plain-PHP implementation, applying Laravel's framework capabilities to backend integration, reliability, security and maintainability.

## Development roadmap

### Phase 1 — Laravel foundations

- [x] Laravel project setup and configuration
- [x] API routing and versioning (`/api/v1`)
- [x] Resource controllers and demonstration endpoints
- [x] MySQL database connection
- [x] Default database migrations
- [ ] Property, agent, client and lead migrations
- [ ] Eloquent models and relationships
- [ ] Persistent CRUD operations, filtering and pagination
- [ ] Form Requests and API Resources

### Phase 2 — Security and API engineering

- [ ] Sanctum authentication and token management
- [ ] Role-based authorization and policies
- [ ] API rate limiting and security middleware
- [ ] Consistent exception handling
- [ ] PHPUnit unit and feature tests
- [ ] OpenAPI documentation and Postman collection

### Phase 3 — Integrations and reliability

- [ ] External property provider integrations
- [ ] DTOs, adapters and data mapping
- [ ] HMAC-signed webhook verification
- [ ] Durable webhook storage and idempotent processing
- [ ] Queue workers, retries, exponential backoff and failed jobs
- [ ] Reservation payment initiation and server-side verification
- [ ] Payment reconciliation fundamentals
- [ ] Redis caching, queues and scheduled tasks

### Phase 4 — Production engineering

- [ ] Database indexing, query optimization and performance profiling
- [ ] Docker and Docker Compose
- [ ] Linux deployment with Nginx and PHP-FPM
- [ ] HTTPS and persistent worker configuration
- [ ] GitHub Actions CI/CD and rollback fundamentals
- [ ] Horizontal scaling and load balancing demonstration
- [ ] Structured logging, health checks and monitoring
- [ ] Production troubleshooting exercises

## Technology stack

| Area | Technology | Status |
| --- | --- | --- |
| Backend | PHP 8.5, Laravel 13 | In use |
| Database | MySQL | Connected |
| ORM | Eloquent | Planned implementation |
| Authentication | Laravel Sanctum | Installed; authentication implementation pending |
| Integrations | Laravel HTTP Client | Planned |
| Cache and queues | Redis, Laravel Queues | Planned |
| Testing | PHPUnit, Postman | Manual API testing in use; automated suite planned |
| Infrastructure | Docker, Linux, Nginx, PHP-FPM | Planned |
| CI/CD | GitHub Actions | Planned |

## Target architecture

```mermaid
flowchart TD
    Client[Web and mobile clients] --> Nginx[Nginx reverse proxy / load balancer]
    Nginx --> App[Laravel API / PHP-FPM]
    App --> DB[(MySQL)]
    App --> Redis[(Redis cache and queues)]
    Redis --> Worker[Laravel queue workers]
    Worker --> DB
    App --> Providers[External property and payment providers]
    Worker --> Providers
    Providers -->|Webhooks| Nginx
    App -.-> Monitoring[Logging and monitoring]
    Worker -.-> Monitoring
```

This diagram represents the intended architecture, not the currently deployed infrastructure.

## Getting started

### Prerequisites

- PHP compatible with the project's `composer.json` (developed using PHP 8.5)
- Composer
- MySQL
- Git
- Postman or another HTTP client (optional)

### Installation

```bash
git clone https://github.com/mutebinuhu/estateconnect-laravel.git
cd estateconnect-laravel
composer install
cp .env.example .env
php artisan key:generate
```

Create a dedicated MySQL database:

```sql
CREATE DATABASE estateconnect_laravel
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

Configure your local `.env` file with your own database credentials:

```dotenv
APP_NAME=EstateConnect
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=estateconnect_laravel
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

For MAMP installations, the MySQL port may be `8889` instead of `3306`.

```bash
php artisan config:clear
php artisan migrate
php artisan serve
```

The development API is available at `http://127.0.0.1:8000/api/v1`.

## API endpoints

The following property routes are currently registered as demonstration endpoints. They do not yet persist or retrieve property records from MySQL.

| Method | Endpoint | Purpose |
| --- | --- | --- |
| GET | `/api/v1/properties` | List properties |
| GET | `/api/v1/properties/{property}` | Retrieve a property |
| POST | `/api/v1/properties` | Create a property |
| PUT / PATCH | `/api/v1/properties/{property}` | Update a property |
| DELETE | `/api/v1/properties/{property}` | Delete a property |

Example request:

```bash
curl -X POST http://127.0.0.1:8000/api/v1/properties \
  -H 'Accept: application/json' \
  -H 'Content-Type: application/json' \
  -d '{"title":"Apartment in Al Reem Island","price":850000}'
```

Inspect registered routes:

```bash
php artisan route:list --path=api/v1
```

## Testing

API routes are currently tested manually using Postman. Automated coverage will be expanded throughout development.

Run the available Laravel test suite:

```bash
php artisan test
```

Use an isolated testing database for database-backed tests. Never run destructive database commands against production data.

## Engineering principles

- Separation of concerns and thin controllers
- Dependency injection and maintainable service architecture
- Explicit validation and secure defaults
- Idempotency and reliable asynchronous processing
- Automated testing and reproducible deployments
- Performance measurement and operational visibility

These principles guide the ongoing implementation; they are not a claim of completed production readiness.

## Security

Never commit `.env` files, API credentials, payment secrets or real customer data. Use sandbox or mock payment providers during development. Production deployments must disable debug mode and use appropriate authentication, authorization and HTTPS.

## Project status

**Under active development.**Features and documentation will be updated as implementation and testing progress.

## Author

**Mutebi Nuhu** — Software Developer focused on backend engineering, API integrations and automation.

GitHub: [@mutebinuhu](https://github.com/mutebinuhu)
