<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\LeadStage;
use App\Models\User;
use App\Models\AutomationFlow;
use App\Models\WhatsappTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        if (Auth::check()) return redirect()->route('dashboard');
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'name'         => ['required', 'string', 'max:255'],
            'email'        => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password'     => ['required', 'string', 'min:8', 'confirmed'],
            'phone'        => ['nullable', 'string', 'max:30'],
        ]);

        // Crear empresa
        $company = Company::create([
            'name'   => $request->company_name,
            'slug'   => Str::slug($request->company_name) . '-' . Str::random(4),
            'email'  => $request->email,
            'active' => true,
            'plan'   => 'basic',
        ]);

        // Crear usuario admin
        $user = User::create([
            'company_id' => $company->id,
            'name'       => $request->name,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'phone'      => $request->phone,
            'role'       => 'admin',
            'active'     => true,
        ]);

        // Crear etapas del pipeline por defecto
        foreach (LeadStage::$defaults as $stage) {
            LeadStage::create(array_merge($stage, ['company_id' => $company->id]));
        }

        // Crear flujos de automatización por defecto
        $this->createDefaultAutomations($company->id);

        // Crear templates de WhatsApp por defecto
        $this->createDefaultTemplates($company->id);

        Auth::login($user);

        return redirect()->route('dashboard')->with('success', '¡Bienvenido! Tu empresa ha sido creada exitosamente.');
    }

    private function createDefaultAutomations(int $companyId): void
    {
        $flows = [
            [
                'name'              => 'Alerta de Lead Nuevo',
                'slug'              => 'alerta_nuevo_lead',
                'description'       => 'Crea una tarea urgente si el lead permanece en "Nuevo Lead" por más de 1 hora.',
                'trigger_type'      => 'new_lead',
                'trigger_conditions'=> ['stage_slug' => 'nuevo_lead'],
                'actions'           => ['create_task'],
                'delay_hours'       => 1,
                'active'            => true,
            ],
            [
                'name'              => 'Seguimiento Post-Visita',
                'slug'              => 'seguimiento_visita',
                'description'       => 'Crea una tarea de seguimiento 24 horas después de la visita realizada.',
                'trigger_type'      => 'stage_changed',
                'trigger_conditions'=> ['to_stage' => 'visita_realizada'],
                'actions'           => ['create_task'],
                'delay_hours'       => 24,
                'active'            => true,
            ],
            [
                'name'              => 'Reactivación de Leads Fríos',
                'slug'              => 'reactivacion_leads_frios',
                'description'       => 'Reactiva leads sin actividad por 15 días moviéndolos a "Contactado".',
                'trigger_type'      => 'inactivity',
                'trigger_conditions'=> ['days' => 15, 'exclude_closed' => true],
                'actions'           => ['create_task', 'move_stage'],
                'delay_hours'       => 0,
                'active'            => true,
            ],
        ];

        foreach ($flows as $flow) {
            AutomationFlow::create(array_merge($flow, ['company_id' => $companyId]));
        }
    }

    private function createDefaultTemplates(int $companyId): void
    {
        $templates = [
            [
                'name'      => 'Seguimiento Post-Visita',
                'category'  => 'seguimiento',
                'body'      => "Hola {nombre}, fue un placer mostrarte la propiedad. 🏡\n\n¿Tienes alguna pregunta o comentario? Estoy a tu disposición para ayudarte a tomar la mejor decisión.\n\n¡Quedamos en contacto!",
                'variables' => ['nombre'],
            ],
            [
                'name'      => 'Reactivación de Lead',
                'category'  => 'reactivacion',
                'body'      => "Hola {nombre}, espero que estés muy bien. 👋\n\nQuería retomar el contacto sobre tu interés en {tipo_propiedad}. Tenemos nuevas opciones que podrían interesarte.\n\n¿Seguimos en contacto?",
                'variables' => ['nombre', 'tipo_propiedad'],
            ],
            [
                'name'      => 'Presentación Inicial',
                'category'  => 'presentacion',
                'body'      => "Hola {nombre}, soy {agente} de {empresa}. 😊\n\nMe comentaron que estás buscando una propiedad. Me gustaría ayudarte.\n\n¿Cuándo tienes disponibilidad para conversar?",
                'variables' => ['nombre', 'agente', 'empresa'],
            ],
        ];

        foreach ($templates as $template) {
            WhatsappTemplate::create(array_merge($template, ['company_id' => $companyId, 'active' => true]));
        }
    }
}
