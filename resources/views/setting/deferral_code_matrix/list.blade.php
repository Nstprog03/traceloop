@extends('layouts.app')
@section('title')
Deferral Code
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
      <h1>Deferral Code</h1>
    </div>

    <div class="card">
      <div class="card-body">
        <div class="row">
          <div class="col-md-12" style="text-align:right">
            <a href="{{ route('setting.deferral_code_matrix.add') }}" type="button" class="btn btn-primary">Add Deferral</a>
          </div>
        </div> 

        <br />

        <table id="deferralTable" class="table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Deferral Code Name</th>
              <th>Deferral Type</th>
              <!-- <th>No of days temporary deffral</th> -->
              <th>Lookback Period In #days</th>
              <th>Sex Partner</th>
              <th>Cohabitants</th>
              <th>Hazardous</th>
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
                <td>{{ $row->deferral_code_name }}</td>
                <td>{{ $row->deferral_type }}</td>
                <!-- <td>{{ $row->temporary_deferral_days }}</td> -->
                <td>{{ $row->lookback_period_in_days }} Days</td>
                <td>{{ $row->sex_partner }}</td>
                <td>{{ $row->cohabitants }}</td>
                <td>
                  @if($row->hazardous == 0)
                    <img src="{{ asset('images/danger.png') }}" style="width:80px" />
                  @endif
                </td>
                <td>
                  <a href="{{ route('setting.deferral_code_matrix.edit', $row->id)  }}" title="{{__('messages.common.edit') }}"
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
      console.log(id);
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
            url: '{{ route("setting.deferral_code_matrix.delete") }}',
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
      $('#deferralTable').DataTable();
    });
  </script>
@endpush