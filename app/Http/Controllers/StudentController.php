<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    /**
     * Show all students or a single student by optional id.
     *
     * URL:
     *  /student        -> list all
     *  /student/{id}   -> single student
     */
    public function index($id = null)
    {
        if ($id) {
            $student = Student::find($id);
            if (! $student) {
                abort(404, 'Student not found.');
            }
            // return a single-student view
            return view('students.show', ['student' => $student]);
        }

        // no id: return all students
        $students = Student::orderBy('id')->get();
        return view('students.index', ['students' => $students]);
    }
}
