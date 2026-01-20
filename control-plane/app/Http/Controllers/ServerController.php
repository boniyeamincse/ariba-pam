<?php

namespace App\Http\Controllers;

use App\Models\Server;
use Illuminate\Http\Request;

class ServerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Server::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'hostname' => 'required|string',
            'ip_address' => 'required|ip',
            'os_type' => 'required|in:linux,windows,network',
            'protocol' => 'nullable|in:ssh,rdp',
            'port' => 'nullable|integer',
            'description' => 'nullable|string',
        ]);

        return Server::create($validated);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return Server::findOrFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $server = Server::findOrFail($id);

        $validated = $request->validate([
            'hostname' => 'sometimes|string',
            'ip_address' => 'sometimes|ip',
            'os_type' => 'sometimes|in:linux,windows,network',
            'protocol' => 'nullable|in:ssh,rdp',
            'port' => 'nullable|integer',
            'description' => 'nullable|string',
        ]);

        $server->update($validated);

        return $server;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $server = Server::findOrFail($id);
        $server->delete();

        return response()->json(['message' => 'Server deleted successfully']);
    }
}
