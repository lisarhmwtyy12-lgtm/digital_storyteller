# 🎨 AI Digital Storyteller untuk Anak

> Aplikasi web interaktif untuk membuat cerita digital menggunakan AI, dirancang khusus untuk anak-anak dengan antarmuka yang ramah dan menyenangkan.

## 📋 Daftar Isi
- [Fitur Utama](#fitur-utama)
- [Persyaratan Sistem](#persyaratan-sistem)
- [Instalasi & Setup](#instalasi--setup)
- [Struktur Folder](#struktur-folder)
- [Cara Penggunaan](#cara-penggunaan)
- [Pengembangan Lebih Lanjut](#pengembangan-lebih-lanjut)
- [FAQ](#faq)

---

## ✨ Fitur Utama

✅ **Interface Ramah Anak**
- Desain dengan warna-warna soft dan menyenangkan
- Animasi halus dan tidak mengganggu
- Font besar dan mudah dibaca

✅ **Storytelling AI**
- Buat cerita dengan berbagai jenis (Adventure, Fantasy, Mystery, dll)
- Input prompt yang fleksibel
- Hasil cerita yang kreatif dan interaktif

✅ **Responsive Design**
- Responsive di desktop, tablet, dan mobile
- Menggunakan Tailwind CSS untuk styling modern
- Performance optimal

✅ **Clean Code & OOP**
- PHP Native tanpa framework external
- Struktur MVC yang jelas
- Easy to maintain dan extend

---

## 🔧 Persyaratan Sistem

- **Server**: Apache/Nginx dengan PHP 7.4+
- **PHP Extensions**: Standard (tidak ada extension khusus yang diperlukan awal ini)
- **Database**: MySQL (untuk fase kedua)
- **Browser**: Chrome, Firefox, Safari, Edge (versi terbaru)
- **Internet**: Untuk Tailwind CSS CDN

---

## 🚀 Instalasi & Setup

### 1️⃣ Persiapan Folder di XAMPP

```bash
# Buka cmd/powershell
cd C:\xampp\htdocs

# Clone atau copy project ke folder htdocs
# Pastikan folder bernama: ai-storyteller
# Struktur: C:\xampp\htdocs\ai-storyteller
```

### 2️⃣ Jalankan Server

```bash
# Buka XAMPP Control Panel
# Klik "Start" untuk Apache
# Atau gunakan command line:
cd C:\xampp
apache_start.bat
```

### 3️⃣ Akses Aplikasi

Buka browser dan ketik:
```
http://localhost/ai-storyteller
```

Atau jika XAMPP di port berbeda:
```
http://localhost:8080/ai-storyteller
```

---

## 📁 Struktur Folder

```
ai-storyteller/
├── app/                          # Folder aplikasi utama
│   ├── controllers/              # Logic untuk handle request
│   ├── models/                   # Database models & business logic
│   └── views/                    # Template HTML (jika dipisah)
│
├── public/                       # Assets publik
│   ├── css/                      # Custom CSS (jika ada)
│   ├── js/                       # Custom JavaScript
│   └── images/                   # Gambar & assets
│
├── resources/                    # Resources aplikasi
│   └── lang/                     # File bahasa (i18n)
│
├── storage/                      # File sementara & logs
│
├── index.php                     # Entry point utama ⭐
├── .htaccess                     # Apache configuration
├── README.md                     # Dokumentasi (file ini)
└── config.php                    # Konfigurasi global (akan dibuat)
```

### Penjelasan Setiap Folder:

| Folder | Fungsi | Catatan |
|--------|--------|--------|
| `app/controllers/` | Mengontrol alur aplikasi | Handler untuk form, routing, dll |
| `app/models/` | Business logic & database | Class untuk interact dengan DB |
| `app/views/` | Template HTML terpisah | Optional, bisa juga di index.php |
| `public/css/` | Custom CSS styles | Untuk CSS beyond Tailwind |
| `public/js/` | Custom JavaScript | Event handlers, validasi, dll |
| `public/images/` | Assets gambar | Icons, illustrations, backgrounds |
| `resources/lang/` | Language files | Untuk multi-bahasa support |
| `storage/` | Temporary files | Logs, cache, uploads, dll |

---

## 💻 Cara Penggunaan

### User Flow

1. **User mengakses aplikasi**
   - Landing page dengan header ramah anak
   - Melihat form input untuk membuat cerita

2. **User mengisi form**
   - Pilih tipe cerita dari dropdown
   - Ketik prompt/ide cerita di textarea
   - Klik tombol "Buat Cerita Sekarang"

3. **Form validation**
   - Check prompt tidak kosong
   - Check panjang minimal prompt
   - Show error message jika ada masalah

4. **AI Processing**
   - (Akan diimplementasi kemudian)
   - Kirim prompt ke AI API
   - Terima hasil cerita

5. **Display Result**
   - Tampilkan cerita hasil AI di result section
   - Tombol untuk simpan, bagikan, buat cerita baru

---

## 🛠️ Pengembangan Lebih Lanjut

### Phase 1: Foundation ✅ (Sedang dikerjakan)
- [x] Setup struktur folder
- [x] Buat index.php dengan form & layout
- [x] Setup Tailwind CSS
- [x] Design interface ramah anak
- [ ] Setup .htaccess untuk routing

### Phase 2: Backend Logic (Next)
- [ ] Buat Controller class
- [ ] Buat Model class
- [ ] Setup database connection
- [ ] Create database schema

### Phase 3: AI Integration
- [ ] API integration ke AI service (OpenAI, Gemini, dll)
- [ ] Response parsing & formatting
- [ ] Error handling untuk API calls
- [ ] Rate limiting & caching

### Phase 4: Features Advanced
- [ ] User authentication & profiles
- [ ] Save & history cerita
- [ ] Share & export cerita
- [ ] Rating & comments
- [ ] Admin dashboard

### Phase 5: Polish & Deploy
- [ ] Testing (unit, integration, E2E)
- [ ] Performance optimization
- [ ] SEO optimization
- [ ] Deploy ke production
- [ ] Analytics setup

---

## 📝 File Breakdown & Fungsi

### index.php
File utama yang berisi:
- **Konfigurasi dasar** - Setup timezone, constants, config
- **Autoloader** - Auto load class dari folder app
- **Session management** - Handle PHP sessions
- **Routing dasar** - Route request ke handler yang tepat
- **Form handling** - Process POST request dari form
- **HTML template** - Render halaman dengan Tailwind CSS

### .htaccess
File Apache configuration:
- Enable mod_rewrite untuk routing
- Disable directory listing (security)
- Setup compression & caching
- Set UTF-8 charset

---

## 🎨 Custom Styling

Warna-warna yang digunakan:

```css
--primary: #FF6B9D      /* Pink lembut untuk header & tombol utama */
--secondary: #4ECDC4    /* Teal cerah untuk aksen */
--accent: #FFE66D       /* Kuning hangat untuk highlight */
--success: #95E1D3      /* Mint lembut untuk success message */
--warning: #F38181      /* Salmon lembut untuk warning/error */
```

Semua warna dipilih berdasarkan:
- **Lembut & tidak mengganggu** - Cocok untuk anak-anak
- **High contrast** - Mudah dibaca
- **Color psychology** - Pink = kreatif, Teal = calm, Yellow = happy

---

## 🐛 Troubleshooting

### ❌ Error: Blank page atau error 500

**Solusi:**
1. Check error log Apache: `C:\xampp\apache\logs\error.log`
2. Pastikan PHP error display ON (sudah set di index.php)
3. Reload browser dengan Ctrl+Shift+Delete (clear cache)

### ❌ CSS tidak tampil (Tailwind tidak work)

**Solusi:**
1. Check koneksi internet (CDN memerlukan internet)
2. Check console browser (F12 → Console tab)
3. Jika blocked, download Tailwind CSS local: docs.tailwindcss.com

### ❌ Form tidak bisa submit

**Solusi:**
1. Check di browser console untuk JavaScript error
2. Pastikan method="POST" di tag form
3. Pastikan button type="submit"

### ❌ Folder tidak bisa ditulis (storage folder)

**Solusi:**
1. Right-click folder storage
2. Properties → Security → Edit
3. Give full permissions ke user

---

## 📚 Resources & Referensi

### Dokumentasi
- [Tailwind CSS](https://tailwindcss.com/docs) - CSS framework
- [PHP Manual](https://www.php.net/manual/) - PHP documentation
- [MDN Web Docs](https://developer.mozilla.org/) - HTML/CSS/JS reference

### Tools & Utilities
- [Color Palette Generator](https://coolors.co/) - Warna kombinasi
- [Figma](https://www.figma.com/) - Design mockup
- [Visual Studio Code](https://code.visualstudio.com/) - Code editor

### AI APIs (untuk integration nanti)
- [OpenAI API](https://openai.com/api/) - GPT-3/4
- [Google Gemini](https://ai.google/gemini/) - Google AI
- [Anthropic Claude](https://www.anthropic.com/) - Claude API

---

## ❓ FAQ

**Q: Apakah harus punya database dari awal?**
A: Tidak. Phase 1 ini fokus di frontend & form handling. Database ditambah di Phase 2.

**Q: Bisakah pakai framework seperti Laravel?**
A: Bisa, tapi tujuan project ini adalah belajar PHP native & OOP, jadi lebih baik tetap native dulu.

**Q: Apakah perlu authentication/login?**
A: Tidak untuk MVP (fase 1). Bisa ditambah di phase 4 jika diperlukan.

**Q: Gimana cara setup AI API-nya?**
A: Akan dijelaskan detail di phase 3. Perlu daftar di OpenAI/Gemini dulu.

**Q: Bisa deploy ke online hosting?**
A: Bisa! Asalkan hosting support PHP 7.4+ dan Apache. Rekomendasi: Hostinger, Bluehost, Domainesia.

---

## 📞 Support & Kontribusi

Jika ada pertanyaan atau bug report:
1. Check FAQ terlebih dahulu
2. Read kode comments dengan teliti
3. Konsultasi dengan mentor

---

## 📄 License

Project ini adalah untuk keperluan belajar. Silakan modifikasi sesuai kebutuhan.

---

**Dibuat dengan ❤️ untuk anak-anak yang suka bercerita**

Last Updated: May 2026
