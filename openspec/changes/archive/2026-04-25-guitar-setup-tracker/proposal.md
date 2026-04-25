# guitar-setup-tracker - Proposal

## Summary

A personal guitar setup tracking application to track measurements (action, neck relief, pickup height), maintenance history, and general observations for guitars in a personal collection.

## Scope

### In Scope
- User authentication (Laravel Breeze)
- Guitar management (CRUD - create, read, update, delete)
- Setup records with before/after measurements
- Track work done and observations

### Out of Scope
- Multi-user features beyond basic auth
- Photo attachments beyond single guitar photo
- Export/import functionality

## Data Model

### users
Standard Laravel users table: id, name, email, password, timestamps

### guitars
| Column | Type | Notes |
|--------|------|-------|
| id | bigInt | Primary key |
| user_id | bigInt | FK → users |
| brand | string | |
| model | string | |
| year | integer | nullable |
| serial_number | string | nullable |
| type | enum | electric, acoustic, bass |
| preferred_unit | enum | imperial, metric |
| color | string | nullable |
| pickups | string | nullable |
| bridge_type | string | nullable |
| photo_path | string | nullable |
| notes | text | nullable |
| timestamps | | |

### setups
| Column | Type | Notes |
|--------|------|-------|
| id | bigInt | Primary key |
| guitar_id | bigInt | FK → guitars |
| user_id | bigInt | FK → users |
| date | date | |
| measurements_before | json | Flexible key/value pairs |
| measurements_after | json | Flexible key/value pairs |
| work_done | text | nullable |
| notes | text | nullable |
| timestamps | | |

## Priority

### Must Have
- User authentication
- Guitar CRUD
- Setup records with measurements

### Nice to Have
- Photo upload for guitars
- Unit conversion display