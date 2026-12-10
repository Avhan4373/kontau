# Kelola Pengguna Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Admin dapat melihat, menambah, mengubah, dan menghapus akun pengguna dari panel Filament `/admin`.

**Architecture:** Satu `UserResource` mengikuti pola `BookResource` yang sudah ada: tiga halaman (List/Create/Edit) plus kelas Schema dan Table terpisah. Auto-discovery oleh `AdminPanelProvider` berarti panel tidak diubah. Tidak ada migrasi: kolom `name`, `email`, `password` sudah ada, `fillable`, dan `password` sudah memakai cast `hashed`.

**Tech Stack:** Laravel 13, Filament 5, PHP 8.3, Pest 4 + Livewire testing.

**Spec:** `docs/superpowers/specs/2026-12-10-user-management-design.md`

## Global Constraints

- Laravel 13, Filament 5, PHP 8.3.
- Tidak menambah dependency; tidak memasang Laravel Boost untuk fitur ini (lihat spec).
- Tidak mengubah `AdminPanelProvider`, migrasi, model `User`, atau `canAccessPanel()`.
- Semua label UI berbahasa Indonesia, mengikuti konvensi resource yang ada.
- Password tidak pernah disimpan plaintext; field kosong saat edit tidak boleh menimpa password lama.
- Akun terakhir dan akun yang sedang login tidak boleh dihapus lewat UI.

## Review Focus

- **Email huruf besar** (`Admin@Kontau.example` vs `admin@kontau.example`): harus dianggap duplikat, bukan akun baru → Task 1 test `menolak duplikat email huruf besar`.
- **Password kurang dari 8 karakter**: harus ditolak → Task 1 test `menolak password terlalu pendek` (minLength(8) adalah keputusan saya, bukan di spec).
- **Password kosong saat membuat akun**: harus ditolak → Task 1 test `membutuhkan password saat membuat akun`.
- **Email akun sendiri diubah ke email akun lain**: `ignoreRecord` tidak boleh mengizinkan tabrakan → Task 1 test `menolak email akun lain saat edit`.
- **Hapus akun lain saat masih ada lebih dari satu akun**: harus diizinkan (pengaman tidak boleh berlebihan) → Task 2 test `mengizinkan hapus akun lain`.

---

### Task 1: Resource Pengguna dengan CRUD dasar

**Files:**
- Create: `app/Filament/Resources/Users/UserResource.php`
- Create: `app/Filament/Resources/Users/Schemas/UserForm.php`
- Create: `app/Filament/Resources/Users/Tables/UsersTable.php`
- Create: `app/Filament/Resources/Users/Pages/ListUsers.php`
- Create: `app/Filament/Resources/Users/Pages/CreateUser.php`
- Create: `app/Filament/Resources/Users/Pages/EditUser.php`
- Test: `tests/Feature/Filament/UserResourceTest.php`

**Interfaces:**
- Consumes: `App\Models\User` (sudah `Fillable(['name','email','password'])`, cast `'password' => 'hashed'`); pola `BookResource`, `BookForm`, `BooksTable`, `ListBooks`, `CreateBook`, `EditBook`.
- Produces: `App\Filament\Resources\Users\UserResource` dengan `form(Schema)`, `table(Table)`, `getPages()` → `index`/`create`/`edit`; halaman `CreateUser`, `EditUser`, `ListUsers`; `UserForm::configure(Schema): Schema`; `UsersTable::configure(Table): Table`. Task 2 menambah `UserResource::canDeleteUser(User): bool`.

- [ ] **Step 1: Tulis test yang gagal untuk akses dan buat akun**

Buat `tests/Feature/Filament/UserResourceTest.php` dengan imports `App\Models\User`, `Illuminate\Support\Facades\Hash`, `Livewire\Livewire`, dan halaman `CreateUser`/`EditUser`. Tambahkan test:

```php
it('admin bisa membuka daftar pengguna', function () {
    $this->actingAs(User::factory()->create())->get('/admin/users')->assertOk();
});

it('membuat pengguna lewat form admin', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test(CreateUser::class)
        ->fillForm([
            'name' => 'Staf Baru',
            'email' => 'staf@kontau.example',
            'password' => 'rahasia123',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $created = User::where('email', 'staf@kontau.example')->firstOrFail();
    expect($created->name)->toBe('Staf Baru')
        ->and(Hash::check('rahasia123', $created->password))->toBeTrue();
});
```

