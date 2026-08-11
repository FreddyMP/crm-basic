<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\LeadStage;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    private function companyId(): int
    {
        return auth()->user()->company_id;
    }

    public function index()
    {
        abort_if(!auth()->user()->isAdmin(), 403);
        
        $company = auth()->user()->company;
        $users = User::where('company_id', $this->companyId())->get();
        $stages = LeadStage::where('company_id', $this->companyId())->orderBy('order')->get();
        
        return view('settings.index', compact('company', 'users', 'stages'));
    }

    // Métodos para actualizar configuración, usuarios y etapas irían aquí.
}
