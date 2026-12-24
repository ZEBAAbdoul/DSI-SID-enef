<?php

namespace Database\Seeders;

use App\Models\Enseignant;
use App\Models\User;
use Illuminate\Database\Seeder;

class EnseignantSeeder extends Seeder
{
    /** Dossier et extension des photos de démo (public/enseigeant/enseigeant1.WEBP ... enseigeant5.WEBP) */
    private const DOSSIER_PHOTOS = 'enseigeant';
    private const EXTENSION      = 'jpg';

    public function run(): void
    {
        $nombre = 5;

        // 1. Comptes ayant déjà le rôle enseignant
        $users = User::role('enseignant')->inRandomOrder()->limit($nombre)->get();

        // 2. Compléter avec des comptes sans rôle (le rôle enseignant leur est attribué).
        //    Jamais le personnel ni les candidats : leur menu deviendrait celui d'un enseignant.
        if ($users->count() < $nombre) {
            $complement = User::whereNotIn('id', $users->pluck('id'))
                ->whereDoesntHave('roles', fn ($q) => $q->whereIn('name', [...User::ROLES_PERSONNEL, 'user']))
                ->inRandomOrder()
                ->limit($nombre - $users->count())
                ->get();

            foreach ($complement as $u) {
                $u->assignRole('enseignant');
            }

            $users = $users->concat($complement)->values();
        }

        if ($users->isEmpty()) {
            $this->command->warn('Aucun utilisateur trouvé : seeder Enseignant ignoré.');
            return;
        }

        $profils = [
            [
                'specialite'  => 'Gestion des ressources naturelles',
                'grade'       => 'Ingénieur des Eaux et Forêts',
                'biographie'  => 'Enseignant en gestion durable des ressources naturelles et en aménagement des terroirs.',
                'competences' => ['Gestion des ressources naturelles', 'Aménagement du territoire', 'Gestion participative'],
            ],
            [
                'specialite'  => 'SIG et télédétection',
                'grade'       => 'Ingénieur géomaticien',
                'biographie'  => 'Spécialiste de la cartographie et de l\'analyse spatiale appliquées à l\'environnement.',
                'competences' => ['QGIS', 'ArcGIS', 'Télédétection', 'Cartographie'],
            ],
            [
                'specialite'  => 'Sylviculture et aménagement forestier',
                'grade'       => 'Ingénieur des Eaux et Forêts',
                'biographie'  => 'Intervient sur l\'inventaire forestier, les plans d\'aménagement et la gestion des forêts classées.',
                'competences' => ['Inventaire forestier', 'Plans d\'aménagement', 'Sylviculture'],
            ],
            [
                'specialite'  => 'Droit de l\'environnement',
                'grade'       => 'Juriste de l\'environnement',
                'biographie'  => 'Enseigne la législation forestière et environnementale et la police forestière.',
                'competences' => ['Droit forestier', 'Législation environnementale', 'Police forestière'],
            ],
            [
                'specialite'  => 'Étude d\'impact environnemental',
                'grade'       => 'Expert en évaluation environnementale',
                'biographie'  => 'Forme aux études d\'impact, audits environnementaux et suivi des plans de gestion.',
                'competences' => ['EIES', 'Audit environnemental', 'Suivi-évaluation'],
            ],
        ];

        foreach ($users as $index => $user) {
            $profil = $profils[$index] ?? [
                'specialite'  => 'Formation générale',
                'grade'       => null,
                'biographie'  => null,
                'competences' => [],
            ];

            $enseignant = Enseignant::firstOrNew(['user_id' => $user->id]);

            // Matricule : conservé s'il existe, sinon généré de façon unique
            if (! $enseignant->exists || empty($enseignant->matricule)) {
                $enseignant->matricule = $this->nouveauMatricule();
            }

            if (empty($enseignant->telephone)) {
                $enseignant->telephone = '+226 70 00 00 ' . str_pad($index + 1, 2, '0', STR_PAD_LEFT);
            }

            $enseignant->fill($profil);

            /*
             * Photo : enseigeant1 ... enseigeant5 selon la position (au-delà de 5, on boucle).
             * On ne remplace que les fiches sans photo ou déjà dotées d'une photo de démo
             * (dossier "enseigeant/") : une vraie photo ajoutée ailleurs n'est jamais écrasée.
             */
            $photoDeDemo = empty($enseignant->photo_url)
                || str_starts_with($enseignant->photo_url, self::DOSSIER_PHOTOS . '/');

            if ($photoDeDemo) {
                $enseignant->photo_url = sprintf(
                    '%s/%s%d.%s',
                    self::DOSSIER_PHOTOS,
                    self::DOSSIER_PHOTOS,
                    ($index % 5) + 1,
                    self::EXTENSION
                );
                $enseignant->photo_publique = true; // images de démo : pas de consentement requis
            }

            $enseignant->statut = 'actif';
            $enseignant->est_visible_public = true;
            $enseignant->ordre = $index + 1;
            $enseignant->save();
        }
    }

    private function nouveauMatricule(): string
    {
        $n = Enseignant::count() + 1;

        do {
            $matricule = 'ENS-' . str_pad($n++, 4, '0', STR_PAD_LEFT);
        } while (Enseignant::where('matricule', $matricule)->exists());

        return $matricule;
    }
}