<?php

namespace App\Http\Controllers;

use App\Models\Designation;
use App\Models\Staff;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;
use App\Models\Permission;
use App\Models\Module;
use Illuminate\Support\Facades\Auth;


class DesignationController extends Controller
{
    public function index()
    {
        if (!hasPermission('DESG', 'read')) {
            abort(403, 'Unauthorized');
        }

        $designations = Designation::latest()->get();

        return view('management.designations.index', compact('designations'));
    }

    public function store(Request $request)
    {

        if (!hasPermission('DESG', 'write')) {
            abort(403);
        }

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

            Log::error($e->getMessage());

            return back()->with('error', 'Something went wrong');
        }
    }

    public function edit($id)
    {
        if (!hasPermission('DESG', 'update')) {
            abort(403);
        }
        $designation = Designation::findOrFail($id);

        return view('management.designations.edit', compact('designation'));
    }

    public function update(Request $request, $id)
    {
        if (!hasPermission('DESG', 'update')) {
            abort(403);
        }

        $request->validate([
            'designation_name' => 'required'
        ]);

        $designation = Designation::findOrFail($id);

        $designation->update([
            'designation_name' => $request->designation_name
        ]);

        return redirect('/designations')
            ->with('success', 'Designation Updated Successfully');
    }

    public function destroy($designationId)
    {
        if (!hasPermission('DESG', 'delete')) {
            abort(403);
        }

        try {

            $designation = Designation::findOrFail($designationId);

            $staff = Staff::where('designation_id', $designationId)->first();

            if ($staff) {
                return redirect('/designations')->with(
                    'error',
                    $staff->name . ' is ' . $designation->designation_name . '. Change the staff designation first, then delete this designation.'
                );
            }

            $designation->delete();
        } catch (Throwable $e) {

            Log::error($e->getMessage());

            return redirect('/designations')->with(['error' => "Something went wrong"]);
        }

        return redirect('/designations')->with('delete', 'Designation Deleted Successfully');
    }

}