- [ ] **Step 2: Jalankan test untuk memastikan gagal**

Run: `php artisan test --filter=UserResourceTest`
Expected: FAIL — class `CreateUser` tidak ditemukan / route `/admin/users` 404.

- [ ] **Step 3: Buat resource, form, tabel, dan halaman**

Buat enam file dengan namespace dan struktur identik dengan resource `Books`:
- `UserResource.php`: `$model = User::class`, `$navigationLabel`/`$modelLabel`/`$pluralModelLabel` = `'Pengguna'`, `$navigationIcon = Heroicon::OutlinedUsers`, `form()` → `UserForm::configure($schema)`, `table()` → `UsersTable::configure($table)`, `getPages()` → `index => ListUsers::route('/')`, `create => CreateUser::route('/create')`, `edit => EditUser::route('/{record}/edit')`.
- `UserForm.php`: `name` required, maxLength 255; `email` ->email()->required()->maxLength(255)->unique(ignoreRecord: true) dengan `mutateStateForValidationUsing` dan `mutateDehydratedStateUsing` yang mengubah nilai menjadi `mb_strtolower` bila terisi; `password` ->password()->revealable()->minLength(8)->required(fn (string $operation): bool => $operation === 'create')->saved(fn (?string $state): bool => filled($state)) dengan helperText `'Kosongkan untuk mempertahankan password lama.'`.
- `UsersTable.php`: kolom `name` searchable, `email` searchable, `created_at` dan `updated_at` dateTime/ sortable/ toggleable hidden by default; `recordActions` berisi `EditAction::make()`; `toolbarActions` kosong (sengaja tidak ada `DeleteBulkAction`).
- `ListUsers.php`: `getHeaderActions()` → `[CreateAction::make()]`.
- `CreateUser.php`: kelas `CreateRecord` dengan `$resource = UserResource::class`.
- `EditUser.php`: kelas `EditRecord` dengan `$resource = UserResource::class` (aksi hapus ditambah di Task 2).

- [ ] **Step 4: Jalankan test sampai lulus**

Run: `php artisan test --filter=UserResourceTest`
Expected: PASS (2 test).

- [ ] **Step 5: Tambah test validasi dan edit password**

Tambahkan ke file test yang sama:

```php
it('menolak duplikat email', function () {
    $this->actingAs(User::factory()->create());
    User::factory()->create(['email' => 'sudah@kontau.example']);

    Livewire::test(CreateUser::class)
        ->fillForm(['name' => 'X', 'email' => 'sudah@kontau.example', 'password' => 'rahasia123'])
        ->call('create')
        ->assertHasFormErrors(['email']);
});

it('menolak duplikat email huruf besar', function () {
    $this->actingAs(User::factory()->create());
    User::factory()->create(['email' => 'sudah@kontau.example']);

    Livewire::test(CreateUser::class)
        ->fillForm(['name' => 'X', 'email' => 'SUDAH@kontau.example', 'password' => 'rahasia123'])
        ->call('create')
        ->assertHasFormErrors(['email']);
});

it('menolak password terlalu pendek', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test(CreateUser::class)
        ->fillForm(['name' => 'X', 'email' => 'pendek@kontau.example', 'password' => '123'])
        ->call('create')
        ->assertHasFormErrors(['password']);
});

it('membutuhkan password saat membuat akun', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test(CreateUser::class)
        ->fillForm(['name' => 'X', 'email' => 'tanpasandi@kontau.example'])
        ->call('create')
        ->assertHasFormErrors(['password']);
});

it('menolak email akun lain saat edit', function () {
    $this->actingAs(User::factory()->create());
    $target = User::factory()->create(['email' => 'satu@kontau.example']);
    User::factory()->create(['email' => 'dua@kontau.example']);

    Livewire::test(EditUser::class, ['record' => $target->getRouteKey()])
        ->fillForm(['email' => 'dua@kontau.example'])
        ->call('save')
        ->assertHasFormErrors(['email']);
});

it('edit tanpa password tidak menimpa password lama', function () {
    $this->actingAs(User::factory()->create());
    $target = User::factory()->create(['password' => Hash::make('rahasia123')]);

    Livewire::test(EditUser::class, ['record' => $target->getRouteKey()])
        ->fillForm(['name' => 'Nama Baru'])
        ->call('save')
        ->assertHasNoFormErrors();

    expect(Hash::check('rahasia123', $target->fresh()->password))->toBeTrue()
        ->and($target->fresh()->name)->toBe('Nama Baru');
});
```

