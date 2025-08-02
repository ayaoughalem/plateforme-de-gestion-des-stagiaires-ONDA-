<?php

namespace App\Http\Controllers;



use App\Models\Intern;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use App\Exports\InternsExport;
use Illuminate\Support\Facades\Date;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Excel as ExcelType;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Facades\View;

class InternController extends Controller
{
    public function showAddInternForm()
    {
        $interns = Intern::with('service')->get();
        $services = Service::all();
        return view('pages.dashboard.add-intern', [
            'interns' => $interns,
            'services' => $services
        ]);
    }

    public function create()
    {
        $services = Service::all();
        return view('interns.pages.dashboard.add-intern', compact('services'));
    }

    public function edit($id)
    {
        $intern = Intern::findOrFail($id);
        $services = Service::all();
        return view('interns.pages.dashboard.edit-intern', compact('intern', 'services'));
    }

    public function showInterns()
    {
        $interns = Intern::with('service')->get();
        $services = Service::all();  // Ajouté ici pour éviter l'erreur

        return view('pages.dashboard.edit-intern', compact('interns', 'services'));
    }
    public function suggestByFirstLetter(Request $request)
{
    $letter = strtoupper(trim((string) $request->query('letter', '')));
    if ($letter === '' || !preg_match('/^[A-ZÀ-Ÿ]$/u', $letter)) {
        return response()->json([]);
    }

    // On cherche par 1re lettre de lastName OU firstName
    $matches = Intern::select('id', 'firstName', 'lastName')
        ->where(function ($q) use ($letter) {
            $q->where('lastName', 'LIKE', $letter.'%')
              ->orWhere('firstName', 'LIKE', $letter.'%');
        })
        ->orderBy('lastName')->orderBy('firstName')
        ->limit(10)
        ->get()
        ->map(function ($i) {
            return [
                'id'   => $i->id,
                'name' => trim($i->firstName.' '.$i->lastName),
            ];
        });

    return response()->json($matches);
}

