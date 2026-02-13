<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles=Role::latest('id')->get();
        return view('admin.roles.index', compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $permissions=Permission::all();
        return view('admin.roles.create',compact('permissions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required|unique:roles,name,',
            'permissions'=>'required|array',
            'permissions.*'=>'exists:permissions,id',
        ]);

        $role = Role::create([
            'name'=>$request->name,
        ]);

        //aqui hacemos referencia a la tabla permissions y le decimos 
        //que agregue los ids en la tabla que los relaciona
        $role->permissions()->attach($request->permissions);

        return redirect()->route('admin.roles.edit', $role->id)
        ->with('swal', [
                'icon'  => 'success',
                'title' => 'Role creado!',
                'text'  => 'El Role se ha creado correctamente',
        ]);        
    }

    /**
     * Display the specified resource.
     */
    public function show(Role $role)
    {
        return view('admin.roles.show', compact('role'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $role)
    {
        $permissions=Permission::all();
        return view('admin.roles.edit', compact('role','permissions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name'=>'required|unique:roles,name,' . $role->id,
            'permissions'=>'required|array',
            'permissions.*'=>'exists:permissions,id',
        ]);

        $role->update([
            'name'=>$request->name,
        ]);

        //aqui hacemos referencia a la tabla permissions y le decimos 
        //que agregue los ids en la tabla que los relaciona
        $role->permissions()->sync($request->permissions);

        return redirect()->route('admin.roles.edit', $role->id)
        ->with('swal', [
                'icon'  => 'success',
                'title' => 'Role actualizado!',
                'text'  => 'El Role se ha actualizado correctamente',
        ]);   
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role)
    {
        $role->delete();

        return redirect()->route('admin.roles.index',$role)
        ->with('swal', [
                'icon'  => 'success',
                'title' => 'Role eliminada!',
                'text'  => 'El role se ha eliminado correctamente',
        ]); 
    }
}
