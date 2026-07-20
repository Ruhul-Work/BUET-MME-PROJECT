<?php
namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Faculty;
use App\Models\FacultyDesignation;
use App\Models\Staff;
use Illuminate\Support\Facades\Crypt;

class AllFacultyController extends Controller
{

    public function faculty()
    {
        // Head of Dept (eager-load designation)
        $headOfDept = Faculty::whereHas('designation', function ($q) {
            $q->where('designation_name', 'Head of the Department');
        })->with('designation')->first();

        // All faculties with their designation (avoid N+1)
        $allFaculties = Faculty::with('designation')
            ->whereHas('designation', function ($q) {
                $q->where('designation_name', '!=', 'Head of the Department');
            })
            ->orderBy('sort_order', 'asc')
            ->get();

        // Designations with up to 10 latest faculties each
        // Controller
        $designations = FacultyDesignation::where('designation_name', '!=', 'Head of the Department')
            ->with(['faculties' => function ($q) {
                $q->orderBy('sort_order', 'asc')->take(10);
            }])
            ->get();

        return view('frontend.modules.people.faculty', compact('headOfDept', 'allFaculties', 'designations'));
    }

    public function facultyDetails($encryptedId)
    {
        $id      = Crypt::decrypt($encryptedId); // decrypt মূল id বের করা
        $faculty = Faculty::with('designation', 'courses')->findOrFail($id);

        return view('frontend.modules.people.faculty_details', compact('faculty'));
    }

    public function RoleResponse()
    {
        return view('frontend.modules.people.role');
    }

    public function staff()
    {
        // Backward-compatible route; keep it as "all staff/officers" redirect.
        return redirect()->route('people.support_officers');
    }

    public function supportOfficers()
    {
        $staffs = Staff::query()
            ->where('type', 'officer')
            ->orderBy('id', 'desc')
            ->get();

        $pageTitle = 'Support Officers';
        return view('frontend.modules.people.staff_list', compact('staffs', 'pageTitle'));
    }

    public function supportStaff()
    {
        $staffs = Staff::query()
            ->where('type', 'staff')
            ->orderBy('id', 'desc')
            ->get();

        $pageTitle = 'Support Staff';
        return view('frontend.modules.people.staff_list', compact('staffs', 'pageTitle'));
    }

}
