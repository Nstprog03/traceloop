<div class="d-flex align-items-center">
    @php 
        $bottles = \App\Models\InventoryForBottle::where('betch_id', $row->betch_id)->pluck('ucn');
        $modalId = 'ucnModal_' . $row->id;
    @endphp

    <!-- Button trigger modal -->
    <a href="#" data-bs-toggle="modal" data-bs-target="#{{ $modalId }}">
        <i class="fa fa-eye btn btn-link"></i>
    </a>
    &nbsp  ({{ $bottles->count() }})

    <!-- Modal -->
    <div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-labelledby="{{ $modalId }}Label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="{{ $modalId }}Label">Bottles for Batch {{ $row->betch_id }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="text" class="form-control mb-3" placeholder="Search Bottles..." onkeyup="filterUCNs('{{ $modalId }}')">

                    <ul class="list-group" id="{{ $modalId }}-ucn-list">
                        @foreach ($bottles as $ucn)
                            <li class="list-group-item">{{ $ucn }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const modals = document.querySelectorAll('.modal');
        modals.forEach(modal => new bootstrap.Modal(modal));
    });
    function filterUCNs(modalId) {
        const input = document.querySelector(`#${modalId} input[type="text"]`);
        const filter = input.value.toLowerCase();
        const listItems = document.querySelectorAll(`#${modalId}-ucn-list li`);

        listItems.forEach(item => {
            const text = item.textContent.toLowerCase();
            item.style.display = text.includes(filter) ? '' : 'none';
        });
    }
</script>