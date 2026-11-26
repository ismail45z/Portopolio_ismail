<?php

namespace App\Http\Controllers;

use App\Models\Certification;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Message;
use App\Models\Organization;
use App\Models\Profile;
use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    /**
     * Ensure current authenticated user has admin role.
     */
    protected function authorizeAdmin(): void
    {
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            abort(403, 'Akses ditolak: Hanya user dengan role Admin yang dapat menambah, mengedit, atau menghapus foto dan deskripsi.');
        }
    }

    /**
     * Save one or multiple uploaded image files to public/images safely.
     */
    protected function saveUploadedImages($files, string $prefix = 'img'): array
    {
        if (empty($files)) {
            return [];
        }

        if (!is_array($files)) {
            $files = [$files];
        }

        $targetDir = public_path('images');
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $saved = [];
        foreach ($files as $idx => $file) {
            if (is_array($file)) {
                $saved = array_merge($saved, $this->saveUploadedImages($file, $prefix));
                continue;
            }
            if ($file && $file->isValid()) {
                $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
                if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'jfif', 'bmp', 'svg', 'pdf'])) {
                    $ext = 'jpg';
                }
                $filename = $prefix . '_' . time() . '_' . $idx . '_' . Str::random(6) . '.' . $ext;
                $file->move($targetDir, $filename);
                $saved[] = 'images/' . $filename;
            }
        }

        return $saved;
    }

    public function showLogin()
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('home');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            if (Auth::user()->isAdmin()) {
                return redirect()->intended(route('admin.dashboard'))
                    ->with('success', 'Selamat datang Admin! Anda dapat menambah, mengedit, dan menghapus foto serta deskripsi.');
            }

            return redirect()->route('home')
                ->with('success_message', 'Berhasil masuk sebagai User (Pengunjung). Anda berada dalam mode lihat portofolio.');
        }

        return back()->withErrors([
            'email' => 'Email atau password tidak sesuai.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('success_message', 'Anda telah keluar dari sesi.');
    }

    public function dashboard()
    {
        if (!Auth::user()->isAdmin()) {
            return redirect()->route('home')
                ->with('success_message', 'Halaman Dashboard hanya untuk Admin. Sebagai User biasa, Anda hanya dapat melihat portofolio.');
        }

        $profile = Profile::first() ?? new Profile();
        $messages = Message::latest()->get();
        $unreadCount = Message::where('is_read', false)->count();
        $projects = Project::with('images')->orderBy('order_index')->get();
        $experiences = Experience::orderBy('order_index')->get();
        $organizations = Organization::orderBy('order_index')->get();
        $educations = Education::orderBy('order_index')->get();
        $certifications = Certification::orderBy('order_index')->get();

        return view('admin.dashboard', compact(
            'profile',
            'messages',
            'unreadCount',
            'projects',
            'experiences',
            'organizations',
            'educations',
            'certifications'
        ));
    }

    /**
     * Update Profile Photo & Description (Bio)
     */
    public function updateProfile(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'full_name' => 'required|string|max:100',
            'headline' => 'required|string|max:200',
            'hero_badge' => 'nullable|string|max:100',
            'bio' => 'required|string',
            'skills' => 'nullable|string',
            'email' => 'required|email|max:150',
            'phone' => 'nullable|string|max:50',
            'location' => 'nullable|string|max:100',
            'github_url' => 'nullable|string|max:255',
            'linkedin_url' => 'nullable|string|max:255',
            'instagram_url' => 'nullable|string|max:255',
            'resume_url' => 'nullable|string|max:255',
            'avatar' => 'nullable|file|max:25600',
            'resume_file' => 'nullable|mimes:pdf|max:25600',
        ]);

        unset($validated['avatar'], $validated['resume_file']);

        if ($request->hasFile('avatar')) {
            $saved = $this->saveUploadedImages($request->file('avatar'), 'profile_ismail');
            if (!empty($saved)) {
                $validated['avatar_path'] = $saved[0];
            }
        }

        if ($request->hasFile('resume_file')) {
            $pdf = $request->file('resume_file');
            $pdfName = 'CV_Ismail_' . time() . '.pdf';
            $pdf->move(public_path(), $pdfName);
            $validated['resume_url'] = '/' . $pdfName;
        }

        Profile::updateOrCreate(['id' => 1], $validated);

        return back()->with('success', 'Foto profil dan deskripsi bio berhasil diperbarui!');
    }

    /**
     * Delete Profile Photo (reset to default placeholder)
     */
    public function deleteProfilePhoto()
    {
        $this->authorizeAdmin();

        $profile = Profile::first();
        if ($profile) {
            $profile->update(['avatar_path' => 'images/ti_3c_logo.jpg']);
        }

        return back()->with('success', 'Foto profil berhasil dihapus dan dikembalikan ke default.');
    }

    /**
     * Store a New Project with Photo(s) & Description
     */
    public function storeProject(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'category' => 'required|string|max:100',
            'summary' => 'nullable|string|max:300',
            'description' => 'required|string',
            'technologies' => 'required|string|max:255',
            'demo_url' => 'nullable|string|max:255',
            'github_url' => 'nullable|string|max:255',
            'is_featured' => 'nullable|boolean',
            'cover_image_file' => 'nullable|file|max:25600',
            'gallery_images.*' => 'nullable|file|max:25600',
        ]);

        $coverPath = 'images/ti_3c_logo.jpg';
        if ($request->hasFile('cover_image_file')) {
            $saved = $this->saveUploadedImages($request->file('cover_image_file'), 'project');
            if (!empty($saved)) {
                $coverPath = $saved[0];
            }
        }

        $gallerySaved = [];
        if ($request->hasFile('gallery_images')) {
            $gallerySaved = $this->saveUploadedImages($request->file('gallery_images'), 'gallery');
            if ($coverPath === 'images/ti_3c_logo.jpg' && !empty($gallerySaved)) {
                $coverPath = $gallerySaved[0];
            }
        }

        $project = Project::create([
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']) . '-' . Str::random(4),
            'category' => $validated['category'],
            'summary' => $validated['summary'] ?? Str::limit($validated['description'], 140),
            'description' => $validated['description'],
            'cover_image' => $coverPath,
            'technologies' => $validated['technologies'],
            'demo_url' => $validated['demo_url'] ?? '#',
            'github_url' => $validated['github_url'] ?? '#',
            'is_featured' => $request->boolean('is_featured'),
            'order_index' => Project::max('order_index') + 1,
        ]);

        foreach ($gallerySaved as $gPath) {
            ProjectImage::create([
                'project_id' => $project->id,
                'image_path' => $gPath,
                'caption' => $project->title,
            ]);
        }

        return back()->with('success', 'Proyek baru beserta foto dan deskripsi berhasil ditambahkan!');
    }

    /**
     * Update Existing Project Photo & Description
     */
    public function updateProject(Request $request, Project $project)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'category' => 'required|string|max:100',
            'summary' => 'nullable|string|max:300',
            'description' => 'required|string',
            'technologies' => 'required|string|max:255',
            'demo_url' => 'nullable|string|max:255',
            'github_url' => 'nullable|string|max:255',
            'is_featured' => 'nullable|boolean',
            'cover_image_file' => 'nullable|file|max:25600',
            'gallery_images.*' => 'nullable|file|max:25600',
        ]);

        $data = [
            'title' => $validated['title'],
            'category' => $validated['category'],
            'summary' => $validated['summary'] ?? Str::limit($validated['description'], 140),
            'description' => $validated['description'],
            'technologies' => $validated['technologies'],
            'demo_url' => $validated['demo_url'],
            'github_url' => $validated['github_url'],
            'is_featured' => $request->boolean('is_featured'),
        ];

        if ($request->hasFile('cover_image_file')) {
            $saved = $this->saveUploadedImages($request->file('cover_image_file'), 'project');
            if (!empty($saved)) {
                $data['cover_image'] = $saved[0];
            }
        }

        $gallerySaved = [];
        if ($request->hasFile('gallery_images')) {
            $gallerySaved = $this->saveUploadedImages($request->file('gallery_images'), 'gallery');
            if (!isset($data['cover_image']) && ($project->cover_image === 'images/ti_3c_logo.jpg' || empty($project->cover_image)) && !empty($gallerySaved)) {
                $data['cover_image'] = $gallerySaved[0];
            }
        }

        $project->update($data);

        foreach ($gallerySaved as $gPath) {
            ProjectImage::create([
                'project_id' => $project->id,
                'image_path' => $gPath,
                'caption' => $project->title,
            ]);
        }

        return back()->with('success', 'Data proyek, foto, dan deskripsi berhasil diperbarui!');
    }

    /**
     * Quick 1-Click Upload Multiple Photos to a Project
     */
    public function uploadProjectPhotos(Request $request, Project $project)
    {
        $this->authorizeAdmin();
        $newPhotos = $this->saveUploadedImages($request->file('gallery_images'), 'gallery');
        if (empty($newPhotos)) {
            return back()->withErrors(['gallery_images' => 'Tidak ada file foto yang berhasil diupload.']);
        }

        if ($project->cover_image === 'images/ti_3c_logo.jpg' || empty($project->cover_image)) {
            $project->update(['cover_image' => $newPhotos[0]]);
        }

        foreach ($newPhotos as $gPath) {
            ProjectImage::create([
                'project_id' => $project->id,
                'image_path' => $gPath,
                'caption' => $project->title,
            ]);
        }

        return back()->with('success', count($newPhotos) . ' foto berhasil ditambahkan ke proyek "' . $project->title . '"!');
    }

    /**
     * Delete Project Cover Photo
     */
    public function deleteProjectCover(Project $project)
    {
        $this->authorizeAdmin();
        $project->update(['cover_image' => 'images/ti_3c_logo.jpg']);
        return back()->with('success', 'Foto sampul proyek berhasil dihapus.');
    }

    /**
     * Delete ALL Gallery & Cover Photos of a Project
     */
    public function deleteAllProjectPhotos(Project $project)
    {
        $this->authorizeAdmin();
        $project->images()->delete();
        $project->update(['cover_image' => 'images/ti_3c_logo.jpg']);
        return back()->with('success', 'Semua foto pada proyek "' . $project->title . '" berhasil dihapus!');
    }

    /**
     * Delete Individual Gallery Photo
     */
    public function deleteProjectImage(ProjectImage $projectImage)
    {
        $this->authorizeAdmin();
        $projectImage->delete();
        return back()->with('success', 'Foto galeri proyek berhasil dihapus.');
    }

    /**
     * Delete Entire Project
     */
    public function deleteProject(Project $project)
    {
        $this->authorizeAdmin();
        $project->images()->delete();
        $project->delete();
        return back()->with('success', 'Proyek beserta foto dan deskripsinya berhasil dihapus.');
    }

    /**
     * Experience CRUD (Tambah, Edit Foto & Deskripsi, Hapus Foto, Hapus)
     */
    public function storeExperience(Request $request)
    {
        $this->authorizeAdmin();
        $validated = $request->validate([
            'position' => 'required|string|max:150',
            'company' => 'required|string|max:150',
            'location' => 'nullable|string|max:100',
            'type' => 'nullable|string|max:100',
            'start_date' => 'required|string|max:50',
            'end_date' => 'required|string|max:50',
            'description' => 'required|string',
            'photos.*' => 'nullable|file|max:25600',
        ]);

        $uploadedPhotos = $this->saveUploadedImages($request->file('photos'), 'exp');

        Experience::create([
            'position' => $validated['position'],
            'company' => $validated['company'],
            'location' => $validated['location'] ?? 'Pontianak',
            'type' => $validated['type'] ?? 'Magang / Internship',
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'is_current' => strtolower($validated['end_date']) === 'sekarang',
            'description' => $validated['description'],
            'photo_path' => $uploadedPhotos[0] ?? null,
            'documentation_photos' => $uploadedPhotos,
            'order_index' => Experience::max('order_index') + 1,
        ]);

        return back()->with('success', 'Pengalaman kerja beserta foto bukti (' . count($uploadedPhotos) . ' foto) berhasil ditambahkan!');
    }

    public function updateExperience(Request $request, Experience $experience)
    {
        $this->authorizeAdmin();
        $validated = $request->validate([
            'position' => 'required|string|max:150',
            'company' => 'required|string|max:150',
            'location' => 'nullable|string|max:100',
            'type' => 'nullable|string|max:100',
            'start_date' => 'required|string|max:50',
            'end_date' => 'required|string|max:50',
            'description' => 'required|string',
            'photos.*' => 'nullable|file|max:25600',
        ]);

        $newPhotos = $this->saveUploadedImages($request->file('photos'), 'exp');
        $existingPhotos = array_values(array_unique(array_merge($experience->all_photos, $newPhotos)));

        $experience->update([
            'position' => $validated['position'],
            'company' => $validated['company'],
            'location' => $validated['location'] ?? $experience->location,
            'type' => $validated['type'] ?? $experience->type,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'is_current' => strtolower($validated['end_date']) === 'sekarang',
            'description' => $validated['description'],
            'photo_path' => $existingPhotos[0] ?? null,
            'documentation_photos' => $existingPhotos,
        ]);

        return back()->with('success', 'Pengalaman & foto bukti berhasil diperbarui! (Total: ' . count($existingPhotos) . ' foto)');
    }

    public function uploadExperiencePhotos(Request $request, Experience $experience)
    {
        $this->authorizeAdmin();
        $newPhotos = $this->saveUploadedImages($request->file('photos'), 'exp');
        if (empty($newPhotos)) {
            return back()->withErrors(['photos' => 'Tidak ada file foto yang berhasil diupload. Pastikan Anda memilih file gambar.']);
        }
        $existingPhotos = array_values(array_unique(array_merge($experience->all_photos, $newPhotos)));
        $experience->update([
            'photo_path' => $existingPhotos[0] ?? null,
            'documentation_photos' => $existingPhotos,
        ]);
        return back()->with('success', count($newPhotos) . ' foto bukti berhasil ditambahkan ke ' . $experience->position . '!');
    }

    public function deleteExperiencePhoto(Request $request, Experience $experience)
    {
        $this->authorizeAdmin();
        $photoToRemove = $request->input('photo_path');
        $photos = array_values(array_filter($experience->all_photos, fn($p) => $p !== $photoToRemove));

        $experience->update([
            'photo_path' => $photos[0] ?? null,
            'documentation_photos' => $photos,
        ]);

        return back()->with('success', 'Foto bukti pengalaman berhasil dihapus.');
    }

    public function deleteAllExperiencePhotos(Experience $experience)
    {
        $this->authorizeAdmin();
        $experience->update([
            'photo_path' => null,
            'documentation_photos' => [],
        ]);
        return back()->with('success', 'Semua foto bukti pada pengalaman "' . $experience->position . '" berhasil dihapus!');
    }

    public function deleteExperience(Experience $experience)
    {
        $this->authorizeAdmin();
        $experience->delete();
        return back()->with('success', 'Data pengalaman berhasil dihapus.');
    }

    /**
     * Organization CRUD (Tambah, Edit Foto Bukti & Deskripsi, Hapus Foto, Hapus)
     */
    public function storeOrganization(Request $request)
    {
        $this->authorizeAdmin();
        $validated = $request->validate([
            'role' => 'required|string|max:150',
            'organization_name' => 'required|string|max:150',
            'period' => 'required|string|max:100',
            'description' => 'required|string',
            'photos.*' => 'nullable|file|max:25600',
        ]);

        $uploadedPhotos = $this->saveUploadedImages($request->file('photos'), 'org');

        Organization::create([
            'role' => $validated['role'],
            'organization_name' => $validated['organization_name'],
            'period' => $validated['period'],
            'description' => $validated['description'],
            'photo_path' => $uploadedPhotos[0] ?? null,
            'documentation_photos' => $uploadedPhotos,
            'order_index' => Organization::max('order_index') + 1,
        ]);

        return back()->with('success', 'Organisasi baru beserta foto bukti (' . count($uploadedPhotos) . ' foto) berhasil ditambahkan!');
    }

    public function updateOrganization(Request $request, Organization $organization)
    {
        $this->authorizeAdmin();
        $validated = $request->validate([
            'role' => 'required|string|max:150',
            'organization_name' => 'required|string|max:150',
            'period' => 'required|string|max:100',
            'description' => 'required|string',
            'photos.*' => 'nullable|file|max:25600',
        ]);

        $newPhotos = $this->saveUploadedImages($request->file('photos'), 'org');
        $existingPhotos = array_values(array_unique(array_merge($organization->all_photos, $newPhotos)));

        $organization->update([
            'role' => $validated['role'],
            'organization_name' => $validated['organization_name'],
            'period' => $validated['period'],
            'description' => $validated['description'],
            'photo_path' => $existingPhotos[0] ?? null,
            'documentation_photos' => $existingPhotos,
        ]);

        return back()->with('success', 'Data organisasi & foto bukti berhasil diperbarui! (Total: ' . count($existingPhotos) . ' foto)');
    }

    public function uploadOrganizationPhotos(Request $request, Organization $organization)
    {
        $this->authorizeAdmin();
        $newPhotos = $this->saveUploadedImages($request->file('photos'), 'org');
        if (empty($newPhotos)) {
            return back()->withErrors(['photos' => 'Tidak ada file foto yang berhasil diupload. Pastikan Anda memilih file gambar.']);
        }
        $existingPhotos = array_values(array_unique(array_merge($organization->all_photos, $newPhotos)));
        $organization->update([
            'photo_path' => $existingPhotos[0] ?? null,
            'documentation_photos' => $existingPhotos,
        ]);
        return back()->with('success', count($newPhotos) . ' foto bukti berhasil ditambahkan ke organisasi ' . $organization->role . '!');
    }

    public function deleteOrganizationPhoto(Request $request, Organization $organization)
    {
        $this->authorizeAdmin();
        $photoToRemove = $request->input('photo_path');
        $photos = array_values(array_filter($organization->all_photos, fn($p) => $p !== $photoToRemove));

        $organization->update([
            'photo_path' => $photos[0] ?? null,
            'documentation_photos' => $photos,
        ]);

        return back()->with('success', 'Foto bukti organisasi berhasil dihapus.');
    }

    public function deleteAllOrganizationPhotos(Organization $organization)
    {
        $this->authorizeAdmin();
        $organization->update([
            'photo_path' => null,
            'documentation_photos' => [],
        ]);
        return back()->with('success', 'Semua foto bukti pada organisasi "' . $organization->role . '" berhasil dihapus!');
    }

    public function deleteOrganization(Organization $organization)
    {
        $this->authorizeAdmin();
        $organization->delete();
        return back()->with('success', 'Data organisasi berhasil dihapus.');
    }

    /**
     * Education CRUD (Tambah, Edit Deskripsi, Hapus)
     */
    public function storeEducation(Request $request)
    {
        $this->authorizeAdmin();
        $validated = $request->validate([
            'institution' => 'required|string|max:150',
            'degree' => 'required|string|max:100',
            'field_of_study' => 'required|string|max:150',
            'start_year' => 'required|string|max:50',
            'end_year' => 'required|string|max:50',
            'grade_gpa' => 'nullable|string|max:50',
            'description' => 'nullable|string',
        ]);
        $validated['order_index'] = Education::max('order_index') + 1;
        Education::create($validated);
        return back()->with('success', 'Riwayat pendidikan berhasil ditambahkan!');
    }

    public function updateEducation(Request $request, Education $education)
    {
        $this->authorizeAdmin();
        $validated = $request->validate([
            'institution' => 'required|string|max:150',
            'degree' => 'required|string|max:100',
            'field_of_study' => 'required|string|max:150',
            'start_year' => 'required|string|max:50',
            'end_year' => 'required|string|max:50',
            'grade_gpa' => 'nullable|string|max:50',
            'description' => 'nullable|string',
        ]);
        $education->update($validated);
        return back()->with('success', 'Data pendidikan & deskripsi berhasil diperbarui!');
    }

    public function deleteEducation(Education $education)
    {
        $this->authorizeAdmin();
        $education->delete();
        return back()->with('success', 'Data pendidikan berhasil dihapus.');
    }

    /**
     * Certification & Award CRUD (Tambah, Edit, Upload Foto Bukti Sertifikat, Hapus)
     */
    public function storeCertification(Request $request)
    {
        $this->authorizeAdmin();
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'issuer' => 'required|string|max:150',
            'issue_date' => 'required|string|max:50',
            'credential_id' => 'nullable|string|max:100',
            'credential_url' => 'nullable|string|max:255',
            'certificate_photo' => 'nullable|file|max:25600',
        ]);

        $saved = $this->saveUploadedImages($request->file('certificate_photo'), 'cert');
        $certPath = $saved[0] ?? null;

        Certification::create([
            'title' => $validated['title'],
            'issuer' => $validated['issuer'],
            'issue_date' => $validated['issue_date'],
            'credential_id' => $validated['credential_id'] ?? null,
            'credential_url' => $validated['credential_url'] ?? null,
            'certificate_file' => $certPath,
            'order_index' => Certification::max('order_index') + 1,
        ]);

        return back()->with('success', 'Sertifikat / penghargaan beserta foto bukti berhasil ditambahkan!');
    }

    public function updateCertification(Request $request, Certification $certification)
    {
        $this->authorizeAdmin();
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'issuer' => 'required|string|max:150',
            'issue_date' => 'required|string|max:50',
            'credential_id' => 'nullable|string|max:100',
            'credential_url' => 'nullable|string|max:255',
            'certificate_photo' => 'nullable|file|max:25600',
        ]);

        $data = [
            'title' => $validated['title'],
            'issuer' => $validated['issuer'],
            'issue_date' => $validated['issue_date'],
            'credential_id' => $validated['credential_id'] ?? null,
            'credential_url' => $validated['credential_url'] ?? null,
        ];

        $saved = $this->saveUploadedImages($request->file('certificate_photo'), 'cert');
        if (!empty($saved)) {
            $data['certificate_file'] = $saved[0];
        }

        $certification->update($data);

        return back()->with('success', 'Data sertifikat & file bukti (PDF/Foto) berhasil diperbarui!');
    }

    public function uploadCertificationFile(Request $request, Certification $certification)
    {
        $this->authorizeAdmin();
        $saved = $this->saveUploadedImages($request->file('certificate_photo'), 'cert');
        if (empty($saved)) {
            return back()->withErrors(['certificate_photo' => 'Tidak ada file PDF atau foto sertifikat yang berhasil diupload.']);
        }
        $certification->update(['certificate_file' => $saved[0]]);
        return back()->with('success', 'File bukti sertifikat (PDF/Foto) berhasil diupload ke "' . $certification->title . '"!');
    }

    public function deleteCertificationPhoto(Certification $certification)
    {
        $this->authorizeAdmin();
        $certification->update(['certificate_file' => null]);
        return back()->with('success', 'Foto bukti sertifikat berhasil dihapus.');
    }

    public function deleteCertification(Certification $certification)
    {
        $this->authorizeAdmin();
        $certification->delete();
        return back()->with('success', 'Data sertifikat berhasil dihapus.');
    }

    /**
     * Messages Management
     */
    public function markMessageRead(Message $message)
    {
        $this->authorizeAdmin();
        $message->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
        return back()->with('success', 'Pesan ditandai sudah dibaca.');
    }

    public function deleteMessage(Message $message)
    {
        $this->authorizeAdmin();
        $message->delete();
        return back()->with('success', 'Pesan berhasil dihapus.');
    }
}
