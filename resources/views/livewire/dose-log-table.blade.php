<div class="mt-6">
    <h3 class="text-lg font-semibold mb-2">Dose Log</h3>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 border border-gray-300">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Timestamp</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Dosage (mL)</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Comment</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200 text-sm">
                @forelse ($doses as $index => $dose)
                    <tr>
                        <td class="px-4 py-2">{{ $index + 1 }}</td>
                        <td class="px-4 py-2">{{ \Carbon\Carbon::parse($dose->timestamp)->format('Y-m-d H:i:s') }}</td>
                        <td class="px-4 py-2">{{ $dose->dosage }}</td>
                        <td class="px-4 py-2">{{ $dose->comment ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-2 text-center text-gray-500">No dosage logs available.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
