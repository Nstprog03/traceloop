@foreach(range(1, 5) as $index)
  @php
    $imageColumn = "document_" . $index;
    $image = $row->$imageColumn;
    $imagePath = asset("consumable_documents/{$image}"); // Adjust the path accordingly
  @endphp

  @if($image)
    <a href="{{ $imagePath }}" target="_blank">
      {{ $image }}
    </a>
    @unless($loop->last)
      ,
    @endunless
  @endif
@endforeach