<?php
namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use App\Models\ResearchProject;
use App\Models\IndustryService;
use App\Models\ResearchPage;
use App\Models\Lab;
use App\Models\AcademicCategory;
use Illuminate\Support\Facades\View;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }




    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Blade::if('perm', fn($keyOrRoute, $ability = 'view') =>
            auth()->check()
            && method_exists(auth()->user(), 'canDo')
            && auth()->user()->canDo($keyOrRoute, $ability)
        );

        // Multiple prefix supported: @permgroup(['usermanage.users.','usermanage.rbac.'])
        Blade::if('permgroup', function ($prefixes, array $abilities = null) {
            $u = auth()->user();
            if (! $u || ! method_exists($u, 'canAnyPrefix')) {
                return false;
            }

            $abilities = $abilities ?? ['view', 'add', 'edit', 'delete', 'export'];
            $prefixes  = is_array($prefixes) ? $prefixes : [$prefixes];

            foreach ($prefixes as $p) {
                if ($u->canAnyPrefix(rtrim($p, '.'), $abilities)) { // ⬅️ এখানে rtrim
                    return true;
                }
            }
            return false;
        });

         View::composer('frontend.include.header', function ($view) {

          $view->with([

            // Research Projects
            'researches' => ResearchProject::select('id', 'title', 'slug')
                ->orderBy('title')
                ->get(),

            // Research Custom Pages
            'research_page' => ResearchPage::where('status', 1)
                ->orderBy('menu_title')
                ->get(),

            // Lab Pages
            'lab_pages' => Lab::select('id', 'name')
                ->orderBy('name')
                ->get(),

                 'industry_service' => IndustryService::select('id', 'slug', 'title')
                ->orderBy('title')
                ->get(),

          'academicCats' => AcademicCategory::with([
        'academics' => function ($q) {
            $q->whereNull('deleted_at')   // Academic uses SoftDeletes
              ->orderBy('name');
        }
    ])
    ->orderBy('title')
    ->get(),


        ]);

     });
    }
}
