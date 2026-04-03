@extends('layouts.app')
@section('title')
Equipment Type
@endsection
@section('content')
  <div class="container-fluid">
    @if(session('success'))
      <div class="alert alert-success">
        {{ session('success') }}
      </div>
    @endif

    @if($errors->any())
      <div class="alert alert-danger">
        <ul>
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="d-flex justify-content-between align-items-end mb-5">
      <h1>Equipment Type</h1>
    </div>

    <div class="card">
      <div class="card-body">
        <div class="row">
          <div class="col-md-12" style="text-align:right">
            <a href="{{ route('equipmentType.add') }}" type="button" class="btn btn-primary">Add Equipment Type</a>
          </div>
        </div> 

        <br />

        <table id="typeTable" class="table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Name</th>
              <?php /* <th>Scheduled Activities</th> */ ?>
              <th>Actions</th>
            </tr>
          </thead>

          <tbody>
            @php 
              $srno = 1;
            @endphp 
            @foreach($data as $row)
              <tr>
                <td>
                  {{ $srno++ }}
                </td>
                <td>{{ $row->name }}</td>
                <?php /* <td>
                  @foreach($row->relatedactivities as $task)
                    {{ $task->activity_name }}{{ $loop->last ? '' : ',' }}
                  @endforeach
                </td> */ ?>
                <td>
                  <a href="{{ route('equipmentType.edit', $row->id)  }}" title="{{__('messages.common.edit') }}"
                    class="btn px-1 text-primary fs-3 ps-0">
                    <i class="fa-solid fa-pen-to-square"></i>
                  </a>

                  <a href="javascript:void(0)" title="Delete" data-id="{{ $row->id }}" class="delete-btn btn px-1 text-danger fs-3 ps-0">
                    <i class="fa fa-trash text-danger"></i>
                  </a>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
@endsection
@push('js-scripts')
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    $('.delete-btn').click(function() {
      var id = $(this).data('id');
      Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, delete it!"
      }).then((result) => {
        if (result.isConfirmed) {
          $.ajaxSetup({
            headers: {
              'X-CSRF-Token': '{{ csrf_token() }}'
            }
          });

          $.ajax({
            url: '{{ route("equipmentTypeDelete") }}',
            method: 'POST',
            dataType: 'json',
            data: {id: id},
            success: function() {
              location.reload();
            },
            error: function(xhr, status, error) {
            }
          });
        }
      });
    });

    $(document).ready(function () {
      $('#typeTable').DataTable();
    });
  </script>
@endpush