<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\URL;

use App\Models\Balance;
use App\Models\Company;
use App\Models\Facility;
use App\Models\PayerType;
use App\Models\Payer;
use App\Models\Resident;
use App\Models\InsuranceCompany;
use App\Models\BalanceBadges;
use App\Models\ColorLabel;
use App\Models\ColorLabelOrder;


use App\Observers\BalanceObserver;
use App\Observers\CompanyObserver;
use App\Observers\FacilityObserver;
use App\Observers\PayerTypeObserver;
use App\Observers\PayerObserver;
use App\Observers\ResidentObserver;
use App\Observers\InsuranceCompanyObserver;
use App\Observers\BalanceBadgesObserver;
use App\Observers\ColorLabelObserver;
use App\Observers\ColorLabelOrderObserver;



class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
//        Validator::extend('phone', function($attribute, $value, $parameters, $validator) {
//            return preg_match('%^(?:(?:\(?(?:00|\+)([1-4]\d\d|[1-9]\d?)\)?)?[\-\.\ \\\/]?)?((?:\(?\d{1,}\)?[\-\.\ \\\/]?){0,})(?:[\-\.\ \\\/]?(?:#|ext\.?|extension|x)[\-\.\ \\\/]?(\d+))?$%i', $value) && strlen($value) >= 10;
//        });
//
//        Validator::replacer('phone', function($message, $attribute, $rule, $parameters) {
//            return str_replace(':attribute',$attribute, ':attribute is invalid phone number');
//        });


        Relation::morphMap([
            'user' => 'App\Models\User',
            'position' => 'App\Models\CompanyPosition',
            'custom_rule' => 'App\Models\TaskOwnerRule'
        ]);
        Balance::observe(BalanceObserver::class);
        Resident::observe(ResidentObserver::class);
        Facility::observe(FacilityObserver::class);
        PayerType::observe(PayerTypeObserver::class);
        Payer::observe(PayerObserver::class);
        Company::observe(CompanyObserver::class);

        BalanceBadges::observe(BalanceBadgesObserver::class);
        InsuranceCompany::observe(InsuranceCompanyObserver::class);

        ColorLabel::observe(ColorLabelObserver::class);
        ColorLabelOrder::observe(ColorLabelOrderObserver::class);


        if (substr(config('app.url'), 0, 5) === 'https') {
            URL::forceScheme('https');
        }
    }
}
