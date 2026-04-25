# guitar-setup-tracker - Tasks

## Phase 1: Authentication Setup

- [ ] Install Laravel Breeze (Blade stack)
  ```bash
  composer require laravel/breeze --dev
  php artisan breeze:install blade
  ```
- [ ] Verify auth pages work (register, login, logout)
- [ ] Run migrations

## Phase 2: Database

- [ ] Create guitars migration
- [ ] Create setups migration
- [ ] Run migrations

## Phase 3: Models & Relationships

- [ ] Create Guitar model with fillable, casts, relationships
- [ ] Create Setup model with fillable, casts, relationships
- [ ] Add `user()` relationship to User model
- [ ] Add `guitars()` relationship to User model

## Phase 4: Controllers

- [ ] Generate GuitarController
  ```bash
  php artisan make:controller GuitarController --resource
  ```
- [ ] Generate SetupController
  ```bash
  php artisan make:controller SetupController
  ```
- [ ] Implement GuitarController methods
  - index, create, store, show, edit, update, destroy
- [ ] Implement SetupController methods
  - create, store, show, destroy

## Phase 5: Routes

- [ ] Add guitar resource routes
- [ ] Add setup nested routes under guitars
- [ ] Add auth middleware to all routes

## Phase 6: Blade Templates

- [ ] Create layout (layouts/app.blade.php)
- [ ] Create guitars/index
- [ ] Create guitars/create
- [ ] Create guitars/show
- [ ] Create guitars/edit
- [ ] Create setups/create
- [ ] Create setups/show

## Phase 7: Authorization

- [ ] Create GuitarPolicy
  ```bash
  php artisan make:policy GuitarPolicy --model=Guitar
  ```
- [ ] Create SetupPolicy
  ```bash
  php artisan make:policy SetupPolicy --model=Setup
  ```
- [ ] Register policies in AuthServiceProvider
- [ ] Add policy checks to controllers

## Phase 8: Photo Upload (Nice to Have)

- [ ] Add photo upload field to guitar form
- [ ] Create storage link
- [ ] Handle file upload in controller
- [ ] Display photo in views

## Testing Notes

- [ ] Basic feature tests for guitar CRUD
- [ ] Basic feature tests for setup CRUD
- [ ] Test ownership authorization