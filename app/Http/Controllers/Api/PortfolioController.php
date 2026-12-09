<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use App\Models\SocialLink;
use App\Models\Stat;
use App\Models\Technology;
use App\Models\Testimonial;
use Illuminate\Http\JsonResponse;

class PortfolioController extends Controller
{
    /**
     * Retourne tout le contenu du portfolio en une seule requête.
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'profile' => Profile::first(),
            'stats' => Stat::displayed()->get(),
            'technologies' => Technology::displayed()->get(),
            'skills' => Skill::displayed()->get(),
            'projects' => Project::displayed()->get(),
            'testimonials' => Testimonial::displayed()->get(),
            'social_links' => SocialLink::displayed()->get(),
        ]);
    }
}
