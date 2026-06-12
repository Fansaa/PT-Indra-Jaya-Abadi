<?php
namespace App\Http\Controllers;

use App\Models\Project;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class SitemapController extends Controller
{
    public function index()
    {
        $sitemap = Sitemap::create()
            ->add(Url::create('/')->setPriority(1.0)->setChangeFrequency('weekly'))
            ->add(Url::create('/about')->setPriority(0.8)->setChangeFrequency('monthly'))
            ->add(Url::create('/services')->setPriority(0.8)->setChangeFrequency('monthly'))
            ->add(Url::create('/projects')->setPriority(0.9)->setChangeFrequency('weekly'))
            ->add(Url::create('/gallery')->setPriority(0.7)->setChangeFrequency('weekly'))
            ->add(Url::create('/experience')->setPriority(0.7)->setChangeFrequency('monthly'));

        Project::all()->each(function (Project $project) use ($sitemap) {
            $sitemap->add(
                Url::create("/projects/{$project->slug}")
                    ->setPriority(0.6)
                    ->setChangeFrequency('monthly')
                    ->setLastModificationDate($project->updated_at)
            );
        });

        return $sitemap->toResponse(request());
    }
}
