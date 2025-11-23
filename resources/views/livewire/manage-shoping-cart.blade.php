<div class="w-full">
    <h1 class="text-xl font-semibold text-gray-800 mb-2">
        Carrito de compras
    </h1>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

        <div class="lg:col-span-3">
            <div class="bg-white rounded-lg shadow-lg p-4 sm:p-6 mb-2 w-full overflow-hidden">

                <ul class="space-y-4">
                    @forelse (Cart::instance('shopping')->content() as $item)
                        <li class="flex flex-col sm:flex-row w-full overflow-hidden">

                            <figure class="w-full sm:w-32 md:w-40 flex-shrink-0">
                                <img src="{{ $item->options->image }}"
                                     class="w-full h-auto rounded object-cover object-center">
                            </figure>

                            <div class="flex-1 sm:ml-4 mt-3 sm:mt-0 w-full overflow-hidden">
                                <h2 class="font-semibold truncate">
                                    <a href="">{{ $item->name }}</a>
                                </h2>

                                <p class="text-sm text-gray-500">{{ $item->options->teacher }}</p>

                                <p class="text-gray-800 font-bold">
                                    {{ number_format($item->price, 2) }} USD
                                </p>
                            </div>

                            <div class="mt-3 sm:mt-0 sm:ml-4 flex-shrink-0">
                                <button wire:click="remove('{{ $item->rowId }}')"
                                        class="bg-red-600 text-white rounded-lg shadow hover:bg-red-800 py-1 px-3 text-sm w-full sm:w-auto">
                                    <i class="fa-solid fa-trash-can"></i> Eliminar
                                </button>
                            </div>

                        </li>

                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-10">
                                <div class="flex flex-col items-center justify-center">

                                    <!-- ⬇️ SVG ORIGINAL DEL CARRITO (NO SE TOCÓ) -->
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        fill="currentColor" class="w-12 h-12 text-slate-400 mb-2" viewBox="0 0 16 16">
                                        <path
                                            d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .49.598l-1 5a.5.5 0 0 1-.465.401l-9.397.472L4.415 11H13a.5.5 0 0 1 0 1H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5zM3.102 4l.84 4.479 9.144-.459L13.89 4H3.102zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2zm7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2z">
                                        </path>
                                    </svg>

                                    <p class="text-2xl sm:text-4xl font-semibold text-slate-400">
                                        Tu carrito está vacío.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </ul>
            </div>

            @if (Cart::instance('shopping')->count())
                <button wire:click="destroy"
                        class="font-semibold text-red-500 text-sm ml-2 sm:ml-0">
                    <i class="fas fa-trash-alt mr-2"></i> Vaciar el carrito de compras
                </button>
            @endif

        </div>

        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-lg p-4 sm:p-6 space-y-4 w-full overflow-hidden">

                <h2 class="text-xl font-semibold text-gray-800 mb-2">
                    Resumen
                </h2>

                <div class="flex justify-between items-center w-full">
                    <p class="text-xl text-gray-600 font-medium">Total:</p>
                    <p class="text-gray-800 font-bold truncate">
                        {{ number_format(Cart::instance('shopping')->subtotal(), 2) }} USD
                    </p>
                </div>

                <div class="mt-4 w-full">
                    @if (Cart::instance('shopping')->count())
                        <a href="{{ route('checkout.index') }}"
                           class="btn bg-indigo-500 block w-full text-center text-white hover:bg-indigo-700">
                           Continuar con el pago
                        </a>
                    @else
                        <button disabled
                                class="btn btn-red block w-full text-center opacity-50 cursor-not-allowed">
                            Continuar con el pago
                        </button>
                    @endif
                </div>

            </div>
        </div>

    </div>
</div>
