# guitar-setup-tracker - Design

## Implementation Approach

### Tech Stack
- Laravel 13 with Blade templates
- SQLite database
- Tailwind CSS for styling
- Basic JavaScript for interactivity (via Vite)

### Authentication
- Laravel Breeze (Blade starter kit) - install without React/Vue
- Standard auth: register, login, logout, password reset

## Database

### Migrations

#### guitars table
```php
Schema::create('guitars', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->string('brand');
    $table->string('model');
    $table->integer('year')->nullable();
    $table->string('serial_number')->nullable();
    $table->enum('type', ['electric', 'acoustic', 'bass']);
    $table->enum('preferred_unit', ['imperial', 'metric'])->default('imperial');
    $table->string('color')->nullable();
    $table->string('pickups')->nullable();
    $table->string('bridge_type')->nullable();
    $table->string('photo_path')->nullable();
    $table->text('notes')->nullable();
    $table->timestamps();
});
```

#### setups table
```php
Schema::create('setups', function (Blueprint $table) {
    $table->id();
    $table->foreignId('guitar_id')->constrained()->cascadeOnDelete();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->date('date');
    $table->json('measurements_before');
    $table->json('measurements_after');
    $table->text('work_done')->nullable();
    $table->text('notes')->nullable();
    $table->timestamps();
});
```

## Models

### Guitar
```php
class Guitar extends Model
{
    protected $fillable = [
        'user_id', 'brand', 'model', 'year', 'serial_number',
        'type', 'preferred_unit', 'color', 'pickups',
        'bridge_type', 'photo_path', 'notes'
    ];
    
    protected $casts = [
        'year' => 'integer',
    ];
    
    public function user(): BelongsTo
    public function setups(): HasMany
}
```

### Setup
```php
class Setup extends Model
{
    protected $fillable = [
        'guitar_id', 'user_id', 'date',
        'measurements_before', 'measurements_after',
        'work_done', 'notes'
    ];
    
    protected $casts = [
        'date' => 'date',
        'measurements_before' => 'array',
        'measurements_after' => 'array',
    ];
    
    public function guitar(): BelongsTo
    public function user(): BelongsTo
}
```

## Routes

### Web Routes
```
GET    /guitars              GuitarController@index   - list user's guitars (auth)
GET    /guitars/create     GuitarController@create - create form (auth)
POST   /guitars            GuitarController@store - save new guitar (auth)
GET    /guitars/{guitar}   GuitarController@show  - view guitar details (auth)
GET    /guitars/{guitar}/edit  GuitarController@edit - edit form (auth)
PUT    /guitars/{guitar}   GuitarController@update - update guitar (auth)
DELETE /guitars/{guitar}   GuitarController@destroy - delete guitar (auth)

GET    /guitars/{guitar}/setups/create  SetupController@create - add setup form (auth)
POST   /guitars/{guitar}/setups      SetupController@store - save setup (auth)
GET    /setups/{setup}    SetupController@show   - view setup details (auth)
DELETE /setups/{setup}   SetupController@destroy - delete setup (auth)
```

### Routes Structure
- All /guitars/* routes require 'auth' middleware (Breeze guard)
- Guitar belongs to user, so edits/deletes should verify ownership

## Controllers

### GuitarController
- `index` - show all guitars for authenticated user
- `create` - show create form
- `store` - save new guitar (assign user_id from auth)
- `show` - show single guitar with setup history
- `edit` - show edit form
- `update` - update guitar (verify ownership)
- `destroy` - delete guitar (verify ownership)

### SetupController
- `create` - show add setup form (prefill guitar_id)
- `store` - save setup (assign user_id from auth)
- `show` - show setup details
- `destroy` - delete setup

## Views (Blade)

### Pages
- `guitars/index.blade.php` - list all guitars (card grid)
- `guitars/create.blade.php` - form to add new guitar
- `guitars/show.blade.php` - guitar detail with setup history timeline
- `guitars/edit.blade.php` - form to edit guitar
- `setups/create.blade.php` - form to add setup (before/after fields)
- `setups/show.blade.php` - setup detail view

### Components (Blade)
- `components/guitar-card.blade.php` - display guitar summary
- `components/measurement-form.blade.php` - input fields for measurements
- `components/setup-timeline.blade.php` - history of setups for a guitar

## Policy/Authorization

Use Laravel policies:
- `GuitarPolicy` - authorize guitar CRUD
- `SetupPolicy` - authorize setup CRUD

Verify ownership before update/delete operations.

## Measurement Fields (Flexible)

Client-side measurement inputs (flexible JSON):
```
action_low_e_12fret
action_high_e_12fret
neck_relief
pickup_neck
pickup_bridge
```

Stored as JSON, converted for display based on guitar.preferred_unit.

## Photo Upload

- Store in storage/app/public/photos/
- Use unique filename: {guitar_id}_{timestamp}.{ext}
- Single photo per guitar
- Nullable - show placeholder if null

## Implementation Order

1. Install Breeze (Blade stack)
2. Create migrations
3. Create models + relationships
4. Create controllers + blade templates
5. Create routes
6. Add policies
7. Photo upload (if time permits)