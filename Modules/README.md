# Dewafilament Modules

Template Laravel Filament 4 dengan sistem modular. Setiap module bisa di-copy paste ke project lain dan langsung jalan.

## 📦 Available Modules

- **Blog** - Blog system dengan categories, tags, dan comments
- **BookingFutsal** - Booking system untuk lapangan futsal
- **CariKos** - Platform pencarian kost dengan Google Maps
- **GuruLes** - Platform mencari guru les privat
- **Maps** - Google Maps integration
- **MembershipGym** - Membership management untuk gym
- **Pos** - Point of sale system dengan variant produk
- **Restaurant** - Restaurant management dengan QR ordering
- **Tutorial** - Tutorial/course platform dengan video embedding

## 🚀 Quick Setup

### 1. Copy Module
```bash
# Copy module yang diinginkan
cp -r Modules/Blog /path/to/your-project/Modules/
```

### 2. Composer Autoload
Tambahkan namespace module ke `composer.json`:

```json
{
  "autoload": {
    "psr-4": {
      "Modules\\Blog\\": "Modules/Blog/"
    }
  }
}
```

Rebuild autoload:
```bash
composer dump-autoload
```

### 3. Register Service Provider
Edit `bootstrap/providers.php`:

```php
<?php

return [
    App\Providers\AppServiceProvider::class,
    Modules\Blog\BlogServiceProvider::class,
];
```

### 4. Tailwind CSS v4 Configuration

**PENTING:** Agar Tailwind CSS bisa membaca syntax di dalam folder Modules.

**File: `resources/css/app.css`**
```css
@import 'tailwindcss';

@source '../../vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php';
@source '../../storage/framework/views/*.php';
@source '../**/*.blade.php';
@source '../**/*.js';
@source '../../Modules/**/resources/**/*.blade.php';
@source '../../Modules/**/resources/**/*.js';
@source '../../Modules/**/Filament/**/*.php';

@theme {
    /* your theme config */
}
```

**File: `resources/css/filament/admin/theme.css`**
```css
@import '../../../../vendor/filament/filament/resources/css/theme.css';

@source '../../../../app/Filament/**/*';
@source '../../../../resources/views/filament/**/*';
@source '../../../../Modules/**/Filament/**/*';
@source '../../../../Modules/**/resources/**/*.blade.php';
```

### 5. Build Assets
```bash
npm run build
# atau untuk development
npm run dev
```

### 6. Run Migrations
```bash
php artisan migrate --path=Modules/Blog/Database/Migrations
```

### 7. (Optional) Run Seeder
```bash
php artisan db:seed --class="Modules\\Blog\\Database\\Seeders\\PostSeeder"
```

## 🎨 Tailwind CSS Support

Dewafilament menggunakan **Tailwind CSS v4** yang menggunakan directive `@source` untuk menentukan file mana yang akan di-scan.

### Kenapa perlu @source directive?

Tailwind v4 tidak lagi menggunakan `tailwind.config.js` dengan property `content`. Sebagai gantinya, gunakan `@source` directive langsung di file CSS.

### File yang di-scan:
- ✅ `Modules/**/resources/**/*.blade.php` - Blade files
- ✅ `Modules/**/resources/**/*.js` - JavaScript files  
- ✅ `Modules/**/Filament/**/*.php` - Filament resources

Tanpa `@source` directive ini, semua class Tailwind di dalam module **tidak akan terbaca**.

## 🔧 Factory Pattern

Setiap module sudah include factory untuk seeding data. Factory sudah dikonfigurasi dengan benar:

### Model Pattern
```php
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Blog\Database\Factories\PostFactory;

class Post extends Model
{
    use HasFactory;

    protected static function newFactory()
    {
        return PostFactory::new();
    }
}
```

### Factory Pattern
```php
use Modules\Blog\Models\Post;

class PostFactory extends Factory
{
    protected $model = Post::class;

    public function definition(): array
    {
        return [
            // factory definition
        ];
    }
}
```

## 📖 Module Structure

```
Modules/
└── Blog/
    ├── BlogServiceProvider.php
    ├── README.md
    ├── Database/
    │   ├── Factories/
    │   ├── Migrations/
    │   └── Seeders/
    ├── Filament/
    │   ├── Pages/
    │   └── Resources/
    ├── Models/
    └── resources/
        └── views/
```

## 🛠 Troubleshooting

### Tailwind classes tidak apply?
1. ✅ Pastikan sudah menambahkan `@source` directive di `resources/css/app.css` dan `resources/css/filament/admin/theme.css`
2. ✅ Jalankan `npm run build` ulang
3. ✅ Clear cache: `php artisan cache:clear`
4. ✅ Clear view cache: `php artisan view:clear`

### Factory error: "Class not found"?
1. ✅ Pastikan model punya method `newFactory()` yang return factory class
2. ✅ Pastikan factory punya property `protected $model = YourModel::class`
3. ✅ Jalankan `composer dump-autoload`

### Service Provider error?
1. ✅ Pastikan sudah register di `bootstrap/providers.php`
2. ✅ Jalankan `composer dump-autoload`
3. ✅ Clear config cache: `php artisan config:clear`

### Migration error?
1. ✅ Check apakah table sudah ada di database
2. ✅ Gunakan path spesifik: `php artisan migrate --path=Modules/YourModule/Database/Migrations`

## 💡 Tips

1. **Development Mode**: Gunakan `npm run dev` agar auto-reload saat ada perubahan CSS
2. **Module Discovery**: Setiap module bisa di-discover resource Filament-nya via `AdminPanelProvider`
3. **Custom Views**: Views module bisa di-override dengan membuat file yang sama di `resources/views/vendor/module-name/`
4. **Asset Publishing**: Beberapa module mungkin perlu publish assets seperti images, fonts, dll

## 📝 Documentation

Setiap module punya README.md sendiri dengan instruksi detail:
- Setup khusus module
- Fitur yang tersedia
- API endpoints (jika ada)
- Customization guide

## 🤝 Contributing

Dewafilament by [dewakoding](https://dewakoding.com)

## 📄 License

Open source untuk educational purposes.
