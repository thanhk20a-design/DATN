<?php

namespace App\Http\Controllers;

use App\Models\Tuition;
use Illuminate\Support\Facades\Auth;

class DebugController extends Controller
{
    public function checkTuitions()
    {
        $tuitions = Tuition::with('classroom')->get();
        
        echo "<h2>All Tuitions</h2>";
        echo "<p>Total: " . $tuitions->count() . "</p>";
        echo "<table border='1'>";
        echo "<tr><th>ID</th><th>Student ID</th><th>Class ID</th><th>Class Name</th><th>Amount</th><th>Status</th></tr>";
        
        foreach ($tuitions as $t) {
            echo "<tr>";
            echo "<td>" . $t->id . "</td>";
            echo "<td>" . $t->student_id . "</td>";
            echo "<td>" . $t->class_id . "</td>";
            echo "<td>" . $t->classroom->name . "</td>";
            echo "<td>" . $t->amount . "</td>";
            echo "<td>" . $t->status . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        // Check grouped
        echo "<h2>Grouped by Student + Class</h2>";
        $grouped = $tuitions->groupBy(function($t) {
            return $t->student_id . '-' . $t->class_id;
        });
        
        foreach ($grouped as $key => $items) {
            echo "<p><strong>Group $key: " . $items->count() . " items</strong></p>";
        }
        
        die();
    }
}
