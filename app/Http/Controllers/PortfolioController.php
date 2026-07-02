<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Message;
use App\Models\Opinion;
use App\Models\Profile;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class PortfolioController extends Controller
{
    // Halaman utama portofolio (about, portfolio, opini, projects, contact)
    public function index()
    {
        $projects = Project::orderByDesc('is_featured')
            ->orderByDesc('created_at')
            ->get();

        $activities = Activity::orderBy('order')->orderByDesc('year')->get();

        $opinions = Opinion::orderBy('order')->orderByDesc('created_at')->get();

        $profile = Profile::current();

        return view('home', compact('projects', 'activities', 'opinions', 'profile'));
    }

    // Detail satu project
    public function showProject(string $slug)
    {
        $project = Project::where('slug', $slug)->firstOrFail();

        $profile = Profile::current(); // dipakai nav header (link sosial media)

        return view('project-detail', compact('project', 'profile'));
    }

    // Simpan pesan dari form kontak
    public function sendMessage(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'body' => 'required|string|max:2000',
        ]);

        Message::create($validated);

        return back()->with('success', 'Pesan kamu berhasil dikirim. Terima kasih!');
    }
}
