<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Compte d'administration.
 *  - super_admin : propriétaire (créé à l'installation), tous les droits, ne peut pas être supprimé.
 *  - admin       : tous les droits, gère les utilisateurs.
 *  - manager     : uniquement les permissions cochées par un administrateur.
 */
class Admin extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLES = [
        'super_admin' => 'Propriétaire',
        'admin' => 'Administrateur',
        'manager' => 'Manager',
    ];

    /** Permissions attribuables aux managers, par rubrique. */
    public const PERMISSIONS = [
        'Pilotage' => [
            'dashboard' => ['Tableau de bord', 'Chiffres clés, visites du site, audience des articles.'],
            'requests.view' => ['Voir les demandes', 'Liste, fiche détaillée et statistiques des demandes.'],
            'requests.manage' => ['Traiter les demandes', 'Changer le statut et la qualité d’une demande.'],
            'requests.export' => ['Exporter les demandes', 'Télécharger les demandes en Excel.'],
            'requests.delete' => ['Supprimer des demandes', 'Suppression définitive.'],
            'contacts.view' => ['Voir les contacts', 'Liste des personnes ayant fait une demande.'],
            'contacts.export' => ['Exporter les contacts', 'Export Excel complet et export marketing.'],
            'contacts.delete' => ['Supprimer des contacts', 'Efface toutes les demandes d’une personne.'],
        ],
        'Site public' => [
            'offers' => ['Offres de voyage', 'Créer, modifier, masquer et supprimer les offres.'],
            'posts' => ['Conseils & actualités', 'Écrire, modifier et supprimer les articles.'],
            'faqs' => ['Questions fréquentes', 'Gérer les questions-réponses et leur ordre.'],
            'testimonials' => ['Témoignages', 'Ajouter, modifier, masquer et supprimer les témoignages clients.'],
            'content' => ['Textes du site', 'Modifier les textes des pages.'],
            'media' => ['Images', 'Changer le logo et les images du site.'],
            'branding' => ['Identité & couleurs', 'Nom de l’entreprise et couleurs de la charte.'],
            'settings' => ['Coordonnées', 'WhatsApp, téléphones, e-mails, adresse, réseaux sociaux.'],
        ],
    ];

    /** Ensembles de tâches prêts à cocher en un clic. */
    public const PRESETS = [
        'accueil' => ['Accueil & suivi clients', ['dashboard', 'requests.view', 'requests.manage', 'contacts.view']],
        'marketing' => ['Marketing', ['dashboard', 'requests.view', 'requests.export', 'contacts.view', 'contacts.export', 'offers', 'posts']],
        'contenu' => ['Contenu du site', ['offers', 'posts', 'faqs', 'testimonials', 'content', 'media']],
        'complet' => ['Tout (sauf les utilisateurs)', null],
    ];

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'permissions',
        'active',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
        'permissions' => 'array',
        'active' => 'boolean',
        'last_login_at' => 'datetime',
    ];

    /** Toutes les clés de permission. */
    public static function permissionKeys(): array
    {
        return array_merge(...array_map('array_keys', array_values(self::PERMISSIONS)));
    }

    /** Libellé court d'une permission. */
    public static function permissionLabel(string $key): string
    {
        foreach (self::PERMISSIONS as $group) {
            if (isset($group[$key])) {
                return $group[$key][0];
            }
        }

        return $key;
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['admin', 'super_admin'], true);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isManager(): bool
    {
        return !$this->isAdmin();
    }

    public function roleLabel(): string
    {
        return self::ROLES[$this->role] ?? self::ROLES['manager'];
    }

    /** Le compte peut-il effectuer cette tâche ? (les administrateurs peuvent tout faire) */
    public function allows(string $permission): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        return in_array($permission, $this->permissions ?? [], true);
    }

    /** Peut-il au moins une des tâches ? */
    public function allowsAny(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if ($this->allows($permission)) {
                return true;
            }
        }

        return false;
    }

    /** Page d'arrivée après connexion : la première rubrique autorisée. */
    public function homeRoute(): string
    {
        foreach ([
            'dashboard' => 'admin.dashboard', 'requests.view' => 'admin.demandes', 'contacts.view' => 'admin.contacts',
            'offers' => 'admin.offers', 'posts' => 'admin.posts', 'faqs' => 'admin.faqs', 'testimonials' => 'admin.testimonials', 'content' => 'admin.content',
            'media' => 'admin.media', 'branding' => 'admin.branding', 'settings' => 'admin.settings',
        ] as $permission => $route) {
            if ($this->allows($permission)) {
                return $route;
            }
        }

        return 'admin.account';
    }
}
