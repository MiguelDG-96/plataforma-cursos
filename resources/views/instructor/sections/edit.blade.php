<form wire:submit="update">
    <div class="flex items-center space-x-2">
        <x-label>
            Sección {{ $loop->iteration }}:
        </x-label>

        <x-input wire:model="sectionEdit.name" class="flex-1" />

    </div>

    <div class="flex justify-end mt-4">
        <div class="space-x-2">

            <x-button>
                Actualizar
            </x-button>
            <x-danger-button wire:click="$set('sectionEdit.id', null)">
                Cancelar
            </x-danger-button>

        </div>
    </div>
</form>
