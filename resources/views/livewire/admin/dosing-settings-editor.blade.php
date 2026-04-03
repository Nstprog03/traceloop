<div>
    <form wire:submit.prevent="save">
        @foreach($settings as $index => $setting)
            <div class="p-4 border rounded mb-3">
                <h3 class="font-semibold">{{ $setting['sensor_name'] }}</h3>
                <div class="grid grid-cols-3 gap-2 mt-2">
                    <div>
                        <label class="block text-sm">Min Threshold</label>
                        <input type="number" step="0.01" wire:model="settings.{{$index}}.threshold_min"
                            class="border rounded w-full px-2 py-1">
                    </div>
                    <div>
                        <label class="block text-sm">Max Threshold</label>
                        <input type="number" step="0.01" wire:model="settings.{{$index}}.threshold_max"
                            class="border rounded w-full px-2 py-1">
                    </div>
                    <div>
                        <label class="block text-sm">Dose Increment</label>
                        <input type="number" step="0.01" wire:model="settings.{{$index}}.dosing_increment"
                            class="border rounded w-full px-2 py-1">
                    </div>
                </div>
            </div>
        @endforeach
        <button class="mt-4 bg-blue-500 text-white py-2 px-4 rounded shadow">Save Settings</button>
        @if (session()->has('message'))
            <div class="mt-3 text-green-600">
                {{ session('message') }}
            </div>
        @endif
    </form>
</div>