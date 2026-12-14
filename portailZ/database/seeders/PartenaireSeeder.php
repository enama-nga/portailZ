<?php

namespace Database\Seeders;

use App\Models\Partenaire;
use Illuminate\Database\Seeder;

class PartenaireSeeder extends Seeder
{
    public function run(): void
    {
        $partenaires = [
            [
                'nom' => 'FNE (Fonds National de l\'Emploi)',
                'description' => 'Organisme public chargé de la promotion de l\'emploi, de l\'insertion professionnelle et des statistiques du marché du travail.',
                'secteur' => 'Emploi & Insertion Professionnelle',
                'status' => 'Actif',
                'pointsfocaux' => 'Point Focal FNE - contact@fnecm.org',
            ],
            [
                'nom' => 'MINFOPRA (Ministère de la Fonction Publique et de la Réforme Administrative)',
                'description' => 'Administration responsable de la gestion des personnels de l\'État, des effectifs de la fonction publique et de la réforme administrative.',
                'secteur' => 'Administration Publique',
                'status' => 'Actif',
                'pointsfocaux' => 'Point Focal MINFOPRA - contact@minfopra.gov.cm',
            ],
            [
                'nom' => 'MINFI (Ministère des Finances)',
                'description' => 'Ministère en charge des finances publiques, du budget de l\'État, de la fiscalité, des douanes et des agrégats financiers.',
                'secteur' => 'Finances Publiques & Budget',
                'status' => 'Actif',
                'pointsfocaux' => 'Point Focal MINFI - contact@minfi.gov.cm',
            ],
            [
                'nom' => 'CNPS (Caisse Nationale de Prévoyance Sociale)',
                'description' => 'Organisme de sécurité sociale gérant les prestations sociales, les cotisations et les statistiques des travailleurs déclarés.',
                'secteur' => 'Protection Sociale',
                'status' => 'Actif',
                'pointsfocaux' => 'Point Focal CNPS - contact@cnps.cm',
            ],
            [
                'nom' => 'DNS (Direction Nationale de la Statistique)',
                'description' => 'Structure technique de coordination de la production, de l\'harmonisation et de la diffusion des données statistiques.',
                'secteur' => 'Statistiques & Études',
                'status' => 'Actif',
                'pointsfocaux' => 'Point Focal DNS - contact@dns-cm.org',
            ],
            [
                'nom' => 'INS (Institut National de la Statistique)',
                'description' => 'Organe central du Système Statistique National du Cameroun chargé de la collecte, du traitement et de la diffusion officielle des données.',
                'secteur' => 'Statistiques Nationales',
                'status' => 'Actif',
                'pointsfocaux' => 'Point Focal INS - contact@ins-cameroun.cm',
            ],
        ];

        foreach ($partenaires as $partenaire) {
            Partenaire::firstOrCreate(
                ['nom' => $partenaire['nom']],
                $partenaire
            );
        }
    }
}
