# AI Project Guide:

## Stack and Versions

### Backend
- PHP: `^8.2`
- Laravel Framework: `^12.0`
- Filament: `^4.0`
- Laravel Octane: `^2.12`
- Laravel Tinker: `^2.10.1`

### Frontend / Build
- Node package type: `module`
- Vite: `^7.0.7`
- Tailwind CSS: `^4.1.17`
- `@tailwindcss/vite`: `^4.1.17`
- PostCSS: `^8.5.6`
- Autoprefixer: `^10.4.22`
- Axios: `^1.11.0`

### Dev Tools
- PHPUnit: `^11.5.3`
- Laravel Pint: `^1.24`
- Collision: `^8.6`

## Coding Style and Naming

### General Style
- Follow PSR-12 style for PHP code.
- Use 4 spaces for indentation (`.editorconfig`).
- Use UTF-8 and LF line endings.
- Keep one class per file.
- Prefer short, clear methods and early returns for guard clauses.

### Naming Conventions
- Classes: `StudlyCase` (example: `DonationServiceProvider`).
- Methods and variables: `camelCase`.
- Config keys, DB columns, and route names: `snake_case`.
- Migration files: Laravel timestamp format + snake case description.
- Module namespace: `Modules\\<ModuleName>\\...`.
- Filament resources/pages/widgets: keep module prefix in class names when helpful to avoid collisions (example: `DonationCampaignResource`).

### Filament Structure
- Resources: `Filament/Resources`
- Pages: `Filament/Pages`
- Widgets: `Filament/Widgets`
- Keep business logic in `Services/` or dedicated domain classes, not inside Filament UI classes.

## Important Folders

### `app/`
- Core application layer (providers, base models, app-level Filament pages, shared services).
- Key files:
  - `app/Providers/Filament/AdminPanelProvider.php`
  - `app/Services/ModuleService.php`

### `Modules/`
- Main modular domain architecture.
- Each module is self-contained and usually includes:
  - `Database/` (Migrations, Seeders)
  - `Models/`
  - `Filament/` (Resources, Pages, Widgets)
  - `Routes/`
  - `Services/`
  - `resources/` or `Resources/views` (views/assets, depending on module history)
  - `<ModuleName>ServiceProvider.php`

### `src/`
- Currently not used in this repository.
- Reserve `src/` for external package-style plugins if needed.
- If used later, keep PSR-4 mapping explicit in `composer.json`.

## Rules (Priority: New Plugin/Module Creation)

### 1) Module Skeleton
- Create module directory under `Modules/<ModuleName>`.
- Create at minimum:
  - `<ModuleName>ServiceProvider.php`
  - `Models/`
  - `Database/Migrations/`
  - `Filament/Resources/` (and `Pages/` if needed)
  - `Routes/web.php` (if module has public or web routes)
  - `Services/` (for integrations/business logic)

### 2) Namespace and Autoload
- Use namespace root: `Modules\\<ModuleName>\\`.
- Add PSR-4 mapping in root `composer.json`:
  - `"Modules\\<ModuleName>\\": "Modules/<ModuleName>/"`
- Run `composer dump-autoload` after adding mapping.

### 3) Register Service Provider
- Add provider to `bootstrap/providers.php`:
  - `Modules\<ModuleName>\<ModuleName>ServiceProvider::class`
- In provider:
  - Load migrations with `loadMigrationsFrom(...)`
  - Load views with `loadViewsFrom(...)` when needed
  - Register routes via dedicated `registerRoutes()` method
  - Register bindings/services in `register()`

### 4) Register Filament Discovery
- Add module resource/page discovery in:
  - `app/Providers/Filament/AdminPanelProvider.php`
- Required pattern:
  - `->discoverResources(in: base_path('Modules/<ModuleName>/Filament/Resources'), for: 'Modules\<ModuleName>\Filament\Resources')`
  - `->discoverPages(in: base_path('Modules/<ModuleName>/Filament/Pages'), for: 'Modules\<ModuleName>\Filament\Pages')`

### 5) Routes and URL Naming
- Put module routes in `Modules/<ModuleName>/Routes/`.
- Use route name prefix per module (example: `midtrans.*`, `donation.*`).
- Keep public route URIs scoped by module prefix to avoid collisions.

### 6) Data and DB Rules
- Keep tables module-prefixed when possible to avoid naming conflicts.
- Migrations must be reversible (`down()` implemented correctly).
- Never change old migration behavior destructively for released modules; add new migrations instead.

### 7) Integration and Secrets
- Store external credentials in `.env` + config file under module `Config/`.
- Never hardcode secrets in controller/service/resource classes.
- Wrap third-party API calls inside `Services/`.

### 8) Backward Compatibility
- Do not break existing route names, Livewire aliases, or resource slugs without migration/redirect strategy.
- If renaming Livewire components, keep backward-compatible aliases when feasible.

### 9) Testing and Verification
- Minimum checks after adding/updating module:
  - `composer dump-autoload`
  - `php artisan test`
  - `php artisan route:list` (verify module routes)
  - Open Filament panel and ensure resources/pages are discoverable.

### 10) Pull Request Checklist
- [ ] PSR-4 mapping added in `composer.json`
- [ ] Provider added in `bootstrap/providers.php`
- [ ] Filament discovery added in `AdminPanelProvider`
- [ ] Migrations and models are namespaced correctly
- [ ] Routes are module-prefixed and named consistently
- [ ] Secrets moved to config/env
- [ ] No duplicated class names causing cross-module collisions
