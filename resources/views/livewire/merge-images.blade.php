@if($mergedImageData)
    <img src="{{ $mergedImageData }}" alt="Merged Image" style="border: 2px solid #000; width: 170px; height: 50px;">
@else
    <p>Image not found.</p>
@endif