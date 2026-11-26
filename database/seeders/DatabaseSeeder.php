<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Profile;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Experience;
use App\Models\Organization;
use App\Models\Education;
use App\Models\Certification;
use App\Models\Message;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database based on Ismail's CV.
     */
    public function run(): void
    {
        // 1. Admin User (User/Pengunjung tidak perlu login)
        User::where('email', 'user@ismail.dev')->delete();
        User::updateOrCreate(
            ['email' => 'admin@ismail.dev'],
            [
                'name' => 'Ismail (Admin)',
                'role' => 'admin',
                'password' => Hash::make('admin123'),
                'email_verified_at' => now(),
            ]
        );

        // 2. Profile (Sesuai CV Ismail)
        Profile::updateOrCreate(
            ['id' => 1],
            [
                'full_name' => 'Ismail',
                'headline' => 'Web Developer, UI/UX & Graphic Designer, serta Spesialis Administrasi & Data',
                'hero_badge' => 'D-III Teknik Informatika • POLNEP',
                'bio' => 'Profesional muda lulusan D-III Teknik Informatika Politeknik Negeri Pontianak (IPK 3,73) yang memadukan keahlian pengembangan perangkat lunak, desain kreatif, dan ketelitian administrasi data. Berpengalaman dalam membangun aplikasi web berbasis Laravel, PHP, MySQL, dan Python, merancang antarmuka aplikasi mobile (UI/UX Figma) serta konten visual kreatif (Canva), hingga mengelola administrasi perkantoran dan automasi dokumen di PT Perkebunan Nusantara IV Regional V. Memiliki jiwa kepemimpinan dan manajemen organisasi yang kuat sebagai Ketua Umum IKMADIKSI Politeknik Negeri Pontianak periode 2025–2026.',
                'avatar_path' => 'images/profile_ismail.jpg',
                'skills' => 'Administrasi Perkantoran, Tata Kelola Arsip & Surat, Microsoft Office (Word, Excel, PowerPoint), Mail Merge, Data Analysis, Laravel, PHP, MySQL, Python, JavaScript, HTML, CSS, REST API, OOP, Figma, Canva, CorelDRAW, CapCut, GitHub, Linux, Docker, Postman, Laragon, Networking',
                'email' => 'Mael42904@gmail.com',
                'phone' => '0857-8749-6685',
                'location' => 'Pontianak, Kalimantan Barat',
                'github_url' => 'https://github.com/ismail45z',
                'linkedin_url' => 'https://www.linkedin.com/in/ismail-undefined-071824312',
                'instagram_url' => 'https://instagram.com',
                'resume_url' => '/CV_Ismail.pdf',
            ]
        );

        // 3. Projects (Disesuaikan dengan Tugas Akhir & Pengalaman di CV)
        ProjectImage::query()->delete();
        Project::query()->delete();

        $projects = [
            [
                'title' => 'Sistem Monitoring Mahasiswa Penerima KIP-Kuliah (Tugas Akhir)',
                'slug' => 'sistem-monitoring-mahasiswa-kip-kuliah',
                'category' => 'Web Application',
                'summary' => 'Sistem monitoring mahasiswa penerima KIP-Kuliah berbasis web dengan rekapitulasi kehadiran, laporan PDF/Excel, dan 4 peran pengguna.',
                'description' => 'Tugas Akhir di Politeknik Negeri Pontianak: membangun sistem monitoring mahasiswa penerima KIP-Kuliah berbasis web. Mencakup fitur rekapitulasi data kehadiran, pembuatan dan ekspor laporan otomatis dalam format PDF dan Excel, serta rancangan antarmuka khusus untuk empat peran pengguna (multi-role).',
                'cover_image' => 'images/ti_3c_logo.jpg',
                'technologies' => 'Laravel, PHP, MySQL, JavaScript, HTML, CSS, PDF & Excel Export',
                'demo_url' => '#',
                'github_url' => 'https://github.com/ismail45z',
                'is_featured' => true,
                'order_index' => 1,
            ],
            [
                'title' => 'Desain UI/UX Aplikasi Mobile Pendaftaran Mahasiswa Baru (PMB)',
                'slug' => 'desain-ui-ux-aplikasi-mobile-pmb',
                'category' => 'UI/UX & Mobile Design',
                'summary' => 'Perancangan antarmuka (UI) dan pengalaman pengguna (UX) aplikasi mobile Penerimaan Mahasiswa Baru yang modern, intuitif, dan ramah pengguna menggunakan Figma.',
                'description' => 'Perancangan UI/UX aplikasi mobile Pendaftaran Mahasiswa Baru (PMB) yang bertujuan mempermudah calon mahasiswa dalam melakukan registrasi secara digital melalui smartphone. Desain mencakup alur pengguna (user flow) yang terstruktur mulai dari pembuatan akun, pemilihan jalur masuk dan program studi, unggah dokumen persyaratan, pembayaran biaya pendaftaran, jadwal ujian seleksi, hingga pengumuman kelulusan secara real-time. Dirancang menggunakan pendekatan User-Centered Design di Figma dengan sistem komponen (Design System) yang konsisten, tipografi yang mudah dibaca, serta prototipe interaktif (high-fidelity prototype).',
                'cover_image' => 'images/ti_3c_logo.jpg',
                'technologies' => 'Figma, UI/UX Design, Mobile App Design, Prototyping, Wireframing, User Flow',
                'demo_url' => '#',
                'github_url' => 'https://github.com/ismail45z',
                'is_featured' => true,
                'order_index' => 2,
            ],
            [
                'title' => 'Portofolio Desain Grafis & Konten Visual Kreatif (Canva)',
                'slug' => 'portofolio-desain-grafis-visual-canva',
                'category' => 'Graphic Design & Branding',
                'summary' => 'Kumpulan karya desain grafis, poster publikasi acara, konten media sosial, spanduk, dan identitas visual organisasi yang dirancang menggunakan Canva.',
                'description' => 'Proyek karya desain grafis dan komunikasi visual yang dikembangkan menggunakan Canva untuk mendukung publikasi kegiatan akademik, organisasi kemahasiswaan (IKMADIKSI Politeknik Negeri Pontianak), serta kebutuhan branding digital. Mencakup perancangan poster acara, feed dan story Instagram organisasi, banner kegiatan, sertifikat/piagam, infografis, serta materi presentasi visual. Setiap desain mengutamakan komposisi tata letak (layout) yang seimbang, hierarki tipografi yang jelas, serta perpaduan palet warna yang menarik agar pesan tersampaikan secara efektif dan profesional kepada audiens.',
                'cover_image' => 'images/ti_3c_logo.jpg',
                'technologies' => 'Canva, Graphic Design, Visual Branding, Social Media Design, Poster & Layouting, Typography',
                'demo_url' => '#',
                'github_url' => '#',
                'is_featured' => true,
                'order_index' => 3,
            ],
            [
                'title' => 'Verifikasi Database & Automasi Dokumen Pensiunan PTPN IV',
                'slug' => 'verifikasi-database-automasi-dokumen-ptpn4',
                'category' => 'Data & Automation',
                'summary' => 'Verifikasi 2.000+ data karyawan & pensiunan, digitalisasi 1.000+ arsip, dan automasi surat dengan Mail Merge & Excel.',
                'description' => 'Proyek selama magang di PT Perkebunan Nusantara IV Regional V Pontianak: memverifikasi 2.000 data karyawan dan pensiunan di sistem database perusahaan (akurasi 99% untuk 1.000+ penerima pensiun), membuat sistem rekapitulasi surat otomatis di Microsoft Excel (menurunkan kesalahan pencatatan 80%), serta digitalisasi 1.000+ berkas dan automasi template surat Mail Merge yang memangkas waktu pembuatan surat hingga 40%.',
                'cover_image' => 'images/ti_3c_logo.jpg',
                'technologies' => 'Database System, Microsoft Excel, Mail Merge, Data Analysis, Document Digitization',
                'demo_url' => '#',
                'github_url' => 'https://github.com/ismail45z',
                'is_featured' => true,
                'order_index' => 2,
            ],
            [
                'title' => 'Aplikasi Web & Manajemen Organisasi IKMADIKSI POLNEP',
                'slug' => 'manajemen-data-organisasi-ikmadiksi',
                'category' => 'Web Development',
                'summary' => 'Pengelolaan sistem informasi, tata kelola dokumen AD/ART, dan monitoring 54 program kerja bagi 113 anggota IKMADIKSI.',
                'description' => 'Mendukung digitalisasi administrasi, pendataan 113 anggota penerima beasiswa, serta koordinasi dan supervisi pelaksanaan 54 program kerja pengurus harian IKMADIKSI Politeknik Negeri Pontianak.',
                'cover_image' => 'images/ti_3c_logo.jpg',
                'technologies' => 'Laravel, MySQL, Figma, Canva, Microsoft Office',
                'demo_url' => '#',
                'github_url' => 'https://github.com/ismail45z',
                'is_featured' => true,
                'order_index' => 3,
            ],
            [
                'title' => 'Implementasi Keamanan Informasi & Kriptografi Berbasis Python',
                'slug' => 'keamanan-informasi-kriptografi-python',
                'category' => 'Security & Python',
                'summary' => 'Eksplorasi algoritma kriptografi, keamanan informasi, pengolahan data, dan administrasi jaringan komputer.',
                'description' => 'Pengembangan modul pembelajaran dan eksperimen kriptografi untuk pengamanan data menggunakan Python, disertai konfigurasi jaringan berdasarkan kompetensi Junior Network Administrator (BNSP - KOMDIGI).',
                'cover_image' => 'images/ti_3c_logo.jpg',
                'technologies' => 'Python, Cryptography, Networking, Linux, Docker',
                'demo_url' => '#',
                'github_url' => 'https://github.com/ismail45z',
                'is_featured' => false,
                'order_index' => 4,
            ]
        ];

        foreach ($projects as $proj) {
            $project = Project::updateOrCreate(['slug' => $proj['slug']], $proj);

            ProjectImage::updateOrCreate(
                ['project_id' => $project->id, 'image_path' => $proj['cover_image']],
                ['caption' => 'Tampilan ' . $proj['title']]
            );
        }

        // 4. Experiences (Sesuai CV)
        Experience::query()->delete();
        $experiences = [
            [
                'position' => 'Staf Magang Administrasi',
                'company' => 'PT Perkebunan Nusantara IV Regional V',
                'location' => 'Pontianak',
                'type' => 'Magang / Internship',
                'start_date' => 'Nov 2025',
                'end_date' => 'Jan 2026',
                'is_current' => false,
                'description' => "• Memverifikasi 2.000 data karyawan dan pensiunan di sistem database perusahaan, meningkatkan keakuratan data hingga 99% untuk mendukung proses pembayaran pensiun bagi 1.000+ penerima.\n• Menganalisis dan merekap data surat menggunakan Microsoft Excel sehingga menghasilkan rekapitulasi otomatis dan menurunkan kesalahan pencatatan sebesar 80%.\n• Mendigitalisasi dan menata arsip dokumen 1.000+ berkas, serta membuat template surat otomatis dengan Mail Merge Word dan Excel yang memangkas waktu pembuatan surat hingga 40%.",
                'order_index' => 1,
            ]
        ];

        foreach ($experiences as $exp) {
            Experience::create($exp);
        }

        // 5. Organizations (Sesuai CV)
        Organization::query()->delete();
        $organizations = [
            [
                'role' => 'Koordinator DP3O',
                'organization_name' => 'IKMADIKSI Politeknik Negeri Pontianak',
                'period' => 'Jan 2026 - Sekarang',
                'description' => 'Menjalankan fungsi supervisi dan audit terhadap program kerja pengurus harian untuk memastikan pelaksanaan sesuai rencana dan aturan organisasi.',
                'order_index' => 1,
            ],
            [
                'role' => 'Ketua Umum',
                'organization_name' => 'IKMADIKSI Politeknik Negeri Pontianak',
                'period' => 'Jan 2025 - Jan 2026',
                'description' => 'Memimpin organisasi mahasiswa penerima beasiswa beranggotakan 113 orang, mengoordinasikan pengurus dan menjalankan 54 program kerja. Menyusun dan menyempurnakan dokumen organisasi (Asas dan Landasan AD/ART serta Tata Tertib Pemilihan Calon Ketua), serta melatih pengambilan keputusan, manajemen tim, dan komunikasi dengan pihak kampus.',
                'order_index' => 2,
            ],
            [
                'role' => 'Anggota Kaderisasi',
                'organization_name' => 'IKMADIKSI Politeknik Negeri Pontianak',
                'period' => 'Jan 2023 - Jan 2024',
                'description' => 'Membantu merancang dan melaksanakan program pembinaan bagi 65 anggota baru, sebagai bagian dari upaya menjaga regenerasi pengurus.',
                'order_index' => 3,
            ],
            [
                'role' => 'Anggota Divisi A',
                'organization_name' => 'Himpunan Mahasiswa Jurusan Teknik Elektro',
                'period' => 'Jan 2023 - Jan 2024',
                'description' => 'Berperan dalam perencanaan dan pelaksanaan program kerja himpunan, serta berkolaborasi dengan anggota lintas program studi.',
                'order_index' => 4,
            ],
            [
                'role' => 'Anggota Paskibraka',
                'organization_name' => 'SMA 2 Kuala Mandor B',
                'period' => 'Jan 2022 - Jan 2023',
                'description' => 'Menjalani pelatihan baris-berbaris dan pengibaran bendera secara berkala, bertugas dalam upacara sebagai bagian dari tim, serta membentuk kedisiplinan, ketepatan waktu, dan kerja sama tim yang menjadi dasar etos kerja.',
                'order_index' => 5,
            ]
        ];

        foreach ($organizations as $org) {
            Organization::create($org);
        }

        // 6. Education (Sesuai CV)
        Education::query()->delete();
        $educations = [
            [
                'institution' => 'Politeknik Negeri Pontianak',
                'degree' => 'D-III',
                'field_of_study' => 'Teknik Informatika',
                'start_year' => 'Sep 2023',
                'end_year' => 'Okt 2026',
                'grade_gpa' => 'IPK 3,73 / 4,00',
                'description' => 'Fokus pada pengembangan aplikasi web (Laravel, MySQL), perancangan basis data, analisis dan pengolahan data, keamanan informasi (kriptografi), serta desain antarmuka dan grafis. Tugas Akhir: membangun sistem monitoring mahasiswa penerima KIP-Kuliah berbasis web, mencakup rekapitulasi data kehadiran, laporan PDF dan Excel, dan rancangan tampilan untuk empat peran pengguna.',
                'order_index' => 1,
            ]
        ];

        foreach ($educations as $edu) {
            Education::create($edu);
        }

        // 7. Certifications & Awards (Sesuai CV)
        Certification::query()->delete();
        $certifications = [
            [
                'title' => 'Junior Network Administrator',
                'issuer' => 'BNSP - KOMDIGI',
                'issue_date' => 'Apr 2025',
                'expiration_date' => 'Apr 2028',
                'credential_id' => 'BNSP-KOMDIGI-JNA-2025',
                'credential_url' => 'https://bnsp.go.id',
                'certificate_file' => null,
                'order_index' => 1,
            ],
            [
                'title' => 'Juara 3 Lomba Puisi',
                'issuer' => 'IKMADIKSI Politeknik Negeri Pontianak',
                'issue_date' => 'Jul 2024',
                'expiration_date' => null,
                'credential_id' => 'IKMADIKSI-2024',
                'credential_url' => null,
                'certificate_file' => null,
                'order_index' => 2,
            ]
        ];

        foreach ($certifications as $cert) {
            Certification::create($cert);
        }

        // 8. Sample Contact Messages
        $messages = [
            [
                'sender_name' => 'HR Recruitment Team',
                'sender_email' => 'recruitment@perusahaan.id',
                'subject' => 'Undangan Interview Web Developer & Data Administrator',
                'message' => 'Halo Ismail, kami telah meninjau CV dan proyek Sistem Monitoring KIP-Kuliah serta pengalaman magang Anda di PTPN IV Regional V. Apakah Anda bersedia mengikuti sesi wawancara minggu ini?',
                'is_read' => true,
                'read_at' => now()->subDay(),
            ]
        ];

        foreach ($messages as $msg) {
            Message::updateOrCreate(
                ['sender_email' => $msg['sender_email'], 'subject' => $msg['subject']],
                $msg
            );
        }
    }
}
