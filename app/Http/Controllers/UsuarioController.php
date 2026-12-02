<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreUsuarioRequest;
use Illuminate\Support\Facades\Hash;
use App\Models\Usuario;
use Illuminate\Support\Facades\Cookie;

class UsuarioController extends Controller
{
    /**
     * Mostrar el formulario de inicio de sesión
     */
    public function index()
    {
        return view('alarma.login');
    }

    /**
     * Almacenar un nuevo usuario
     */
    public function store(StoreUsuarioRequest $request)
    {

        Usuario::create([
            'nombre' => $request->nombre,
            'correo' => $request->correo,
            'password' => Hash::make($request->password),
            'rol' => "administrador"
        ]);
        
        return to_route('login.index');
    }

    /**
     * Iniciar sesión
     */
public function login(Request $request)
{
    $credentials = $request->only('correo', 'password');

    if (Auth::attempt(['correo' => $credentials['correo'], 'password' => $credentials['password']])) {
        $user = Auth::user();
    
        Cookie::queue('user_id', $user->id, 60);
        
        Cookie::queue('user_name', $user->nombre, 60);
        
        Cookie::queue('user_rol', $user->rol, 60);

        return redirect()->intended(route('registros'));
    }

    return redirect()->route('login.index')->withErrors('Las credenciales no son correctas');
}

public function logout(Request $request)
{
    
    Auth::logout();

    Cookie::queue(Cookie::forget('user_id'));
    Cookie::queue(Cookie::forget('user_name'));
    Cookie::queue(Cookie::forget('user_rol'));

    $request->session()->invalidate();

    $request->session()->regenerateToken();

    return redirect()->route('login');
}

}
