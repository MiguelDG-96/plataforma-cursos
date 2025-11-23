<?php

namespace App\Livewire\Instructor\Courses;

use App\Events\VideoUploaded;
use App\Models\Lesson;
use App\Rules\UniqueLessonCourse;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class ManageLessons extends Component
{
    use WithFileUploads;

    public $section;
    public $lessons;
    public $video, $url;
    public $orderLessons;


    public $lessonCreate = [
        'open' => false,
        'name' => null,
        'platform' => 1,
        'video_original_name' => null,
    ];

    public $lessonEdit = [
        'id' => null,
        'name' => null,
    ];

    public function getLessons()
    {
        $this->lessons = Lesson::where('section_id', $this->section->id)
            ->orderBy('position', 'asc')
            ->get();
    }

    public function rules()
    {
        $rules = [
            'lessonCreate.name' => ['required', new UniqueLessonCourse($this->section->course_id)],
            'lessonCreate.platform' => 'required|in:1,2',
        ];

        if ($this->lessonCreate['platform'] == 1) {
            $rules['video'] = 'required|mimes:mp4,mov,avi,wmv,flv,3gp|max:102400';
        } else {
            $rules['url'] = ['required', 'regex:/^(https?:\/\/)?(www\.)?(youtube\.com|youtu\.be|vimeo\.com)\/.+$/'];
        }

        return $rules;
    }

    public function store()
    {
        $this->validate();

        if ($this->lessonCreate['platform'] == 1) {
            // Primero guardamos el video y obtenemos la ruta
            $videoPath = $this->video->store('courses/lessons', 'public');
            
            // Luego creamos la lección con toda la información
            $this->lessonCreate['video_original_name'] = $this->video->getClientOriginalName();
            $this->lessonCreate['video_path'] = $videoPath;
            
            $lesson = $this->section->lessons()->create($this->lessonCreate);
            
            VideoUploaded::dispatch($lesson);
            
        } elseif ($this->lessonCreate['platform'] == 2) {
            // Plataforma YouTube/Vimeo
            $this->lessonCreate['video_original_name'] = $this->url;
            
            $lesson = $this->section->lessons()->create($this->lessonCreate);

            VideoUploaded::dispatch($lesson);
        }

        // Resetear todo
        $this->reset(['url', 'video', 'lessonCreate']);
        
        // Reinicializar lessonCreate
        $this->lessonCreate = [
            'open' => false,
            'name' => null,
            'platform' => 1,
            'video_original_name' => null,
        ];

        // Refrescar las lecciones
        // $this->lessons = $this->section->lessons;
        
        $this->getLessons();

        $this->dispatch('refreshOrderLessons');
        
    }

    public function edit($lessonId)
    {
        $lesson = Lesson::find($lessonId);

        $this->lessonEdit = [
            'id' => $lesson->id,
            'name' => $lesson->name,
            
        ];
    }

    public function update()
    {
        $this->validate([
            'lessonEdit.name' => ['required'],
        ]);

        $lesson = Lesson::find($this->lessonEdit['id'])->update([
           'name' => $this->lessonEdit['name'],
        ]);

        $this->reset('lessonEdit');
        
        $this->getLessons();
    }

    public function destroy($lessonId)
    {

        $lesson = Lesson::find($lessonId);
        $lesson->delete();

        $this->getLessons();

        $this->dispatch('refreshOrderLessons');
    }

    public function mount()
    {
        $this->lessons = $this->section->lessons;
    }

    public function render()
    {
        return view('livewire.instructor.courses.manage-lessons');
    }
}