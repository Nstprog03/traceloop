<div class="d-flex align-items-center">
    @if($row->donor)
        <a href="{{ route('donor.show', $row->donor->id) }}">
            <div class="image image-circle image-mini me-3">
                @if($row->donor->gender == 1)
                    <img src="{{ !empty($row->donor->image) ? url('uploads/donor-faces/' . basename($row->donor->image)) : url('donor/male.png') }}" alt="user" class="user-img">
                @else
                    <img src="{{ !empty($row->donor->image) ? url('uploads/donor-faces/' . basename($row->donor->image)) : url('donor/female.png') }}" alt="user" class="user-img">
                @endif
            </div>
        </a>
        <div class="d-flex flex-column">
            <a href="{{ route('donor.show', $row->donor->id) }}" class="mb-1 text-decoration-none fs-6">
                {{ $row->donor->first_name }}
            </a>
            <span class="fs-6">{{ $row->donor->email }}</span>
        </div>
    @else
        <span class="text-muted">No donor information available</span>
    @endif
</div>
