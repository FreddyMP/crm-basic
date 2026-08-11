<?php

namespace App\Http\Controllers;

use App\Models\WhatsappSession;
use App\Models\WhatsappMessage;
use App\Models\WhatsappTemplate;
use Illuminate\Http\Request;

class WhatsappController extends Controller
{
    private function companyId(): int
    {
        return auth()->user()->company_id;
    }

    public function index()
    {
        $sessions = WhatsappSession::where('company_id', $this->companyId())->get();
        $templates = WhatsappTemplate::where('company_id', $this->companyId())->get();
        
        $recentMessages = WhatsappMessage::where('company_id', $this->companyId())
            ->with('lead', 'user')
            ->orderByDesc('created_at')
            ->take(20)
            ->get();

        return view('whatsapp.index', compact('sessions', 'templates', 'recentMessages'));
    }

    // El resto de los endpoints de la API (webhook, send) irían aquí cuando se conecte el proveedor.
}
