<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Administrateur;
use App\Models\Role;
use App\Models\Direction;
use App\Models\Poste;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function create()
    {
        $roles = Role::all();
        $directions = Direction::all();
        $postes = Poste::all();

        return view('backOffice.pages.administrateurs', compact('roles', 'directions', 'postes'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('administrateurs')],
            'role_id' => 'required|exists:roles,id',
            'direction_id' => 'required|exists:directions,id',
            'poste_id' => 'required|exists:postes,id',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $admin = Administrateur::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
            'direction_id' => $request->direction_id,
            'poste_id' => $request->poste_id,
            'status' => 'actif',
        ]);

        return response()->json(['message' => 'Administrateur créé avec succès', 'admin' => $admin], 201);
    }
}