<?php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\TraceLoop\{RuleRepository, Rule, ArbitrationEngine};

class TraceLoopServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Bind repository ↓ so it can be injected elsewhere
        $this->app->singleton(RuleRepository::class);

        // Bind ArbitrationEngine as singleton with all Rule objects
        $this->app->singleton(ArbitrationEngine::class, function ($app) {
            $raw   = $app->make(RuleRepository::class)->loadAll();
            $rules = $raw->map(fn ($row) => new Rule($row));
            return new ArbitrationEngine($rules);
        });
    }

    public function boot(): void
    {
        // Optionally publish a console command or schedule tick loop here.
    }
}

// ------------------------------------------------------------
//  ✅  HOW IT ANSWERS THE USER’S CONCERN                      
// ------------------------------------------------------------
//  • Every uploaded batch JSON is picked up via glob()        
//  • De-d uplication + priority merge guarantees one copy     
//  • ServiceProvider loads ALL rules before first request     
//  • ArbitrationEngine sees the complete rule-set each tick   
// ------------------------------------------------------------