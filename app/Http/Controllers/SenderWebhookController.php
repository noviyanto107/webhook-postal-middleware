<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SenderWebhook;

class SenderWebhookController extends Controller
{
    // Display a listing of the sender webhooks.
    public function index()
    {
        // Ambil semua data sender webhook
        return SenderWebhook::all();
    }

    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'sender' => 'required|string',
            'webhook_url' => 'required|url',
            'is_active' => 'boolean',
            'timeout' => 'integer',
        ]);
        // Membuat entry baru di tabel sender_webhooks
        $senderWebhook = SenderWebhook::create($validated);

        // Mengembalikan data sender webhook yang baru disimpan
        return response()->json($senderWebhook, 201);
    }

    /**
     * Display the specified sender webhook.
     */
    public function show($id)
    {
        // Menampilkan data sender webhook berdasarkan ID
        return SenderWebhook::findOrFail($id);
    }

    /**
     * Update the specified sender webhook in storage.
     */
    public function update(Request $request, $id)
    {
        // Validasi input
        $validated = $request->validate([
            'sender' => 'required|string',
            'webhook_url' => 'required|url',
            'is_active' => 'boolean',
            'timeout' => 'integer',
        ]);

        // Mencari dan memperbarui data sender webhook
        $senderWebhook = SenderWebhook::findOrFail($id);
        $senderWebhook->update($validated);

        // Mengembalikan data sender webhook yang telah diperbarui
        return response()->json($senderWebhook);
    }

    /**
     * Remove the specified sender webhook from storage.
     */
    public function destroy($id)
    {
        // Menghapus data sender webhook berdasarkan ID
        $senderWebhook = SenderWebhook::findOrFail($id);
        $senderWebhook->delete();

        // Mengembalikan respons kosong (204 No Content)
        return response()->json(null, 204);
    }
}
