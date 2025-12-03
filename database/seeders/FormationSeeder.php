<?php

namespace Database\Seeders;

use App\Models\Formation;
use App\Models\Module;
use Illuminate\Database\Seeder;

class FormationSeeder extends Seeder
{
    public function run(): void
    {
        $formations = [
            [
                'nom' => 'Développement Web Full Stack',
                'description' => 'Formation complète en développement web moderne avec PHP, Laravel, JavaScript et React.',
                'duree_mois' => 6,
                'objectifs' => 'Maîtriser le développement web front-end et back-end, créer des applications web complètes.',
                'debouches' => 'Développeur web, développeur full-stack, freelance web.',
                'prix' => 450000,
                'modules' => [
                    ['nom' => 'HTML/CSS/JavaScript', 'description' => 'Bases du développement front-end', 'duree_heures' => 60],
                    ['nom' => 'PHP & Laravel', 'description' => 'Développement back-end avec Laravel', 'duree_heures' => 80],
                    ['nom' => 'React.js', 'description' => 'Framework JavaScript moderne', 'duree_heures' => 40],
                ]
            ],
            [
                'nom' => 'Marketing Digital',
                'description' => 'Apprenez les stratégies de marketing digital et les réseaux sociaux.',
                'duree_mois' => 4,
                'objectifs' => 'Maîtriser les outils de marketing digital, créer des campagnes efficaces.',
                'debouches' => 'Community manager, consultant marketing digital, responsable communication.',
                'prix' => 300000,
                'modules' => [
                    ['nom' => 'SEO/SEA', 'description' => 'Référencement naturel et payant', 'duree_heures' => 40],
                    ['nom' => 'Réseaux sociaux', 'description' => 'Gestion des réseaux sociaux', 'duree_heures' => 30],
                    ['nom' => 'Google Analytics', 'description' => 'Analyse de données web', 'duree_heures' => 20],
                ]
            ]
        ];

        foreach ($formations as $formationData) {
            $modules = $formationData['modules'];
            unset($formationData['modules']);
            
            $formation = Formation::create($formationData);
            
            foreach ($modules as $moduleData) {
                $formation->modules()->create($moduleData);
            }
        }
    }
}