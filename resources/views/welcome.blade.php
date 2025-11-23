<x-app-layout>

    {{-- Portad --}}
    <figure class="mb-20">
        <img class="w-full object-cover object-center aspect-[1/1] md:aspect-[3/1]"
            src="{{ asset('img/welcome/computer.jpg') }}" alt="">
    </figure>

    {{-- contenido --}}
    <section class="mb-24">

        <x-container>

            <h1 class="text-2xl font-semibold text-center mb-8">
                CONTENIDO
            </h1>

            <ul class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <li>
                    <a href="">
                        <img class="aspect-video object-cover object-center rounded-lg"
                            src="https://codersfree.com/img/servicios/cursos.jpeg" alt="">
                    </a>
                    <h1 class="text-xl text-center font-semibold mt-4 mb-2">
                        <a href="">
                            Cursos online
                        </a>
                    </h1>
                    <p class="text-sm">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Ipsum dicta eos aliquam
                        cum cupiditate
                        eligendi magnam. </p>
                </li>

                <li>
                    <a href="">
                        <img class="aspect-video object-cover object-center rounded-lg"
                            src="https://codersfree.com/img/servicios/desarrollo.jpeg" alt="">
                    </a>
                    <h1 class="text-xl text-center font-semibold mt-4 mb-2">
                        <a href="">
                            Diseño web
                        </a>
                    </h1>
                    <p class="text-sm">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Ipsum dicta eos aliquam
                        cum cupiditate
                        eligendi magnam. </p>
                </li>

                <li>
                    <a href="">
                        <img class="aspect-video object-cover object-center rounded-lg"
                            src="https://codersfree.com/img/servicios/asesorias.jpg" alt="">
                    </a>
                    <h1 class="text-xl text-center font-semibold mt-4 mb-2">
                        <a href="">
                            Asesorias
                        </a>
                    </h1>
                    <p class="text-sm">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Ipsum dicta eos aliquam
                        cum cupiditate
                        eligendi magnam. </p>
                </li>

                <li>
                    <a href="">
                        <img class="aspect-video object-cover object-center rounded-lg"
                            src="https://codersfree.com/img/servicios/blog.jpeg" alt="">
                    </a>
                    <h1 class="text-xl text-center font-semibold mt-4 mb-2">
                        <a href="">
                            Blog
                        </a>
                    </h1>
                    <p class="text-sm">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Ipsum dicta eos aliquam
                        cum cupiditate
                        eligendi magnam. </p>
                </li>
            </ul>
        </x-container>

    </section>

    {{-- cursos --}}
    <section>

        <x-container>

            <h1 class="text-2xl font-semibold text-center mb-8">
                ULTIMOS CURSOS
            </h1>
            <ul class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                @foreach ($courses as $course)
                    <li>

                        <div class="bg-white rounded-lg overflow-hidden">
                            <figure>
                                <img src="{{ $course->image }}" alt="{{ $course->title }}"
                                    class="w-full aspect-video object-cover object-center">
                            </figure>

                            <div class="px-6 pt-4 pb-5">

                                <h1 class="line-clamp-2 text-lg leading-5 min-h-[42px] mb-2">
                                    <a href="{{ route('courses.show', $course) }}">
                                        {{ $course->title }}
                                    </a>
                                </h1>

                                <p class="text-gray-500 text-sm mb-1">
                                    Prof: {{ $course->teacher->name }}
                                </p>

                                <ul class="text-xs space-x-1 flex items-center mb-1">

                                    <i class="fa-solid fa-star text-yellow-400"></i>
                                    <i class="fa-solid fa-star text-yellow-400"></i>
                                    <i class="fa-solid fa-star text-yellow-400"></i>
                                    <i class="fa-solid fa-star text-yellow-400"></i>
                                    <i class="fa-solid fa-star text-yellow-400"></i>

                                </ul>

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
                                
                                <a href="{{ route('courses.show', $course) }}" class="btn btn-blue block w-full text-center">
                                    Mas información...
                                </a>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </x-container>
    </section>
</x-app-layout>
