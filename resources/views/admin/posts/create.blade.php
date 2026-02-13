<x-layouts::admin>
    <div class="flex justify-between items-center mb-4">
        <flux:breadcrumbs class="mb-4">
            <flux:breadcrumbs.item href="{{route('admin.dashboard')}}">Dasboard</flux:breadcrumbs.item>
            <flux:breadcrumbs.item href="{{route('admin.posts.index')}}">Posts</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>Nuevo</flux:breadcrumbs.item>
        </flux:breadcrumbs>
    </div>

    <form action="{{route('admin.posts.store')}}" method="POST" class="bg-silver px-6 py-8 rounded-lg shadow-lg  space-y-4">
        @csrf

        <flux:input id="title" name="title" label="Title" value="{{old('title')}}" oninput="string_to_slug(this.value,'#slug')"/>

        <flux:input id="slug" name="slug" label="Slug" value="{{old('slug')}}"/>

        <flux:select name="category_id" label="Categoria">
            @foreach ($categories as $category)
                <flux:select.option value="{{ $category->id }}"  :selected="$category->id == old('category_id')">
                    {{ $category->name }}
                </flux:select.option>
            @endforeach            
        </flux:select>        

        <div class="flex justify-end">
            <flux:button type="submit" variant="primary" >
                Guardar
            </flux:button>
        </div>        
    </form>
</x-layouts::admin>