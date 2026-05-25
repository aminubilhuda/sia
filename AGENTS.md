# SIAKAD — Agent Guide

## Stack
- Laravel 13, PHP 8.3+, MySQL 8.4 (`sia` / root / no password)
- Node.js 22 via Laragon — `node`/`npm` **not** in PATH. Always prepend:
  ```
  $env:Path = "C:\laragon\bin\nodejs\node-v22;" + $env:Path
  ```
- Tailwind CSS v4 via `@tailwindcss/vite` plugin (NO PostCSS, NO `tailwind.config.js`)
- Alpine.js 3 + `@alpinejs/focus`

## Design System (DESIGN.md)
- **Primary**: #F97316 (orange), **Secondary**: #3B82F6, **Tertiary**: #22C55E
- **Fonts**: Fredoka (`font-headline` for headings), Poppins (`font-sans` for body), Roboto Mono (`font-mono`)
- **Custom radius**: `rounded-radius-sm` (6px), `-md` (12px cards/buttons), `-lg` (16px), `-pill` (9999px), `-circle` (50%)
- **Shadows**: `shadow-sm`/`-md`/`-lg`/`-xl`/`-focus` (3px orange ring)
- **Components**: `x-card`, `x-button` (variant=primary|secondary|ghost|destructive, size=sm|md|lg), `x-alert` (type=success|error|warning|info), `x-modal`, `x-chip`, `x-nav-item`
- All token values in `resources/css/app.css` `@theme` block

## Auth
- Custom `AuthController` (no Breeze/Jetstream/Laravel UI)
- Routes: `GET /login` (guest), `POST /login` (guest), `POST /admin/logout` (auth)
- Flash: `session()->flash('success', '...')` — rendered by `layouts/admin.blade.php`

## Routes
- All admin routes under `prefix('admin')->name('admin.')` group, `auth` middleware
- Route names: `admin.{module}.{action}` — always use `route('admin.X.index')` for redirects
- Route `admin.dashboard` — NOT `dashboard` (common mistake)

## RBAC (Spatie Laravel Permission)
- 12 roles: super_admin, admin_sekolah, kepala_sekolah, wakasek_kurikulum, wakasek_kesiswaan, bendahara, guru, wali_kelas, guru_bk, karyawan, orang_tua, siswa
- 75 permissions across 19 modules (format: `{module}.{action}`)
- Assign: `$user->syncRoles($request->role)`
- Seeder: `RolePermissionSeeder` creates all roles + permissions + super_admin user
- Super admin credentials: `admin@siakad.sch.id` / `password`

## Observers
- `AuditObserver` registered on Nilai, RekapNilai, PembayaranSpp, GajiPegawai, Siswa, Pegawai, AbsensiSiswa, AbsensiPegawai, User
- `audit_logs` table is immutable (no updated_at, no update/delete)

## Models
- 29 SIAKAD models + User — all use `$table` property, `$fillable` arrays
- Models with `SoftDeletes`: User, Pegawai, Sekolah
- JSON casts: Kurikulum (`komponen_nilai`, `bobot_nilai`)
- Date casts: TahunPelajaran (`tanggal_mulai`, `tanggal_selesai`), Pegawai (`tanggal_lahir`, `tanggal_bergabung`)

## Patterns
- Controllers in `Admin\` namespace, extend `App\Http\Controllers\Controller`
- Constructor: `$this->middleware('auth')`
- Form Requests: Store/Update per module in `app/Http/Requests/`
- Views in `resources/views/admin/{module}/` (kebab-case directories)
- Views extend `layouts.admin`, use `@section('title', '...')` and `@section('content')`
- Index: paginate(10), with eager-loaded relations
- Redirect: `route('admin.{module}.index')` with flash success
- API routes / Sanctum: none yet

## Laravel Boost
- 5 skills: `laravel-best-practices`, `tailwindcss-development`, `laravel-permission-development`, `laravel-backup`, `deploying-laravel-cloud`
- MCP tools: `database-query`, `database-schema`, `search-docs`, `get-absolute-url`, `browser-logs`
- Always `search-docs` before writing code (returns version-specific docs)
- List/install skills: `php artisan boost:list-skills`, `php artisan boost:add-skill {repo}`

## Commands
```powershell
# Build frontend (node NOT in PATH!)
$env:Path = "C:\laragon\bin\nodejs\node-v22;" + $env:Path
npm run build

