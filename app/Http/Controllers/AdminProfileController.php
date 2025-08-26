<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminProfileController extends Controller
{
    public function edit()
    {
        $admin = Auth::guard('admin')->user();
        return view('backOffice.pages.profile', compact('admin'));
    }

    public function update(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('administrateurs')->ignore($admin->id),
            ],
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|min:8|confirmed',
        ]);

        // Mettre à jour les informations de base
        $admin->nom = $validated['nom'];
        $admin->email = $validated['email'];

        // Mettre à jour le mot de passe si fourni
        if ($request->filled('current_password')) {
            if (Hash::check($request->current_password, $admin->password)) {
                $admin->password = Hash::make($request->new_password);
            } else {
                return back()->withErrors(['current_password' => 'Le mot de passe actuel est incorrect']);
            }
        }

        $admin->save();

        // Si la requête vient de fetch (AJAX), renvoyer JSON
    
            return response()->json([
                'message' => 'Profil mis à jour avec succès',
                'admin' => $admin
            ]);

        return redirect()->route('profile.edit')->with('success', 'Profil mis à jour avec succès');
    }
}
