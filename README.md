# TP Modul 13 - Laravel (Update dan Delete)

Pemrograman Web, Ganjil 2026/2027

Nama: Ilham Fadilah | NIM: 103092400051 | Kelas: IT0701

Aplikasi To Do List / Task Management dengan Laravel 12, MySQL, dan Bootstrap 6 (6.0.0-alpha.2 melalui CDN). Aplikasi dapat melakukan operasi CRUD (Create, Read, Update, Delete) data task dan disusun dengan arsitektur MVC.

## Cara menjalankan

1. Hidupkan MySQL (XAMPP), lalu buat database `task_management` pada phpMyAdmin.
2. Jalankan perintah berikut, lalu sesuaikan `DB_USERNAME` dan `DB_PASSWORD` pada `.env`.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Buka http://127.0.0.1:8000. Karena route dilindungi middleware (soal bonus), daftar akun dulu pada halaman Register, lalu login.

## Soal Tugas Pendahuluan

### 1. Persiapan Proyek

Proyek Laravel baru dibuat dengan versi 12 sesuai soal.

```bash
composer create-project laravel/laravel tp-modul13-task "12.*"
```

Konfigurasi database pada file `.env` disesuaikan dengan MySQL. Tanda `#` pada baris konfigurasi dihapus.

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_management
DB_USERNAME=root
DB_PASSWORD=
```

### 2. Persiapan Database

MySQL dihidupkan melalui XAMPP, kemudian database **task_management** dibuat pada phpMyAdmin.

Model Task dan file migration dibuat sekaligus dengan satu perintah. Flag `-m` membuat file migration bersamaan dengan model.

```bash
php artisan make:model Task -m
```

Pada fungsi `up()` ditambahkan kolom `name` (string), `description` (text), dan `status` (enum `pending` dan `completed` dengan nilai default `pending`), di samping `id` dan `timestamps`. File lengkapnya ada pada [database/migrations/2026_12_13_100000_create_tasks_table.php](database/migrations/2026_12_13_100000_create_tasks_table.php).

```php
public function up(): void
{
    Schema::create('tasks', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->text('description');
        $table->enum('status', ['pending', 'completed'])->default('pending');
        $table->timestamps();
    });
}
```

```bash
php artisan migrate
```

Setelah migrasi dijalankan, tabel `tasks` terbentuk pada database `task_management` dengan kolom sesuai file migration.

### 3. Membuat Model Task

Model Task dihubungkan dengan tabel `tasks` melalui variabel `$table`. Variabel `$fillable` berisi kolom yang boleh diisi pengguna, yaitu `name`, `description`, dan `status`.

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $table = 'tasks';

    protected $fillable = [
        'name',
        'description',
        'status',
    ];
}
```

### 4. Membuat Controller

```bash
php artisan make:controller TaskController
```

`TaskController` memiliki lima method sesuai soal:

- `index()`: mengambil semua task dari database dan mengirimkannya ke halaman utama.
- `store(Request $request)`: memvalidasi input lalu menyimpan task baru ke database.
- `edit($id)`: menampilkan form edit untuk task yang dipilih.
- `update(Request $request, $id)`: memvalidasi input lalu memperbarui task yang dipilih.
- `delete($id)`: menghapus task yang dipilih.

```php
<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Menampilkan halaman utama berisi form tambah dan daftar task
    public function index()
    {
        $tasks = Task::orderBy('id')->get();

        return view('index', ['tasks' => $tasks]);
    }

    // Menyimpan task baru ke database
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
        ], [
            'name.required'        => 'Nama tugas wajib diisi.',
            'name.max'             => 'Nama tugas maksimal 255 karakter.',
            'description.required' => 'Deskripsi wajib diisi.',
        ]);

        Task::create($data);

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil ditambahkan.');
    }

    // Menampilkan form edit untuk task yang dipilih
    public function edit($id)
    {
        $task = Task::findOrFail($id);

        return view('edit', ['task' => $task]);
    }

    // Memperbarui task yang dipilih
    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);

        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'status'      => ['required', 'in:pending,completed'],
        ], [
            'name.required'        => 'Nama tugas wajib diisi.',
            'name.max'             => 'Nama tugas maksimal 255 karakter.',
            'description.required' => 'Deskripsi wajib diisi.',
            'status.required'      => 'Status wajib dipilih.',
            'status.in'            => 'Status harus pending atau completed.',
        ]);

        $task->update($data);

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil diperbarui.');
    }

    // Menghapus task yang dipilih
    public function delete($id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil dihapus.');
    }
}
```

### 5. Membuat Routing

Route ditambahkan pada `routes/web.php` sesuai soal:

