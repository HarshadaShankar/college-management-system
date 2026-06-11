<?php

namespace App\Http\Controllers;

use App\Models\Designation;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use Throwable;

class DesignationController extends Controller
{
    public function index()
    {
        $designations = Designation::latest()->get();
        return view('management.designations.index', compact('designations'));
    }

    public function store(Request $request)
    {
        try {

            $request->validate([
                'designation_name' => 'required'
            ]);

            Designation::create([
                'designation_name' => $request->designation_name
            ]);

            return redirect('/designations')
                ->with('success', 'Designation Added Successfully');

        } catch (Throwable $e) {

            \Log::error($e->getMessage());

            return redirect('/designations')
                ->with('error', 'Something went wrong');
        }
    }

    public function destroy($designationId)
    {
        try {

            $designation = Designation::findOrFail($designationId);

            $designation->delete();

        } catch (Throwable $e) {

            \Log::error($e->getMessage());

            return redirect('/designations')->with(['error' => "Something went wrong"]);

        }

        return redirect('/designations')->with('delete', 'Designation Deleted Successfully');

    }
}
