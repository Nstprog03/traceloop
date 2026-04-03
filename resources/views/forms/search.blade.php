@extends('layouts.app')
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">
<style>
  .highlight {
    background-color: yellow; /* Or any color you prefer */
  }
</style>
@section('title')
  {{__('Search Forms')}}
@endsection

@section('content')
  <div class="container-fluid">
    @include('flash::message')
    <div class="d-flex flex-column">
      <div class="row">
        <div class="col-md-6">
          <input type="text" class="form-control" id="searchBar" placeholder="Search here..." />
        </div>
        <div class="col-md-6">
          <button class="btn btn-success" id="search">Search</button>
        </div>
      </div>

      <div class="row d-none" id="result">
        <div class="col-md-12">
          <br />
          <br />
          <h3>Search results for: <span id="searchText"></span></h3>
        </div>
        <div id="lists">
        </div>
      </div>
    </div>
  </div>
@endsection

@push('js-scripts')
  <script>
    $('#search').click(function() {
      let search = $('#searchBar').val();
      if(search !== '') {
        $.ajax({
          type: "POST",
          url: "{{ route('searchFormsContent') }}",
          contentType: "application/json",
          data: "JSON",
          data: JSON.stringify({
            _token: '{{ csrf_token() }}',
            search: search,
          }),
          success: function(response) {
            $('#searchText').html(search);
            let data = response.data;
            let lists = '';
            let searchRegex = new RegExp(`(${search})`, 'gi');

            data.forEach(function(item) {
              let formName = item.form_data;
              let FormData = item.form_data.replace(searchRegex, '<span class="highlight">$1</span>');

              let matchIndices = [];
              let match;
              while ((match = searchRegex.exec(formName)) !== null) {
                matchIndices.push(match.index);
              }

              let contextLines = [];
              for (let i = 0; i < Math.min(matchIndices.length, 2); i++) {
                let startIdx = formName.lastIndexOf(' ', matchIndices[i] - 30); 
                let endIdx = formName.indexOf(' ', matchIndices[i] + 30);
                startIdx = startIdx === -1 ? 0 : startIdx;
                endIdx = endIdx === -1 ? formName.length : endIdx;
                contextLines.push(FormData.substring(startIdx, endIdx).trim());
              }

              let selectedLines = contextLines.join('<br>');

              lists += `<hr />`;
              lists += `<div class="col-md-12">`;
              lists += `<h4><a target="_blank" href="{{ url('admin/forms/') }}/` + item.id + `">` + item.form_name + `</a><h4>`;
              lists += `<h4>` + selectedLines + `<h4>`;
              lists += `</div>`;
            }); 

            $('#lists').html(lists);
            $('#result').removeClass('d-none');
            console.log(response);
          },
          error: function(xhr, status, error) {
            console.error(xhr.responseText);
          }
        });
      } else {
        alert("Write down any text to search");
      }
    });
  </script>
@endpush