@extends('layouts.app')
@section('title')
    {{__('messages.consumable_items_inventory')}}
@endsection
@push('css-style')
@endpush
@section('content')
    <div class="container-fluid py-4" id="consumable_items">
        @include('flash::message')
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>{{ __('messages.consumable_items_inventory') }}</h1>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="d-flex flex-column">
                    <livewire:consumable-items-table/>
                </div>
            </div>
        </div>
    </div>

<!-- Modal -->
<div class="modal fade" id="sublotModal" tabindex="-1" role="dialog" aria-labelledby="sublotModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document" style="max-width: 550px">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="sublotModalLabel">Sublot</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        You are about to open Sublot #<span id="nextSublot"></span>. Opening Sublot will close any already open lots. Do you wish to proceed ?
      </div>
      <div class="modal-footer">
        <!-- <button type="button" class="btn btn-success">Yes</button> -->
        <button type="button" class="btn btn-success" id="yesButton">Yes</button>
        <button type="button" id="confirmCloseButtonsublot" class="btn btn-danger">No</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="sublotcloseModal" tabindex="-1" role="dialog" aria-labelledby="sublotcloseModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document" style="max-width: 550px">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="sublotcloseModalLabel">Sublot</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        Are you sure you want to close this sublot?
      </div>
      <div class="modal-footer">
        <!-- Add id attributes to the buttons -->
        <button type="button" class="btn btn-success" id="confirmCloseButton">Yes</button>
        <button type="button" class="btn btn-danger" id="cancelCloseButton" data-dismiss="modal">No</button>
      </div>
    </div>
  </div>
</div>

@endsection

@push('js-scripts')
  <script src="{{ asset('js/clinic_admin_consumable_item.js') }}"></script>
  <script>
    $('.close').click(function() {
      $('#sublotModal').modal('hide');
    });

    $('#yesButton').click(function() {
      location.reload();
    });

    function sublot(id) {
      $.ajax({
        url: "{{ route('consumable-items.increaseSublot') }}",
        type: 'POST',
        data: {id: id},
        dataType: 'json',
        success: function (data) {
          if(data.statusCode == 200) {
            $('#nextSublot').text(data.newValue);
            $('#sublotModal').modal('show');
            // window.location.reload();
          }
        },
        error: function (jqXhr, textStatus, errorMessage) {
          console.log(errorMessage);
        }
      });
    }

  </script>

  <script>
  // Function to show the modal and set the row id
  function showCloseModal(rowId) {
    $('#sublotcloseModal').modal('show'); // Show the modal
    $('#confirmCloseButton').data('rowId', rowId); // Set rowId as data attribute
  }

  // Function to handle the "Yes" button click
  $('#confirmCloseButton').click(function() {
    var rowId = $(this).data('rowId'); // Get the rowId from data attribute
    // Perform AJAX call to close the sublot
    $.ajax({
      url: '{{ route("consumable-items.sublotclose") }}',
      method: 'POST',
      data: { rowId: rowId }, // Pass the rowId to the server
      success: function(response) {
        // Handle success response
        console.log('Sublot closed successfully');
        // Close the modal after successful closure
        $('#sublotcloseModal').modal('hide');
        window.location.reload();
      },
      error: function(xhr, status, error) {
        // Handle error
        console.error('Error:', error);
        // Optionally, display an error message to the user
      }
    });
  });

  // Function to handle the "No" button click
  $('#cancelCloseButton').click(function() {
    $('#sublotcloseModal').modal('hide'); // Close the modal
  });

  $('#confirmCloseButtonsublot').click(function() {
    $('#sublotModal').modal('hide'); // Close the modal
  });
</script>
@endpush