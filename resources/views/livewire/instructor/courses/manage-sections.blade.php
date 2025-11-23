<div>
    <div x-data="{
        destroySection(sectionId) {
            Swal.fire({
                title: '¿Estas seguro que quieres eliminar esta sección?',
                text: 'Se eliminará permanentemente!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Si, eliminar!',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    @this.call('destroy', sectionId);
                }
            });
        }
    }" x-init="new Sortable($refs.sections, {
        animation: 150,
        handle: '.handle',
        ghostClass: 'blue-background-class',
        store: {
            set: (sortable) => {
                @this.call('sortSections', sortable.toArray());
            }
        }
    });">

        {{-- listar secciones --}}
        @if ($sections->count())

            <ul class="space-y-6 mb-4" x-ref="sections">
                @foreach ($sections as $section)
                    <li data-id="{{ $section->id }}" wire:key="section-{{ $section->id }}">

                        @include('instructor.sections.create-position')


                        <div class="bg-gray-100 rounded-lg shadow-lg px-6 py-4 mt-6">

                            @if ($sectionEdit['id'] == $section->id)
                                
                                @include('instructor.sections.edit')


                            @else

                                @include('instructor.sections.show')

                            @endif

                            <div class="mt-3">
                                @livewire('instructor.courses.manage-lessons',[
                                    'section' => $section,
                                    'lessons' => $section->lessons,
                                    'orderLessons' => $orderLessons
                                ], key('section-' . $section->id . '-position-' . $loop->iteration . '-' . $orderLessons->join('-')))
                            </div>

                        </div>
                    </li>
                @endforeach
            </ul>
        @endif


        @include('instructor.sections.create')

    </div>

    @push('js')
        <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.6/Sortable.min.js"></script>
    @endpush
</div>