- [ ] **Step 6: Jalankan seluruh test resource**

Run: `php artisan test --filter=UserResourceTest`
Expected: PASS (8 test).

- [ ] **Step 7: Commit**

```bash
git add app/Filament/Resources/Users tests/Feature/Filament/UserResourceTest.php
git commit -m "feat: tambah resource kelola pengguna di panel admin"
```

---

### Task 2: Pengaman hapus akun

**Files:**
- Modify: `app/Filament/Resources/Users/UserResource.php`
- Modify: `app/Filament/Resources/Users/Tables/UsersTable.php`
- Modify: `app/Filament/Resources/Users/Pages/EditUser.php`
- Test: `tests/Feature/Filament/UserResourceTest.php`

**Interfaces:**
- Consumes: `UserResource`, `UsersTable::configure(Table)`, halaman `EditUser` dari Task 1.
- Produces: `UserResource::canDeleteUser(User $user): bool` — `true` hanya bila `$user->is(auth()->user()) === false && User::count() > 1`; dipakai oleh `DeleteAction` di tabel dan di `EditUser`.

- [ ] **Step 1: Tulis test untuk pengaman hapus**

Tambahkan ke `tests/Feature/Filament/UserResourceTest.php` (import `UserResource` dan `Filament\Actions\DeleteAction` bila diperlukan):

```php
it('mengizinkan hapus akun lain', function () {
    $this->actingAs(User::factory()->create());
    $other = User::factory()->create();

    expect(UserResource::canDeleteUser($other))->toBeTrue();
});

it('memblokir hapus akun sendiri', function () {
    $me = User::factory()->create();
    $this->actingAs($me);
    User::factory()->create();

    expect(UserResource::canDeleteUser($me))->toBeFalse();

    Livewire::test(EditUser::class, ['record' => $me->getRouteKey()])
        ->assertActionHidden('delete');
});

it('memblokir hapus akun terakhir', function () {
    $me = User::factory()->create();
    $this->actingAs($me);

    expect(UserResource::canDeleteUser($me))->toBeFalse();
});
```

- [ ] **Step 2: Jalankan test untuk memastikan gagal**

Run: `php artisan test --filter=UserResourceTest`
Expected: FAIL — `Call to undefined method UserResource::canDeleteUser()`.

- [ ] **Step 3: Implementasi pengaman**

- Di `UserResource.php`, tambahkan `public static function canDeleteUser(User $user): bool` dengan logika `! $user->is(auth()->user()) && static::getModel()::count() > 1`.
- Di `UsersTable.php`, tambahkan `DeleteAction::make()->hidden(fn (User $record): bool => ! UserResource::canDeleteUser($record))` ke `recordActions` setelah `EditAction`.
- Di `EditUser.php`, `getHeaderActions()` mengembalikan `[DeleteAction::make()->hidden(fn () => ! UserResource::canDeleteUser($this->getRecord()))]` (ganti `$this->getRecord()` dengan akses record yang tersedia di `EditRecord` bila metode tersebut berbeda di versi terpasang).

- [ ] **Step 4: Jalankan seluruh test resource**

Run: `php artisan test --filter=UserResourceTest`
Expected: PASS (11 test).

- [ ] **Step 5: Jalankan seluruh suite**

Run: `php artisan test`
Expected: PASS semua test (baseline 31 test + 11 test baru = 42).

- [ ] **Step 6: Commit**

```bash
git add app/Filament/Resources/Users tests/Feature/Filament/UserResourceTest.php
git commit -m "feat: amankan hapus akun pengguna"
```
