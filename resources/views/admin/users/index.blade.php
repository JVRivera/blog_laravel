<x-layouts::admin>
    <div class="flex justify-between items-center mb-4">
        <flux:breadcrumbs class="mb-4">
            <flux:breadcrumbs.item href="{{route('admin.dashboard')}}">Dasboard</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>Usuarios</flux:breadcrumbs.item>
        </flux:breadcrumbs>

        <a href="{{route('admin.users.create')}}" class="btn btn-blue">
            Nuevo
        </a>
    </div>

    <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
        <table class="w-full text-sm text-left rtl:text-right text-body">
            <thead class="text-sm text-white bg-sky-600 border-b border-sky-700">
                <tr>
                    <th scope="col" class="px-6 py-3 font-medium">
                        ID
                    </th>
                    <th scope="col" class="px-6 py-3 font-medium">
                        Usuario
                    </th>
                    <th scope="col" class="px-6 py-3 font-medium">
                        Email
                    </th>                    
                    <th scope="col" class="px-6 py-3 font-medium" width="200">
                        Opciones
                    </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr class="bg-neutral-primary border-b border-default">
                        <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                            {{$user->id}}
                        </th>
                        <td class="px-6 py-4">
                            {{$user->name}}
                        </td>
                        <td class="px-6 py-4">
                            {{$user->email}}
                        </td>                        
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-2">
                                <a href="{{route('admin.users.edit',$user)}}" class="btn bg-green-500 text-white">
                                    Editar
                                </a>
                                
                                <form class="delete-form" action="{{route('admin.users.destroy',$user)}}" method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn bg-red-500 text-white cursor-pointer">
                                        Eliminar
                                    </button>
                                </form>                                
                            </div>
                        </td>
                    </tr>                    
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $users->links() }}
    </div>

    @push('js')
        <script>
            document.querySelectorAll('.delete-form').forEach(form=>{
                form.addEventListener('submit', (e)=>{
                    e.preventDefault();

                    Swal.fire({
                    title: "Estas seguro?",
                    text: "No podras revertir esta accion!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Si, Eliminarlo!",
                    cancelButtonText:"Cancelar"
                    }).then((result) => {
                        if(result.isConfirmed){
                            form.submit();
                        }                        
                    });                    

                });
            });
        </script>        
    @endpush         
</x-layouts::admin>