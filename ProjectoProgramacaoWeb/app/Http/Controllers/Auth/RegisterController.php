<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Client;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        $client = Client::create($request->safe()->only([
            'name',
            'email',
            'phone',
            'address',
            'password',
        ]));

        Auth::guard('admin')->logout();
        Auth::guard('client')->login($client);
        $request->session()->regenerate();

        return redirect()
            ->route('client.dashboard')
            ->with('status', 'Conta criada com sucesso.');
    }
}
