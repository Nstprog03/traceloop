<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Intervention\Image\Facades\Image;

class MergeImages extends Component
{
    public $inputString;
    public $mergedImageData;

    public function mount($inputString)
    {
        $this->inputString = $inputString;
        $this->mergeImages();
    }

    public function mergeImages()
    {
        $numbers = str_split(preg_replace('/[^0-9]/', '', $this->inputString)); // Extract digits
        $numbers = array_slice($numbers, 0, 6); // Get first 6 digits

        if (count($numbers) < 6) {
            $this->mergedImageData = null;
            return;
        }

        $imagePaths = array_map(fn($num) => public_path("assets/image/{$num}.png"), $numbers);

        $finalWidth = 600;
        $finalHeight = 180;
        $singleWidth = $finalWidth / count($numbers);
        $singleHeight = $finalHeight;

        $mergedImage = Image::canvas($finalWidth, $finalHeight, '#ffffff');

        foreach ($imagePaths as $index => $path) {
            if (file_exists($path)) {
                $img = Image::make($path)->resize($singleWidth, $singleHeight);
                $mergedImage->insert($img, 'top-left', $index * $singleWidth, 0);
            }
        }

        $this->mergedImageData = 'data:image/png;base64,' . base64_encode($mergedImage->encode('png'));
    }

    public function render()
    {
        return view('livewire.merge-images');
    }
}