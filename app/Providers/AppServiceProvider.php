<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Config;
use App\Models\Setting;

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
        // Override mail and razorpay configuration at runtime from database
        try {
            if (Schema::hasTable('settings')) {
                $settings = Setting::all()->pluck('value', 'key');
                
                if (isset($settings['smtp_host'])) {
                    Config::set('mail.mailers.smtp.host', $settings['smtp_host']);
                    Config::set('mail.mailers.smtp.port', $settings['smtp_port'] ?? 587);
                    Config::set('mail.mailers.smtp.username', $settings['smtp_user'] ?? null);
                    Config::set('mail.mailers.smtp.password', $settings['smtp_pass'] ?? null);
                    Config::set('mail.from.address', $settings['admin_email'] ?? Config::get('mail.from.address'));
                }
                
                if (isset($settings['razorpay_key'])) {
                    Config::set('services.razorpay.key', $settings['razorpay_key']);
                    Config::set('services.razorpay.secret', $settings['razorpay_secret']);
                }
            }
        } catch (\Exception $e) {
            // Settings table not ready during first migration
        }
    }
}
