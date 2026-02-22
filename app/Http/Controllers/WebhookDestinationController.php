<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WebhookDestination;
use Illuminate\Support\Str;

class WebhookDestinationController extends Controller
{
    // Tampilkan daftar destinations
    public function index()
    {
        $destinations = WebhookDestination::all();
        return view('webhook-destinations.index', compact('destinations'));
    }

    // Tampilkan form create
    public function create()
    {
        return view('webhook-destinations.create');
    }

    // Simpan data baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'sender_email' => 'required|email|unique:webhook_destination,sender_email',
            'target_url' => 'required|url',
        ]);

        // Auto generate secret key
        $validated['secret_key'] = Str::random(32);

        WebhookDestination::create($validated);

        return redirect()->route('webhook-destinations.index')
            ->with('success', 'Webhook destination berhasil ditambahkan!');
    }

    // Tampilkan form edit
    public function edit(WebhookDestination $webhookDestination)
    {
        return view('webhook-destinations.edit', compact('webhookDestination'));
    }

    // Update data
    public function update(Request $request, WebhookDestination $webhookDestination)
    {
        $validated = $request->validate([
            'sender_email' => 'required|email|unique:webhook_destination,sender_email,' . $webhookDestination->id,
            'target_url' => 'required|url',
            'is_active' => 'boolean',
        ]);

        $webhookDestination->update($validated);

        return redirect()->route('webhook-destinations.index')
            ->with('success', 'Webhook destination berhasil diupdate!');
    }

    // Hapus data
    public function destroy(WebhookDestination $webhookDestination)
    {
        $webhookDestination->delete();

        return redirect()->route('webhook-destinations.index')
            ->with('success', 'Webhook destination berhasil dihapus!');
    }

    // Regenerate secret key
    public function regenerateSecret(WebhookDestination $webhookDestination)
    {
        $webhookDestination->update([
            'secret_key' => Str::random(32)
        ]);

        return redirect()->back()
            ->with('success', 'Secret key berhasil di-generate ulang!');
    }
}