<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('client.profile.edit', [
            'client' => $request->user('client'),
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $client = $request->user('client');
        $validated = $request->validated();

        $attributes = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'] ?? null,
        ];

        if (! empty($validated['password'])) {
            $attributes['password'] = $validated['password'];
        }

        $client->update($attributes);

        return redirect()
            ->route('client.profile.edit')
            ->with('success', 'Perfil atualizado com sucesso.');
    }
}
