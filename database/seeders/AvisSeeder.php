<?php

namespace Database\Seeders;

use App\Models\Avis;
use Illuminate\Database\Seeder;

class AvisSeeder extends Seeder
{
    public function run(): void
    {
        $avis = [
            [
                'nom' => 'Marie Kouassi',
                'formation' => 'Développement Web Full Stack',
                'commentaire' => 'Excellente formation ! Les formateurs sont très compétents et le programme est bien structuré. Je recommande vivement CITECH.',
                'note' => 5
            ],
            [
                'nom' => 'Jean-Baptiste Yao',
                'formation' => 'Marketing Digital',
                'commentaire' => 'Grâce à cette formation, j\'ai pu créer ma propre agence de marketing digital. Merci à toute l\'équipe !',
                'note' => 5
            ],
            [
                'nom' => 'Fatou Traoré',
                'formation' => 'Développement Web Full Stack',
                'commentaire' => 'Formation très pratique avec de vrais projets. J\'ai trouvé un emploi 2 mois après la fin de ma formation.',
                'note' => 4
            ]
        ];

        foreach ($avis as $avisData) {
            Avis::create($avisData);
        }
    }
}