# Dev server
php artisan serve --port=8080

# Full dev (concurrent: server + queue + logs + vite)
composer run dev

# Test (uses SQLite :memory:)
php artisan test --compact
php artisan test --compact --filter=testName

# Format PHP (always run after PHP changes)
vendor/bin/pint --dirty --format agent

# Clear all caches (do after route/view changes)
php artisan optimize:clear
```

## Project Files
- **PRD_SIAKAD_v1.0.0.md**: Complete product specification (1192 lines)
- **DESIGN.md**: LearnFlow design system with exact tokens (142 lines)
- **AGENTS.md**: This file

## Implementation Status

### Fase 1 — Master Data (done)
| Module | Controller | Views | Routes |
|---|---|---|---|
| Sekolah | Admin\SekolahController | 4 | admin.sekolah.* |
| Tahun Pelajaran | Admin\TahunPelajaranController | 4 | admin.tahun-pelajaran.* |
| Kurikulum | Admin\KurikulumController | 4 | admin.kurikulum.* |
| Kelas | Admin\KelasController | 4 | admin.kelas.* |
| Mata Pelajaran | Admin\MataPelajaranController | 4 | admin.mata-pelajaran.* |
| Jadwal Pelajaran | Admin\JadwalPelajaranController | 4 | admin.jadwal-pelajaran.* |
| Users | Admin\UserController | 4 | admin.users.* |

### Fase 2 — Data Siswa & Pegawai (done)
| Module | Controller | Views | Routes |
|---|---|---|---|
| Siswa | Admin\SiswaController | 4 + import | admin.siswa.* |
| Orang Tua | Admin\OrangTuaController | 4 | admin.orang-tua.* |
| Pegawai | Admin\PegawaiController | 4 | admin.pegawai.* |
| Ekstrakurikuler | Admin\EkstrakurikulerController | 4 | admin.ekstrakurikuler.* |
| Siswa Ekskul | Admin\SiswaEkskulController | 4 | admin.siswa-ekskul.* |

### Fase 3 — Monitoring & Keuangan (done)
| Module | Controller | Views | Routes |
|---|---|---|---|
| Absensi Siswa | Admin\AbsensiSiswaController | 4 | admin.absensi-siswa.* |
| Absensi Pegawai | Admin\AbsensiPegawaiController | 4 | admin.absensi-pegawai.* |
| Nilai | Admin\NilaiController | 4 | admin.nilai.* |
| Rekap Nilai | Admin\RekapNilaiController | 4 | admin.rekap-nilai.* |
| Tarif SPP | Admin\TarifSppController | 4 | admin.tarif-spp.* |
| Tagihan SPP | Admin\TagihanSppController | 4 | admin.tagihan-spp.* |
| Pembayaran SPP | Admin\PembayaranSppController | 4 | admin.pembayaran-spp.* |
| Komponen Gaji | Admin\KomponenGajiController | 4 | admin.komponen-gaji.* |
| Gaji Pegawai | Admin\GajiPegawaiController | 4 | admin.gaji-pegawai.* |
| Detail Gaji | Admin\DetailGajiController | 4 | admin.detail-gaji.* |

### Fase 4 — Penilaian & Rapor (done)
| Module | Controller | Views | Routes |
|---|---|---|---|
| Template Rapor | Admin\TemplateRaporController | 4 | admin.template-rapor.* |
| Rapor | Admin\RaporController | 4 + preview + 2 PDF | admin.rapor.* (+publish, +preview) |

### Import Excel
- `maatwebsite/excel ^3.1` installed
- `app/Imports/SiswaImport.php` — Siswa import with heading row, validation, date parsing
- Route: `GET admin/siswa/import` (form), `POST admin/siswa/import` (process)
- Paginate(10), eager loading, foto upload on all applicable modules

===

<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

The Laravel Boost guidelines are specifically curated by Laravel maintainers for this application. These guidelines should be followed closely to ensure the best experience when building Laravel applications.

## Foundational Context

This application is a Laravel application and its main Laravel ecosystems package & versions are below. You are an expert with them all. Ensure you abide by these specific packages & versions.

- php - 8.4
- laravel/framework (LARAVEL) - v13
- laravel/prompts (PROMPTS) - v0
- laravel/boost (BOOST) - v2
- laravel/mcp (MCP) - v0
- laravel/pail (PAIL) - v1
- laravel/pint (PINT) - v1
- phpunit/phpunit (PHPUNIT) - v12
- alpinejs (ALPINEJS) - v3
- tailwindcss (TAILWINDCSS) - v4

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling

- If the user doesn't see a frontend change reflected in the UI, it could mean they need to run `npm run build`, `npm run dev`, or `composer run dev`. Ask them.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

## Replies

- Be concise in your explanations - focus on what's important rather than explaining obvious details.

=== boost rules ===

# Laravel Boost

## Tools

- Laravel Boost is an MCP server with tools designed specifically for this application. Prefer Boost tools over manual alternatives like shell commands or file reads.
- Use `database-query` to run read-only queries against the database instead of writing raw SQL in tinker.
- Use `database-schema` to inspect table structure before writing migrations or models.
- Use `get-absolute-url` to resolve the correct scheme, domain, and port for project URLs. Always use this before sharing a URL with the user.
- Use `browser-logs` to read browser logs, errors, and exceptions. Only recent logs are useful, ignore old entries.

## Searching Documentation (IMPORTANT)

- Always use `search-docs` before making code changes. Do not skip this step. It returns version-specific docs based on installed packages automatically.
- Pass a `packages` array to scope results when you know which packages are relevant.
- Use multiple broad, topic-based queries: `['rate limiting', 'routing rate limiting', 'routing']`. Expect the most relevant results first.
- Do not add package names to queries because package info is already shared. Use `test resource table`, not `filament 4 test resource table`.

### Search Syntax

1. Use words for auto-stemmed AND logic: `rate limit` matches both "rate" AND "limit".
2. Use `"quoted phrases"` for exact position matching: `"infinite scroll"` requires adjacent words in order.
3. Combine words and phrases for mixed queries: `middleware "rate limit"`.
4. Use multiple queries for OR logic: `queries=["authentication", "middleware"]`.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `php artisan tinker --execute 'Your::code();'`
  - Double quotes for PHP strings inside: `php artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== deployments rules ===

