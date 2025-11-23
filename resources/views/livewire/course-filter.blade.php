<div>
    {{-- Close your eyes. Count to one. That is how long forever feels. --}}
    <x-container class="mt-12">

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

            <aside class="col-span-1">
                {{-- ordenar por --}}
                <div class="mb-4">
                    <p class="text-lg font-semibold">Ordernar por </p>

                    <x-select>
                        <option value="published_at">Mas reciente</option>
                        <option value="students_count">Mas alumnos</option>
                        <option value="rating">Mas calificado</option>

                    </x-select>
                </div>

                {{-- filtrar por categorias --}}
                <div class="mb-4">
                    <p class="text-lg font-semibold">Categorías</p>

                    <ul class="space-y-1">
                        @foreach ($categories as $category)
                            <li>
                                <label>
                                    <x-checkbox wire:model.live="selectedCategories" value="{{ $category->id }}" />
                                    {{ $category->name }}
                                </label>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Filtrar por niveles --}}
                <div class="mb-4">
                    <p class="text-lg font-semibold">Niveles</p>

                    <ul class="space-y-1">
                        @foreach ($levels as $level)
                            <li>
                                <label>
                                    <x-checkbox wire:model.live="selectedLevels" value="{{ $level->id }}" />
                                    {{ $level->name }}
                                </label>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- precios --}}
                <div>
                    <p class="text-lg font-semibold">Precios</p>

                    <ul class="space-y-1">
                        <li>
                            <label for="">
                                <x-checkbox wire:model.live="selectedPrices"  value="free" />
                                Gratis
                            </label>
                        </li>

                        <li>
                            <label for="">
                                <x-checkbox wire:model.live="selectedPrices" value="premium" />
                                Premium
                            </label>
                        </li>

                    </ul>
                </div>
            </aside>

            
            <div class="col-span-1 md:col-span-3">

                <div class="mb-12">
                    <x-input wire:model.live="search" placeholder="Buscar curso" class="w-full" />
                </div>

                {{-- listado de cursos --}}
                <ul class="space-y-4">
                    @foreach ($courses as $course)
                        <li wire:key="course-{{ $course }}">
                            <a href="{{ route('courses.show', $course) }}" class="block sm:flex w-full">

                                <figure>
                                    <img class="w-full sm:w-64 aspect-video object-cover object-center" src="{{ $course->image }}"
                                        alt="">
                                </figure>

                                <div class="flex-1 mt-2 sm:mt-0 sm:ml-6">
                                    <h3 class="text-lg mb-1">
                                        {{ $course->title }}
                                    </h3>

                                    <p class="line-clamp-2 text-sm text-gray-600 mb-1">
                                        {{ $course->summary }}
                                    </p>

                                    <p class="text-sm text-gray-500 mb-1">
                                        {{ $course->teacher->name }}
                                    </p>

                                    <div class="flex items-center space-x-2">

                                        <ul class="text-xs space-x-1 flex items-center mb-1">

                                            <i class="fa-solid fa-star text-yellow-400"></i>
                                            <i class="fa-solid fa-star text-yellow-400"></i>
                                            <i class="fa-solid fa-star text-yellow-400"></i>
                                            <i class="fa-solid fa-star text-yellow-400"></i>
                                            <i class="fa-solid fa-star text-yellow-400"></i>

                                        </ul>

                                        <span class="text-sm text-gray-500 font-semibold ">
                                            (5)
                                        </span>
                                    </div>

                                    <p class="mb-1">

                                    @if ($course->price->value == 0)
                                        <span class="text-green-500">
                                            Gratis
                                        </span>
                                    @else
                                        <span class="text-gray-700">
                                            {{ number_format($course->price->value, 2) }} USD
                                        </span>
                                    @endif
                                </p>
                                </div>
                            </a>
                        </li>
                    @endforeach
                </ul>

                <div class="mt-8">
                    {{ $courses->links() }}
                </div>
            </div>
        </div>
    </x-container>
</div>
