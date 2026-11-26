<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Project;
use App\Models\Experience;
use App\Models\Organization;
use App\Models\Education;
use App\Models\Certification;
use App\Models\Message;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    /**
     * Display the portfolio page.
     */
    public function index()
    {
        $profile = Profile::first();
        if (!$profile) {
            $profile = new Profile([
                'full_name' => 'Ismail',
                'headline' => 'Web Developer, UI/UX & Graphic Designer, serta Spesialis Administrasi & Data',
                'hero_badge' => 'D-III Teknik Informatika • POLNEP',
                'bio' => 'Profesional muda lulusan D-III Teknik Informatika Politeknik Negeri Pontianak (IPK 3,73) yang memadukan keahlian pengembangan perangkat lunak, desain kreatif, dan ketelitian administrasi data. Berpengalaman dalam membangun aplikasi web berbasis Laravel, PHP, MySQL, dan Python, merancang antarmuka aplikasi mobile (UI/UX Figma) serta konten visual kreatif (Canva), hingga mengelola administrasi perkantoran dan automasi dokumen di PT Perkebunan Nusantara IV Regional V. Memiliki jiwa kepemimpinan dan manajemen organisasi yang kuat sebagai Ketua Umum IKMADIKSI Politeknik Negeri Pontianak periode 2025–2026.',
                'avatar_path' => 'images/profile_ismail.jpg',
                'skills' => 'Laravel, PHP, MySQL, Python, JavaScript, HTML, CSS, REST API, OOP, GitHub, Linux, Docker, Postman, Laragon, Figma, Canva, CorelDRAW, CapCut, Microsoft Office, Data Analysis, Networking',
                'email' => 'Mael42904@gmail.com',
                'phone' => '0857-8749-6685',
                'location' => 'Pontianak, Kalimantan Barat',
                'github_url' => 'https://github.com/ismail45z',
                'linkedin_url' => 'https://www.linkedin.com/in/ismail-undefined-071824312',
                'instagram_url' => 'https://instagram.com',
                'resume_url' => '/CV_Ismail.pdf',
            ]);
        }

        $projects = Project::with('images')->orderBy('order_index')->get();
        $experiences = Experience::orderBy('order_index')->get();
        $organizations = Organization::orderBy('order_index')->get();
        $educations = Education::orderBy('order_index')->get();
        $certifications = Certification::orderBy('order_index')->get();

        // Project categories for filtering
        $categories = $projects->pluck('category')->unique()->filter()->values();

        return view('welcome', compact(
            'profile',
            'projects',
            'experiences',
            'organizations',
            'educations',
            'certifications',
            'categories'
        ));
    }

    /**
     * Store a contact message.
     */
    public function sendMessage(Request $request)
    {
        $validated = $request->validate([
            'sender_name' => 'required|string|max:100',
            'sender_email' => 'required|email|max:150',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|max:2000',
        ]);

        $message = Message::create([
            'sender_name' => $validated['sender_name'],
            'sender_email' => $validated['sender_email'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'is_read' => false,
        ]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Terima kasih, pesan Anda berhasil dikirim! Saya akan segera merespon.'
            ]);
        }

        return redirect()->to(url('/#kontak'))->with('success_message', 'Terima kasih, pesan Anda berhasil terkirim!');
    }
}
