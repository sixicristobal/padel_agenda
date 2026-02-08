<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Cancha;
use App\Models\Profesor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();
        $profesor = null;
        $canchas = collect([]);

        if ($user->hasRole('profesor')) {
            $profesor = Profesor::where('email', $user->email)->first();
            $canchas = Cancha::orderBy('nombre_complejo')->get();
        }

        return view('profile.edit', compact('user', 'profesor', 'canchas'));
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        // Si es profesor, actualizar datos del profesor
        if ($request->user()->hasRole('profesor')) {
            $profesor = Profesor::where('email', $request->user()->email)->first();
            if ($profesor) {
                $request->validate([
                    'nombre_complejo'  => 'nullable|string|max:255',
                    'id_cancha_default' => 'nullable|integer|exists:canchas,id_cancha',
                ]);

                $profesor->update([
                    'nombre_complejo'   => $request->nombre_complejo,
                    'id_cancha_default' => $request->id_cancha_default,
                ]);

                // Si cambió el email, sincronizar
                if ($request->user()->wasChanged('email')) {
                    $profesor->update(['email' => $request->user()->email]);
                }
            }
        }

        return Redirect::route('profile.edit')->with('status', 'Perfil actualizado correctamente.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
