<?php

namespace App\Http\Controllers;

use Spatie\PdfToText\Pdf;
use App\Models\Forms;
use App\Repositories\FormsRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;

require_once base_path('vendor/pdfcrowd/pdfcrowd/pdfcrowd.php');

class PdfConverterController extends Controller
{
    /** @var FormsRepository */
    private $formsRepository;

    public function __construct(FormsRepository $formsRepo)
    {
        $this->formsRepository = $formsRepo;
    }

    public function convert()
    {
        return view('PdfConvert.index');
    }

    public function convertPDF(Request $request)
    {
        $request->validate([
            'files' => 'required|array',
            'files.*' => 'required|file|mimes:pdf',
        ]);

        $convertedFiles = [];
        $input = [];

        foreach ($request->file('files') as $pdfFile) {
            if ($pdfFile) {
                // Generate a unique file name for the HTML output
                $fileName = str_replace('.pdf', '', $pdfFile->getClientOriginalName());
                $htmlFileName = $fileName . '.html';
                // $htmlFileName = uniqid('converted_') . '.html';
    
                // Define the paths for the PDF and HTML files
                $pdfPath = $pdfFile->storeAs('pdfs', $pdfFile->getClientOriginalName());
                $htmlPath = storage_path('public/html/' . $htmlFileName);

                // Check if the HTML file already exists; if it does, skip conversion
                if (file_exists($htmlPath)) {
                    continue; // Skip this file and move to the next
                }
    
                // Initialize the Pdfcrowd client with your credentials
                $pdfcrowd = new \Pdfcrowd\PdfToHtmlClient("demo", "ce544b6ea52a5621fb9d55f8b542d14d");
    
                // Convert PDF to HTML
                $htmlContent = $pdfcrowd->convertFile($pdfFile);

                // Create the forms using the HTML content
                // $input['status'] = '1';
                // $input['form_id'] = $fileName;
                // $input['form_name'] = $fileName;
                // $input['qr_code'] = $input['form_id'].'.svg';
                // $input['form_data'] = $htmlContent;
            
                // $this->formsRepository->store($input);
  
                // Save the HTML content to a file
                file_put_contents($htmlPath, $htmlContent);

                // Check if the conversion was successful and store the filename
                if (file_exists($htmlPath)) {
                    $convertedFiles[] = $htmlFileName;
                }
            }
        }
    
        // if (!empty($convertedFiles)) {
        //     // Provide links to download the converted HTML files
        //     $downloadLinks = [];
        //     foreach ($convertedFiles as $htmlFileName) {
        //         $downloadLinks[] = "<a href='" . asset('storage/html/' . $htmlFileName) . "'>Download $htmlFileName</a>";
        //     }
    
        //     return "PDFs converted to HTML:<br>" . implode("<br>", $downloadLinks);
        // }
    
        return "PDF conversion failed for all files.";
    }

    public function convertPDF1(Request $request)
    {
        // $request->validate([
        //     'files' => 'required|file|mimes:pdf',
        // ]);

        $pdfFile = $request->file('files');

        if ($pdfFile) {
            // Generate a unique file name for the HTML output
            $htmlFileName = uniqid('converted_') . '.html';

            // Define the paths for the PDF and HTML files
            $pdfPath = $pdfFile->storeAs('pdfs', $pdfFile->getClientOriginalName());
            $htmlPath = storage_path('public/html/' . $htmlFileName);

            // Convert PDF to HTML using pdf2htmlEX
            $command = "pdf2htmlEX --embed-image 0 '$pdfPath' '$htmlPath'";
            exec($command);

            // Check if the conversion was successful
            if (file_exists($htmlPath)) {
                return "PDF converted to HTML. <a href='" . asset('storage/html/' . $htmlFileName) . "'>Download HTML</a>";
            }
        }

        return "PDF conversion failed.";
    }

    public function convertPDF2(Request $request)
    {
        $request->validate([
            'files' => 'required|file|mimes:pdf',
        ]);

        $pdfFile = $request->file('files');

        if ($pdfFile) {
            // $pdf = new Pdf();
            // $pdf->setPdf($pdfFile);
            // $pdf->setEncoding('UTF-8');
            // $text = $pdf->text();
            // $htmlContent = '<html><head></head><body>' . htmlspecialchars($text) . '</body></html>';

            $htmlFileName = uniqid('converted_') . '.html';
            $htmlPath = storage_path('public/html/' . $htmlFileName);

            exec("pdftohtml -c -noframes -i -s '$pdfFile' '$htmlPath'");

        }

        // return "PDF conversion failed.";
    }

    public function convertPDF3(Request $request)
    {
        $request->validate([
            'files' => 'required|file|mimes:pdf',
        ]);

        $pdfFile = $request->file('files');

        if ($pdfFile) {
            $pdfText = (new Pdf())->setPdf($pdfFile)->text();
            
            $phpWord = new PhpWord();
            $section = $phpWord->addSection();
            $section->addText($pdfText);

            $docxPath = storage_path('public/output.docx');
            $phpWord->save($docxPath, 'Word2007');
            dd($docxPath);
            return $docxPath;
        }
    }

    public function convertPDF4(Request $request)
    {
        $pdfFile = $request->file('files');
        $endpoint = "https://sandbox.zamzar.com/v1/jobs";
        $apiKey = "GiVUYsF4A8ssq93FR48H";
        // $sourceFile = "https://s3.amazonaws.com/zamzar-samples/sample.pdf";
        $targetFormat = "HTML";

        $postData = array(
        "source_file" => $pdfFile,
        "target_format" => $targetFormat
        );

        $ch = curl_init(); // Init curl
        curl_setopt($ch, CURLOPT_URL, $endpoint); // API endpoint
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Return response as a string
        curl_setopt($ch, CURLOPT_USERPWD, $apiKey . ":"); // Set the API key as the basic auth username
        $body = curl_exec($ch);
        curl_close($ch);

        $response = json_decode($body, true);

        echo "Response:\n---------\n";
        print_r($response);
    }
}