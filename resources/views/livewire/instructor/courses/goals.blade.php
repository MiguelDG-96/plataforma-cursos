<div>

    @if (count($goals))

        <ul class="space-y-2 mb-4" id="goals">
            @foreach ($goals as $index => $goal)
                <li wire:key="goal-{{ $goal['id'] }}" data-id="{{ $goal['id'] }}">

                    <div class="flex">

                        <x-input wire:model="goals.{{ $index }}.name" class="flex-1 rounded-r-none" />

                        <div class="flex border border-l-0 border-gray-300  divide-x divide-gray-400 rounded-r">

                            <button onclick="destroyGoal({{ $goal['id'] }})"
                                class="px-2 hover:text-red-600 text-gray-600">
                                <i class="far fa-trash-alt"></i>
                            </button>

                            <div class="flex items-center px-2 cursor-move">
                                <i class="fa fa-bars"></i>
                            </div>
                        </div>
                    </div>

                </li>
            @endforeach
        </ul>

        <div class="flex justify-end mb-8">
            <x-button wire:click="update">
                Actualizar
            </x-button>

        </div>
    @endif

    <form wire:submit="store">
        <div class="bg-gray-100 rounded-lg shadow-lg p-6">
            <x-label class="mb-3">
                Nueva meta
            </x-label>

            <x-input wire:model="name" class="w-full" placeholder="Ingrese una nueva meta">

                <x-input-error for="name" />

            </x-input>

            <div class="flex justify-end mt-4">
                <x-button>
                    Guardar
                </x-button>

            </div>
        </div>
    </form>

    @push('js')
        <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.6/Sortable.min.js"></script>

        <script>
            const goals = document.getElementById('goals');
            new Sortable(goals, {
                animation: 150,
                ghostClass: 'blue-background-class',
                store: {
                    set: (sortable) =>{
                        @this.call('sortGoals', sortable.toArray());
                    }
                }
            });
        </script>
        <script>
            function destroyGoal(id) {
                Swal.fire({
                    title: "¿Esta seguro que quiere eliminar esta meta?",
                    text: "¡No podrás revertir esto!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    cancelButtonText: "Cancelar",
                    confirmButtonText: "Si, eliminar!"
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Swal.fire({
                        //     title: "Deleted!",
                        //     text: "Your file has been deleted.",
                        //     icon: "success"
                        // });
                        @this.call('destroy', id);
                    }
                });
            }
        </script>
    @endpush
</div>
