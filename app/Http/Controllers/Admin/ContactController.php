<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use App\Support\Site;
use App\Support\Xlsx;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Carnet de contacts : une ligne par personne (regroupée par e-mail),
 * construite à partir de toutes ses demandes.
 */
class ContactController extends Controller
{
    public function index(Request $request): View
    {
        $paginator = $this->query($request)->paginate(25)->withQueryString();
        $paginator->setCollection($this->hydrate($paginator->getCollection()));

        return view('admin.contacts.index', [
            'contacts' => $paginator,
            'types' => Site::requestTypeLabels(),
            'totals' => [
                'all' => ServiceRequest::distinct()->count(DB::raw('LOWER(email)')),
                'optin' => ServiceRequest::where('marketing_consent', true)->distinct()->count(DB::raw('LOWER(email)')),
            ],
        ]);
    }

    public function export(Request $request): Response
    {
        $labels = Site::requestTypeLabels();
        $contacts = $this->hydrate($this->query($request)->get());

        $rows = $contacts->map(fn ($c) => [
            $c->full_name,
            $c->email,
            $c->phone,
            Site::normalizePhone($c->phone),
            $c->whatsapp ? 'https://wa.me/' . $c->whatsapp : '',
            collect(explode(',', (string) $c->services))->map(fn ($s) => $labels[$s]['title'] ?? $s)->implode(', '),
            $c->total,
            \Illuminate\Support\Carbon::parse($c->first_at)->format('d/m/Y'),
            \Illuminate\Support\Carbon::parse($c->last_at)->format('d/m/Y'),
            $c->consent ? 'Oui' : 'Non',
            strtoupper($c->locale ?? ''),
        ]);

        $suffix = $request->boolean('optin') ? '-marketing' : '';
        $file = Xlsx::build(
            ['Nom', 'E-mail', 'Téléphone', 'Téléphone (international)', 'Lien WhatsApp', 'Services demandés', 'Nb demandes', 'Premier contact', 'Dernier contact', 'Accepte le marketing', 'Langue'],
            $rows,
            'Contacts',
            [26, 32, 18, 22, 30, 40, 12, 15, 15, 14, 8]
        );

        return RequestController::download($file, 'ftravel-contacts' . $suffix . '-' . now()->format('Y-m-d') . '.xlsx');
    }

    /** Droit à l'effacement : supprime toutes les demandes d'un contact. */
    public function destroy(Request $request): RedirectResponse
    {
        $email = (string) $request->input('email');
        $deleted = ServiceRequest::whereRaw('LOWER(email) = ?', [mb_strtolower($email)])->delete();

        return redirect()->route('admin.contacts')->with('success', "Contact supprimé ({$deleted} demande(s) effacée(s)).");
    }

    private function query(Request $request)
    {
        return ServiceRequest::query()
            ->selectRaw('LOWER(email) as email_key, MAX(id) as last_id, COUNT(*) as total, MIN(created_at) as first_at, MAX(created_at) as last_at, MAX(marketing_consent) as consent, GROUP_CONCAT(DISTINCT service_type) as services')
                        ->when($request->filled('service'), fn ($q) => $q->where('service_type', $request->service))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('created_at', '>=', $request->date('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('created_at', '<=', $request->date('to')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%' . $request->q . '%';
                $q->where(fn ($w) => $w->where('full_name', 'like', $term)->orWhere('email', 'like', $term)->orWhere('phone', 'like', $term));
            })
            ->groupBy(DB::raw('LOWER(email)'))
            ->when($request->boolean('optin'), fn ($q) => $q->havingRaw('MAX(marketing_consent) = 1'))
            ->orderByDesc('last_at');
    }

    /** Ajoute nom, téléphone et langue de la demande la plus récente. */
    private function hydrate(Collection $rows): Collection
    {
        $latest = ServiceRequest::whereIn('id', $rows->pluck('last_id'))->get()->keyBy('id');

        return $rows->map(function ($row) use ($latest) {
            $r = $latest[$row->last_id] ?? null;
            $row->full_name = $r?->full_name;
            $row->email = $r?->email ?? $row->email_key;
            $row->phone = $r?->phone;
            $row->locale = $r?->service_specific['locale'] ?? null;
            $row->whatsapp = Site::normalizePhone($r?->phone, false);

            return $row;
        });
    }
}
