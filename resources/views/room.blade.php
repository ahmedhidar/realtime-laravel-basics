<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $room->name }}
        </h2>
        <p>{{ auth()->check() ? 'Logged In as ' . auth()->user()->email : 'Not Logged In' }}</p>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div 
                    class="p-6 text-gray-900"
                    x-data="{ usersHere: [] }"
                    x-init="
                        Echo.join('rooms.{{ $room->id }}')
                            .here((users) => {
                                usersHere = users;
                            })
                            .joining((user) => {
                                usersHere.push(user);
                            })
                            .leaving((user) => {
                                usersHere = usersHere.filter(u => u.id !== user.id);
                            });
                    "
                >
                    <div>
                        <h3 class="text-lg font-semibold mb-4">Users in this room:</h3>
                        <ul>
                            <template x-for="user in usersHere" :key="user.id">
                                <li x-text="user.name"></li>
                            </template>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
