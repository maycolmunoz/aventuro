# Database schema

Core tables of Aventuro, generated from the migrations in
`backend/database/migrations`. Framework tables (`sessions`, `cache`, `jobs`,
password resets and Spatie permissions) are omitted.

```mermaid
erDiagram
    USERS {
        bigint id PK
        varchar name
        varchar email UK
        varchar phone
        varchar address
        timestamp email_verified_at
        varchar password
        timestamp deleted_at
        varchar remember_token
        timestamp created_at
        timestamp updated_at
    }
    CATEGORIES {
        bigint id PK
        varchar name
        varchar description
    }
    PACKAGES {
        bigint id PK
        bigint category_id FK
        varchar title
        text description
        varchar slug UK
        varchar image
        decimal price
        char country_code
        int duration
        timestamp created_at
        timestamp updated_at
    }
    ITEMS {
        bigint id PK
        bigint package_id FK
        varchar name
    }
    OFFERS {
        bigint id PK
        bigint package_id FK
        tinyint discount
        date start_date
        date end_date
        timestamp created_at
        timestamp updated_at
    }
    BOOKINGS {
        bigint id PK
        bigint user_id FK
        bigint package_id FK
        date travel_date
        varchar phone
        varchar address
        int quantity
        decimal total
        enum status
        timestamp created_at
        timestamp updated_at
    }

    CATEGORIES ||--o{ PACKAGES : groups
    PACKAGES ||--o{ ITEMS : includes
    PACKAGES ||--o| OFFERS : discounts
    USERS ||--o{ BOOKINGS : places
    PACKAGES ||--o{ BOOKINGS : booked_in
```

## Constraints

- `users.email` is unique. Users are soft deleted (`deleted_at`), so their
  email stays reserved and their bookings survive.
- `packages.slug` is unique. `country_code` is a required ISO 3166-1 alpha-2
  code; the specific place belongs in the title or description.
- `packages.price` and `bookings.total` are `decimal(10,2)`; the application
  stores and exposes whole currency units.
- `offers.discount` is a percentage between 5 and 100. Offers apply through
  the end of `end_date`. `offers.package_id` is unique, so each package has at
  most one offer.
- `bookings.status` is `Pending`, `Payed` or `Cancelled` and defaults to
  `Pending`.
- `bookings.package_id` restricts deletes: a package with bookings cannot be
  removed, while `items` and `offers` still cascade with their package.
  Deleting a category cascades to its packages, but fails if any of those
  packages has bookings. Deleting a user (a hard delete; users are soft
  deleted in practice) cascades to their bookings.
- `packages.price` and `bookings.status` have indexes.
