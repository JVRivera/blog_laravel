<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\user;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users=User::paginate();

        return view('admin.users.index',compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles=Role::all();

        return view('admin.users.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|string|email|max:255|unique:users',
            //confirmed significa que tiene que tener otro campo con el mismo nombre
            //pero temindo en confirmation y ambos deben tener el mismo valor
            'password'=>'required|string|min:8|confirmed',
            //aqui le indicamos que debe haber un campo llamado roles y que es 
            //nullable (es decir que puede o no llevar un valor)
            'roles'=>'nullable|array',
            //si roles tiene valores deben existir en la tabla roles y debe coincidir con algun id
            'roles.*'=>'exists:roles,id',
        ]);

        //encriptamos el password antes de crear el usuario
        $data['password']=bcrypt($data['password']);

        $user = User::create($data);

        //verificamos si existe el campo roles y si trae valores
        if(isset($data['roles'])){
            //accedemos al usuario, a la relacion que existe con roles
            //y agregamos los roles
            $user->roles()->attach($data['roles']);
        }

        return redirect()->route('admin.users.edit', $user)
        ->with('swal', [
                'icon'  => 'success',
                'title' => 'Usuario creado!',
                'text'  => 'El Usuario se ha creado correctamente',
        ]);          
    }

    /**
     * Display the specified resource.
     */
    public function show(user $user)
    {
        return view('admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(user $user)
    {
        $roles=Role::all();
        return view('admin.users.edit', compact('user','roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, user $user)
    {
        $data = $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|string|email|max:255|unique:users,email,' . $user->id,
            //confirmed significa que tiene que tener otro campo con el mismo nombre
            //pero temindo en confirmation y ambos deben tener el mismo valor
            'password'=>'nullable|string|min:8|confirmed',
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];

        //si se encuentra definido el campo password envia su contenido encriptado
        if(isset($data['password'])){
            $user->password = bcrypt($data['password']);
        }

        $user->save();

        //actaulizamos los roles
        $user->roles()->sync($request->input('roles',[]));

        return redirect()->route('admin.users.edit', $user)
        ->with('swal', [
                'icon'  => 'success',
                'title' => 'Usuario actualizado!',
                'text'  => 'El Usuario se ha actualizado correctamente',
        ]); 
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(user $user)
    {
        $user->delete();

        return redirect()->route('admin.users.index', $user)
        ->with('swal', [
                'icon'  => 'success',
                'title' => 'Usuario eliminado!',
                'text'  => 'El Usuario se ha eliminado correctamente',
        ]);         
    }
}
