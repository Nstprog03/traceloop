<div>
    <form wire:submit.prevent="save">
        @foreach($stages as $index => $stage)
            <div class="p-4 border rounded mb-3">
                <h3 class="font-semibold text-lg">{{ $stage['stage_title'] ?? $stage['stage_slug'] }}</h3>
                <div class="grid grid-cols-2 gap-4 mt-2">
                    <div>
                        <label class="block text-sm">Duration Hours</label>
                        <input type="number" wire:model="stages.{{$index}}.duration_hours"
                            class="border rounded w-full px-2 py-1" min="0">
                    </div>
                    <div>
                        <label class="block text-sm">Duration Minutes</label>
                        <input type="number" wire:model="stages.{{$index}}.duration_minutes"
                            class="border rounded w-full px-2 py-1" min="0" max="59">
                    </div>
                </div>
            </div>
        @endforeach

        <button class="mt-4 bg-blue-600 text-white py-2 px-4 rounded shadow">Save Durations</button>

        @if (session()->has('message'))
            <div class="mt-3 text-green-600">
                {{ session('message') }}
            </div>
        @endif
    </form>
</div>
