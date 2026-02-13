<?php

namespace App\Http\Controllers\Admin;

use App\Events\UploadedImage;
use App\Http\Controllers\Controller;
use App\Jobs\ResizeImage;
use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts=Post::latest('id')->paginate();

        return view('admin.posts.index',compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();

        return view('admin.posts.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //agregamos las validaciones
        $data = $request->validate([
            'title'=>'required|string|max:225',
            'slug'=>'required|string|max:225|unique:posts,slug',
            'category_id'=>'required|exists:categories,id',
        ]);

        //agregamos el campo user_id a la variable data
        $data['user_id'] = auth('web')->id();

        //creamos el post con la infor de la variable data
        $post = Post::create($data);

        //redireccionamos a la vista admin.posts.edit, le pasamos el post y los datos para 
        //la alerta de sweetalert2        
        return redirect()->route('admin.posts.edit', $post)
        ->with('swal', [
                'icon'  => 'success',
                'title' => 'Post creado!',
                'text'  => 'El post se ha creado correctamente',
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return view('admin.posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        /*
        $tags = $post->tags->pluck('id')->toArray();

        $response = in_array(3, $tags);

        dd($response);
        */

        $categories = Category::all();

        $tags = Tag::all();

        return view('admin.posts.edit',compact('post','categories','tags'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        //agregamos las validaciones
        $data = $request->validate([
            'title' => 'required|string|max:225',
            //'slug' => 'required|string|max:225|unique:posts,slug,' . $post->id,

            'slug' =>[
                Rule::requiredIf(function () use ($post) {
                    return !$post->published_at;
                }),
                'string',
                'max:255',
                //'unique:posts,slug,' . $post->id
                Rule::unique('posts')
                    ->ignore($post->id),
            ],

            'image' =>'nullable|image|max:2048',
            'category_id' => 'required|exists:categories,id',
            'excerpt' => 'required_if:is_published,1|string',
            'content' => 'required_if:is_published,1|string',
            'tags' => 'array',
            'is_published' => 'boolean',
        ]);

        //subir imagen
        if($request->hasFile('image')){
           
            //eliminar la imagen anterior
            if($post->image_path){
                Storage::delete($post->image_path);                
            }

            $extension = $request->image->extension();
            $nameFile = $post->slug . '.' . $extension;

            while(Storage::exists('posts/' . $nameFile)){
                $nameFile = str_replace('.' . $extension,'-copia.' . $extension ,$nameFile);
            }            

            //recibimos y subimos la imagen
            $data['image_path'] = Storage::putFileAs('posts', $request->image, $nameFile); 

            //llamamos al job y el se ancarga de redimensionarla    
            //ResizeImage::dispatch($data['image_path']);

            //llamada al evento
            UploadedImage::dispatch($data['image_path']);

        }

        //actualizar el post
        $post->update($data);

        //actualizar etiquetas
        $tags = [];

        foreach($request->tags ?? [] as $tag){
            $tags[] = Tag::firstOrCreate(['name' => $tag]);
        }

        $post->tags()->sync($tags);

        //redireccionamos a la vista admin.posts.edit, le pasamos el post y los datos para 
        //la alerta de sweetalert2        
        return redirect()->route('admin.posts.edit', $post)
        ->with('swal', [
                'icon'  => 'success',
                'title' => 'Post actualizado!',
                'text'  => 'El post se ha actualizado correctamente',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        //
    }
}
