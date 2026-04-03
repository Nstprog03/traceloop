<div wire:poll.10s>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach($settings as $setting)
            <div class="p-4 border rounded shadow">
                <h3 class="font-semibold">{{ $setting->sensor_name }}</h3>
                <p>Sensor Value: <strong>{{ number_format($sensorValues[$setting->sensor_name], 2) }}</strong></p>
                <p>Threshold: {{ $setting->threshold_min }} – {{ $setting->threshold_max }}</p>
                <p class="mt-2 font-bold text-blue-600">
                    {{ $this->adjustDosing($setting->sensor_name) }}
                </p>
            </div>
        @endforeach
    </div>
</div>