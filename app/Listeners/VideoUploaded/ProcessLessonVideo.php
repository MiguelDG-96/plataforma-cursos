<?php

namespace App\Listeners\VideoUploaded;

use App\Events\VideoUploaded;
use App\Models\Lesson;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;

class ProcessLessonVideo implements ShouldQueue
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
    public function handle(VideoUploaded $event): void
    {
        $lesson = $event->lesson;

        if ($lesson->platform == 1) {
            // Obtener la ruta completa del archivo desde el disco público
            $fullPath = Storage::disk('public')->path($lesson->video_path);
            
            // Abrir el video con la ruta absoluta
            $media = FFMpeg::fromDisk('public')->open($lesson->video_path);
            
            // Obtener duración
            $lesson->duration = $media->getDurationInSeconds();

            // Definir la ruta de la miniatura
            $lesson->image_path = "courses/lessons/posters/{$lesson->slug}.jpg";

            // Extraer frame y guardar miniatura
            $media->getFrameFromSeconds(20)
                ->export()
                ->toDisk('public')
                ->save($lesson->image_path);

            $lesson->is_processed = true;
            $lesson->save();
            
        } else {
            // YouTube/Vimeo
            $patron = '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/';

            preg_match($patron, $lesson->video_original_name, $matches);

            if (!isset($matches[1])) {
                Log::error("No se pudo extraer el ID de YouTube de: {$lesson->video_original_name}");
                return;
            }

            $lesson->video_path = $matches[1];

            // Obtener información del video desde YouTube API
            $video_info = Http::get('https://www.googleapis.com/youtube/v3/videos', [
                'id' => $lesson->video_path,
                'key' => config('services.youtube.key'),
                'part' => 'snippet,contentDetails,statistics,status'
            ])->json();

            if (empty($video_info['items'])) {
                Log::error("No se encontró información del video de YouTube: {$lesson->video_path}");
                return;
            }

            // Extraer duración
            $duration = $video_info['items'][0]['contentDetails']['duration'];
            $patron = "%^PT(\d+H)?(\d+M)?(\d+S)?$%";

            preg_match($patron, $duration, $matches);

            $horas = isset($matches[1]) ? (int)substr($matches[1], 0, -1) : 0;
            $minutos = isset($matches[2]) ? (int)substr($matches[2], 0, -1) : 0;
            $segundos = isset($matches[3]) ? (int)substr($matches[3], 0, -1) : 0;

            $lesson->duration = ($horas * 3600) + ($minutos * 60) + $segundos;

            // Usar miniatura de alta calidad de YouTube
            $lesson->image_path = "https://img.youtube.com/vi/{$lesson->video_path}/maxresdefault.jpg";

            $lesson->is_processed = true;
            $lesson->save();
        }
    }
}