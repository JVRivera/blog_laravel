<x-layouts::admin>
    <div class="flex justify-between items-center mb-4">
        <flux:breadcrumbs class="mb-4">
            <flux:breadcrumbs.item href="{{route('admin.dashboard')}}">Dasboard</flux:breadcrumbs.item>
            <flux:breadcrumbs.item href="{{route('admin.permissions.index')}}">Permisos</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>Editar</flux:breadcrumbs.item>
        </flux:breadcrumbs>
    </div>

    <form action="{{route('admin.permissions.update',$permission)}}" method="POST" class="bg-silver px-6 py-8 rounded-lg shadow-lg  space-y-4">
        @csrf
        @method('PUT')

        <flux:input name="name" label="Nombre" value="{{old('name',$permission->name)}}"/>
        <div class="flex justify-end">
            <flux:button type="submit" variant="primary" >
                Guardar
            </flux:button>
        </div>        
    </form>    
</x-layouts::admin>