@extends('layouts.app')

@section('title')
    Stage Consumable Assign
@endsection

@push('css-style')
    <!-- <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" /> -->
@endpush

@section('content')
<div class="container-fluid py-4" id="stage_items_assignment">
    @include('flash::message')
    <div class="d-flex justify-content-between align-items-end mb-5">
        <h1>Stage Consumable Assign</h1>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex flex-column">
                <livewire:stage-items-table />
            </div>
        </div>
    </div>
</div>

<!-- Assign Items Modal -->
<div class="modal fade" id="assignItemsModal" tabindex="-1" role="dialog" aria-labelledby="assignItemsModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document" style="max-width: 750px">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="assignItemsModalLabel">Assign Items to <span class="stage_name"></span> Stage</h5>
            </div>
            <form id="assignItemsForm">
                <div class="modal-body">
                    <input type="hidden" id="stage_id" name="stage_id">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="itemTable">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Value</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="itemRows">
                                <!-- Dynamically added item rows will appear here -->
                            </tbody>
                        </table>
                    </div>
                    <div class="form-group">
                        <label for="item_select">Select Item:</label>
                        <select id="item_select" class="form-control">
                            @foreach($items as $item)
                                <option value="{{ $item->id }}">{{ $item->fields }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="item_value">Enter Value:</label>
                        <input type="number" class="form-control" id="item_value" name="item_value" placeholder="Enter value">
                    </div>
                    <button type="button" class="btn btn-primary mt-3" id="addItemButton">Add Item</button>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Assign</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('js-scripts')
<!-- <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script> -->
<script>
// $(document).ready(function() {
    // Initialize Select2 for searchable dropdown
    $('#item_select').select2({
        placeholder: "Select an item",
        allowClear: true
    });

    // Function to open the modal and set the stage_id
    function openAssignItemsModal(stageId,stageName) {
        $('.stage_name').text(stageName);
        $('#stage_id').val(stageId); // Set the stage_id in hidden input
        $('#assignItemsModal').modal('show'); // Open the modal
        fetchAssignedItems(stageId);
    }

    // Add item row dynamically
    function fetchAssignedItems(stageId) {
        $('#itemRows').html('');
        $.ajax({
            url: '{{ route("stage-items.getItems") }}', // Define route in web.php
            method: 'GET',
            data: { stage_id: stageId },
            success: function(response) {
                    response.forEach(function(item) {
                        var itemRow = `
                            <tr class="item-row" data-item-id="${item.item_id}">
                                <td>
                                    <input type="text" class="form-control" value="${item.item_name}" disabled>
                                    <input type="hidden" name="items[]" value="${item.item_id}">
                                </td>
                                <td>
                                    <input type="number" name="values[${item.item_id}]" value="${item.value}" class="form-control">
                                </td>
                                <td>
                                    <button type="button" class="btn btn-danger remove-item-btn">Remove</button>
                                </td>
                            </tr>
                        `;
                        $('#itemRows').append(itemRow);
                    });
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
            }
        });
    }

    // Add item row dynamically
    $('#addItemButton').click(function() {
        var itemId = $('#item_select').val();
        var itemText = $('#item_select option:selected').text();
        var itemValue = $('#item_value').val();

        if (itemId && itemValue) {
            var itemRow = `
                <tr class="item-row" data-item-id="${itemId}">
                    <td>
                        <input type="hidden" name="items[]" value="${itemId}">
                        <input type="text" class="form-control" value="${itemText}" disabled>
                    </td>
                    <td>
                        <input type="number" name="values[${itemId}]" value="${itemValue}" class="form-control">
                    </td>
                    <td>
                        <button type="button" class="btn btn-danger remove-item-btn">Remove</button>
                    </td>
                </tr>
            `;
            $('#itemRows').append(itemRow);
            $('#item_value').val(''); // clear the value input field after adding
            // Send the item addition to the database
            // addItemToDatabase(itemId, itemValue);
        } else {
            alert("Please select an item and enter a value.");
        }
    });

    // Remove item row dynamically
    $(document).on('click', '.remove-item-btn', function() {
        var itemRow = $(this).closest('.item-row');
        var itemId = itemRow.data('item-id');
        itemRow.remove();
        // Send the item removal to the database
        // removeItemFromDatabase(itemId);
    });

    // Handle form submit to assign items
    $('#assignItemsForm').submit(function(e) {
        e.preventDefault();
        var formData = $(this).serialize();

        $.ajax({
            url: '{{ route("stage-items.assign") }}',
            method: 'POST',
            data: formData,
            success: function(response) {
                if(response.status === 'success') {
                    $('#assignItemsModal').modal('hide');
                    window.location.reload();
                } else {
                    alert('Something went wrong.');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
            }
        });
    });

    // Add item to the database (AJAX request)
    function addItemToDatabase(itemId, itemValue) {
        $.ajax({
            url: '{{ route("stage-items.add") }}', // Define route in web.php
            method: 'POST',
            data: {
                item_id: itemId,
                value: itemValue,
                stage_id: $('#stage_id').val(),
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.status === 'success') {
                    console.log('Item added to the database');
                } else {
                    console.error('Failed to add item');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
            }
        });
    }

    // Remove item from the database (AJAX request)
    function removeItemFromDatabase(itemId) {
        $.ajax({
            url: '{{ route("stage-items.remove") }}', // Define route in web.php
            method: 'POST',
            data: {
                item_id: itemId,
                stage_id: $('#stage_id').val(),
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.status === 'success') {
                    console.log('Item removed from the database');
                } else {
                    console.error('Failed to remove item');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
            }
        });
    }
// });
</script>
@endpush
