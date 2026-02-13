<?php

namespace App\Listeners;

use App\Events\UploadedImage;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

class ResizeImage
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(UploadedImage $event): void
    {
        //recuperamos la imagen a partir del path
        $upload = Storage::get($event->image_path);

        //extraemos la info de la extension a partir del path
        $extension = pathinfo($event->image_path,PATHINFO_EXTENSION);
        
        //creamos la imagen utilizando interventionimage facade y colocamos los parametros
        $image = Image::read($upload)
        ->scale(width:1200)
        ->encodeByExtension($extension, quality: 70);

        //subimos la imagen al servidor
        Storage::put(
            $event->image_path,
            $image
        );
    }
}
