<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

/**
 * Compte client : inscription et connexion avec le numéro de téléphone.
 */
class AccountController extends Controller
{
    public function showRegister()
    {
        return Auth::check() ? redirect()->route('account') : view('account.register');
    }

    public function register(Request $request)
    {
        $request->merge(['phone' => Order::normalizePhone((string) $request->input('phone'))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'phone' => ['required', 'string', 'regex:/^[0-9]{9,15}$/', 'unique:users,phone'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('account'))->with('succes', 'Bienvenue '.$user->firstName().' ! Votre compte est créé.');
    }

    public function showLogin()
    {
        return Auth::check() ? redirect()->route('account') : view('account.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'phone' => ['required', 'string', 'max:25'],
            'password' => ['required', 'string'],
        ]);

        $credentials = ['phone' => Order::normalizePhone($data['phone']), 'password' => $data['password'], 'is_admin' => false];

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['phone' => 'Numéro ou mot de passe incorrect.'])->onlyInput('phone');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('account'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function index(Request $request)
    {
        return view('account.index', [
            'user' => $request->user(),
            'orders' => $request->user()->orders()->with('items')->paginate(10),
        ]);
    }

    public function order(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 404);

        return view('tracking', ['order' => $order->load('items'), 'searched' => true]);
    }

    /** Rattache au compte une commande passée sans être connecté (numéro de commande + téléphone). */
    public function attach(Request $request)
    {
        $data = $request->validate([
            'reference' => ['required', 'string', 'max:20'],
            'phone' => ['required', 'string', 'max:25'],
        ]);

        $order = Order::where('reference', strtoupper(trim($data['reference'])))
            ->where('phone', Order::normalizePhone($data['phone']))
            ->whereNull('user_id')
            ->first();

        if (! $order) {
            return back()->withErrors(['reference' => 'Commande introuvable avec ce numéro et ce téléphone, ou déjà rattachée à un compte.']);
        }

        $order->update(['user_id' => $request->user()->id]);

        return back()->with('succes', 'La commande '.$order->reference.' est ajoutée à votre compte.');
    }
}
