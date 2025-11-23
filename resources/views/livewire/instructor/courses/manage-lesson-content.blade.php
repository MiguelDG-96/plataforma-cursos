<div class="space-y-3">

    {{-- video --}}
    <div>

        @if ($editVideo)
            <div x-data="{
                platform: @entangle('platform'),
            }">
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

                <div>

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

                <div class="flex justify-end space-x-2">
                    <x-button wire:click="saveVideo">
                        Guardar
                    </x-button>
                    <x-danger-button wire:click="$set('editVideo', false)">
                        Cancelar
                    </x-danger-button>

                </div>
            </div>
        @else
            <div>
                <h2 class="font-semibold text-lg mb-1">
                    Video del curso
                </h2>

                @if ($lesson->is_processed)
                    <div>

                        <div class="md:flex md:items-center mb-2">

                            <img src="{{ $lesson->image }}" alt="{{ $lesson->name }}"
                                class="w-full md:w-20 aspect-video object-cover object-center">

                            <p class="text-sm truncate md:flex-1 md:ml-4">
                                {{ $lesson->video_original_name }}
                            </p>

                        </div>

                        <x-button wire:click="$set('editVideo', true)">
                            Video
                        </x-button>

                    </div>
                @else
                    <div>
                        <table class="table-auto w-full">
                            <thead class="border-b border-gray-300">
                                <tr class="font-bold">
                                    <td class="px-4 py-2">
                                        Nombre del archivo
                                    </td>
                                    <td class="px-4 py-2">
                                        Tipo
                                    </td>
                                    <td class="px-4 py-2">
                                        Estado
                                    </td>
                                    <td class="px-4 py-2">
                                        Fecha
                                    </td>

                                </tr>

                            </thead>

                            <tbody class="border-b border-gray-200">
                                <tr>
                                    <td class="px-4 py-2">
                                        {{ $lesson->video_original_name }}
                                    </td>
                                    <td class="px-4 py-2">
                                        Video
                                    </td>
                                    <td class="px-4 py-2">
                                        Proccesando
                                    </td>
                                    <td class="px-4 py-2">
                                        {{ $lesson->created_at->format('d/m/Y') }}
                                    </td>
                                </tr>
                            </tbody>

                        </table>

                        <p>
                            El video se está procesando
                        </p>
                    </div>
                @endif

            </div>
        @endif
    </div>
    <hr>

    <div>
        <h2 class="font-semibold text-lg mb-1">
            Descripcion de la lección
        </h2>
        @if ($editDescription)
            <form wire:submit="saveDescription">


                <x-ckeditor wire:model="description" />

                <div class="flex justify-end mt-4">
                    <x-button>Actualizar</x-button>
                </div>
            </form>
        @else
            <div class="text-gray-600 ckeditor mb-2">
                {!! $lesson->description ?? 'Aún no se ha escrito ningun descripción' !!}
            </div>
            <x-button wire:click="$set('editDescription', true)">
                Descripción
            </x-button>
        @endif
    </div>

    <hr>

    <div class="md:space-y-2">
        <x-toggle label="Publicado" wire:model="is_published"/>
        <x-toggle label="Vista previa" wire:model="is_preview"/>

    </div>
</div>
