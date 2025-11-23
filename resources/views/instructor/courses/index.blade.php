<x-instructor-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Lista de cursos
        </h2>
    </x-slot>
    <x-container class="mt-12">
        <div class="md:flex md:justify-end mb-6">
            <a href="{{ route('instructor.courses.create') }}" class="btn btn-red block w-full text-center md:w-auto">
                Crear curso
            </a>
        </div>

        <ul class="space-y-3">
            @forelse ($courses as $course)
                <li class="bg-white rounded-lg shadow-lg overflow-hidden" wire:key="course-{{ $course }}">
                    <a href="{{ route('instructor.courses.edit', $course->id) }}" class="md:flex">
                        <figure class="flex-shrink-0">
                            <img src="{{ $course->image }}" alt="" class="w-full md:w-36 aspect-video md:aspect-square object-cover object-center">
                        </figure>

                        <div class="flex-1">
                            <div class="py-4 px-8">
                                <div class="grid md:grid-cols-9">

                                    <div class="md:col-span-3">
                                        <h1>
                                            {{ $course->title }}
                                        </h1>

                                        @switch($course->status->name)
                                            @case('BORRADOR')
                                                <span
                                                    class="bg-red-100 text-red-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded-full dark:bg-red-900 dark:text-red-300">{{ $course->status->name }}
                                                </span>
                                            @break

                                            @case('PENDIENTE')
                                                <span
                                                    class="bg-yellow-100 text-yellow-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded-full dark:bg-yellow-900 dark:text-yellow-300">{{ $course->status->name }}</span>
                                            @break

                                            @case('PUBLICADO')
                                                <span
                                                    class="bg-green-100 text-green-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded-full dark:bg-green-900 dark:text-green-300">{{ $course->status->name }}</span>
                                            @break
                                        @endswitch

                                    </div>

                                    <div class="hidden md:block col-span-2">
                                        <p class="text-sm font-bold">
                                            1000 USD
                                        </p>

                                        <p class="mb-1 text-sm">
                                            Ganado este mes
                                        </p>

                                        <p class="text-sm font-bold">
                                            1000 USD
                                        </p>

                                        <p class="text-sm">
                                            Ganado en Total
                                        </p>

                                    </div>

                                    <div class="hidden md:block col-span-2">

                                        <p>
                                            50
                                        </p>

                                        <pc class="text-sm">
                                            Inscripciones este mes
                                        </pc>

                                    </div>

                                    <div class="hidden md:block col-span-2">

                                        <div class="flex justify-end">
                                            <p class="mr-3">
                                                5
                                            </p>
                                            <ul class="text-xs space-x-1 flex items-center">
                                                <i class="fa-solid fa-star text-yellow-400"></i>
                                                <i class="fa-solid fa-star text-yellow-400"></i>
                                                <i class="fa-solid fa-star text-yellow-400"></i>
                                                <i class="fa-solid fa-star text-yellow-400"></i>
                                                <i class="fa-solid fa-star text-yellow-400"></i>

                                            </ul>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </li>

            @empty

                <li class="bg-white rounded-lg shadow-lg p-6">

                    <div class="flex justify-between">
                        <p>
                            Salta a la creación de un curso
                        </p>
                        <a href="{{ route('instructor.courses.create') }}" class="btn btn-blue">
                            Crea tu curso
                        </a>
                    </div>
                </li>
                
            @endforelse
        </ul>
        <div class="mt-8">
            {{ $courses->links() }}
        </div>
    </x-container>

</x-instructor-layout>
