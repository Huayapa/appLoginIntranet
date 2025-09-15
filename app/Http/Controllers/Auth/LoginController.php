<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    public function authenticated(Request $request, $user) {
        $device = $request->header('User-Agent');
        $user->sessions()->create(['device' => $device]);
        return redirect()->route('home');
    }

    public function redirectToGoogle() {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback() {

        $googleUser = Socialite::driver('google')->user();

        // Busca un usuario por su correo electrónico.
        $user = User::where('email', $googleUser->email)->first();

        // Si el usuario no existe, lo creamos.
        if (!$user) {
            $user = User::create([
                'name' => $googleUser->name,
                'email' => $googleUser->email,
                'password' => bcrypt(Str::random(16)), // Puedes generar una contraseña aleatoria
                'google_id' => $googleUser->id,
            ]);
        } else {
            // Si el usuario existe, pero no tiene un google_id, lo actualizamos.
            if (is_null($user->google_id)) {
                $user->google_id = $googleUser->id;
                $user->save();
            }
        }

        Auth::login($user, true);
        return redirect()->route('home');

    }

    public function redirectToGithub() {
        
        return Socialite::driver('github')->redirect();
    }

    public function handleGithubCallback() {

        $githubUser = Socialite::driver('github')->user();
        // Busca un usuario por su correo electrónico.
        $user = User::where('email', $githubUser->email)->first();
        // dd($user);

        // Si el usuario no existe, lo creamos.
        if (!$user) {
            $user = User::create([
                'name' => $githubUser->name,
                'email' => $githubUser->email,
                'password' => bcrypt(Str::random(16)), // Puedes generar una contraseña aleatoria
                'github_id' => $githubUser->id,
            ]); 
        } else {
            if (is_null($user->github_id)) {
                $user->github_id = $githubUser->id;
                $user->save();
            }
        }

        Auth::login($user, true);
        return redirect()->route('home');

    }
}
