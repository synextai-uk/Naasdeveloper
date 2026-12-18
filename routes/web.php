<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LeadController as AdminLeadController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\VillaController as AdminVillaController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ChecklistController;
use App\Http\Controllers\CompareController;
use App\Http\Controllers\CostGuideController;
use App\Http\Controllers\FaqPageController;
use App\Http\Controllers\GlossaryController;
use App\Http\Controllers\GuidesController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InsightController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\LlmsTxtController;
use App\Http\Controllers\LocationsController;
use App\Http\Controllers\PaymentMilestonesController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\ProcessController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ResourcesHubController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\StandardsController;
use App\Http\Controllers\TestimonialsController;
use App\Http\Controllers\ToolsController;
use App\Http\Controllers\TourController;
use App\Http\Controllers\VillaController;
use App\Http\Controllers\WhyController;
use App\Models\Villa;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;

View::composer('partials.header', function ($view) {
    $view->with('showVillasNav', Villa::query()->published()->exists());
});

Route::get('/', HomeController::class)->name('home');
Route::get('/about', AboutController::class)->name('about');
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');
Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{project:slug}', [ProjectController::class, 'show'])->name('projects.show');
Route::get('/villas', [VillaController::class, 'index'])->name('villas.index');
Route::get('/villas/{villa:slug}', [VillaController::class, 'show'])->name('villas.show');
Route::get('/process', ProcessController::class)->name('process');
Route::get('/insights', [InsightController::class, 'index'])->name('insights.index');
Route::get('/insights/{post:slug}', [InsightController::class, 'show'])->name('insights.show');
Route::get('/client-portal', PortalController::class)->name('portal');
Route::get('/schedule-a-tour', TourController::class)->name('tour');
Route::get('/faqs', FaqPageController::class)->name('faqs');
Route::get('/why-naas', WhyController::class)->name('why');
Route::get('/locations', [LocationsController::class, 'index'])->name('locations.index');
Route::get('/locations/{slug}', [LocationsController::class, 'show'])->name('locations.show');
Route::get('/guides', [GuidesController::class, 'index'])->name('guides.index');
Route::get('/guides/{slug}', [GuidesController::class, 'show'])->name('guides.show');
Route::get('/resources', ResourcesHubController::class)->name('resources');
Route::get('/tools', [ToolsController::class, 'index'])->name('tools.index');
Route::get('/tools/construction-cost-calculator', [ToolsController::class, 'costCalculator'])->name('tools.cost');
Route::get('/tools/timeline-estimator', [ToolsController::class, 'timeline'])->name('tools.timeline');
Route::get('/tools/plot-size-converter', [ToolsController::class, 'plotConverter'])->name('tools.plot');
Route::get('/construction-cost-islamabad', [CostGuideController::class, 'index'])->name('costs.index');
Route::get('/construction-cost-islamabad/{slug}', [CostGuideController::class, 'show'])->name('costs.show');
Route::get('/compare', [CompareController::class, 'index'])->name('compare.index');
Route::get('/compare/{slug}', [CompareController::class, 'show'])->name('compare.show');
Route::get('/checklists', [ChecklistController::class, 'index'])->name('checklists.index');
Route::get('/checklists/{slug}', [ChecklistController::class, 'show'])->name('checklists.show');
Route::get('/glossary', GlossaryController::class)->name('glossary');
Route::get('/quality-standards', StandardsController::class)->name('standards');
Route::get('/payment-milestones', PaymentMilestonesController::class)->name('payment');
Route::get('/testimonials', TestimonialsController::class)->name('testimonials');
Route::get('/llms.txt', LlmsTxtController::class)->name('llms');
Route::get('/contact', [ContactController::class, 'show'])->name('contact.show');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');
Route::get('/privacy', [LegalController::class, 'privacy'])->name('privacy');
Route::get('/terms', [LegalController::class, 'terms'])->name('terms');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AdminAuthController::class, 'login'])->middleware('throttle:10,1');

    Route::middleware('auth')->group(function () {
        Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::resource('projects', AdminProjectController::class)->except(['show']);
        Route::resource('posts', AdminPostController::class)->except(['show']);
        Route::resource('villas', AdminVillaController::class)->except(['show']);
        Route::get('leads', [AdminLeadController::class, 'index'])->name('leads.index');
        Route::get('leads/{lead}', [AdminLeadController::class, 'show'])->name('leads.show');
        Route::patch('leads/{lead}', [AdminLeadController::class, 'update'])->name('leads.update');
    });
});