- `GET /` untuk menampilkan daftar tugas pada halaman utama.
- `POST /tasks` untuk menyimpan tugas baru dari form tambah.
- `GET /tasks/{id}/edit` untuk menampilkan halaman form edit.
- `PUT /tasks/{id}` untuk memperbarui data task berdasarkan id.
- `DELETE /tasks/{id}` untuk menghapus data task.

Seluruh route task berada di dalam grup middleware `auth:sanctum` sesuai soal bonus, sedangkan route login dan register berada di grup middleware `guest`.

```php
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

// Halaman login dan registrasi (hanya untuk tamu)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Semua fitur CRUD hanya bisa diakses setelah login
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [TaskController::class, 'index'])->name('tasks.index');
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::get('/tasks/{id}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
    Route::put('/tasks/{id}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{id}', [TaskController::class, 'delete'])->name('tasks.destroy');
});
```

### 6. Membuat Tampilan

Tampilan dibuat dengan Blade dan Bootstrap 6. File [layouts/app.blade.php](resources/views/layouts/app.blade.php) dipakai bersama oleh semua halaman, memuat Bootstrap, navbar, dan pesan sukses dari session. File [index.blade.php](resources/views/index.blade.php) berisi form tambah tugas serta daftar tugas dengan tombol Edit dan Hapus. File [edit.blade.php](resources/views/edit.blade.php) berisi form edit dengan dropdown status (`pending` dan `completed`). Input yang tidak valid menampilkan pesan error pada kolom terkait.

### 7. Menguji Aplikasi

```bash
php artisan serve
```

Aplikasi dibuka pada http://127.0.0.1:8000. Pengujian setiap fungsi adalah sebagai berikut.

**Tampilan awal ketika belum ada task:**

![Gambar 1. Tampilan awal ketika belum ada task](docs/10-halaman-awal.png)

*Gambar 1. Tampilan awal ketika belum ada task*

**Create.** Form diisi lalu tombol Tambah ditekan. Setelah itu pesan sukses tampil dan task masuk ke daftar tugas.

![Gambar 2. Form tambah tugas setelah diisi](docs/11-form-terisi.png)

*Gambar 2. Form tambah tugas setelah diisi*

![Gambar 3. Pesan sukses dan daftar tugas setelah dua task ditambahkan](docs/12-tambah-sukses.png)

*Gambar 3. Pesan sukses dan daftar tugas setelah dua task ditambahkan*

**Read.** Seluruh task yang pernah ditambahkan ditampilkan pada tabel Daftar Tugas, lengkap dengan deskripsi dan statusnya (lihat gambar di atas).

**Update.** Tombol Edit ditekan sehingga form edit tampil dengan data task yang dipilih. Status diubah menjadi `completed` lalu tombol Simpan ditekan.

![Gambar 4. Halaman edit tugas](docs/13-edit.png)

*Gambar 4. Halaman edit tugas*

![Gambar 5. Pesan sukses dan status task berubah menjadi completed](docs/14-update-sukses.png)

*Gambar 5. Pesan sukses dan status task berubah menjadi completed*

**Delete.** Tombol Hapus pada task "Belajar Eloquent" ditekan, lalu task tersebut terhapus dari daftar.

![Gambar 6. Pesan sukses setelah task dihapus](docs/15-hapus-sukses.png)

*Gambar 6. Pesan sukses setelah task dihapus*

**Validasi input.** Tombol Tambah ditekan tanpa mengisi form sehingga muncul pesan kesalahan.

![Gambar 7. Pesan validasi pada form tambah tugas](docs/16-validasi.png)

*Gambar 7. Pesan validasi pada form tambah tugas*

## Soal Bonus: Middleware Sanctum

Agar hanya pengguna yang sudah terautentikasi yang dapat melakukan CRUD, digunakan Laravel Sanctum (`laravel/sanctum`) dan seluruh route task diberi middleware `auth:sanctum`. Pengguna yang belum login diarahkan ke halaman login.

### B.1 Registrasi, login, dan logout

`AuthController` menangani tiga proses. Registrasi memvalidasi nama, email yang unik, dan password minimal 8 karakter dengan konfirmasi. Login memakai `Auth::attempt` lalu mengarahkan pengguna ke halaman utama. Logout menghapus session dan mengarahkan pengguna kembali ke halaman login. Tampilannya ada pada [auth/login.blade.php](resources/views/auth/login.blade.php) dan [auth/register.blade.php](resources/views/auth/register.blade.php).

```php
<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('tasks.index'));
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required'      => 'Nama wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email sudah terdaftar.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        $user = User::create($data);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('tasks.index');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
```

### B.2 Hasil tampilan

![Gambar 8. Halaman login](docs/19-login.png)

*Gambar 8. Halaman login*

![Gambar 9. Halaman registrasi](docs/20-register.png)

*Gambar 9. Halaman registrasi*

Setelah login, nama pengguna dan tombol Logout tampil pada navbar di setiap halaman.
