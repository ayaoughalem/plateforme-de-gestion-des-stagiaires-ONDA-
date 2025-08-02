<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Intern;

class ServiceController extends Controller
{
   public function index(Request $request)
    {
        $interns = Intern::with('service')
            ->orderBy('lastName')->orderBy('firstName')
            ->paginate(6); // même pagination que la page principale

        $internCount         = Intern::count();
        $sectorsCount        = Service::count();
        $nearCompletionCount = Intern::whereDate('endDate', '<=', now()->addDays(7))->count();
        $services            = Service::orderBy('nom')->get();

        // Important : on NE renvoie PAS $service → la vue masquera les boutons
        return view('pages.dashboard.main', compact(
            'interns','internCount','sectorsCount','nearCompletionCount','services'
        ));
    }

    // Stagiaires d’un service : affichage AVEC boutons CRUD
    public function showStagiairesByService($id, Request $request)
    {
        $service = Service::findOrFail($id);

        $interns = Intern::with('service')
            ->where('service_id', $service->id)
            ->orderBy('lastName')->orderBy('firstName')
            ->paginate(6);

        $internCount         = Intern::count();
        $sectorsCount        = Service::count();
        $nearCompletionCount = Intern::whereDate('endDate', '<=', now()->addDays(7))->count();
        $services            = Service::orderBy('nom')->get();

        // Ici on passe $service → la vue affichera les boutons
        return view('pages.dashboard.main', compact(
            'interns','service','internCount','sectorsCount','nearCompletionCount','services'
        ));
    }
}
   