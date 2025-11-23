<div>

    <div x-data="{
        destroyLesson(lessonId) {
            Swal.fire({
                title: '¿Estas seguro que quieres eliminar esta lección?',
                text: 'Se eliminará permanentemente!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Si, eliminar!',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    @this.call('destroy', lessonId);
                }
            });
        }
    }" x-init="new Sortable($refs.lessons, {
        group: 'lessons',
        animation: 150,
        handle: '.handle-lesson',
        ghostClass: 'blue-background-class',
        store: {
            set: (sortable) => {
    
                Livewire.dispatch('sortLessons', {
                    sorts: sortable.toArray(),
                    sectionId: {{ $section->id }}
                })
            }
        }
    });" class="mb-6">

        <ul class="space-y-4" x-ref="lessons">
            @foreach ($lessons as $lesson)
                <li wire:key="lesson-{{ $lesson->id }}" data-id="{{ $lesson->id }}">
                    <div class="bg-white rounded-lg shadow-lg px-6 py-4">

                        @if ($lessonEdit['id'] == $lesson->id)
                            <form wire:submit="update">
                                <div class="flex items-center space-x-2">
                                    <x-label>
                                        Leccion:
                                    </x-label>

                                    <x-input wire:model="lessonEdit.name" class="flex-1" />

                                </div>

                                <div class="flex justify-end mt-4">
                                    <div class="space-x-2">

                                        <x-button>
                                            Actualizar
                                        </x-button>
                                        <x-danger-button wire:click="$set('lessonEdit.id', null)">
                                            Cancelar
                                        </x-danger-button>

                                    </div>
                                </div>
                            </form>
                        @else
                            <div x-data="{
                                open: false
                                }">

                                <div class="md:flex md:items-center">

                                    <h1 class="md:flex-1 truncate cursor-move handle-lesson">

                                        <i class="fas fa-play-circle text-blue-600"></i>
                                        Lección {{ $orderLessons->search($lesson->id) + 1 }}:
                                        {{ $lesson->name }}

                                    </h1>

                                    <div class="space-x-3 md:shrink-0 md:ml-4">
                                        <button wire:click="edit({{ $lesson->id }})">
                                            <i class="fas fa-edit hover:text-indigo-600"></i>
                                        </button>

                                        <button x-on:click="destroyLesson({{ $lesson->id }})">
                                            <i class="far fa-trash-alt hover:text-red-600"></i>
                                        </button>

                                        <button x-on:click="open = !open">
                                            <i class="fas fa-chevron-down hover:text-blue-600" :class="{
                                                'fa-chevron-down': open,
                                                'fa-chevron-up': !open
                                            }"></i>
                                        </button>
                                    </div>

                                </div>

                                <div x-show="open" x-cloak class="mt-4">
                                    
                                    @livewire('instructor.courses.manage-lesson-content', [
                                        'lesson' => $lesson,
                                ], key('section-' . $section->id . '-lesson-' . $lesson->id) 
                                    )
                                </div>
                            </div>
                        @endif
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
    {{-- creacion --}}
    <div x-data="{
        open: @entangle('lessonCreate.open'),
        platform: @entangle('lessonCreate.platform'),
    }">

        <div x-on:click="open = !open"
            class="h-6 w-12 -ml-4 bg-indigo-200 hover:bg-indigo-300 flex items-center justify-center cursor-pointer"
            style="clip-path: polygon(75% 0%, 100% 50%, 75% 100%, 0% 100%, 0 51%, 0% 0%);">
            <i class="-ml-2 text-sm fas fa-plus transition duration-300"
                :class="{ 'transform rotate-45': open, 'transform rotate-0': !open }"></i>
        </div>

        <form wire:submit="store" class="mt-4 bg-white rounded-lg shadow-lg" x-show="open" x-cloak>
            <div class="p-6">
                <div class="mb-2">
                    <x-input wire:model="lessonCreate.name" placeholder="Ingrese el nombre de la lección"
                        class="w-full" />

                    <x-input-error for="lessonCreate.name" />
                </div>

                <div>
                    <x-label class="mb-1">
                        Plataformas
                    </x-label>

                    <div class="md:flex md:items-center md:space-x-4 space-y-4 md:space-y-0">

                        <div class="md:flex md:items-center md:space-x-4 space-y-4 md:space-y-0">
                            <button type="button"
                                class="inline-flex flex-col justify-center items-center w-full md:w-20 h-24 border rounded hover:text-indigo-500"
                                :class="platform == 1 ? 'border-indigo-500 text-indigo-500' : 'border-gray-300'"
                                x-on:click="platform = 1">
                                <i class="fas fa-video text-2xl"></i>
                                <span class="text-sm mt-2 font-semibold">Video</span>
                            </button>

                            <button type="button"
                                class="inline-flex flex-col justify-center items-center w-full md:w-20 h-24 border rounded hover:text-indigo-500"
                                :class="platform == 2 ? 'border-indigo-500 text-indigo-500' : 'border-gray-300'"
                                x-on:click="platform = 2">
                                <i class="fab fa-youtube text-2xl"></i>
                                <span class="text-sm mt-2 font-semibold">Youtube</span>
                            </button>

                        </div>
                        <p>
                            Primero debes elegir una plataforma para subir tu contenido.
                        </p>
                    </div>

                    <div class="mt-2" x-show="platform == 1" x-cloak>
                        <x-label class="mb-2">
                            video
                        </x-label>

                        <x-progress-indicators wire:model="video" />

                    </div>

                    <div class="mt-2" x-show="platform == 2" x-cloak>
                        <x-label class="mb-2">
                            Youtube
                        </x-label>

                        <x-input wire:model="url" placeholder="Ingrese la url de youtube" class="w-full" />
                    </div>
                </div>
            </div>

            <div class="flex justify-end px-6 py-4 bg-gray-100">
                <x-button type="submit">
                    Guardar
                </x-button>
                <x-danger-button type="button" class="ml-2" x-on:click="open = false">
                    Cancelar
                </x-danger-button>
            </div>
        </form>
    </div>
</div>
