@extends('layouts.app')
@section('title')
    {{__('messages.equipments')}}
@endsection
@section('content')
    
    <div class="container-fluid">
        @include('flash::message')
        
        <ul>
            @foreach($filesList as $file)
                {{-- Check if it's a file with .txt extension --}}
                <li>
                    File Path: {{ $file['path'] }}
                    <br>
                    File Content: <pre>{{ $file['content'] }}</pre>
                </li>
                
            @endforeach
        </ul>

        <!-- File Upload Form -->
        <form action="{{ route('uploadsftpfile') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="file">Upload Text File:</label>
                <input type="file" name="file" id="file" accept=".txt">
            </div>
            <button type="submit" class="btn btn-primary">Upload</button>
        </form>
    </div> 

@endsection
