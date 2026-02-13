<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function show(Post $post){

        //seleccionar solo los post que han sido publicados
        $relatedPosts = Post::where('is_published',true)
        //seleccionar los que sean diferentes al post actual        
        ->where('id','!=',$post->id)
        //seleccionar solo los que conperten alguna etiqueta con el post actual
        //esto es una consulta e la relacion con la tabla tags (etiquetas) 
        ->whereHas('tags',function($query) use ($post){
            $query->whereIn('tags.id',$post->tags->pluck('id'));
        })
        //cuenta la cantidad de etiquetas que comparten
        ->withCount([
            'tags' => function($query) use ($post){
            $query->whereIn('tags.id',$post->tags->pluck('id'));
        }])
        //ordena de forma descendente segun el campo tags_count
        ->orderBy('tags_count','desc')
        //ordena de forma descendente segun el campo published_at
        ->orderBy('published_at','desc')
        //le indicamos que como maximo me traiga 4 posts relacionados
        ->take(4)
        ->get();

        //por si hay menos de 4 se sacaran el resto en base a las categorias
        if($relatedPosts->count() < 4){
            $relatedPosts2 = Post::where('is_published',true)
            ->where('id','!=',$post->id)
            ->where('category_id','!=',$post->category_id)
            ->whereNotIn('id',$relatedPosts->pluck('id'))
            ->orderBy('published_at','desc')
            ->take(4-$relatedPosts->count())
            ->get();

            //se fucionan e integran los post de relatedPost2 a $relatedPost
            $relatedPosts =  $relatedPosts->merge($relatedPosts2);
        }

        return view('posts.show', compact('post','relatedPosts'));
    }
}
