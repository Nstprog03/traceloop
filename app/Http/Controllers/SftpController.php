<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Manifestresultssftp;
use phpseclib3\Net\SFTP;

class SftpController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function manifest_results_sftp_list(Request $request)
    {
        $manifestresultssftpdatas = Manifestresultssftp::select('*')
                ->orderBy('id','desc')
                ->get();
        return view('sftp.manifest_results_sftp_list',compact('manifestresultssftpdatas'));
    }

    public function addmanifest_results_sftp()
    {
        return view('sftp.manifest_results_sftp');
    }

    public function uploadmanifest_results_sftp(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:txt,csv|max:2048', // Adjust file size limit as needed
        ]);

        // Read the uploaded file
        $file = $request->file('file');
        $contents = file($file->getRealPath());

        // Process each line of the file
        foreach ($contents as $line) {
            // Split the line by comma
            $data = explode(',', $line);

            // Store the data in the database
            Manifestresultssftp::create([
                'file_name' => $file->getClientOriginalName(),
                'file_id' => (int) $data[0],
                'manifest_id' => $data[1],
                'blank_one' => $data[2],
                'test_type' => $data[3],
                'test_result' => (int) $data[4],
            ]);
        }

        // Optionally, you can provide a success message or redirect the user
        return redirect()->back()->with('success', 'File uploaded and data stored successfully.');   
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function connectSFTP($host, $username, $password)
    {
        // SFTP connection details
        $port = 22;

        // Initialize the SFTP connection
        $sftp = new SFTP($host, $port);

        if (!$sftp->login($username, $password)) {
            // Handle login failure
            return response()->json(['error' => 'Could not authenticate to SFTP server'], 500);
        }

        return $sftp;
    }

    public function uploadSampleFiles($host, $username, $password, $text, $directory, $name)
    {
        // Connect to SFTP
        $sftp = $this->connectSFTP($host, $username, $password);
        if ($sftp instanceof JsonResponse) {
            // If the connection failed, return the error response
            return $sftp;
        }

        // Generate a unique file name
        $file_name = $name . '.txt';

        // Create a temporary file with the provided text content
        $local_file = sys_get_temp_dir() . '/' . $file_name;
        file_put_contents($local_file, $text);

        // Upload the file to the specified directory on the SFTP server
        $remote_file = rtrim($directory, '/') . '/' . $file_name;
        if (!$sftp->put($remote_file, $local_file, SFTP::SOURCE_LOCAL_FILE)) {
            // Handle upload failure
            return response()->json(['error' => 'Could not upload the file to the SFTP server'], 500);
        }

        // Return success response
        return response()->json(['success' => 'File uploaded successfully'], 200);
    }
}
