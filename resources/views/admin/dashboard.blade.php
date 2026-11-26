<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin (Kelola Foto & Deskripsi) | Portofolio Ismail</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    colors: {
                        dark: { 950: '#07090E', 900: '#0B0F17', 850: '#101622', 800: '#151D2C' },
                        primary: { 400: '#818CF8', 500: '#6366F1', 600: '#4F46E5' }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #07090E; color: #E2E8F0; }
        .glass-card {
            background: rgba(16, 22, 34, 0.85);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
    </style>
</head>
<body class="min-h-screen pb-20">
    <!-- Top Bar -->
    <header class="border-b border-white/10 bg-dark-900/90 sticky top-0 z-30 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <span class="px-2.5 py-1 rounded-lg bg-primary-600/20 border border-primary-500/30 text-primary-400 text-xs font-mono font-bold">
                    ROLE: {{ strtoupper(auth()->user()->role ?? 'ADMIN') }}
                </span>
                <h1 class="font-bold text-white text-sm sm:text-lg">Kelola Foto & Deskripsi Portofolio</h1>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="px-3.5 py-2 rounded-xl bg-dark-850 hover:bg-dark-800 border border-white/10 text-xs text-slate-300 hover:text-white flex items-center gap-1.5">
                    <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                    <span>Lihat Halaman Utama</span>
                </a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-3.5 py-2 rounded-xl bg-red-500/15 hover:bg-red-500/25 border border-red-500/30 text-xs text-red-300 flex items-center gap-1.5">
                        <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-10">
        @if(session('success'))
            <div class="p-4 rounded-2xl bg-emerald-950/80 border border-emerald-500/40 text-emerald-200 text-sm flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-400"></i>
                    <span>{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-emerald-400 hover:text-white">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
        @endif

        @if($errors->any())
            <div class="p-4 rounded-2xl bg-red-950/80 border border-red-500/40 text-red-200 text-sm">
                <p class="font-bold mb-1">Periksa kembali input Anda:</p>
                <ul class="list-disc list-inside text-xs space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- ======================================================= -->
        <!-- 1. KELOLA FOTO PROFIL & DESKRIPSI BIO UTAMA             -->
        <!-- ======================================================= -->
        <section id="section-profil" class="glass-card rounded-3xl p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-xl font-bold text-white flex items-center gap-2.5">
                        <i data-lucide="image" class="w-5 h-5 text-primary-400"></i>
                        <span>1. Foto Profil & Deskripsi (Ringkasan CV)</span>
                    </h2>
                    <p class="text-xs text-slate-400 mt-1">Admin dapat mengganti, menghapus foto profil, serta mengedit deskripsi bio dan kontak.</p>
                </div>

                <!-- Tombol Hapus Foto Profil -->
                <form action="{{ route('admin.profile.photo.delete') }}" method="POST" data-confirm="Hapus foto profil saat ini dan kembalikan ke gambar default?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3.5 py-2 rounded-xl bg-red-500/15 hover:bg-red-500/25 border border-red-500/30 text-xs text-red-300 flex items-center gap-1.5">
                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                        <span>Hapus Foto Profil</span>
                    </button>
                </form>
            </div>

            <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="flex flex-col sm:flex-row sm:items-center gap-5 p-4 rounded-2xl bg-dark-900/80 border border-white/10">
                    <img src="{{ asset($profile->avatar_path ?? 'images/profile_ismail.jpg') }}?v={{ time() }}" alt="Foto Profil" class="w-20 h-20 rounded-2xl object-cover object-top border border-white/15 shrink-0">
                    <div class="flex-1 space-y-1">
                        <label class="block text-xs font-mono uppercase text-primary-300 font-semibold">Upload / Ganti Foto Profil Baru</label>
                        <input type="file" name="avatar" accept="image/*" class="text-xs text-slate-300 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-primary-600 file:text-white hover:file:bg-primary-500">
                        <p class="text-[11px] text-slate-500">Format: JPG, PNG, WEBP (Maks. 5MB). Kosongkan jika hanya ingin mengedit deskripsi.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-mono uppercase text-slate-400 mb-1">Nama Lengkap</label>
                        <input type="text" name="full_name" value="{{ old('full_name', $profile->full_name) }}" required
                            class="w-full px-4 py-2.5 rounded-xl bg-dark-900 border border-white/10 text-white text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-mono uppercase text-slate-400 mb-1">Badge Hero</label>
                        <input type="text" name="hero_badge" value="{{ old('hero_badge', $profile->hero_badge) }}"
                            class="w-full px-4 py-2.5 rounded-xl bg-dark-900 border border-white/10 text-white text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-mono uppercase text-slate-400 mb-1">Lokasi</label>
                        <input type="text" name="location" value="{{ old('location', $profile->location) }}"
                            class="w-full px-4 py-2.5 rounded-xl bg-dark-900 border border-white/10 text-white text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-mono uppercase text-slate-400 mb-1">Headline Profesional</label>
                    <input type="text" name="headline" value="{{ old('headline', $profile->headline) }}" required
                        class="w-full px-4 py-2.5 rounded-xl bg-dark-900 border border-white/10 text-white text-sm">
                </div>

                <div>
                    <label class="block text-xs font-mono uppercase text-primary-300 font-semibold mb-1">Deskripsi / Ringkasan Profil (Bio)</label>
                    <textarea name="bio" rows="4" required
                        class="w-full px-4 py-2.5 rounded-xl bg-dark-900 border border-white/10 text-white text-sm">{{ old('bio', $profile->bio) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-mono uppercase text-slate-400 mb-1">Daftar Keahlian / Skills (Pisahkan dengan koma)</label>
                    <input type="text" name="skills" value="{{ old('skills', $profile->skills) }}"
                        class="w-full px-4 py-2.5 rounded-xl bg-dark-900 border border-white/10 text-white text-sm">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-mono uppercase text-slate-400 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email', $profile->email) }}" required
                            class="w-full px-4 py-2.5 rounded-xl bg-dark-900 border border-white/10 text-white text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-mono uppercase text-slate-400 mb-1">Telepon / WhatsApp</label>
                        <input type="text" name="phone" value="{{ old('phone', $profile->phone) }}"
                            class="w-full px-4 py-2.5 rounded-xl bg-dark-900 border border-white/10 text-white text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-mono uppercase text-slate-400 mb-1">Link CV / Resume Saat Ini</label>
                        <input type="text" name="resume_url" value="{{ old('resume_url', $profile->resume_url) }}"
                            class="w-full px-4 py-2.5 rounded-xl bg-dark-900 border border-white/10 text-white text-sm">
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-dark-900/80 border border-white/10">
                    <label class="block text-xs font-mono uppercase text-emerald-300 font-semibold mb-1">Upload File CV / Resume PDF Baru (Opsional)</label>
                    <input type="file" name="resume_file" accept="application/pdf"
                        class="text-xs text-slate-300 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-600 file:text-white hover:file:bg-emerald-500">
                    <p class="text-[11px] text-slate-500 mt-1">Jika diupload, tombol "Unduh CV" di halaman utama akan otomatis menggunakan file PDF baru ini.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-mono uppercase text-slate-400 mb-1">GitHub URL</label>
                        <input type="text" name="github_url" value="{{ old('github_url', $profile->github_url) }}"
                            class="w-full px-4 py-2.5 rounded-xl bg-dark-900 border border-white/10 text-white text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-mono uppercase text-slate-400 mb-1">LinkedIn URL</label>
                        <input type="text" name="linkedin_url" value="{{ old('linkedin_url', $profile->linkedin_url) }}"
                            class="w-full px-4 py-2.5 rounded-xl bg-dark-900 border border-white/10 text-white text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-mono uppercase text-slate-400 mb-1">Instagram URL</label>
                        <input type="text" name="instagram_url" value="{{ old('instagram_url', $profile->instagram_url) }}"
                            class="w-full px-4 py-2.5 rounded-xl bg-dark-900 border border-white/10 text-white text-sm">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="px-6 py-3 rounded-xl font-semibold text-white bg-primary-600 hover:bg-primary-500 text-sm flex items-center gap-2">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        <span>Simpan Foto & Deskripsi Profil</span>
                    </button>
                </div>
            </form>
        </section>

        <!-- ======================================================= -->
        <!-- 2. KELOLA PROYEK (TAMBAH, EDIT, HAPUS FOTO & DESKRIPSI) -->
        <!-- ======================================================= -->
        <section id="section-proyek" class="glass-card rounded-3xl p-6 sm:p-8 space-y-6">
            <div>
                <h2 class="text-xl font-bold text-white flex items-center gap-2.5">
                    <i data-lucide="folder-git-2" class="w-5 h-5 text-primary-400"></i>
                    <span>2. Kelola Foto & Deskripsi Proyek ({{ $projects->count() }})</span>
                </h2>
                <p class="text-xs text-slate-400 mt-1">Tambah proyek baru dengan foto, edit deskripsi & ganti foto proyek yang sudah ada, atau hapus foto/proyek.</p>
            </div>

            <!-- Form Tambah Proyek Baru + Upload Foto -->
            <div class="p-5 rounded-2xl bg-dark-900/90 border border-emerald-500/30">
                <h3 class="text-sm font-bold text-emerald-400 uppercase font-mono mb-4 flex items-center gap-2">
                    <i data-lucide="plus-circle" class="w-4 h-4"></i>
                    <span>Tambah Proyek Baru (Foto & Deskripsi)</span>
                </h3>
                <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-mono uppercase text-slate-400 mb-1">Judul Proyek *</label>
                            <input type="text" name="title" required placeholder="Nama proyek..."
                                class="w-full px-4 py-2.5 rounded-xl bg-dark-950 border border-white/10 text-white text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-mono uppercase text-slate-400 mb-1">Kategori *</label>
                            <input type="text" name="category" required placeholder="Web Application / Data & Automation"
                                class="w-full px-4 py-2.5 rounded-xl bg-dark-950 border border-white/10 text-white text-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-mono uppercase text-emerald-300 mb-1">Upload Foto Sampul Proyek</label>
                            <input type="file" name="cover_image_file" accept="image/*"
                                class="w-full text-xs text-slate-300 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-600 file:text-white hover:file:bg-emerald-500">
                        </div>
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <label class="block text-xs font-mono uppercase text-emerald-300">Upload Foto Galeri Proyek (Bisa banyak foto)</label>
                                <button type="button" onclick="addGalleryInput(this)" class="text-[11px] font-semibold text-emerald-400 hover:text-emerald-300">+ Tambah Baris Foto</button>
                            </div>
                            <input type="file" name="gallery_images[]" accept="image/*" multiple
                                class="w-full text-xs text-slate-300 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-dark-800 file:text-slate-200 hover:file:bg-dark-700">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-mono uppercase text-slate-400 mb-1">Ringkasan Singkat</label>
                        <input type="text" name="summary" placeholder="Ringkasan 1-2 kalimat untuk kartu proyek..."
                            class="w-full px-4 py-2.5 rounded-xl bg-dark-950 border border-white/10 text-white text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-mono uppercase text-slate-400 mb-1">Deskripsi Lengkap Proyek *</label>
                        <textarea name="description" rows="3" required placeholder="Tuliskan deskripsi lengkap fitur, peran, dan hasil proyek..."
                            class="w-full px-4 py-2.5 rounded-xl bg-dark-950 border border-white/10 text-white text-sm"></textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-mono uppercase text-slate-400 mb-1">Teknologi (Pisahkan koma) *</label>
                            <input type="text" name="technologies" required placeholder="Laravel, MySQL, Python"
                                class="w-full px-4 py-2.5 rounded-xl bg-dark-950 border border-white/10 text-white text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-mono uppercase text-slate-400 mb-1">GitHub URL</label>
                            <input type="text" name="github_url" placeholder="https://github.com/ismail45z"
                                class="w-full px-4 py-2.5 rounded-xl bg-dark-950 border border-white/10 text-white text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-mono uppercase text-slate-400 mb-1">Demo URL</label>
                            <input type="text" name="demo_url" placeholder="https://..."
                                class="w-full px-4 py-2.5 rounded-xl bg-dark-950 border border-white/10 text-white text-sm">
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-2">
                        <label class="flex items-center gap-2 text-xs text-slate-300">
                            <input type="checkbox" name="is_featured" value="1" checked class="rounded bg-dark-900 border-white/20">
                            <span>Tandai sebagai Proyek Unggulan</span>
                        </label>
                        <button type="submit" class="px-6 py-2.5 rounded-xl font-semibold text-white bg-emerald-600 hover:bg-emerald-500 text-xs sm:text-sm flex items-center gap-2">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                            <span>Tambah Proyek & Foto</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Daftar Proyek Saat Ini (Bisa Edit Foto, Hapus Foto, Edit Deskripsi, Hapus Proyek) -->
            <div class="space-y-4">
                @foreach($projects as $proj)
                    <div class="p-5 rounded-2xl bg-dark-900/80 border border-white/10 space-y-4">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div class="flex items-center gap-4">
                                <img src="{{ asset($proj->cover_image ?? 'images/ti_3c_logo.jpg') }}?v={{ time() }}" alt="{{ $proj->title }}" class="w-20 h-16 rounded-xl object-cover border border-white/10 shrink-0">
                                <div>
                                    <span class="text-[11px] font-mono text-primary-400">{{ $proj->category }}</span>
                                    <h3 class="font-bold text-white text-base">{{ $proj->title }}</h3>
                                    <p class="text-xs text-slate-400 line-clamp-1">{{ $proj->summary ?? $proj->description }}</p>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 shrink-0">
                                <!-- 1-Click Direct Multiple Photo Upload for Project -->
                                <form action="{{ route('admin.projects.photos.upload', $proj) }}" method="POST" enctype="multipart/form-data" class="inline">
                                    @csrf
                                    <label class="cursor-pointer px-3.5 py-2 rounded-xl bg-emerald-500/20 hover:bg-emerald-500/30 text-emerald-300 border border-emerald-500/30 text-xs font-semibold flex items-center gap-1.5">
                                        <i data-lucide="upload" class="w-3.5 h-3.5"></i>
                                        <span>+ Upload Banyak Foto</span>
                                        <input type="file" name="gallery_images[]" accept="image/*" multiple class="hidden" onchange="quickUploadPhotos(this)">
                                    </label>
                                </form>

                                <button type="button" onclick="document.getElementById('edit-proj-{{ $proj->id }}').classList.toggle('hidden')"
                                    class="px-3.5 py-2 rounded-xl bg-primary-600/20 hover:bg-primary-600/30 text-primary-300 border border-primary-500/30 text-xs font-semibold flex items-center gap-1.5">
                                    <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                    <span>Edit Foto & Deskripsi</span>
                                </button>

                                <form action="{{ route('admin.projects.cover.delete', $proj) }}" method="POST" data-confirm="Hapus/reset foto sampul proyek ini?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-2 rounded-xl bg-amber-500/15 hover:bg-amber-500/25 text-amber-300 border border-amber-500/30 text-xs flex items-center gap-1" title="Hapus Foto Sampul">
                                        <i data-lucide="image-off" class="w-3.5 h-3.5"></i>
                                        <span>Hapus Foto</span>
                                    </button>
                                </form>

                                <form action="{{ route('admin.projects.delete', $proj) }}" method="POST" data-confirm="Hapus seluruh proyek ini beserta foto dan deskripsinya?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 rounded-xl bg-red-500/15 hover:bg-red-500/25 text-red-300 border border-red-500/30" title="Hapus Proyek">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Galeri Foto Proyek (Hanya tampil 6 foto awal + Tombol Lihat Semua & Hapus Semua Foto) -->
                        @if($proj->images->count() > 0)
                            <div class="pt-3 border-t border-white/5">
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                    <p class="text-[11px] font-mono text-slate-400">Galeri Foto Proyek ({{ $proj->images->count() }} foto):</p>
                                    <div class="flex items-center gap-3">
                                        @if($proj->images->count() > 6)
                                            <button type="button" onclick="toggleMorePhotos('more-proj-photos-{{ $proj->id }}', this, {{ $proj->images->count() - 6 }})" class="text-[11px] font-mono font-semibold text-primary-400 hover:text-primary-300">
                                                +{{ $proj->images->count() - 6 }} Foto Lainnya (Lihat Semua)
                                            </button>
                                        @endif
                                        <form action="{{ route('admin.projects.photos.deleteAll', $proj) }}" method="POST" data-confirm="Hapus SEMUA ({{ $proj->images->count() }}) foto pada proyek '{{ $proj->title }}'?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-red-500/15 hover:bg-red-500/25 border border-red-500/30 text-[11px] font-semibold text-red-300 flex items-center gap-1">
                                                <i data-lucide="trash-2" class="w-3 h-3"></i>
                                                <span>Hapus Semua Foto</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                <div class="flex flex-wrap gap-3">
                                    @foreach($proj->images->take(6) as $img)
                                        <div class="relative group w-24 h-16 rounded-xl overflow-hidden border border-white/10">
                                            <img src="{{ asset($img->image_path) }}" alt="" class="w-full h-full object-cover">
                                            <form action="{{ route('admin.projects.image.delete', $img) }}" method="POST" class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-1.5 rounded-lg bg-red-600 text-white text-[10px]" title="Hapus Foto Ini">
                                                    <i data-lucide="trash" class="w-3.5 h-3.5"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>
                                @if($proj->images->count() > 6)
                                    <div id="more-proj-photos-{{ $proj->id }}" class="hidden flex-wrap gap-3 mt-3">
                                        @foreach($proj->images->slice(6) as $img)
                                            <div class="relative group w-24 h-16 rounded-xl overflow-hidden border border-white/10">
                                                <img src="{{ asset($img->image_path) }}" alt="" class="w-full h-full object-cover">
                                                <form action="{{ route('admin.projects.image.delete', $img) }}" method="POST" class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="p-1.5 rounded-lg bg-red-600 text-white text-[10px]" title="Hapus Foto Ini">
                                                        <i data-lucide="trash" class="w-3.5 h-3.5"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endif

                        <!-- Form Collapse Edit Proyek (Foto & Deskripsi) -->
                        <form id="edit-proj-{{ $proj->id }}" action="{{ route('admin.projects.update', $proj) }}" method="POST" enctype="multipart/form-data" class="hidden pt-4 border-t border-white/10 space-y-4">
                            @csrf
                            @method('PUT')
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-mono uppercase text-slate-400 mb-1">Judul Proyek</label>
                                    <input type="text" name="title" value="{{ $proj->title }}" required
                                        class="w-full px-3.5 py-2 rounded-xl bg-dark-950 border border-white/10 text-white text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-mono uppercase text-slate-400 mb-1">Kategori</label>
                                    <input type="text" name="category" value="{{ $proj->category }}" required
                                        class="w-full px-3.5 py-2 rounded-xl bg-dark-950 border border-white/10 text-white text-sm">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-mono uppercase text-primary-300 mb-1">Ganti Foto Sampul Baru</label>
                                    <input type="file" name="cover_image_file" accept="image/*"
                                        class="w-full text-xs text-slate-300 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:bg-primary-600 file:text-white">
                                </div>
                                <div class="space-y-2">
                                    <div class="flex items-center justify-between">
                                        <label class="block text-xs font-mono uppercase text-primary-300">Tambah Foto ke Galeri Proyek (Bisa banyak foto)</label>
                                        <button type="button" onclick="addGalleryInput(this)" class="text-[11px] font-semibold text-emerald-400 hover:text-emerald-300">+ Tambah Baris Foto</button>
                                    </div>
                                    <input type="file" name="gallery_images[]" accept="image/*" multiple
                                        class="w-full text-xs text-slate-300 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:bg-dark-800 file:text-slate-200">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-mono uppercase text-slate-400 mb-1">Ringkasan Singkat</label>
                                <input type="text" name="summary" value="{{ $proj->summary }}"
                                    class="w-full px-3.5 py-2 rounded-xl bg-dark-950 border border-white/10 text-white text-sm">
                            </div>

                            <div>
                                <label class="block text-xs font-mono uppercase text-primary-300 mb-1">Edit Deskripsi Lengkap Proyek</label>
                                <textarea name="description" rows="4" required
                                    class="w-full px-3.5 py-2 rounded-xl bg-dark-950 border border-white/10 text-white text-sm">{{ $proj->description }}</textarea>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs font-mono uppercase text-slate-400 mb-1">Teknologi</label>
                                    <input type="text" name="technologies" value="{{ $proj->technologies }}" required
                                        class="w-full px-3.5 py-2 rounded-xl bg-dark-950 border border-white/10 text-white text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-mono uppercase text-slate-400 mb-1">GitHub URL</label>
                                    <input type="text" name="github_url" value="{{ $proj->github_url }}"
                                        class="w-full px-3.5 py-2 rounded-xl bg-dark-950 border border-white/10 text-white text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-mono uppercase text-slate-400 mb-1">Demo URL</label>
                                    <input type="text" name="demo_url" value="{{ $proj->demo_url }}"
                                        class="w-full px-3.5 py-2 rounded-xl bg-dark-950 border border-white/10 text-white text-sm">
                                </div>
                            </div>

                            <div class="flex items-center justify-between">
                                <label class="flex items-center gap-2 text-xs text-slate-300">
                                    <input type="checkbox" name="is_featured" value="1" {{ $proj->is_featured ? 'checked' : '' }} class="rounded bg-dark-900 border-white/20">
                                    <span>Proyek Unggulan</span>
                                </label>
                                <button type="submit" class="px-5 py-2 rounded-xl bg-primary-600 hover:bg-primary-500 text-white text-xs font-semibold flex items-center gap-1.5">
                                    <i data-lucide="save" class="w-3.5 h-3.5"></i>
                                    <span>Simpan Perubahan Proyek</span>
                                </button>
                            </div>
                        </form>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- ======================================================= -->
        <!-- 3. KELOLA PENGALAMAN & ORGANISASI (FOTO BUKTI & DESKRIPSI) -->
        <!-- ======================================================= -->
        <div id="section-organisasi" class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Pengalaman Kerja -->
            <section class="glass-card rounded-3xl p-6 space-y-5">
                <div>
                    <h2 class="text-lg font-bold text-white flex items-center gap-2">
                        <i data-lucide="briefcase" class="w-5 h-5 text-primary-400"></i>
                        <span>3. Pengalaman Kerja: Foto Bukti & Deskripsi ({{ $experiences->count() }})</span>
                    </h2>
                    <p class="text-xs text-slate-400 mt-1">Tambahkan foto dokumentasi magang/kerja beserta deskripsinya.</p>
                </div>

                @foreach($experiences as $exp)
                    <div class="p-4 rounded-2xl bg-dark-900/80 border border-white/10 space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <h3 class="font-bold text-white text-sm">{{ $exp->position }}</h3>
                                <p class="text-xs text-primary-400">{{ $exp->company }} ({{ $exp->start_date }} - {{ $exp->end_date }})</p>
                            </div>
                            <div class="flex flex-wrap items-center gap-1.5 shrink-0">
                                <!-- 1-Click Direct Photo Upload for Experience -->
                                <form action="{{ route('admin.experiences.photos.upload', $exp) }}" method="POST" enctype="multipart/form-data" class="inline">
                                    @csrf
                                    <label class="cursor-pointer px-2.5 py-1.5 rounded-lg bg-emerald-500/20 hover:bg-emerald-500/30 text-emerald-300 border border-emerald-500/30 text-xs font-semibold flex items-center gap-1">
                                        <i data-lucide="upload" class="w-3.5 h-3.5"></i>
                                        <span>+ Upload Foto</span>
                                        <input type="file" name="photos[]" accept="image/*" multiple class="hidden" onchange="quickUploadPhotos(this)">
                                    </label>
                                </form>

                                <button type="button" onclick="document.getElementById('edit-exp-{{ $exp->id }}').classList.toggle('hidden')" class="px-2.5 py-1.5 rounded-lg bg-primary-600/20 hover:bg-primary-600/30 text-primary-300 border border-primary-500/30 text-xs flex items-center gap-1">
                                    <i data-lucide="edit-2" class="w-3.5 h-3.5"></i>
                                    <span>Edit</span>
                                </button>
                                <form action="{{ route('admin.experiences.delete', $exp) }}" method="POST" data-confirm="Hapus pengalaman kerja ini?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg bg-red-500/15 hover:bg-red-500/25 text-red-300 text-xs">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <p class="text-xs text-slate-300 whitespace-pre-line">{{ $exp->description }}</p>

                        <!-- Tampilan Foto Bukti Pengalaman (Hanya tampil 6 foto awal + Tombol Lihat Semua & Hapus Semua Foto) -->
                        @if(count($exp->all_photos) > 0)
                            <div class="pt-2 border-t border-white/5">
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                    <p class="text-[11px] font-mono text-emerald-400">Foto Bukti / Dokumentasi ({{ count($exp->all_photos) }} foto):</p>
                                    <div class="flex items-center gap-3">
                                        @if(count($exp->all_photos) > 6)
                                            <button type="button" onclick="toggleMorePhotos('more-exp-photos-{{ $exp->id }}', this, {{ count($exp->all_photos) - 6 }})" class="text-[11px] font-mono font-semibold text-emerald-400 hover:text-emerald-300">
                                                +{{ count($exp->all_photos) - 6 }} Foto Lainnya (Lihat Semua)
                                            </button>
                                        @endif
                                        <form action="{{ route('admin.experiences.photos.deleteAll', $exp) }}" method="POST" data-confirm="Hapus SEMUA ({{ count($exp->all_photos) }}) foto bukti pada pengalaman '{{ $exp->position }}'?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-red-500/15 hover:bg-red-500/25 border border-red-500/30 text-[11px] font-semibold text-red-300 flex items-center gap-1">
                                                <i data-lucide="trash-2" class="w-3 h-3"></i>
                                                <span>Hapus Semua Foto</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                <div class="flex flex-wrap gap-2.5">
                                    @foreach(array_slice($exp->all_photos, 0, 6) as $photoPath)
                                        <div class="relative group w-24 h-16 rounded-xl overflow-hidden border border-white/15">
                                            <img src="{{ asset($photoPath) }}" alt="Bukti Pengalaman" class="w-full h-full object-cover">
                                            <form action="{{ route('admin.experiences.photo.delete', $exp) }}" method="POST" class="absolute inset-0 bg-black/65 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="photo_path" value="{{ $photoPath }}">
                                                <button type="submit" class="p-1.5 rounded-lg bg-red-600 text-white text-[10px]" title="Hapus Foto Bukti Ini">
                                                    <i data-lucide="trash" class="w-3.5 h-3.5"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>
                                @if(count($exp->all_photos) > 6)
                                    <div id="more-exp-photos-{{ $exp->id }}" class="hidden flex-wrap gap-2.5 mt-2.5">
                                        @foreach(array_slice($exp->all_photos, 6) as $photoPath)
                                            <div class="relative group w-24 h-16 rounded-xl overflow-hidden border border-white/15">
                                                <img src="{{ asset($photoPath) }}" alt="Bukti Pengalaman" class="w-full h-full object-cover">
                                                <form action="{{ route('admin.experiences.photo.delete', $exp) }}" method="POST" class="absolute inset-0 bg-black/65 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity">
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="hidden" name="photo_path" value="{{ $photoPath }}">
                                                    <button type="submit" class="p-1.5 rounded-lg bg-red-600 text-white text-[10px]" title="Hapus Foto Bukti Ini">
                                                        <i data-lucide="trash" class="w-3.5 h-3.5"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endif

                        <!-- Form Edit Pengalaman + Upload Foto Bukti -->
                        <form id="edit-exp-{{ $exp->id }}" action="{{ route('admin.experiences.update', $exp) }}" method="POST" enctype="multipart/form-data" class="hidden pt-3 border-t border-white/10 space-y-2.5">
                            @csrf
                            @method('PUT')
                            <input type="text" name="position" value="{{ $exp->position }}" required class="w-full px-3 py-2 rounded-xl bg-dark-950 border border-white/10 text-white text-xs">
                            <input type="text" name="company" value="{{ $exp->company }}" required class="w-full px-3 py-2 rounded-xl bg-dark-950 border border-white/10 text-white text-xs">
                            <div class="grid grid-cols-2 gap-2">
                                <input type="text" name="start_date" value="{{ $exp->start_date }}" required class="w-full px-3 py-2 rounded-xl bg-dark-950 border border-white/10 text-white text-xs">
                                <input type="text" name="end_date" value="{{ $exp->end_date }}" required class="w-full px-3 py-2 rounded-xl bg-dark-950 border border-white/10 text-white text-xs">
                            </div>
                            <div>
                                <label class="block text-[11px] font-mono uppercase text-primary-300 mb-1">Upload Tambah Foto Bukti Kegiatan (Bisa pilih > 1 foto)</label>
                                <input type="file" name="photos[]" accept="image/*" multiple class="w-full text-xs text-slate-300 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:bg-primary-600 file:text-white">
                            </div>
                            <textarea name="description" rows="4" required class="w-full px-3 py-2 rounded-xl bg-dark-950 border border-white/10 text-white text-xs">{{ $exp->description }}</textarea>
                            <button type="submit" class="px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-500 text-white text-xs font-semibold flex items-center gap-1.5">
                                <i data-lucide="save" class="w-3.5 h-3.5"></i>
                                <span>Simpan Foto & Deskripsi</span>
                            </button>
                        </form>
                    </div>
                @endforeach

                <!-- Tambah Pengalaman Baru + Foto Bukti -->
                <form action="{{ route('admin.experiences.store') }}" method="POST" enctype="multipart/form-data" class="pt-4 border-t border-white/10 space-y-2.5">
                    @csrf
                    <p class="text-xs font-mono uppercase text-emerald-400 font-bold">+ Tambah Pengalaman Baru (Foto Bukti & Deskripsi)</p>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" name="position" required placeholder="Posisi / Jabatan *" class="w-full px-3 py-2 rounded-xl bg-dark-900 border border-white/10 text-white text-xs">
                        <input type="text" name="company" required placeholder="Nama Perusahaan *" class="w-full px-3 py-2 rounded-xl bg-dark-900 border border-white/10 text-white text-xs">
                    </div>
                    <div class="grid grid-cols-3 gap-2">
                        <input type="text" name="location" placeholder="Lokasi (Pontianak)" class="w-full px-3 py-2 rounded-xl bg-dark-900 border border-white/10 text-white text-xs">
                        <input type="text" name="start_date" required placeholder="Mulai (Nov 2025) *" class="w-full px-3 py-2 rounded-xl bg-dark-900 border border-white/10 text-white text-xs">
                        <input type="text" name="end_date" required placeholder="Selesai (Jan 2026) *" class="w-full px-3 py-2 rounded-xl bg-dark-900 border border-white/10 text-white text-xs">
                    </div>
                    <div>
                        <label class="block text-[11px] font-mono uppercase text-emerald-300 mb-1">Upload Foto Bukti Dokumentasi Magang/Kerja (Bisa > 1 foto)</label>
                        <input type="file" name="photos[]" accept="image/*" multiple class="w-full text-xs text-slate-300 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:bg-emerald-600 file:text-white">
                    </div>
                    <textarea name="description" rows="3" required placeholder="Deskripsi tugas dan pencapaian *" class="w-full px-3 py-2 rounded-xl bg-dark-900 border border-white/10 text-white text-xs"></textarea>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold flex items-center gap-1.5">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                        <span>Tambah Pengalaman & Foto</span>
                    </button>
                </form>
            </section>

            <!-- Organisasi -->
            <section class="glass-card rounded-3xl p-6 space-y-5">
                <div>
                    <h2 class="text-lg font-bold text-white flex items-center gap-2">
                        <i data-lucide="users" class="w-5 h-5 text-cyan-400"></i>
                        <span>4. Organisasi: Foto Bukti & Deskripsi ({{ $organizations->count() }})</span>
                    </h2>
                    <p class="text-xs text-slate-400 mt-1">Tambahkan foto bukti keikutsertaan organisasi (SK, sertifikat, atau foto kegiatan) beserta deskripsi.</p>
                </div>

                @foreach($organizations as $org)
                    <div class="p-4 rounded-2xl bg-dark-900/80 border border-white/10 space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <h3 class="font-bold text-white text-sm">{{ $org->role }}</h3>
                                <p class="text-xs text-cyan-400">{{ $org->organization_name }} ({{ $org->period }})</p>
                            </div>
                            <div class="flex flex-wrap items-center gap-1.5 shrink-0">
                                <!-- 1-Click Direct Photo Upload for Organization -->
                                <form action="{{ route('admin.organizations.photos.upload', $org) }}" method="POST" enctype="multipart/form-data" class="inline">
                                    @csrf
                                    <label class="cursor-pointer px-2.5 py-1.5 rounded-lg bg-emerald-500/20 hover:bg-emerald-500/30 text-emerald-300 border border-emerald-500/30 text-xs font-semibold flex items-center gap-1">
                                        <i data-lucide="upload" class="w-3.5 h-3.5"></i>
                                        <span>+ Upload Foto</span>
                                        <input type="file" name="photos[]" accept="image/*" multiple class="hidden" onchange="quickUploadPhotos(this)">
                                    </label>
                                </form>

                                <button type="button" onclick="document.getElementById('edit-org-{{ $org->id }}').classList.toggle('hidden')" class="px-2.5 py-1.5 rounded-lg bg-cyan-500/20 hover:bg-cyan-500/30 text-cyan-300 border border-cyan-500/30 text-xs flex items-center gap-1">
                                    <i data-lucide="edit-2" class="w-3.5 h-3.5"></i>
                                    <span>Edit</span>
                                </button>
                                <form action="{{ route('admin.organizations.delete', $org) }}" method="POST" data-confirm="Hapus data organisasi ini?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg bg-red-500/15 hover:bg-red-500/25 text-red-300 text-xs">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <p class="text-xs text-slate-300 leading-relaxed">{{ $org->description }}</p>

                        <!-- Tampilan Foto Bukti Organisasi (Hanya tampil 6 foto awal + Tombol Lihat Semua & Hapus Semua Foto) -->
                        @if(count($org->all_photos) > 0)
                            <div class="pt-2 border-t border-white/5">
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                    <p class="text-[11px] font-mono text-cyan-400">Foto Bukti Keikutsertaan Organisasi ({{ count($org->all_photos) }} foto):</p>
                                    <div class="flex items-center gap-3">
                                        @if(count($org->all_photos) > 6)
                                            <button type="button" onclick="toggleMorePhotos('more-org-photos-{{ $org->id }}', this, {{ count($org->all_photos) - 6 }})" class="text-[11px] font-mono font-semibold text-cyan-400 hover:text-cyan-300">
                                                +{{ count($org->all_photos) - 6 }} Foto Lainnya (Lihat Semua)
                                            </button>
                                        @endif
                                        <form action="{{ route('admin.organizations.photos.deleteAll', $org) }}" method="POST" data-confirm="Hapus SEMUA ({{ count($org->all_photos) }}) foto bukti pada organisasi '{{ $org->role }}'?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-red-500/15 hover:bg-red-500/25 border border-red-500/30 text-[11px] font-semibold text-red-300 flex items-center gap-1">
                                                <i data-lucide="trash-2" class="w-3 h-3"></i>
                                                <span>Hapus Semua Foto</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                <div class="flex flex-wrap gap-2.5">
                                    @foreach(array_slice($org->all_photos, 0, 6) as $photoPath)
                                        <div class="relative group w-24 h-16 rounded-xl overflow-hidden border border-white/15">
                                            <img src="{{ asset($photoPath) }}" alt="Bukti Organisasi" class="w-full h-full object-cover">
                                            <form action="{{ route('admin.organizations.photo.delete', $org) }}" method="POST" class="absolute inset-0 bg-black/65 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="photo_path" value="{{ $photoPath }}">
                                                <button type="submit" class="p-1.5 rounded-lg bg-red-600 text-white text-[10px]" title="Hapus Foto Bukti Ini">
                                                    <i data-lucide="trash" class="w-3.5 h-3.5"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>
                                @if(count($org->all_photos) > 6)
                                    <div id="more-org-photos-{{ $org->id }}" class="hidden flex-wrap gap-2.5 mt-2.5">
                                        @foreach(array_slice($org->all_photos, 6) as $photoPath)
                                            <div class="relative group w-24 h-16 rounded-xl overflow-hidden border border-white/15">
                                                <img src="{{ asset($photoPath) }}" alt="Bukti Organisasi" class="w-full h-full object-cover">
                                                <form action="{{ route('admin.organizations.photo.delete', $org) }}" method="POST" class="absolute inset-0 bg-black/65 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity">
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="hidden" name="photo_path" value="{{ $photoPath }}">
                                                    <button type="submit" class="p-1.5 rounded-lg bg-red-600 text-white text-[10px]" title="Hapus Foto Bukti Ini">
                                                        <i data-lucide="trash" class="w-3.5 h-3.5"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endif

                        <!-- Form Edit Organisasi + Upload Foto Bukti -->
                        <form id="edit-org-{{ $org->id }}" action="{{ route('admin.organizations.update', $org) }}" method="POST" enctype="multipart/form-data" class="hidden pt-3 border-t border-white/10 space-y-2.5">
                            @csrf
                            @method('PUT')
                            <input type="text" name="role" value="{{ $org->role }}" required class="w-full px-3 py-2 rounded-xl bg-dark-950 border border-white/10 text-white text-xs">
                            <input type="text" name="organization_name" value="{{ $org->organization_name }}" required class="w-full px-3 py-2 rounded-xl bg-dark-950 border border-white/10 text-white text-xs">
                            <input type="text" name="period" value="{{ $org->period }}" required class="w-full px-3 py-2 rounded-xl bg-dark-950 border border-white/10 text-white text-xs">
                            <div class="space-y-2">
                                <div class="flex items-center justify-between">
                                    <label class="block text-[11px] font-mono uppercase text-cyan-300">Upload Foto Bukti Organisasi (Bisa banyak foto sekaligus)</label>
                                    <button type="button" onclick="addPhotoInput(this)" class="text-[11px] font-semibold text-emerald-400 hover:text-emerald-300">+ Tambah Baris Foto</button>
                                </div>
                                <input type="file" name="photos[]" accept="image/*" multiple class="w-full text-xs text-slate-300 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:bg-cyan-600 file:text-white">
                            </div>
                            <textarea name="description" rows="3" required class="w-full px-3 py-2 rounded-xl bg-dark-950 border border-white/10 text-white text-xs">{{ $org->description }}</textarea>
                            <button type="submit" class="px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-500 text-white text-xs font-semibold flex items-center gap-1.5">
                                <i data-lucide="save" class="w-3.5 h-3.5"></i>
                                <span>Simpan Foto Bukti & Deskripsi</span>
                            </button>
                        </form>
                    </div>
                @endforeach

                <!-- Tambah Organisasi Baru + Upload Foto Bukti -->
                <form action="{{ route('admin.organizations.store') }}" method="POST" enctype="multipart/form-data" class="pt-4 border-t border-white/10 space-y-2.5">
                    @csrf
                    <p class="text-xs font-mono uppercase text-emerald-400 font-bold">+ Tambah Organisasi Baru (Foto Bukti & Deskripsi)</p>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" name="role" required placeholder="Jabatan (Ketua Umum) *" class="w-full px-3 py-2 rounded-xl bg-dark-900 border border-white/10 text-white text-xs">
                        <input type="text" name="period" required placeholder="Periode (Jan 2025 - Jan 2026) *" class="w-full px-3 py-2 rounded-xl bg-dark-900 border border-white/10 text-white text-xs">
                    </div>
                    <input type="text" name="organization_name" required placeholder="Nama Organisasi *" class="w-full px-3 py-2 rounded-xl bg-dark-900 border border-white/10 text-white text-xs">
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <label class="block text-[11px] font-mono uppercase text-emerald-300">Upload Foto Bukti Keikutsertaan Organisasi (Bisa banyak foto)</label>
                            <button type="button" onclick="addPhotoInput(this)" class="text-[11px] font-semibold text-emerald-400 hover:text-emerald-300">+ Tambah Baris Foto</button>
                        </div>
                        <input type="file" name="photos[]" accept="image/*" multiple class="w-full text-xs text-slate-300 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:bg-emerald-600 file:text-white">
                    </div>
                    <textarea name="description" rows="3" required placeholder="Deskripsi kegiatan dan kontribusi organisasi *" class="w-full px-3 py-2 rounded-xl bg-dark-900 border border-white/10 text-white text-xs"></textarea>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold flex items-center gap-1.5">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                        <span>Tambah Organisasi & Foto Bukti</span>
                    </button>
                </form>
            </section>
        </div>

        <!-- ======================================================= -->
        <!-- 5. KELOLA PENDIDIKAN & SERTIFIKAT (UPLOAD FOTO BUKTI)   -->
        <!-- ======================================================= -->
        <div id="section-sertifikat" class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Pendidikan -->
            <section class="glass-card rounded-3xl p-6 space-y-5">
                <div>
                    <h2 class="text-lg font-bold text-white flex items-center gap-2">
                        <i data-lucide="graduation-cap" class="w-5 h-5 text-primary-400"></i>
                        <span>5. Pendidikan & Deskripsi ({{ $educations->count() }})</span>
                    </h2>
                    <p class="text-xs text-slate-400 mt-1">Kelola riwayat pendidikan, IPK, dan deskripsi tugas akhir.</p>
                </div>

                @foreach($educations as $edu)
                    <div class="p-4 rounded-2xl bg-dark-900/80 border border-white/10 space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <h3 class="font-bold text-white text-sm">{{ $edu->institution }}</h3>
                                <p class="text-xs text-primary-400">{{ $edu->degree }} - {{ $edu->field_of_study }} ({{ $edu->start_year }} - {{ $edu->end_year }})</p>
                                @if($edu->grade_gpa)
                                    <span class="inline-block mt-1 px-2 py-0.5 rounded bg-emerald-500/15 text-emerald-300 text-[11px] font-mono">{{ $edu->grade_gpa }}</span>
                                @endif
                            </div>
                            <div class="flex items-center gap-1.5 shrink-0">
                                <button type="button" onclick="document.getElementById('edit-edu-{{ $edu->id }}').classList.toggle('hidden')" class="px-2.5 py-1.5 rounded-lg bg-primary-600/20 text-primary-300 border border-primary-500/30 text-xs flex items-center gap-1">
                                    <i data-lucide="edit-2" class="w-3.5 h-3.5"></i>
                                    <span>Edit</span>
                                </button>
                                <form action="{{ route('admin.educations.delete', $edu) }}" method="POST" data-confirm="Hapus data pendidikan ini?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg bg-red-500/15 text-red-300 text-xs">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                        <p class="text-xs text-slate-300 leading-relaxed">{{ $edu->description }}</p>

                        <form id="edit-edu-{{ $edu->id }}" action="{{ route('admin.educations.update', $edu) }}" method="POST" class="hidden pt-3 border-t border-white/10 space-y-2.5">
                            @csrf
                            @method('PUT')
                            <input type="text" name="institution" value="{{ $edu->institution }}" required placeholder="Institusi" class="w-full px-3 py-2 rounded-xl bg-dark-950 border border-white/10 text-white text-xs">
                            <div class="grid grid-cols-2 gap-2">
                                <input type="text" name="degree" value="{{ $edu->degree }}" required placeholder="Jenjang (D-III)" class="w-full px-3 py-2 rounded-xl bg-dark-950 border border-white/10 text-white text-xs">
                                <input type="text" name="field_of_study" value="{{ $edu->field_of_study }}" required placeholder="Program Studi" class="w-full px-3 py-2 rounded-xl bg-dark-950 border border-white/10 text-white text-xs">
                            </div>
                            <div class="grid grid-cols-3 gap-2">
                                <input type="text" name="start_year" value="{{ $edu->start_year }}" required placeholder="Mulai" class="w-full px-3 py-2 rounded-xl bg-dark-950 border border-white/10 text-white text-xs">
                                <input type="text" name="end_year" value="{{ $edu->end_year }}" required placeholder="Selesai" class="w-full px-3 py-2 rounded-xl bg-dark-950 border border-white/10 text-white text-xs">
                                <input type="text" name="grade_gpa" value="{{ $edu->grade_gpa }}" placeholder="IPK" class="w-full px-3 py-2 rounded-xl bg-dark-950 border border-white/10 text-white text-xs">
                            </div>
                            <textarea name="description" rows="3" class="w-full px-3 py-2 rounded-xl bg-dark-950 border border-white/10 text-white text-xs">{{ $edu->description }}</textarea>
                            <button type="submit" class="px-4 py-2 rounded-xl bg-primary-600 text-white text-xs font-semibold">Simpan Pendidikan</button>
                        </form>
                    </div>
                @endforeach

                <form action="{{ route('admin.educations.store') }}" method="POST" class="pt-4 border-t border-white/10 space-y-2.5">
                    @csrf
                    <p class="text-xs font-mono uppercase text-emerald-400 font-bold">+ Tambah Pendidikan Baru</p>
                    <input type="text" name="institution" required placeholder="Nama Universitas / Politeknik *" class="w-full px-3 py-2 rounded-xl bg-dark-900 border border-white/10 text-white text-xs">
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" name="degree" required placeholder="Jenjang (D-III / S1) *" class="w-full px-3 py-2 rounded-xl bg-dark-900 border border-white/10 text-white text-xs">
                        <input type="text" name="field_of_study" required placeholder="Program Studi *" class="w-full px-3 py-2 rounded-xl bg-dark-900 border border-white/10 text-white text-xs">
                    </div>
                    <div class="grid grid-cols-3 gap-2">
                        <input type="text" name="start_year" required placeholder="Mulai (Sep 2023) *" class="w-full px-3 py-2 rounded-xl bg-dark-900 border border-white/10 text-white text-xs">
                        <input type="text" name="end_year" required placeholder="Selesai (Okt 2026) *" class="w-full px-3 py-2 rounded-xl bg-dark-900 border border-white/10 text-white text-xs">
                        <input type="text" name="grade_gpa" placeholder="IPK 3,73 / 4,00" class="w-full px-3 py-2 rounded-xl bg-dark-900 border border-white/10 text-white text-xs">
                    </div>
                    <textarea name="description" rows="2" placeholder="Deskripsi fokus studi & tugas akhir" class="w-full px-3 py-2 rounded-xl bg-dark-900 border border-white/10 text-white text-xs"></textarea>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold">Tambah Pendidikan</button>
                </form>
            </section>

            <!-- Sertifikat & Penghargaan (Dengan Upload PDF / Foto Bukti Sertifikat) -->
            <section class="glass-card rounded-3xl p-6 space-y-5">
                <div>
                    <h2 class="text-lg font-bold text-white flex items-center gap-2">
                        <i data-lucide="award" class="w-5 h-5 text-amber-400"></i>
                        <span>6. Sertifikat & Penghargaan: Upload PDF / Foto ({{ $certifications->count() }})</span>
                    </h2>
                    <p class="text-xs text-slate-400 mt-1">Upload dokumen PDF atau foto/scan bukti sertifikat (BNSP, Lomba, dll.) agar tampil di halaman portofolio.</p>
                </div>

                @foreach($certifications as $cert)
                    <div class="p-4 rounded-2xl bg-dark-900/80 border border-white/10 space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <h3 class="font-bold text-white text-sm">{{ $cert->title }}</h3>
                                <p class="text-xs text-amber-400">{{ $cert->issuer }} ({{ $cert->issue_date }})</p>
                            </div>
                            <div class="flex flex-wrap items-center gap-1.5 shrink-0">
                                <!-- 1-Click Direct PDF/Photo Upload for Certification -->
                                <form action="{{ route('admin.certifications.file.upload', $cert) }}" method="POST" enctype="multipart/form-data" class="inline">
                                    @csrf
                                    <label class="cursor-pointer px-2.5 py-1.5 rounded-lg bg-emerald-500/20 hover:bg-emerald-500/30 text-emerald-300 border border-emerald-500/30 text-xs font-semibold flex items-center gap-1">
                                        <i data-lucide="upload" class="w-3.5 h-3.5"></i>
                                        <span>+ Upload PDF / Foto</span>
                                        <input type="file" name="certificate_photo" accept="application/pdf,.pdf,image/*" class="hidden" onchange="quickUploadPhotos(this)">
                                    </label>
                                </form>

                                <button type="button" onclick="document.getElementById('edit-cert-{{ $cert->id }}').classList.toggle('hidden')" class="px-2.5 py-1.5 rounded-lg bg-amber-500/20 text-amber-300 border border-amber-500/30 text-xs flex items-center gap-1">
                                    <i data-lucide="edit-2" class="w-3.5 h-3.5"></i>
                                    <span>Edit</span>
                                </button>
                                <form action="{{ route('admin.certifications.delete', $cert) }}" method="POST" data-confirm="Hapus sertifikat/penghargaan ini?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg bg-red-500/15 text-red-300 text-xs">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                    </button>
                                </form>
                            </div>
                        </div>

                        @if(!empty($cert->certificate_file))
                            @php
                                $isCertPdf = \Illuminate\Support\Str::endsWith(strtolower($cert->certificate_file), '.pdf');
                            @endphp
                            <div class="pt-2 border-t border-white/5 flex flex-wrap items-center justify-between gap-3">
                                @if($isCertPdf)
                                    <div class="flex items-center gap-3 p-2.5 rounded-xl bg-dark-950 border border-amber-500/30">
                                        <div class="p-2 rounded-lg bg-red-500/20 text-red-400">
                                            <i data-lucide="file-text" class="w-5 h-5"></i>
                                        </div>
                                        <div>
                                            <p class="text-xs font-semibold text-white">Dokumen Sertifikat (PDF)</p>
                                            <a href="{{ asset($cert->certificate_file) }}" target="_blank" class="text-[11px] font-mono text-amber-400 hover:underline flex items-center gap-1">
                                                <span>Lihat / Buka File PDF</span>
                                                <i data-lucide="external-link" class="w-3 h-3"></i>
                                            </a>
                                        </div>
                                    </div>
                                @else
                                    <div class="flex items-center gap-3">
                                        <div class="relative group w-28 h-20 rounded-xl overflow-hidden border border-white/15">
                                            <img src="{{ asset($cert->certificate_file) }}" alt="{{ $cert->title }}" class="w-full h-full object-cover">
                                        </div>
                                        <span class="text-[11px] font-mono text-emerald-400">✓ Foto bukti sertifikat terpasang</span>
                                    </div>
                                @endif

                                <form action="{{ route('admin.certifications.photo.delete', $cert) }}" method="POST" data-confirm="Hapus file bukti (PDF/Foto) sertifikat ini?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-red-500/15 hover:bg-red-500/25 border border-red-500/30 text-red-300 text-xs flex items-center gap-1">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        <span>Hapus File Bukti</span>
                                    </button>
                                </form>
                            </div>
                        @endif

                        <form id="edit-cert-{{ $cert->id }}" action="{{ route('admin.certifications.update', $cert) }}" method="POST" enctype="multipart/form-data" class="hidden pt-3 border-t border-white/10 space-y-2.5">
                            @csrf
                            @method('PUT')
                            <input type="text" name="title" value="{{ $cert->title }}" required placeholder="Nama Sertifikat / Penghargaan" class="w-full px-3 py-2 rounded-xl bg-dark-950 border border-white/10 text-white text-xs">
                            <div class="grid grid-cols-2 gap-2">
                                <input type="text" name="issuer" value="{{ $cert->issuer }}" required placeholder="Penerbit (BNSP - KOMDIGI)" class="w-full px-3 py-2 rounded-xl bg-dark-950 border border-white/10 text-white text-xs">
                                <input type="text" name="issue_date" value="{{ $cert->issue_date }}" required placeholder="Tanggal (Apr 2025)" class="w-full px-3 py-2 rounded-xl bg-dark-950 border border-white/10 text-white text-xs">
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <input type="text" name="credential_id" value="{{ $cert->credential_id }}" placeholder="ID Kredensial" class="w-full px-3 py-2 rounded-xl bg-dark-950 border border-white/10 text-white text-xs">
                                <input type="text" name="credential_url" value="{{ $cert->credential_url }}" placeholder="URL Verifikasi" class="w-full px-3 py-2 rounded-xl bg-dark-950 border border-white/10 text-white text-xs">
                            </div>
                            <div>
                                <label class="block text-[11px] font-mono uppercase text-amber-300 mb-1">Upload File Bukti Sertifikat (Format PDF atau Foto JPG/PNG)</label>
                                <input type="file" name="certificate_photo" accept="application/pdf,.pdf,image/*" class="w-full text-xs text-slate-300 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:bg-amber-600 file:text-white">
                            </div>
                            <button type="submit" class="px-4 py-2 rounded-xl bg-primary-600 text-white text-xs font-semibold">Simpan Sertifikat & File</button>
                        </form>
                    </div>
                @endforeach

                <form action="{{ route('admin.certifications.store') }}" method="POST" enctype="multipart/form-data" class="pt-4 border-t border-white/10 space-y-2.5">
                    @csrf
                    <p class="text-xs font-mono uppercase text-emerald-400 font-bold">+ Tambah Sertifikat / Penghargaan Baru (PDF / Foto)</p>
                    <input type="text" name="title" required placeholder="Nama Sertifikat / Penghargaan *" class="w-full px-3 py-2 rounded-xl bg-dark-900 border border-white/10 text-white text-xs">
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" name="issuer" required placeholder="Penyelenggara / Penerbit *" class="w-full px-3 py-2 rounded-xl bg-dark-900 border border-white/10 text-white text-xs">
                        <input type="text" name="issue_date" required placeholder="Bulan & Tahun (Apr 2025) *" class="w-full px-3 py-2 rounded-xl bg-dark-900 border border-white/10 text-white text-xs">
                    </div>
                    <div>
                        <label class="block text-[11px] font-mono uppercase text-emerald-300 mb-1">Upload File Bukti Sertifikat (Format PDF atau Foto JPG/PNG)</label>
                        <input type="file" name="certificate_photo" accept="application/pdf,.pdf,image/*" class="w-full text-xs text-slate-300 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:bg-emerald-600 file:text-white">
                    </div>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold">Tambah Sertifikat & File</button>
                </form>
            </section>
        </div>

        <!-- ======================================================= -->
        <!-- 7. KOTAK MASUK PESAN PENGUNJUNG                         -->
        <!-- ======================================================= -->
        <section class="glass-card rounded-3xl p-6 sm:p-8">
            <h2 class="text-xl font-bold text-white flex items-center gap-2.5 mb-6">
                <i data-lucide="inbox" class="w-5 h-5 text-primary-400"></i>
                <span>5. Pesan Masuk Pengunjung</span>
                @if($unreadCount > 0)
                    <span class="px-2.5 py-0.5 rounded-full text-xs bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 font-mono">
                        {{ $unreadCount }} baru
                    </span>
                @endif
            </h2>

            <div class="space-y-4">
                @forelse($messages as $msg)
                    <div class="p-5 rounded-2xl bg-dark-900/80 border {{ $msg->is_read ? 'border-white/5' : 'border-primary-500/40' }} flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                        <div class="space-y-1.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-bold text-white text-sm">{{ $msg->sender_name }}</span>
                                <a href="mailto:{{ $msg->sender_email }}" class="text-xs font-mono text-primary-400 hover:underline">&lt;{{ $msg->sender_email }}&gt;</a>
                                <span class="text-xs text-slate-500 font-mono">• {{ $msg->created_at?->diffForHumans() }}</span>
                            </div>
                            <p class="text-sm font-semibold text-slate-200">{{ $msg->subject }}</p>
                            <p class="text-xs text-slate-300 leading-relaxed">{{ $msg->message }}</p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            @if(!$msg->is_read)
                                <form action="{{ route('admin.messages.read', $msg) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-emerald-500/15 hover:bg-emerald-500/25 text-emerald-300 border border-emerald-500/30 text-xs flex items-center gap-1">
                                        <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                        <span>Dibaca</span>
                                    </button>
                                </form>
                            @endif
                            <form action="{{ route('admin.messages.delete', $msg) }}" method="POST" data-confirm="Hapus pesan pengunjung ini?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 rounded-xl bg-red-500/15 hover:bg-red-500/25 text-red-300 border border-red-500/30 text-xs">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-400 text-center py-6">Belum ada pesan masuk.</p>
                @endforelse
            </div>
        </section>
    </main>

    <!-- ======================================================= -->
    <!-- POP-UP MODAL NOTIFIKASI BERHASIL / ERROR                -->
    <!-- ======================================================= -->
    <div id="popupNotifModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm transition-opacity">
        <div class="glass-card rounded-3xl max-w-sm w-full p-6 text-center shadow-2xl border border-white/15 transform transition-all scale-100">
            <div id="popupNotifIconWrap" class="w-16 h-16 rounded-full bg-emerald-500/20 border border-emerald-500/40 text-emerald-400 flex items-center justify-center mx-auto mb-4 shadow-[0_0_25px_rgba(16,185,129,0.3)]">
                <i id="popupNotifIcon" data-lucide="check-circle-2" class="w-8 h-8"></i>
            </div>
            <h3 id="popupNotifTitle" class="text-xl font-bold text-white mb-2">Berhasil!</h3>
            <p id="popupNotifMessage" class="text-sm text-slate-300 leading-relaxed mb-6">Data berhasil disimpan.</p>
            <button type="button" onclick="closePopupNotif()" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-sm transition-all shadow-lg shadow-emerald-600/30">
                Oke, Mengerti
            </button>
        </div>
    </div>

    <!-- ======================================================= -->
    <!-- POP-UP MODAL KONFIRMASI HAPUS                           -->
    <!-- ======================================================= -->
    <div id="popupConfirmModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm">
        <div class="glass-card rounded-3xl max-w-sm w-full p-6 text-center shadow-2xl border border-red-500/30">
            <div class="w-16 h-16 rounded-full bg-red-500/20 border border-red-500/40 text-red-400 flex items-center justify-center mx-auto mb-4 shadow-[0_0_25px_rgba(239,68,68,0.25)]">
                <i data-lucide="trash-2" class="w-8 h-8"></i>
            </div>
            <h3 class="text-xl font-bold text-white mb-2">Konfirmasi Hapus</h3>
            <p id="popupConfirmMessage" class="text-sm text-slate-300 leading-relaxed mb-6">Apakah Anda yakin ingin menghapus data/foto ini?</p>
            <div class="grid grid-cols-2 gap-3">
                <button type="button" id="popupConfirmCancelBtn" class="py-2.5 rounded-xl bg-dark-850 hover:bg-dark-800 border border-white/10 text-slate-300 hover:text-white font-semibold text-sm transition-all">
                    Batal
                </button>
                <button type="button" id="popupConfirmOkBtn" class="py-2.5 rounded-xl bg-red-600 hover:bg-red-500 text-white font-semibold text-sm transition-all shadow-lg shadow-red-600/30">
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();

        let popupTimer = null;

        function showPopupNotif(message, type = 'success') {
            const modal = document.getElementById('popupNotifModal');
            const title = document.getElementById('popupNotifTitle');
            const msgEl = document.getElementById('popupNotifMessage');
            const iconWrap = document.getElementById('popupNotifIconWrap');

            msgEl.textContent = message;
            if (type === 'error') {
                title.textContent = 'Gagal!';
                iconWrap.className = 'w-16 h-16 rounded-full bg-red-500/20 border border-red-500/40 text-red-400 flex items-center justify-center mx-auto mb-4 shadow-[0_0_25px_rgba(239,68,68,0.3)]';
                iconWrap.innerHTML = '<i data-lucide="alert-circle" class="w-8 h-8"></i>';
            } else {
                title.textContent = 'Berhasil!';
                iconWrap.className = 'w-16 h-16 rounded-full bg-emerald-500/20 border border-emerald-500/40 text-emerald-400 flex items-center justify-center mx-auto mb-4 shadow-[0_0_25px_rgba(16,185,129,0.3)]';
                iconWrap.innerHTML = '<i data-lucide="check-circle-2" class="w-8 h-8"></i>';
            }

            modal.classList.remove('hidden');
            lucide.createIcons();

            if (popupTimer) clearTimeout(popupTimer);
            popupTimer = setTimeout(() => {
                closePopupNotif();
            }, 2500);
        }

        function closePopupNotif() {
            document.getElementById('popupNotifModal').classList.add('hidden');
        }

        function askPopupConfirm(message) {
            return new Promise((resolve) => {
                const modal = document.getElementById('popupConfirmModal');
                document.getElementById('popupConfirmMessage').textContent = message;
                modal.classList.remove('hidden');
                lucide.createIcons();

                const okBtn = document.getElementById('popupConfirmOkBtn');
                const cancelBtn = document.getElementById('popupConfirmCancelBtn');

                const cleanup = (result) => {
                    modal.classList.add('hidden');
                    okBtn.onclick = null;
                    cancelBtn.onclick = null;
                    resolve(result);
                };

                okBtn.onclick = () => cleanup(true);
                cancelBtn.onclick = () => cleanup(false);
            });
        }

        function addPhotoInput(btn) {
            const container = btn.closest('.space-y-2');
            const input = document.createElement('input');
            input.type = 'file';
            input.name = 'photos[]';
            input.accept = 'image/*';
            input.multiple = true;
            input.className = 'w-full text-xs text-slate-300 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:bg-cyan-600 file:text-white';
            bindImageInputCompression(input);
            container.appendChild(input);
        }

        function addGalleryInput(btn) {
            const container = btn.closest('.space-y-2');
            const input = document.createElement('input');
            input.type = 'file';
            input.name = 'gallery_images[]';
            input.accept = 'image/*';
            input.multiple = true;
            input.className = 'w-full text-xs text-slate-300 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:bg-dark-800 file:text-slate-200';
            bindImageInputCompression(input);
            container.appendChild(input);
        }

        // Compress an image File via Canvas so large camera photos (> 2MB PHP limit) always succeed
        function compressImageFile(file, maxDim = 1600, quality = 0.85) {
            return new Promise((resolve) => {
                if (!file.type.startsWith('image/') || file.type === 'image/svg+xml' || file.type === 'image/gif') {
                    return resolve(file);
                }
                const reader = new FileReader();
                reader.onload = (e) => {
                    const img = new Image();
                    img.onload = () => {
                        let w = img.width;
                        let h = img.height;
                        if (w <= maxDim && h <= maxDim && file.size <= 1200 * 1024) {
                            return resolve(file);
                        }
                        if (w > h && w > maxDim) {
                            h = Math.round((h * maxDim) / w);
                            w = maxDim;
                        } else if (h > maxDim) {
                            w = Math.round((w * maxDim) / h);
                            h = maxDim;
                        }
                        const canvas = document.createElement('canvas');
                        canvas.width = w;
                        canvas.height = h;
                        const ctx = canvas.getContext('2d');
                        ctx.drawImage(img, 0, 0, w, h);
                        canvas.toBlob((blob) => {
                            if (!blob) return resolve(file);
                            const baseName = file.name.replace(/\.[^.]+$/, '');
                            const newFile = new File([blob], baseName + '.jpg', {
                                type: 'image/jpeg',
                                lastModified: Date.now()
                            });
                            resolve(newFile);
                        }, 'image/jpeg', quality);
                    };
                    img.onerror = () => resolve(file);
                    img.src = e.target.result;
                };
                reader.onerror = () => resolve(file);
                reader.readAsDataURL(file);
            });
        }

        function toggleMorePhotos(containerId, btn, hiddenCount) {
            const el = document.getElementById(containerId);
            if (!el) return;
            if (el.classList.contains('hidden')) {
                el.classList.remove('hidden');
                el.classList.add('flex');
                btn.textContent = 'Sembunyikan sebagian foto';
            } else {
                el.classList.add('hidden');
                el.classList.remove('flex');
                btn.textContent = `+${hiddenCount} Foto Lainnya (Lihat Semua)`;
            }
        }

        async function processFileInput(input) {
            if (!input.files || input.files.length === 0) return;
            const dt = new DataTransfer();
            let previewBox = input.parentElement.querySelector('.upload-preview-box');
            if (!previewBox) {
                previewBox = document.createElement('div');
                previewBox.className = 'upload-preview-box flex flex-wrap items-center gap-2 mt-2';
                input.parentElement.appendChild(previewBox);
            }
            previewBox.innerHTML = '';

            const filesArr = Array.from(input.files);
            let shownCount = 0;

            for (const file of filesArr) {
                const compressed = await compressImageFile(file);
                dt.items.add(compressed);

                if (compressed.type.startsWith('image/') && shownCount < 5) {
                    const thumb = document.createElement('img');
                    thumb.src = URL.createObjectURL(compressed);
                    thumb.className = 'w-16 h-12 object-cover rounded-lg border border-emerald-400/50';
                    previewBox.appendChild(thumb);
                    shownCount++;
                }
            }

            if (filesArr.length > 5) {
                const badge = document.createElement('span');
                badge.className = 'px-2.5 py-1.5 rounded-lg bg-dark-900 border border-emerald-500/30 text-emerald-300 text-xs font-mono font-semibold';
                badge.textContent = `+${filesArr.length - 5} foto lagi (Total: ${filesArr.length} foto)`;
                previewBox.appendChild(badge);
            }

            input.files = dt.files;
        }

        function bindImageInputCompression(input) {
            if (input.dataset.boundCompress) return;
            input.dataset.boundCompress = '1';
            input.addEventListener('change', () => {
                if (!input.hasAttribute('onchange')) {
                    processFileInput(input);
                }
            });
        }

        // Submit any form inside <main> via AJAX without reloading the page.
        // Automatically splits > 10 files into chunks of 10 per HTTP request so PHP's max_file_uploads=20 limit is NEVER hit!
        async function submitFormAjax(form) {
            const isDelete = form.querySelector('input[name="_method"][value="DELETE"]') !== null;
            const confirmMsg = form.getAttribute('data-confirm') || (isDelete ? 'Apakah Anda yakin ingin menghapus data/foto ini?' : null);

            if (confirmMsg) {
                const ok = await askPopupConfirm(confirmMsg);
                if (!ok) return;
            }

            const fileInputs = form.querySelectorAll('input[type="file"][accept*="image"]');
            for (const fi of fileInputs) {
                if (fi.files && fi.files.length > 0 && !fi.dataset.compressedDone) {
                    await processFileInput(fi);
                    fi.dataset.compressedDone = '1';
                }
            }

            const submitBtn = form.querySelector('button[type="submit"]');
            const origBtnHtml = submitBtn ? submitBtn.innerHTML : '';
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span>Memproses...</span>';
            }

            const scrollPos = window.scrollY;

            // Collect multi-file array inputs (photos[] or gallery_images[]) to chunk them if > 10 files
            const multiFileMap = {};
            let maxChunks = 1;
            const CHUNK_SIZE = 10;

            form.querySelectorAll('input[type="file"][multiple]').forEach((input) => {
                if (input.files && input.files.length > 0) {
                    if (!multiFileMap[input.name]) {
                        multiFileMap[input.name] = [];
                    }
                    multiFileMap[input.name].push(...Array.from(input.files));
                }
            });

            Object.values(multiFileMap).forEach((filesList) => {
                const chunksNeeded = Math.ceil(filesList.length / CHUNK_SIZE);
                if (chunksNeeded > maxChunks) maxChunks = chunksNeeded;
            });

            try {
                let lastResponseHtml = '';
                let totalUploadedFiles = 0;
                Object.values(multiFileMap).forEach((fl) => { totalUploadedFiles += fl.length; });

                for (let chunkIdx = 0; chunkIdx < maxChunks; chunkIdx++) {
                    const formData = new FormData(form);

                    // Replace multi-file entries with just the current chunk of 10 files
                    Object.keys(multiFileMap).forEach((fieldName) => {
                        formData.delete(fieldName);
                        const slice = multiFileMap[fieldName].slice(chunkIdx * CHUNK_SIZE, (chunkIdx + 1) * CHUNK_SIZE);
                        slice.forEach((f) => formData.append(fieldName, f));
                    });

                    // If this is a store (create new item) form with >10 photos, only run chunks after the 1st if it's an update/upload endpoint
                    if (chunkIdx > 0) {
                        formData.delete('cover_image_file');
                    }

                    if (submitBtn && maxChunks > 1) {
                        submitBtn.innerHTML = `<span>Mengupload Batch ${chunkIdx + 1}/${maxChunks}...</span>`;
                    }

                    const response = await fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    lastResponseHtml = await response.text();
                }

                const parser = new DOMParser();
                const doc = parser.parseFromString(lastResponseHtml, 'text/html');
                const newMain = doc.querySelector('main');

                let successMsg = isDelete
                    ? 'Data / foto berhasil dihapus!'
                    : (totalUploadedFiles > 0 ? `Berhasil menyimpan ${totalUploadedFiles} foto!` : 'Perubahan berhasil disimpan!');
                let isError = false;

                const flashSuccess = doc.querySelector('main .bg-emerald-950\\/80 span');
                const flashError = doc.querySelector('main .bg-red-950\\/80 li');
                if (flashSuccess && flashSuccess.textContent.trim() && maxChunks === 1) {
                    successMsg = flashSuccess.textContent.trim();
                } else if (flashError && flashError.textContent.trim()) {
                    successMsg = flashError.textContent.trim();
                    isError = true;
                }

                if (newMain) {
                    document.querySelector('main').innerHTML = newMain.innerHTML;
                    initDashboardBindings();
                    window.scrollTo({ top: scrollPos, behavior: 'instant' });
                }

                showPopupNotif(successMsg, isError ? 'error' : 'success');
            } catch (err) {
                showPopupNotif('Terjadi kesalahan jaringan, silakan coba lagi.', 'error');
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = origBtnHtml;
                }
            }
        }

        async function quickUploadPhotos(input) {
            if (!input.files || input.files.length === 0) return;
            const label = input.closest('label');
            const span = label?.querySelector('span');
            if (span) span.textContent = 'Mengupload...';
            await processFileInput(input);
            input.dataset.compressedDone = '1';
            await submitFormAjax(input.closest('form'));
        }

        function initDashboardBindings() {
            lucide.createIcons();
            document.querySelectorAll('input[type="file"][accept*="image"]').forEach(bindImageInputCompression);

            document.querySelectorAll('main form').forEach((form) => {
                if (form.dataset.ajaxBound) return;
                form.dataset.ajaxBound = '1';
                form.removeAttribute('onsubmit');
                form.addEventListener('submit', (e) => {
                    e.preventDefault();
                    submitFormAjax(form);
                });
            });
        }

        initDashboardBindings();

        @if(session('success'))
            showPopupNotif(@json(session('success')), 'success');
        @endif
        @if($errors->any())
            showPopupNotif(@json($errors->first()), 'error');
        @endif
    </script>
</body>
</html>
