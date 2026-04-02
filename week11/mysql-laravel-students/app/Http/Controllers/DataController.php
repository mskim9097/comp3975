<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Student;

class DataController extends Controller
{
    public function raw() 
    {
        $students = DB::select('SELECT * FROM students WHERE lastName LIKE "M%" ORDER BY firstName');
        dd($students);
    }

    public function qbuilder() 
    {
        $students = DB::table('students')
            ->select(['FirstName','LastName','School'])
            ->whereNotNull('School')
            ->orderBy('FirstName')
            ->get();

        dd($students);
    }

    public function elo() 
    {
        // $students = Student::all();
        DB::enableQueryLog();

        $students = Student::select(['FirstName', 'LastName', 'School'])
            ->whereNotNull('School')
            ->where('FirstName', 'LIKE', 'A%')
            ->orderBy('FirstName')
            ->get();
            
        // dd(DB::getQueryLog());

        // $students = Student::select(['FirstName','LastName','School'])
        //     ->whereNotNull('School')
        //     ->where('FirstName', 'like', 'A%')
        //     ->orderBy('FirstName')
        //     ->get();

        // dd($students);
        foreach($students as $item) {
            echo $item->FirstName . ' ' . $item->LastName . "<br />";
        }

        echo "<pre>";
        print_r(DB::getQueryLog());
        echo "</pre>";

    }
}
