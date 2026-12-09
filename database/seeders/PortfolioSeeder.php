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
 * Contenu de départ du portfolio. Sans effet si un profil existe déjà :
 * ensuite, tout se modifie dans l'admin Filament.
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
            'full_name' => 'KAKA CORREA',
            'job_title' => 'Développeur web',
            'headline' => 'Je crée des choses pour le web.',
            'intro' => 'Étudiant passionné de développement web, je conçois des applications modernes avec Laravel, React et MySQL.',
            'photo' => '/images/photo.png',
            'about_title' => 'Passionné par la création de solutions numériques',
            'about_text' => 'Je transforme des idées en applications web claires, efficaces et simples à utiliser.',
            'email' => 'kakac5240@gmail.com',
            'phone' => '+221 76 959 16 64',
            'cta_title' => 'Un projet en tête ?',
            'cta_text' => 'Je suis ouvert aux nouvelles opportunités. Créons quelque chose de formidable ensemble !',
        ]);

        foreach ([
            ['Projets réalisés', '3+', 'folder'],
            ['Technologies maîtrisées', '8+', 'code'],
            ["Années d'études", '2', 'calendar'],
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
            'title' => 'RED Product',
            'description' => 'Application web de gestion hôtelière : connexion, tableau de bord, liste et création des hôtels (React, Laravel, PostgreSQL).',
            'demo_url' => 'https://red-product-frontend-tzf8.vercel.app',
            'code_url' => 'https://github.com/kakac5240-dot/red-product-frontend',
            'sort_order' => 0,
        ]);
        Project::create([
            'title' => 'Fadj-Ma',
            'description' => 'Application de gestion de pharmacie.',
            'image' => '/images/fadjma.png',
            'demo_url' => 'https://fadj-ma-frontend-alpha.vercel.app',
            'sort_order' => 1,
        ]);

        SocialLink::create(['platform' => 'GitHub', 'url' => 'https://github.com/kakac5240-dot', 'icon' => 'github', 'sort_order' => 0]);
    }
}
