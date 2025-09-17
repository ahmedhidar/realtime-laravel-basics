<x-app-layout>
    <x-slot name="header">
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div 
                    class="p-6 text-gray-900"
                    x-init="
                        let channel = Echo.private('app');
                        
                        channel.listenForWhisper('typing', (e) => {
                            console.log('User is typing:', e);
                        });

                        setTimeout(() => {
                            channel.whisper('typing', {
                                id: 1,
                                name: 'Ahmed'
                            });
                        }, 2000);
                    "
                >
                    <p>Check console for whisper events</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
