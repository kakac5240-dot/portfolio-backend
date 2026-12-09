<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use App\Models\SocialLink;
use App\Models\Stat;
use App\Models\Technology;
use Illuminate\Database\Seeder;

/**
 * Données d'exemple : tout est modifiable ensuite dans l'admin Filament.
 */
class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        if (Profile::exists()) {
            return;
        }

        Profile::create([
            'first_name' => 'Kaka',
            'full_name' => 'Kaka',
            'job_title' => 'Développeur web',
            'headline' => 'Je crée des choses pour le web.',
            'intro' => 'Étudiant passionné de développement web, je conçois des applications modernes avec Laravel, React et MySQL.',
            'about_title' => 'Passionné par la création de solutions numériques',
            'about_text' => "Je transforme des idées en applications web claires, efficaces et simples à utiliser.",
            'email' => 'contact@exemple.com',
            'phone' => '+221 00 000 00 00',
            'cta_title' => 'Un projet en tête ?',
            'cta_text' => "Je suis ouvert aux nouvelles opportunités. Créons quelque chose de formidable ensemble !",
        ]);

        foreach ([
            ['Projets réalisés', '3+', 'folder'],
            ['Technologies maîtrisées', '8+', 'code'],
            ["Années d'études", '1', 'calendar'],
            ['Motivation', '100%', 'trophy'],
        ] as $i => [$label, $value, $icon]) {
            Stat::create(['label' => $label, 'value' => $value, 'icon' => $icon, 'sort_order' => $i]);
        }

        foreach (['HTML' => 'html5', 'CSS' => 'css3', 'JavaScript' => 'javascript', 'PHP' => 'php',
                  'Laravel' => 'laravel', 'React' => 'react', 'MySQL' => 'mysql', 'Git' => 'git'] as $name => $icon) {
            Technology::create(['name' => $name, 'icon' => $icon, 'sort_order' => Technology::count()]);
        }

        foreach ([
            ['HTML', 90, 'html5'], ['CSS', 85, 'css3'], ['JavaScript', 75, 'javascript'], ['PHP', 70, 'php'],
            ['Laravel', 65, 'laravel'], ['React', 65, 'react'], ['MySQL', 70, 'mysql'], ['Git', 65, 'git'],
        ] as $i => [$name, $level, $icon]) {
            Skill::create(['name' => $name, 'level' => $level, 'icon' => $icon, 'sort_order' => $i]);
        }

        Project::create([
            'title' => 'DASILVA ET FRÈRE',
            'description' => 'Plateforme e-commerce de peinture et quincaillerie (Node.js, Express, SQLite).',
            'sort_order' => 0,
        ]);
        Project::create([
            'title' => 'Fadj-Ma',
            'description' => 'Application de gestion de pharmacie.',
            'sort_order' => 1,
        ]);

        SocialLink::create(['platform' => 'GitHub', 'url' => 'https://github.com/', 'icon' => 'github', 'sort_order' => 0]);
        SocialLink::create(['platform' => 'LinkedIn', 'url' => 'https://linkedin.com/', 'icon' => 'linkedin', 'sort_order' => 1]);
    }
}
