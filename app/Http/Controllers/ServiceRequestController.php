<?php

namespace App\Http\Controllers;

use App\Http\Requests\ServiceRequestRequest;
use App\Models\ServiceRequest;
use App\Support\Attribution;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

class ServiceRequestController extends Controller
{
    public function store(ServiceRequestRequest $request): RedirectResponse
    {
        $back = url()->previous() . '#demande';

        // Honeypot : un robot remplit le champ caché. On simule un succès sans rien enregistrer.
        if ($request->filled('website')) {
            return redirect()->to($back)->with('request_success', true);
        }

        $key = 'service-request:' . $request->ip();
        $max = (int) config('travel.rate_limit.max', 5);
        $decay = (int) config('travel.rate_limit.decay', 600);

        if (RateLimiter::tooManyAttempts($key, $max)) {
            return redirect()->to($back)
                ->withErrors(['rate' => __('ui.form.rate_limited')])
                ->withInput();
        }
        RateLimiter::hit($key, $decay);

        $data = $request->validated();

        $serviceRequest = ServiceRequest::create([
            'service_type' => $data['service_type'],
            'full_name' => $data['full_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'message' => (string) ($data['message'] ?? ''),
            'service_specific' => $request->serviceSpecific(),
            'status' => 'new',
            'marketing_consent' => $request->boolean('marketing'),
        ] + Attribution::forRequest($request));

        $this->notify($serviceRequest);

        return redirect()->to($back)->with('request_success', true);
    }

    /**
     * Notification e-mail. Si SMTP n'est pas configuré, l'erreur est
     * journalisée mais jamais affichée au visiteur.
     */
    protected function notify(ServiceRequest $request): void
    {
        $to = config('travel.contact.notify');
        if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
            return;
        }

        $type = __('ui.request_types.' . $request->service_type, [], 'fr');

        try {
            Mail::raw($this->emailBody($request, $type), function ($mail) use ($request, $to, $type) {
                $mail->to($to)
                    ->replyTo($request->email, $request->full_name)
                    ->subject(__('ui.mail.subject', ['type' => $type, 'name' => $request->full_name], 'fr'));
            });
        } catch (\Throwable $e) {
            Log::warning('Notification de demande non envoyée : ' . $e->getMessage(), ['id' => $request->id]);
        }
    }

    protected function emailBody(ServiceRequest $request, string $type): string
    {
        $lines = [
            __('ui.mail.intro', [], 'fr'),
            '',
            'Service : ' . $type,
            'Nom : ' . $request->full_name,
            'E-mail : ' . $request->email,
            'Téléphone : ' . $request->phone,
        ];

        foreach ($request->service_specific ?? [] as $key => $value) {
            $lines[] = ucfirst(str_replace('_', ' ', $key)) . ' : ' . $value;
        }

        $lines[] = '';
        $lines[] = 'Message :';
        $lines[] = $request->message ?: '—';
        $lines[] = '';
        $lines[] = 'Administration : ' . route('admin.demande.detail', $request->id);

        return implode(PHP_EOL, $lines);
    }
}
