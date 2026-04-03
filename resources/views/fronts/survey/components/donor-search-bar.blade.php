<div>
    <div class="px-4 space-y-4 mt-8">
        <form method="get">
            <input class="border-solid border border-gray-300 p-2 w-full md:w-1/4" 
                type="text" placeholder="Search Users" wire:model="term"/>
        </form>
        <div wire:loading>Searching donors base on donor IDs...</div>
        <div wire:loading.remove>
        @if ($term == "")
            <div class="text-gray-500 text-sm">
                Enter a term to search for donors.
            </div>
        @else
            @if($donors->isEmpty())
                <div class="text-gray-500 text-sm">
                    No matching result was found.
                </div>
            @else
                @foreach($donors as $donor)
                    <div>
                        <h3 class="text-lg text-gray-900 text-bold">{{$donor->salution}} {{$donor->first_name}} {{$donor->middle_name}} {{$donor->last_name}}</h3>
                        <p class="text-gray-500 text-sm">{{$donor->email}}</p>
                        <button class="btn btn-primary selectDonor" onclick="selectDonor({{$donor->id}})">Select</button>
                    </div>
                @endforeach
            @endif
        @endif
        </div>
    </div>
    <div class="px-4 mt-4">
        {{$donors->links()}}
    </div>
</div>
@push('js-scripts')
<script>
    function selectDonor(donor_id) {
        Livewire.emit('donorIdPost', donor_id);
    }

</script>
@endpush