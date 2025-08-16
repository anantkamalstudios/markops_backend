    <?php
    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\AuthController;
    use App\Http\Controllers\CompetitorController;
    use App\Http\Controllers\AdController;
    use App\Http\Controllers\ContentController;
    use App\Http\Controllers\BenchmarkController;
    use App\Http\Controllers\ReportController;
    use App\Http\Controllers\ConnectController;
    use App\Http\Controllers\DashboardController;
    use App\Http\Controllers\ForgotPasswordController;
    use App\Http\Controllers\CmsController;
    use App\Http\Controllers\HeroController;
    use App\Http\Controllers\ClientsController;
    use App\Http\Controllers\AboutController;
    use App\Http\Controllers\HowitWorkConroller;
    use App\Http\Controllers\PerformanceController;
    use App\Http\Controllers\WhyuseourappController;
    use App\Http\Controllers\FaqController;
    use App\Http\Controllers\TrackController;
    use App\Http\Controllers\TestimonialController;
    use App\Http\Controllers\PlanController;
    use App\Http\Controllers\BlogController;
    use App\Http\Controllers\UserController;
    use App\Http\Controllers\MyProfile;
    use App\Http\Controllers\Auth\GoogleController;
    use App\Http\Controllers\CompetitorIntelligence;
    use App\Http\Controllers\HelpSupportController;
    use App\Http\Controllers\AccountController;
    use App\Http\Controllers\UserTeamSettingsController;
    use App\Http\Controllers\IntegrationController;
    use App\Http\Controllers\ReportsDownloadsController;
    use App\Http\Controllers\CampaignController;
    use App\Http\Controllers\CompareBenchmark;
    use App\Http\Controllers\CampaignPlanner;


    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/register/userinfo', [AuthController::class, 'showUserInfoForm'])->name('register.userinfo');
    Route::post('/register/userinfo', [AuthController::class, 'saveUserInfo'])->name('register.userinfo.save');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/forgot', [AuthController::class, 'showForgotForm'])->name('forgot');
    Route::post('/forgot/send-otp', [ForgotPasswordController::class, 'sendOtp'])->name('forgot.sendOtp');
    Route::post('/forgot-password/resend-otp', [ForgotPasswordController::class, 'resendOtp'])->name('forgot.resendOtp');


    Route::post('/forgot/verify-otp', [ForgotPasswordController::class, 'verifyOtp'])->name('forgot.verifyOtp');
    Route::post('/forgot/update-password', [ForgotPasswordController::class, 'updatePassword'])->name('forgot.updatePassword');


    // login with google
        Route::get('/auth/google', [GoogleController::class, 'redirectToGoogle']);
        Route::get('/auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);
    // login with google






    Route::middleware(['auth'])->group(function () {
        Route::get('/', fn() => redirect()->route('dashboard'));
        Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');
        // Route::get('/competitor', [CompetitorController::class, 'index'])->name('competitor');
        // Route::post('/competitor/search', [CompetitorController::class, 'search'])->name('competitor.search');
    
        Route::get('/ads', [AdController::class, 'index'])->name('ads');
        Route::get('/content', [ContentController::class, 'index'])->name('content');
        Route::get('/benchmark', [BenchmarkController::class, 'index'])->name('benchmark');
        Route::post('/benchmark/compare', [BenchmarkController::class, 'compare'])->name('benchmark.compare');
        Route::get('/reports', [ReportController::class, 'index'])->name('reports');
        Route::post('/reports/generate', [ReportController::class, 'generate'])->name('reports.generate');


        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Connect to routes
        Route::get('/connect/meta', [ConnectController::class, 'redirectToMeta'])->name('connect.meta');
        Route::get('/connect/meta/callback', [ConnectController::class, 'handleMetaCallback'])->name('connect.meta.callback');
        // Route::get('/connect/x', [ConnectController::class, 'redirectToX'])->name('connect.x');
        Route::get('/connect/x/callback', [ConnectController::class, 'handleXCallback'])->name('connect.x.callback');
        Route::get('/connect/tiktok', [ConnectController::class, 'redirectToTikTok'])->name('connect.tiktok');
        Route::get('/connect/tiktok/callback', [ConnectController::class, 'handleTikTokCallback'])->name('connect.tiktok.callback');
        Route::get('/connect/gmb', [ConnectController::class, 'redirectToGmb'])->name('connect.gmb');
        Route::get('/connect/gmb/callback', [ConnectController::class, 'handleGmbCallback'])->name('connect.gmb.callback');
        Route::get('/connect/instagram', [ConnectController::class, 'redirectToInstagram'])->name('connect.instagram');
        Route::get('/connect/instagram/callback', [ConnectController::class, 'handleInstagramCallback'])->name('connect.instagram.callback');

        // CMS Routes
        Route::get('/cms/view', [CmsController::class, 'view'])->name('cms.view');

        // Hero Routes  
        Route::get('/cms/hero/create', [HeroController::class, 'create'])->name('cms.hero.create');

        // Store new hero
        Route::post('/cms/hero/store', [HeroController::class, 'store'])->name('cms.hero.store');

        Route::get('/cms/hero/view', [HeroController::class, 'view'])->name('cms.hero.view');

        // Edit a hero
        Route::get('/cms/hero/{id}/edit', [HeroController::class, 'edit'])->name('cms.hero.edit');

        // Update hero
        Route::post('/cms/hero/{id}/update', [HeroController::class, 'update'])->name('cms.hero.update');

        // Delete hero
        Route::delete('/cms/hero/{id}/delete', [HeroController::class, 'delete'])->name('cms.hero.delete');

        // Clients Routes

        Route::get('/cms/clients/view', [ClientsController::class, 'view'])->name('cms.clients.view');
        Route::get('/cms/clients/create', [ClientsController::class, 'create'])->name('cms.clients.create');
        Route::post('/cms/clients/store', [ClientsController::class, 'store'])->name('cms.clients.store');
        Route::get('/cms/clients/{id}/edit', [ClientsController::class, 'edit'])->name('cms.clients.edit');
        Route::post('/cms/clients/{id}/update', [ClientsController::class, 'update'])->name('cms.clients.update');
        Route::delete('/cms/clients/{id}/delete', [ClientsController::class, 'delete'])->name('cms.clients.delete');   

        
        Route::get('/cms/about', [AboutController::class, 'index'])->name('cms.about.view');
        Route::post('/cms/about', [AboutController::class, 'storeOrUpdate'])->name('cms.about.storeOrUpdate');
        Route::delete('/cms/about/delete', [AboutController::class, 'delete'])->name('cms.about.delete');
        
        Route::get('/cms/howitwork', [HowitWorkConroller::class, 'index'])->name('cms.howitwork.view');
        Route::post('/cms/howitwork', [HowitWorkConroller::class, 'storeOrUpdate'])->name('cms.howitwork.storeOrUpdate');
        Route::delete('/cms/howitwork/delete', [HowitWorkConroller::class, 'delete'])->name('cms.howitwork.delete');


        Route::get('/cms/performance', [PerformanceController::class, 'index'])->name('cms.performance.view');
        Route::post('/cms/performance', [PerformanceController::class, 'storeOrUpdate'])->name('cms.performance.storeOrUpdate');
        Route::delete('/cms/performance/delete', [PerformanceController::class, 'delete'])->name('cms.performance.delete');


        Route::get('/cms/whyuseourapp', [WhyuseourappController::class, 'index'])->name('cms.whyuseourapp.view');
        Route::post('/cms/whyuseourapp', [WhyuseourappController::class, 'storeOrUpdate'])->name('cms.whyuseourapp.storeOrUpdate');
        Route::delete('/cms/whyuseourapp/delete', [WhyuseourappController::class, 'delete'])->name('cms.whyuseourapp.delete');

        Route::get('/cms/track', [TrackController::class, 'index'])->name('cms.track.view');
        Route::post('/cms/track', [TrackController::class, 'storeOrUpdate'])->name('cms.track.storeOrUpdate');
        Route::delete('/cms/track/delete', [TrackController::class, 'delete'])->name('cms.track.delete');

        Route::get('/cms/faq', [FaqController::class, 'index'])->name('cms.faq.view');
        Route::post('/cms/faq', [FaqController::class, 'storeOrUpdate'])->name('cms.faq.storeOrUpdate');
        Route::delete('/cms/faq/delete', [FaqController::class, 'delete'])->name('cms.faq.delete');

        Route::get('/cms/testimonial', [TestimonialController::class, 'index'])->name('cms.testimonial.view');
        Route::post('/cms/testimonial', [TestimonialController::class, 'storeOrUpdate'])->name('cms.testimonial.storeOrUpdate');
        Route::delete('/cms/testimonial/delete', [TestimonialController::class, 'delete'])->name('cms.testimonial.delete');
        

        Route::get('/cms/plan', [PlanController::class, 'index'])->name('cms.plan.view');
        Route::post('/cms/plan', [PlanController::class, 'storeOrUpdate'])->name('cms.plan.storeOrUpdate');
        Route::delete('/cms/plan/delete', [PlanController::class, 'delete'])->name('cms.plan.delete');

        Route::get('/cms/blog', [BlogController::class, 'index'])->name('cms.blog.view');
        Route::post('/cms/blog', [BlogController::class, 'storeOrUpdate'])->name('cms.blog.storeOrUpdate');
        Route::delete('/cms/blog/delete', [BlogController::class, 'delete'])->name('cms.blog.delete');



        Route::get('/user/view', [UserController::class, 'view'])->name('user.view');
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');


        Route::get('/profile', [MyProfile::class, 'profile'])->name('profile');
        Route::post('/profile', [MyProfile::class, 'update'])->name('profile.update');



        // Route::get   ('/competitors',           [CompetitorController::class, 'index'])  ->name('competitors.index');
        // Route::get   ('/competitors/create',    [CompetitorController::class, 'create']) ->name('competitors.create');
        // Route::post  ('/competitors',           [CompetitorController::class, 'store'])  ->name('competitors.store');
        // Route::get   ('/competitors/export',    [CompetitorController::class, 'export']) ->name('competitors.export');
        // use App\Http\Controllers\CompetitorController;

        Route::prefix('cms/competitor')->name('cms.competitor.')->group(function () {
            Route::get('/', [CompetitorController::class, 'index'])->name('view');                
            Route::post('/', [CompetitorController::class, 'storeOrUpdate'])->name('storeOrUpdate');  
            Route::delete('/delete', [CompetitorController::class, 'delete'])->name('delete');     
        });
        
 
        // Help & Support
        Route::get('help_support', [HelpSupportController::class, 'help'])->name('help_support');

        // Account & Billing
        Route::get('account_billing', [AccountController::class, 'index'])->name('account_billing');
        
        // User Team Settings
        Route::get('userteamsettings', [UserTeamSettingsController::class, 'index'])->name('userteamsettings');
        Route::get('integration', [IntegrationController::class, 'index'])->name('integration');
        Route::get('reportsdownloads', [ReportsDownloadsController::class, 'index'])->name('reportsdownloads');
        
        
        Route::get('/overview', [DashboardController::class, 'overview'])->name('overview');
        Route::get('/campaignbyplatform', [DashboardController::class, 'campaignbyplatform'])->name('campaignbyplatform');
        Route::get('/topperformingcampaigns', [DashboardController::class, 'topperformingcampaigns'])->name('topperformingcampaigns');
        Route::get('/dailyperformanceTrends', [DashboardController::class, 'dailyperformanceTrends'])->name('dailyperformanceTrends');
        Route::get('/trending', [DashboardController::class, 'trending'])->name('trending');
        Route::get('/keywords_alerts', [DashboardController::class, 'keywords_alerts'])->name('keywords_alerts');
        Route::get('/competitors_alerts', [DashboardController::class, 'competitors_alerts'])->name('competitors_alerts');
        Route::get('/campaign-health', [DashboardController::class, 'campaignhealth'])->name('campaign-health');
        
        // CampaignController
        Route::get('/campaign_list', [CampaignController::class, 'campaign_list'])->name('campaign_list');
        Route::get('/performance_metrics', [CampaignController::class, 'performance_metrics'])->name('performance_metrics');
        Route::get('/adCreativeGallery', [CampaignController::class, 'adCreativeGallery'])->name('adCreativeGallery');
        Route::get('/conversionfunnel', [CampaignController::class, 'conversionfunnel'])->name('conversionfunnel');
        Route::get('/budgetUtilization', [CampaignController::class, 'budgetUtilization'])->name('budgetUtilization');
        
        // CompetitorIntelligence
        Route::get('/overview', [CompetitorIntelligence::class, 'overview'])->name('overview');
        Route::get('/platformwise', [CompetitorIntelligence::class, 'platformwise'])->name('platformwise');
        Route::get('/competitorAdCreatives', [CompetitorIntelligence::class, 'competitorAdCreatives'])->name('competitorAdCreatives');
        Route::get('/launchtimeline', [CompetitorIntelligence::class, 'launchtimeline'])->name('launchtimeline');
        Route::get('/adEngagementTrend', [CompetitorIntelligence::class, 'adEngagementTrend'])->name('adEngagementTrend');
        Route::get('/budgetfrequency', [CompetitorIntelligence::class, 'budgetfrequency'])->name('budgetfrequency');
        Route::get('/adsLibrary', [CompetitorIntelligence::class, 'adsLibrary'])->name('adsLibrary');
        Route::get('/channelPresence', [CompetitorIntelligence::class, 'channelPresence'])->name('channelPresence');
        
        // CompareBenchmark
        Route::get('/liveAds', [CompareBenchmark::class, 'liveAds'])->name('liveAds');
        Route::get('/adHistory', [CompareBenchmark::class, 'adHistory'])->name('adHistory');
        Route::get('/campaigncomparison', [CompareBenchmark::class, 'campaigncomparison'])->name('campaigncomparison');
        
        // CampaignPlanner
        Route::get('/index', [CampaignPlanner::class, 'index'])->name('index');
        Route::get('/audience-targeting', [CampaignPlanner::class, 'audiencetargeting'])->name('audience-targeting  ');
        Route::get('/performanceBenchmarks', [CampaignPlanner::class, 'performanceBenchmarks'])->name('performanceBenchmarks  ');




    });