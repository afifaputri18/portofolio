<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Opinion;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class OpinionController extends Controller
{
    public function index(): View
    {
        $opinions = Opinion::orderBy('order')->orderByDesc('created_at')->get();

        return view('admin.opinions.index', compact('opinions'));
    }

    public function create(): View
    {
        return view('admin.opinions.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'caption' => 'required|string|max:255',
            'order' => 'nullable|integer',
            'image' => 'required|image|max:4096',
        ]);

        $validated['image'] = $request->file('image')->store('opinions', 'public');

        Opinion::create($validated);

        return redirect()->route('admin.opinions.index')->with('success', 'Opini berhasil ditambahkan.');
    }

    public function edit(Opinion $opinion): View
    {
        return view('admin.opinions.edit', compact('opinion'));
    }

    public function update(Request $request, Opinion $opinion): RedirectResponse
    {
        $validated = $request->validate([
            'caption' => 'required|string|max:255',
            'order' => 'nullable|integer',
            'image' => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($opinion->image);
            $validated['image'] = $request->file('image')->store('opinions', 'public');
        }

        $opinion->update($validated);

        return redirect()->route('admin.opinions.index')->with('success', 'Opini berhasil diperbarui.');
    }

    public function destroy(Opinion $opinion): RedirectResponse
    {
        Storage::disk('public')->delete($opinion->image);
        $opinion->delete();

        return redirect()->route('admin.opinions.index')->with('success', 'Opini berhasil dihapus.');
    }
}
