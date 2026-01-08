# FUNDS API TEST

This code is a simple example of how parse an external API and save to the database and expose an API that can be filtered and ordered.

### Steps to start the projet
```
# Install dependencies
$ composer install

# Start database
$ docker compose build
$ docker compose up -d

# Migrate and seed database
$ php bin/console doctrine:database:create
$ php bin/console doctrine:migrations:migrate
$ php bin/console doctrine:fixtures:load

# Run command to save the items from the External API to local database
$ php bin/console app:sync-funds

# Start web-api using symfony command
$ symfony server:start
```

### API Documentation
GET /api/funds

#### Sorting options
_?sort_by=[FIELD]&sort_order=ASC|DESC_

Fields Allowed: last_price, last_price_date, ongoing_charge, rating_analyst

Example: /api/funds?sort_by=last_price

#### Filter options
Fields Allowed: currency, rating_analyst

Example: /api/funds?currency=GBP

#### Pagination options
/api/funds?page=1&limit=100