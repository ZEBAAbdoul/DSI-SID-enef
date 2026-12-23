<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Enseignant extends Model
{
    use HasUuids;

    protected $table = 'enseignants';

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'user_id',
        'matricule',
        'specialite',
        'grade',
        'biographie',
        'competences',
        'photo_url',
        'telephone',
        'statut',
        'est_visible_public',
        'ordre',

        'photo_publique',
        'date_consentement',
        'autorisation_url',
    ];

    protected $casts = [
        'competences'        => 'array',
        'est_visible_public' => 'boolean',
        'ordre'              => 'integer',
        'created_at'         => 'datetime',
        'updated_at'         => 'datetime',

        'photo_publique'    => 'boolean',
        'date_consentement' => 'date',
    ];

    /*
|--------------------------------------------------------------------------
| SCOPE : enseignants affichables sur le site public
|--------------------------------------------------------------------------
| Actifs, avec le rôle 'enseignant', et marqués visibles par l'administration.
*/
    public function scopePublic($query)
    {
        return $query->actifs()
            ->reels()
            ->where('est_visible_public', true)
            ->orderBy('ordre');
    }

    public function getPhotoAttribute(): string
    {
        if (! $this->photo_publique || empty($this->photo_url)) {
            return asset('images/logo.png');
        }

        return str_starts_with($this->photo_url, 'http')
            ? $this->photo_url
            : asset($this->photo_url);
    }

    protected $appends = [
        'statut_libelle',
        'statut_badge',
    ];

    /*
    |--------------------------------------------------------------------------
    | BOOT : génération automatique du matricule
    |--------------------------------------------------------------------------
    */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($enseignant) {
            if (empty($enseignant->matricule)) {
                $enseignant->matricule = 'ENS-' . strtoupper(Str::random(6));
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSEUR : personne (via user.personne)
    |--------------------------------------------------------------------------
    |
    | Ce n'est pas une relation Eloquent — enseignants.user_id -> users.id
    | puis users.personne_id -> personnes.id sont deux "belongsTo" imbriqués,
    | pas une chaîne compatible avec hasOneThrough. On charge donc "user.personne"
    | en eager loading côté contrôleur, et cet accesseur expose juste le résultat.
    |--------------------------------------------------------------------------
    */
    public function getPersonneAttribute()
    {
        return $this->user?->personne;
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */
    public function scopeActifs($query)
    {
        return $query->where('statut', 'actif');
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPE : enseignants « réels » (compte lié avec le rôle 'enseignant')
    |--------------------------------------------------------------------------
    |
    | Ne retient que les fiches dont le compte utilisateur lié possède bien le
    | rôle 'enseignant' — la même population que la liste « Gestion des
    | enseignants ». Les fiches liées à des comptes d'autres rôles (sg, se,
    | admin, user…) sont écartées des statistiques.
    |--------------------------------------------------------------------------
    */
    public function scopeReels($query)
    {
        return $query->whereHas('user', fn($q) => $q->role('enseignant'));
    }

    public function scopeByStatut($query, $statut)
    {
        return $query->where('statut', $statut);
    }

    public function scopeRecherche($query, $terme)
    {
        return $query->where(function ($q) use ($terme) {
            $q->where('matricule', 'ILIKE', "%{$terme}%")
                ->orWhere('specialite', 'ILIKE', "%{$terme}%")
                ->orWhereHas('user.personne', function ($sousQuery) use ($terme) {
                    $sousQuery->where('nom', 'ILIKE', "%{$terme}%")
                        ->orWhere('prenom', 'ILIKE', "%{$terme}%");
                });
        });
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSEURS
    |--------------------------------------------------------------------------
    */
    public function getStatutLibelleAttribute(): string
    {
        $statuts = [
            'actif'    => 'Actif',
            'inactif'  => 'Inactif',
            'suspendu' => 'Suspendu',
        ];

        return $statuts[$this->statut] ?? $this->statut;
    }

    public function getStatutBadgeAttribute(): string
    {
        $badges = [
            'actif'    => 'badge-success',
            'inactif'  => 'badge-secondary',
            'suspendu' => 'badge-danger',
        ];

        return $badges[$this->statut] ?? 'badge-secondary';
    }

    public function getNomCompletAttribute(): string
    {
        return $this->user?->name ?? $this->matricule;
    }
}
