<x-app-layout>

    <x-container class="mt-12 text-gray-600">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">

            {{-- Portada --}}
            <div class="col-span-1 lg:col-span-2 order-2 lg:order-1">
                <div class="mb-8">
                    <h1 class="text-3xl font-semibold mb-1 text-gray-700">

                        {{ $course->title }}

                    </h1>

                    <p class="mb-2">
                        {{ $course->summary }}
                    </p>

                    <figure>
                        <img class="w-full aspect-video object-cover object-center" src="{{ $course->image }}"
                            alt="">
                    </figure>
                </div>

                {{-- Objetivos --}}
                <div class="mb-8">

                    <h2 class="text-2xl font-semibold mb-6">
                        Objetivos del Curso
                    </h2>

                    <div class="bg-white rounded-lg shadow p-6">
                        <ul class="grid grid-cols-1 lg:grid-cols-2 gap-4 text-gray-800">
                            @foreach ($course->goals as $goal)
                                <li class="flex space-x-4">
                                    <i class="fa-regular fa-circle-check text-lg"></i>

                                    <p>
                                        {{ $goal->name }}
                                    </p>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                {{-- Curriculum --}}
                <div class="mb-8">
                    <h2 class="text-2xl font-semibold mb-6">
                        Temario del curso
                    </h2>

                    <ul class="space-y-4">
                        @foreach ($course->sections as $section)
                            <li x-data="{
                                open: false
                            }">
                                <div class="bg-white rounded-lg">

                                    <button x-on:click="open = !open"
                                        class="flex w-full p-4 bg-gray-50 text-left border-b">
                                        <span class="text-xl font-semibold">

                                            {{ $section->name }}
                                        </span>

                                        <span class="ml-auto">
                                            {{ $section->lessons->count() }} clases
                                        </span>

                                    </button>

                                    <div class="p-4" x-show="open" x-cloak>
                                        <ul>
                                            @foreach ($section->lessons as $lesson)
                                                <li>

                                                    <a href="" class="flex items-center">
                                                        <i class="fa fa-play-circle text-blue-500 mr-2"></i>

                                                        <span
                                                            class="text-sm font-semibold text-gray-600 hover:text-blue-600">
                                                            {{ $lesson->name }}
                                                        </span>
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Requerimientos del curso --}}
                <div class="mb-8">
                    <h2 class="text-2xl font-semibold mb-6">
                        Requisitos del curso
                    </h2>

                    <ul class="list-disc list-inside">
                        @foreach ($course->requirements as $requirement)
                            <li>
                                {{ $requirement->name }}
                            </li>
                        @endforeach
                    </ul>

                </div>

                {{-- descripcion del curso --}}
                <div>
                    <h2 class="text-2xl font-semibold mb-6">
                        Descripcion del curso
                    </h2>

                    <p class="text-semibold text-gray-600">
                        {{ !!$course->description ? $course->description : '' }}
                    </p>

                </div>
            </div>

            <div class="cols-span-1 order-1 lg:order-2">

                <div class="bg-white rounded-lg shadow p-6">

                    <div class="mb-4">



                        @can('enrolled', $course)

                            <p class="flex items-center mb-2 text-gray-500">
                                <i class="fa-solid fa-circle-exclamation text-blue-500 inline-block w-6"></i>
                                <span class="font-semibold">
                                    Adquirido el {{ $course->dateOfAcquisition }}
                                </span>
                            </p>

                            <a href="{{ route('courses.status', $course) }}"
                                class="btn btn-red block text-center uppercase w-full">Continuar con el curso </a>
                        @else
                            <p class="font-semibold text-2xl text-center mb-1">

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

                            @livewire('course-enrolled', ['course' => $course])
                        @endcan

                    </div>

                    <div class="text-gray-700">

                        <p class="font-semibold text-lg">
                            Detalle del curso:
                        </p>

                        <ul class="space-y-1">

                            <li>

                                <i class="far fa-calendar-alt inline-block w-6"></i> Última actualización
                                {{ $course->updated_at->format('d/m/Y') }}

                            </li>

                            <li>

                                <i class="far fa-clock inline-block w-6"></i> Duración: 1.20 horas

                            </li>

                            <li>

                                <i class="fas fa-chart-line inline-block w-6"></i> Nivel {{ $course->level->name }}

                            </li>

                            <li>

                                <i class="fas fa-star inline-block w-6"></i> Calificación : 5

                            </li>

                            <li>

                                <i class="fas fa-infinity inline-block w-6"></i> Acceso de por vida
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </x-container>

</x-app-layout>
