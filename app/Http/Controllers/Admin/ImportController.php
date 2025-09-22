<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Bus;
use App\Jobs\ImportProductsChunk;

class ImportController extends Controller
{
    public function show()
    { 
        return view('admin.import.show'); 
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt'
        ]);

        $path = $request->file('file')->getRealPath();
        $file = fopen($path, 'r');

        $header = fgetcsv($file); // read header row

        $batch = Bus::batch([])->dispatch(); // create empty batch

        while (($data = fgetcsv($file, 1000, ',')) !== false) {
            // map CSV row to associative array
            $row = array_combine($header, $data);
            // dispatch each row as a job (can also batch chunks if big file)
            $batch->add(new ImportProductsChunk([$row]));
        }

        fclose($file);

        return back()->with('success', 'File uploaded, import started.');
    }

    public function status($batchId)
    {
        $batch = Bus::findBatch($batchId);
        return response()->json($batch ? $batch->toArray() : null);
    }

    public function downloadSample()
    {
        $file = public_path('import/products_sample_main_import.csv');

        if (file_exists($file)) {
            return response()->download($file, 'products_sample_main_import.csv', [
                'Content-Type' => 'text/csv',
            ]);
        }

        return redirect()->back()->with('error', 'Sample file not found!');
    }
}
