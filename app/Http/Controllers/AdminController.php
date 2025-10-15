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
    public function index()
    {
        // Récupérer tous les administrateurs avec leurs relations
        $administrateurs = Administrateur::with(['role', 'direction', 'poste'])->get();
        
        $roles = Role::all();
        $directions = Direction::all();
        $postes = Poste::all();

        return view('backOffice.pages.administrateurs', compact('administrateurs', 'roles', 'directions', 'postes'));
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

        // Charger les relations pour la réponse
        $admin->load(['role', 'direction', 'poste']);

        return response()->json([
            'message' => 'Administrateur créé avec succès', 
            'admin' => $admin
        ], 201);
    }

    // Méthode pour récupérer un administrateur spécifique
    public function show($id)
    {
        $admin = Administrateur::with(['role', 'direction', 'poste'])->findOrFail($id);
        return response()->json($admin);
    }

    // Méthode pour récupérer tous les administrateurs (API)
    public function getAllAdministrateurs()
    {
        $administrateurs = Administrateur::with(['role', 'direction', 'poste'])->get();
        return response()->json($administrateurs);
    }

    public function updateStatus(Request $request, $id)
    {
        $admin = Administrateur::findOrFail($id);
        $admin->status = $request->status;
        $admin->save();

        return response()->json(['success' => true, 'status' => $admin->status]);
    }

}