    public function showInternsForDelete()
    {
        $interns = Intern::with('service')->get();
        $services = Service::all();  // Ajouté ici si ta vue utilise $services

        return view('pages.dashboard.delete-intern', compact('interns', 'services'));
    }
 public function showByService($id)
{
    $service = Service::findOrFail($id);
    $services = Service::all(); // pour les selects
    $interns = Intern::where('service_id', $id)->paginate(10); // avec pagination

    return view('pages.dashboard.interns', compact('interns', 'services', 'service'));
}
public function showInternDetailsMain(Request $request)
{
    $search = trim((string) $request->query('search', ''));

    $query = Intern::with('service')->orderBy('lastName')->orderBy('firstName');

    if ($search !== '') {
        // Si l’utilisateur tape 1 caractère => filtre par 1re lettre (nom ou prénom)
        if (mb_strlen($search, 'UTF-8') === 1) {
            $letter = mb_strtoupper($search, 'UTF-8');
            $query->where(function ($q) use ($letter) {
                $q->where('lastName', 'LIKE', $letter.'%')
                  ->orWhere('firstName', 'LIKE', $letter.'%');
            });
        } else {
            // Sinon: début de mot (nom/prénom)
            $query->where(function ($q) use ($search) {
                $q->where('lastName',  'LIKE', $search.'%')
                  ->orWhere('firstName','LIKE', $search.'%');
            });
        }
    }

    $interns = $query->paginate(6)->appends($request->only('search'));

    $internCount         = Intern::count();
    $sectorsCount        = Service::count();
    $nearCompletionCount = Intern::whereDate('endDate', '<=', now()->addDays(7))->count();
    $services            = Service::orderBy('nom')->get();

    return view('pages.dashboard.main', compact(
        'interns','internCount','sectorsCount','nearCompletionCount','services'
    ));
}

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'firstName' => 'required',
            'lastName' => 'required',
            'age' => 'required|numeric',
            'address' => 'required',
            'phone' => 'required',
            'school' => 'required',
            'service_id' => 'required|exists:services,id',
            'startDate' => 'required|date',
            'endDate' => 'required|date',
            'image' => 'nullable|image|mimes:jpeg,png|max:2048|dimensions:min_width=256,min_height=256',
            'cin' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $intern = Intern::findOrFail($id);
        $intern->fill($request->except('image'));
        $intern->service_id = $request->service_id;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            if ($intern->image !== "/images/intern.png") {
                Storage::delete($intern->image);
            }
            $imagePath = $image->store('public/images/interns');
            $imagePath = 'storage' . substr($imagePath, 6);
            $intern->image = $imagePath;
        }

        $intern->save();

        return redirect()->back()->with('success', 'Stagiaire modifié avec succès !');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'firstName' => 'required',
            'lastName' => 'required',
            'age' => 'required|numeric',
            'address' => 'required',
            'phone' => 'required',
            'school' => 'required',
            'service_id' => 'required|exists:services,id',
            'startDate' => 'required|date',
            'endDate' => 'required|date',
            'image' => 'nullable|image|mimes:jpeg,png|max:2048|dimensions:min_width=256,min_height=256',
            'cin' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $intern = new Intern($request->except('image'));
        $intern->service_id = $request->service_id;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imagePath = $image->store('public/images/interns');
            $imagePath = 'storage' . substr($imagePath, 6);
            $intern->image = $imagePath;
        } else {
            $intern->image = "/images/intern.png";
        }

        $intern->save();

        return redirect()->back()->with('success', 'Stagiaire créé avec succès !');
    }

    public function deleteSelected(Request $request)
    {
        $internIds = $request->input('intern_ids');
        if (!empty($internIds)) {
            $interns = Intern::whereIn('id', $internIds)->get();
            foreach ($interns as $intern) {
                if ($intern->image !== '/images/intern.png') {
                    $imagePath = public_path($intern->image);
                    if (file_exists($imagePath)) {
                        unlink($imagePath);
                    }
                }
            }
            Intern::whereIn('id', $internIds)->delete();
        }

        return redirect()->back()->with('success', 'Les stagiaires sélectionnés ont été supprimés.');
    }

    public function fastAdd(Request $request)
    {
        $intern = new Intern();
        $intern->firstName = $request->input('new-firstname');
        $intern->lastName = $request->input('new-lastname');
        $intern->age = $request->input('new-age');
        $intern->cin = $request->input('new-cin');
        $intern->phone = $request->input('new-phone');
        $intern->address = $request->input('new-address');
        $intern->school = $request->input('new-school');
        $intern->service_id = $request->input('service_id');


        $intern->startDate = $request->input('new-startdate');
        $intern->endDate = $request->input('new-enddate');
        $intern->image = '/images/intern.png';
        $intern->save();

        return redirect()->back()->with('success', 'Stagiaire ajouté rapidement !');
    }

   public function fastEdit(Request $request, $id)
{
   

    $intern = Intern::find($id);
    if (!$intern) {
        return redirect()->back()->with('error', 'Stagiaire introuvable');
    }

    $intern->firstName = $request->input('edit-firstname');
    $intern->lastName = $request->input('edit-lastname');
    $intern->age = $request->input('edit-age');
    $intern->cin = $request->input('edit-cin');
    $intern->phone = $request->input('edit-phone');
    $intern->address = $request->input('edit-address');
    $intern->school = $request->input('edit-school');
    
    // ✅ C'est bien "service_id" comme dans le name du select
    $intern->service_id = $request->input('service_id');

    $intern->startDate = $request->input('edit-startdate');
    $intern->endDate = $request->input('edit-enddate');
    $intern->save();

    return redirect()->back()->with('success', 'Stagiaire modifié avec succès');
}


    public function destroy($id)
    {
        $intern = Intern::findOrFail($id);
        $intern->delete();

        return redirect()->back()->with('success', 'Stagiaire supprimé avec succès');
    }

    public function exportToPDF(Request $request)
    {
        $data = Intern::with('service')->get();
        $perPage = 20;
        $totalPages = ceil($data->count() / $perPage);
        $pdfOptions = new Options();
        $pdfOptions->set('defaultFont', 'Arial');

        $dompdf = new Dompdf($pdfOptions);
        $pageNumber = 1;
        $view = View::make('interns.export_pdf', compact('data', 'pageNumber', 'totalPages'))->render();
        $dompdf->loadHtml($view);
        $dompdf->render();

        $output = $dompdf->output();
        $pdfFile = 'interns_' . now()->format('Ymd_His') . '.pdf';
        file_put_contents($pdfFile, $output);

        for ($pageNumber = 2; $pageNumber <= $totalPages; $pageNumber++) {
            $view = View::make('interns.export_pdf', compact('data', 'pageNumber', 'totalPages'))->render();
            $dompdf->loadHtml($view);
            $dompdf->render();
            $output = $dompdf->output();
            file_put_contents($pdfFile, $output, FILE_APPEND);
        }

        return response()->download($pdfFile)->deleteFileAfterSend();
    }
public function exportToExcel()
{
    $fileName = 'interns_' . Date::now()->format('Ymd_His') . '.xlsx';
    return Excel::download(new InternsExport, $fileName, ExcelType::XLSX);
}


    public function generateAttestation($id)

    {
        $intern = Intern::with('service')->find($id);

        if (!$intern) {
            return redirect()->back()->with('error', 'Stagiaire non trouvé.');
        }

        $data = ['intern' => $intern];
        $html = view('interns.attestation', $data)->render();

        $options = new Options();
        $options->setIsRemoteEnabled(true);
        $dompdf = new Dompdf($options);

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return response($dompdf->output(), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="attestation.pdf"');
    }
}
