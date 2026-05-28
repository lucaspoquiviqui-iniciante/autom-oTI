<?php
 
namespace App\Http\Controllers;
 
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
 
class LoginController extends Controller
{
    /**
     * Exibe a tela de login.
     */
    public function index()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
 
        return view('login');
    }
 
    /**
     * Processa a autenticação do usuário.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
 
        // Criação automática de usuário administrador inicial se a tabela de usuários estiver vazia
        if (User::count() === 0) {
            User::create([
                'name' => 'Administrador',
                'email' => 'admin@helpdesk.com',
                'password' => Hash::make('admin123'),
            ]);
        }
 
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
 
            return redirect()->intended(route('dashboard'));
        }
 
        return back()->withErrors([
            'email' => 'As credenciais informadas não correspondem aos nossos registros.',
        ])->onlyInput('email');
    }
}
