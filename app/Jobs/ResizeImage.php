<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

class ResizeImage implements ShouldQueue
{
    use Queueable;

    public $image_path;

    /**
     * Create a new job instance.
     */
    public function __construct($image_path)
    {
        $this->image_path = $image_path;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        //recuperamos la imagen a partir del path
        $upload = Storage::get($this->image_path);

        //extraemos la info de la extension a partir del path
        $extension = pathinfo($this->image_path,PATHINFO_EXTENSION);
        
        //creamos la imagen utilizando interventionimage facade y colocamos los parametros
        $image = Image::read($upload)
        ->scale(width:1200)
        ->encodeByExtension($extension, quality: 70);

        //subimos la imagen al servidor
        Storage::put(
            $this->image_path,
            $image
        );     
    }
}
