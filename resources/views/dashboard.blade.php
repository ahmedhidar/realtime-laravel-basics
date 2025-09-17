<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div 
                class="p-6 text-gray-900"

            {{-- x-init="
        Echo.channel('chat')
            .listen('.example', (event) => {
                console.log('Received:', event);
            }); --}}
            x-data="{
            dispatched: false,
            delivered: false,
            order:null
            }"
            x-init="
        Echo.private('users.{{ auth()->id() }}')
            .listen('.orderDispatched', (event) => {
                dispatched = true;
                order = event.order;
            })
                .listen('.orderDelivered', (event) => {
                delivered = true;
                order = event.order;
                console.log('📦 Delivered event received:', event);
            });
    "
                >
                   <template x-if="!dispatched">
                        <button @click="dispatched = true" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Dispatch Order
                        </button>
                    </template>
                    <template x-if="dispatched">
                        <p class="text-green-500">Order (#<span x-text="order.id"></span>) Dispatched!</p>
                    </template>
                   <template x-if="!delivered">
                        <button @click="delivered = true" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Deliver Order
                        </button>
                    </template>
                    <template x-if="delivered">
                        <p class="text-green-500">Order (#<span x-text="order.id"></span>) Dilivered succesfully!</p>
                    </template>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
