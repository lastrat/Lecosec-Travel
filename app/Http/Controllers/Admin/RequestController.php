<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use App\Support\Site;
use App\Support\Xlsx;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class RequestController extends Controller
{
    public const STATUSES = ['new' => 'Nouvelle', 'in_progress' => 'En cours', 'treated' => 'Traitée'];

    public function index(Request $request): View
    {
        return view('admin.requests.index', [
            'requests' => $this->filtered($request)->latest()->paginate(20)->withQueryString(),
            'types' => Site::requestTypeLabels(),
            'statuses' => self::STATUSES,
            'counts' => ServiceRequest::selectRaw('status, count(*) c')->groupBy('status')->pluck('c', 'status'),
        ]);
    }

    public function show(int $id): View
    {
        $demande = ServiceRequest::findOrFail($id);

        return view('admin.requests.show', [
            'demande' => $demande,
            'statuses' => self::STATUSES,
            'history' => ServiceRequest::whereRaw('LOWER(email) = ?', [mb_strtolower($demande->email)])
                ->where('id', '!=', $demande->id)->latest()->get(),
            'prev' => ServiceRequest::where('id', '<', $id)->max('id'),
            'next' => ServiceRequest::where('id', '>', $id)->min('id'),
        ]);
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $request->validate(['status' => 'required|in:' . implode(',', array_keys(self::STATUSES))]);
        $demande = ServiceRequest::findOrFail($id);
        $demande->update(['status' => $request->status]);

        return back()->with('success', 'Statut mis à jour : ' . self::STATUSES[$request->status] . '.');
    }

    public function destroy(int $id): RedirectResponse
    {
        ServiceRequest::findOrFail($id)->delete();

        return redirect()->route('admin.demandes')->with('success', 'Demande supprimée.');
    }

    public function export(Request $request): Response
    {
        $labels = Site::requestTypeLabels();
        $rows = $this->filtered($request)->latest()->get()->map(function (ServiceRequest $r) use ($labels) {
            $details = collect($r->service_specific ?? [])->except(['locale', 'context'])
                ->map(fn ($v, $k) => str_replace('_', ' ', $k) . ' : ' . $v)->implode(' | ');

            return [
                $r->id,
                $r->created_at->format('d/m/Y H:i'),
                $labels[$r->service_type]['title'] ?? $r->service_type,
                $r->service_specific['context'] ?? '',
                $r->full_name,
                $r->email,
                $r->phone,
                Site::normalizePhone($r->phone),
                self::STATUSES[$r->status] ?? $r->status,
                $r->marketing_consent ? 'Oui' : 'Non',
                strtoupper($r->service_specific['locale'] ?? ''),
                $details,
                $r->message,
            ];
        });

        $file = Xlsx::build(
            ['N°', 'Date', 'Service', 'Sujet', 'Nom', 'E-mail', 'Téléphone', 'Téléphone (international)', 'Statut', 'Accepte le marketing', 'Langue', 'Détails', 'Message'],
            $rows,
            'Demandes',
            [7, 17, 24, 30, 24, 30, 18, 22, 12, 12, 8, 50, 60]
        );

        return $this->download($file, 'ftravel-demandes-' . now()->format('Y-m-d') . '.xlsx');
    }

    private function filtered(Request $request): Builder
    {
        return ServiceRequest::query()
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('service'), fn ($q) => $q->where('service_type', $request->service))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('created_at', '>=', $request->date('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('created_at', '<=', $request->date('to')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%' . $request->q . '%';
                $q->where(fn ($w) => $w->where('full_name', 'like', $term)->orWhere('email', 'like', $term)
                    ->orWhere('phone', 'like', $term)->orWhere('message', 'like', $term));
            });
    }

    public static function download(string $content, string $name): Response
    {
        return response($content, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $name . '"',
            'Cache-Control' => 'no-store',
        ]);
    }
}
