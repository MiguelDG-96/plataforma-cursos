<x-instructor-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Curso: {{ $course->title }}
        </h2>
    </x-slot>

    <x-container class="py-8">
    
        <x-instructor.course-sidebar :course="$course">

            <form action="{{ route('instructor.courses.update', $course) }}" method="POST" enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <p class="text-2xl font semibold">
                    Información del curso
                </p>

                <hr class="mt-2 mb-6">

                <x-validation-errors class="mb-4 mt-2" />

                <div class="mb-4">
                    <x-label class="mb-2">Nombre del curso</x-label>
                    <x-input placeholder="nombre del curso" class="w-full" name="title"
                        value="{{ old('title', $course->title) }}" />
                </div>

                @empty($course->published_at)
                    <div class="mb-4">
                        <x-label class="mb-2">Slug del curso</x-label>
                        <x-input placeholder="nombre del curso" class="w-full" name="slug"
                            value="{{ old('title', $course->slug) }}" />
                    </div>
                @endempty
                <div class="mb-4">
                    <x-label class="mb-2">Resumen del curso</x-label>
                    <x-textarea class="w-full" name="summary"> {{ old('summary', $course->summary) }}
                    </x-textarea>
                </div>

                <div class="mb-4 ckeditor">
                    <x-label class="mb-2">Descripción del curso</x-label>
                    <x-textarea id="editor" class="w-full" name="description">
                        {{ old('description', $course->description) }}
                    </x-textarea>
                </div>

                <div class="grid md:grid-cols-3 gap-4 mt-2 mb-8">
                    <div>
                        <x-label class="mb-2">Categorías</x-label>

                        <x-select class="w-full" name="category_id" id="">
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id', $course->category_id) == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </x-select>
                    </div>

                    <div>
                        <x-label class="mb-2">Niveles</x-label>

                        <x-select class="w-full" name="level_id" id="">
                            @foreach ($levels as $level)
                                <option value="{{ $level->id }}" @selected(old('level_id', $course->level_id) == $level->id)>
                                    {{ $level->name }}
                                </option>
                            @endforeach
                        </x-select>
                    </div>

                    <div>
                        <x-label class="mb-2">Precios</x-label>

                        <x-select class="w-full" name="price_id" id="">
                            @foreach ($prices as $price)
                                <option value="{{ $price->id }}" @selected(old('price_id', $course->price_id) == $price->id)>

                                    @if ($price->value == 0)
                                        Gratis
                                    @else
                                        {{ $price->value }} US$ (nivel {{ $loop->index }})
                                    @endif
                                </option>
                            @endforeach
                        </x-select>
                    </div>
                </div>

                <div>

                    <p class="text-2xl font-semibold mb-2">
                        Imagen del curso
                    </p>

                    <div class="grid md:grid-cols-2 gap-4">
                        <figure class="border-2 rounded-md border-indigo-500">
                            <img id="imgPreview" class="w-full aspect-video object-cover object-center rounded-md"
                                src="{{ $course->image }}" alt="">
                        </figure>
                        <div>
                            <p class="mb-2">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Enim
                                nobis doloremque, explicabo quas accusantium repudiandae beatae aliquam vel
                                autem quam odio laudantium. Quos perferendis ullam facere numquam et eaque
                                voluptates?</p>

                            <label>
                                <span class="btn btn-blue md:hidden cursor-pointer">Selecciona una imagen</span>
                                <input class="hidden md:block" accept="image/*" type="file" name="image"
                                    onchange="preview_image(event, '#imgPreview')">
                            </label>
                            <div class="flex md:justify-end mt-4">
                                <x-button>
                                    Actualizar imagen
                                </x-button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

        </x-instructor.course-sidebar>

    </x-container>

    @push('js')
        <script src="{{ asset('vendor/ckeditor5-build-classic/build/ckeditor.js') }}"></script>

        <script>
            ClassicEditor
                .create(document.querySelector('#editor'))
                .catch(error => {
                    console.error(error);
                });
        </script>
    @endpush
</x-instructor-layout>
