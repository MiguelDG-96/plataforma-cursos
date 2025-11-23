<x-instructor-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Crear nuevo curso
        </h2>
    </x-slot>

    <x-container class="mt-12" width="4xl">
        <div class="bg-white rounded-xl shadow-lg p-6 border-t-8 border-indigo-600">
            <form action="{{ route('instructor.courses.store') }}" method="POST">
                @csrf

                <h2 class="text-2xl uppercase text-center mt-5 mb-8 text-gray-700 font-semibold">
                    Complete esta información para crear un nuevo curso
                </h2>

                <x-validation-errors class="mb-4 mt-2"/>

                <div class="mt-5">
                    <x-label class="mb-2">Nombre del curso</x-label>
                    <x-input placeholder="nombre del curso" class="w-full" name="title" value="{{ old('title') }}"  oninput="string_to_slug(this.value, '#slug')"/>
                </div>

                <div class="mt-5">
                    <x-label class="mb-2">Slug</x-label>
                    <x-input id="slug" placeholder="slug del curso" class="w-full" name="slug" value="{{ old('slug') }}" />
                </div>

                <div class="grid md:grid-cols-3 gap-4 mt-5">
                    <div>
                        <x-label class="mb-2">Categorías</x-label>

                        <x-select class="w-full" name="category_id" id="">
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </x-select>
                    </div>

                    <div>
                        <x-label class="mb-2">Niveles</x-label>

                        <x-select class="w-full" name="level_id" id="">
                            @foreach ($levels as $level)
                                <option value="{{ $level->id }}" @selected(old('level_id') == $level->id)>
                                    {{ $level->name }}
                                </option>
                            @endforeach
                        </x-select>
                    </div>

                    <div>
                        <x-label class="mb-2">Precios</x-label>

                        <x-select class="w-full" name="price_id" id="">
                            @foreach ($prices as $price)
                                <option value="{{ $price->id }}" @selected(old('price_id') == $price->id)>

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

                <div class="flex justify-end mt-5">
                  <x-button>
                    Guardar
                  </x-button>
                </div>
            </form>
        </div>
    </x-container>
</x-instructor-layout>
