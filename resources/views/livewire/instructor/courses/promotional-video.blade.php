<div>

    @push('css')
        <link rel="stylesheet" href="https://cdn.plyr.io/3.8.3/plyr.css" />
    @endpush

    <h1 class="text-2xl font-semibold">
        Video promocional
    </h1>

    <hr class="mt-2 mb-6">

    <div class="grid grid-cols-2 gap-6">
        <div class="col-span-1">
            @if ($course->video_path)
                <div wire:ignore>

                    <div x-data x-init="let player = new Plyr($refs.player); " class="border-2 rounded-md border-gray-500">

                        <video x-ref="player" playsinline controls data-poster="{{ $course->image }}" class="aspect-video rounded-md">
                            <source src="{{ Storage::url($course->video_path) }}">
                            </source>
                        </video>
                    </div>
                </div>
            @else
                <figure class="border-2 rounded-md border-indigo-500">
                    <img class="w-full aspect-video object-cover object-center" src="{{ $course->image }}"
                        alt="{{ $course->title }}">
                </figure>
            @endif
        </div>

        <div class="col-span-1">
            <form wire:submit='save'>

                <p class="mb-4">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Expedita ratione incidunt
                    sit
                    qui eaque, nemo obcaecati error excepturi debitis sunt commodi repellat et vitae, neque repudiandae
                    illo. Quisquam, repudiandae libero.</p>

                <x-progress-indicators wire:model='video' />

                <div class="flex justify-end mt-4">
                    <x-button>
                        Subir video
                    </x-button>

                </div>
            </form>

        </div>
    </div>

    @push('js')
        <script src="https://cdn.plyr.io/3.8.3/plyr.js"></script>
    @endpush
</div>
