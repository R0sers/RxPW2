<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Car;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class CarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cars = DB::table('car')->get(); // ambil data dari tabel car
         return view('car.index', compact('cars'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('car.create-car');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
          $validated = request()->validate([
            'merk' => 'required|max:255',
            'model' => 'required|max:255',
            'color' => 'required|max:255',
            'year' => 'required|integer|digits:4|min:1900|max:' . date('Y'),
            'picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
  
        ]);

        if ($request->hasFile('picture')) {
            $path = $request->file('picture')->storeAs(
            'pictures', 
            'car_' . time() . '.' . $request->file('picture')->extension(), 
            'public'
        );
            $validated['picture'] = basename($path);
        }
        

       Car::create($validated);
        return redirect()->route('cars.index')->with('success', 'Mobil berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
         $data['car'] = Car::find($id);
         return view('car.edit-car', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
          $car = Car::find($id);

        $validated = $request->validate([
            'merk' => 'required|max:255',
            'model' => 'required|max:255',
            'color' => 'required|max:255',
            'year' => 'required|integer|digits:4|min:1900|max:' . date('Y'),
            'picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('picture')) {
            $path = $request->file('picture')->storeAs(
                'pictures',
                'car_' . time() . '.' . $request->file('picture')->extension(),
                'public'
            );
            $validated['picture'] = basename($path);
        }

        $car->update($validated);

        return redirect()->route('cars.index')->with('success', 'Mobil berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $car = Car::find($id);
        $car->delete();

        return redirect()->route('cars.index')
        ->with('success', 'Mobil berhasil dihapus!');
    }

     public function print(){
        $cars = Car::all();
        $pdf = Pdf::loadView('car.print-car', ['cars' => $cars]);
        return $pdf->stream('cetakmobil.pdf');
    }

}
