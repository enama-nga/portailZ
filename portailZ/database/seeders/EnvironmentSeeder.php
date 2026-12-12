<?php

namespace Database\Seeders;

use App\Models\Environment;
use Illuminate\Database\Seeder;

class EnvironmentSeeder extends Seeder
{
    public function run(): void
    {
        $baseEnvironments = [
            ['name' => 'Production', 'description' => 'Environnement principal de diffusion officielle des données de l\'INS.'],
            ['name' => 'Pré-production (Staging)', 'description' => 'Validation finale des jeux de données avant publication publique.'],
            ['name' => 'Développement', 'description' => 'Environnement interne dédié aux tests techniques et intégrations API.'],
            ['name' => 'Open Data Cameroun', 'description' => 'Portail public d\'accès libre aux indicateurs statistiques nationaux.'],
            ['name' => 'Recensement Général (RGPH)', 'description' => 'Données démographiques et statistiques sur la population et l\'habitat.'],
            ['name' => 'Enquête Camerounaise auprès des Ménages (ECAM)', 'description' => 'Indicateurs sur les conditions de vie des ménages et la pauvreté.'],
            ['name' => 'Comptes Nationaux & PIB', 'description' => 'Agrégats macroéconomiques, croissance et finances publiques.'],
            ['name' => 'Indice des Prix à la Consommation (IPC)', 'description' => 'Suivi mensuel de l\'inflation et des prix dans les régions.'],
            ['name' => 'Commerce Extérieur', 'description' => 'Statistiques d\'importations, exportations et balance commerciale.'],
            ['name' => 'Statistiques Régionales & Sectorielles', 'description' => 'Données désagrégées par région (Centre, Littoral, Nord, etc.).'],
        ];

        foreach ($baseEnvironments as $environment) {
            Environment::firstOrCreate(
                ['name' => $environment['name']],
                ['description' => $environment['description']]
            );
        }

        $regions = ['Adamaoua', 'Centre', 'Est', 'Extrême-Nord', 'Littoral', 'Nord', 'Nord-Ouest', 'Ouest', 'Sud', 'Sud-Ouest'];
        $domains = ['Démographie', 'Santé', 'Éducation', 'Agriculture', 'Emploi', 'Transport', 'Énergie', 'Tourisme', 'Industrie'];

        for ($i = 11; $i <= 100; $i++) {
            $region = $regions[$i % count($regions)];
            $domain = $domains[$i % count($domains)];

            Environment::firstOrCreate(
                ['name' => sprintf('Base %s - %s #%03d', $domain, $region, $i)],
                ['description' => "Jeu de données statistiques ({$domain}) pour la région {$region} - Lot n°{$i}."]
            );
        }
    }
}
