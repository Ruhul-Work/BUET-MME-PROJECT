<?php

namespace App\Http\Controllers\frontend;
use App\Http\Controllers\Controller;

use App\Models\Course;
use App\Models\Faculty;
use App\Models\FacultyDesignation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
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
    ->get();


            // Designations with up to 10 latest faculties each
            // Controller
           $designations = FacultyDesignation::where('designation_name', '!=', 'Head of the Department')
            ->with(['faculties' => function ($q) {
                $q->latest()->take(10);
            }])
            ->get();


            return view('frontend.modules.people.faculty', compact('headOfDept', 'allFaculties', 'designations'));
        }


        public function facultyDetails($encryptedId)
        {
            $id = Crypt::decrypt($encryptedId);   // decrypt মূল id বের করা
            $faculty = Faculty::with('designation', 'courses')->findOrFail($id);

            return view('frontend.modules.people.faculty_details', compact('faculty'));
        }


            public function RoleResponse()
            {
                return view('frontend.modules.people.role');
            }

            public function staff()
            {

                $staffs = Staff::all();
                return view('frontend.modules.people.staff_list', compact('staffs'));
            }


}
