<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ServiceRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function messages(): array
    {
        return [
            'rdv_time.in' => __('ui.form.rdv_slot'),
            'rdv_date.after' => __('ui.form.rdv_future'),
            'rdv_date.before_or_equal' => __('ui.form.rdv_future'),
            'rdv_date.date_format' => __('ui.form.rdv_future'),
        ];
    }

    /** Noms lisibles des champs dans les messages d'erreur. */
    public function attributes(): array
    {
        return [
            'full_name' => __('ui.form.full_name'), 'email' => __('ui.form.email'), 'phone' => __('ui.form.phone'),
            'message' => __('ui.form.message'), 'destination' => __('ui.form.destination'), 'voyageurs' => __('ui.form.voyageurs'),
            'date_voyage' => __('ui.form.date_voyage'), 'date_retour' => __('ui.form.date_retour'), 'residence' => __('ui.form.residence'),
            'service' => __('content.appointment.service'), 'mode' => __('content.appointment.mode'),
            'rdv_date' => __('content.appointment.date'), 'rdv_time' => __('content.appointment.time'),
            'depart' => __('ui.form.depart'), 'date_aller' => __('ui.form.date_aller'), 'passagers' => __('ui.form.passagers'),
            'projet' => __('ui.form.projet'), 'type_demande' => __('ui.form.type_demande'), 'disponibilites' => __('ui.form.disponibilites'),
            'consent' => __('ui.form.privacy_link'),
        ];
    }

    /**
     * Type de formulaire (immigration, flights, visa, tcf, trip, appointment, general)
     * correspondant au type de demande envoyé.
     */
    public function formType(): string
    {
        return config('travel.request_types.' . $this->input('service_type'), 'general');
    }

    /**
     * Remplace les octets UTF-8 invalides pour éviter toute erreur d'encodage JSON.
     */
    protected function prepareForValidation(): void
    {
        $this->merge(array_map(
            fn ($value) => is_string($value) ? mb_scrub($value, 'UTF-8') : $value,
            $this->except(['_token'])
        ));
    }

    public function rules(): array
    {
        $rules = [
            'service_type' => ['required', 'string', Rule::in(array_keys(config('travel.request_types', [])))],
            'context' => ['nullable', 'string', 'max:255'],
            'full_name' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'min:6', 'max:50', 'regex:/^[0-9+().\s-]+$/'],
            'message' => ['required', 'string', 'max:3000'],
            'consent' => ['accepted'],
            'marketing' => ['nullable', 'boolean'],
            'website' => ['nullable'], // honeypot, traité dans le contrôleur
        ];

        switch ($this->formType()) {
            case 'flights':
                $rules['message'] = ['nullable', 'string', 'max:3000'];
                $rules += [
                    'depart' => ['required', 'string', 'max:255'],
                    'destination' => ['required', 'string', 'max:255'],
                    'type_trajet' => ['required', Rule::in(['aller-simple', 'aller-retour'])],
                    'date_aller' => ['required', 'date', 'after_or_equal:today'],
                    'date_retour' => ['nullable', 'required_if:type_trajet,aller-retour', 'date', 'after_or_equal:date_aller'],
                    'passagers' => ['required', 'integer', 'min:1', 'max:20'],
                ];
                break;

            case 'visa':
                $rules += [
                    'destination' => ['required', 'string', 'max:255'],
                    'residence' => ['required', 'string', 'max:255'],
                    'date_voyage' => ['required', 'date', 'after_or_equal:today'],
                    'voyageurs' => ['required', 'integer', 'min:1', 'max:20'],
                ];
                break;

            case 'tcf':
                $rules += [
                    'type_demande' => ['required', Rule::in(['information', 'preparation', 'orientation'])],
                    'objectif' => ['nullable', 'string', 'max:255'],
                    'disponibilites' => ['required', 'string', 'max:500'],
                ];
                break;

            case 'immigration':
                $rules += [
                    'projet' => ['required', Rule::in(['residence-permanente', 'etudes', 'travail', 'visite', 'famille', 'autre'])],
                ];
                break;

            case 'trip':
                $rules['message'] = ['nullable', 'string', 'max:3000'];
                $rules += [
                    'destination' => ['required', 'string', 'max:255'],
                    'date_voyage' => ['nullable', 'date', 'after_or_equal:today'],
                    'date_retour' => ['nullable', 'date', 'after_or_equal:date_voyage'],
                    'voyageurs' => ['required', 'integer', 'min:1', 'max:50'],
                ];
                break;

            case 'appointment':
                $rules['message'] = ['nullable', 'string', 'max:3000'];
                $open = config('travel.hours.days', [1, 2, 3, 4, 5, 6]);
                $rules += [
                    'service' => ['required', Rule::in(array_keys((array) trans('content.services')))],
                    'destination' => ['nullable', 'string', 'max:255'],
                    'date_voyage' => ['nullable', 'date', 'after_or_equal:today'],
                    'date_retour' => ['nullable', 'date', 'after_or_equal:date_voyage'],
                    'voyageurs' => ['nullable', 'integer', 'min:1', 'max:50'],
                    'entreprise' => ['nullable', 'string', 'max:255'],
                    'mode' => ['required', Rule::in(['bureau', 'telephone', 'whatsapp'])],
                    'rdv_date' => ['required', 'date_format:Y-m-d', 'after:today',
                        'before_or_equal:' . now()->addWeeks((int) config('travel.hours.booking_weeks', 8))->toDateString(),
                        function ($attribute, $value, $fail) use ($open) {
                            $date = \DateTime::createFromFormat('Y-m-d', (string) $value);
                            if ($date && !in_array((int) $date->format('N'), $open, true)) {
                                $fail(__('ui.form.rdv_sunday'));
                            }
                        }],
                    'rdv_time' => ['required', Rule::in(\App\Support\Site::appointmentSlots())],
                ];
                break;
        }

        return $rules;
    }

    /**
     * Champs propres au service, enregistrés dans service_specific.
     */
    public function serviceSpecific(): array
    {
        $fields = match ($this->formType()) {
            'flights' => ['depart', 'destination', 'type_trajet', 'date_aller', 'date_retour', 'passagers'],
            'visa' => ['destination', 'residence', 'date_voyage', 'voyageurs'],
            'tcf' => ['type_demande', 'objectif', 'disponibilites'],
            'immigration' => ['projet'],
            'trip' => ['destination', 'date_voyage', 'date_retour', 'voyageurs'],
            'appointment' => ['service', 'mode', 'rdv_date', 'rdv_time', 'destination', 'date_voyage', 'date_retour', 'voyageurs', 'entreprise'],
            default => [],
        };

        $data = array_filter(
            $this->safe()->only(array_merge(['context'], $fields)),
            fn ($v) => $v !== null && $v !== ''
        );

        if ($this->formType() === 'flights' && ($data['type_trajet'] ?? null) === 'aller-simple') {
            unset($data['date_retour']);
        }

        if ($this->formType() === 'appointment' && isset($data['service'])) {
            $data['context'] = trans('content.services.' . $data['service'] . '.title', [], 'fr');
        }

        $data['locale'] = app()->getLocale();

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return parent::getRedirectUrl() . '#demande';
    }
}