# Deployment

- Laravel can be deployed using [Laravel Cloud](https://cloud.laravel.com/), which is the fastest way to deploy and scale production Laravel applications.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `php artisan list` and check their parameters with `php artisan [command] --help`.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `php artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `php artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

## Vite Error

- If you receive an "Illuminate\Foundation\ViteException: Unable to locate file in Vite manifest" error, you can run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== phpunit/core rules ===

# PHPUnit

- This application uses PHPUnit for testing. All tests must be written as PHPUnit classes. Use `php artisan make:test --phpunit {name}` to create a new test.
- If you see a test using "Pest", convert it to PHPUnit.
- Every time a test has been updated, run that singular test.
- When the tests relating to your feature are passing, ask the user if they would like to also run the entire test suite to make sure everything is still passing.
- Tests should cover all happy paths, failure paths, and edge cases.
- You must not remove any tests or test files from the tests directory without approval. These are not temporary or helper files; these are core to the application.

## Running Tests

- Run the minimal number of tests, using an appropriate filter, before finalizing.
- To run all tests: `php artisan test --compact`.
- To run all tests in a file: `php artisan test --compact tests/Feature/ExampleTest.php`.
- To filter on a particular test name: `php artisan test --compact --filter=testName` (recommended after making a change to a related file).

</laravel-boost-guidelines>
