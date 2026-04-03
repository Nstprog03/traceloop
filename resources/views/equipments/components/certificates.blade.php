@foreach(range(1, 6) as $index)
    @php
        $documentColumn = "document_" . $index;
        $document = $row->$documentColumn;
        $documentPath = storage_path("app/documents/{$document}"); // Adjust the path accordingly
    @endphp

    @if($document)
        <!-- <a href="{{ route('download.document', ['document' => $document]) }}" download="{{ $document }}">
            {{ $document }}
        </a> -->
        <!-- <a href="{{ route('download.document', ['document' => $document]) }}" target="_blank">
            {{ $document }}
        </a> -->
        <a href="{{ asset("equipment/{$document}") }}" target="_blank">
            {{ $document }}
        </a>
        @unless($loop->last)
            ,
        @endunless
    @endif
@endforeach
