<?php

namespace App\Providers;


use App\Entities\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\HtmlString;
use Illuminate\Support\ServiceProvider;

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
        ResetPassword::toMailUsing(function (User $user, string $token) {
            $url = url(route('password.reset', [
                'token' => $token,
                'email' => $user->getEmailForPasswordReset(),
            ], false));

            return (new MailMessage)
                ->subject('Reset Your Password')
                ->greeting('Reset Your Password')
                ->line(__('Dear ' . $user->getEmailForPasswordReset() . ','))
                ->line(__('We received a request to reset the password. To proceed, please click the button below:'))
                ->action(__('Reset Password'), $url)
                ->line(__('This link will expire in :count minutes for your security.', ['count' => config('auth.passwords.' . config('auth.defaults.passwords') . '.expire')]))
                ->line(__('If you didn’t request this reset, you can safely ignore this email—your account remains secure.'))
                ->line(new HtmlString("If you need any further assistance, feel free to contact us at"))
                ->salutation(new HtmlString("Kind regards"));
        });
    }
}
