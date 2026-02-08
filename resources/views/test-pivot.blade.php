@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1>Test Pivot Table Attachment</h1>
    
    <div class="card mb-3">
        <div class="card-header">Student 8: Trần tú</div>
        <div class="card-body">
            <p>Primary class_id: <strong id="primary-class">Loading...</strong></p>
            <p>Pivot table classes:</p>
            <ul id="pivot-list">
                <li>Loading...</li>
            </ul>
            <p>Total classes: <strong id="total-classes">0</strong></p>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">Test Profile Page</div>
        <div class="card-body">
            <button class="btn btn-primary" onclick="testProfilePage()">Test Profile Controller Logic</button>
            <div id="profile-result" class="mt-2"></div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">Test Schedule Page</div>
        <div class="card-body">
            <button class="btn btn-primary" onclick="testSchedulePage()">Test Schedule Controller Logic</button>
            <div id="schedule-result" class="mt-2"></div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">Test Tuition Page</div>
        <div class="card-body">
            <button class="btn btn-primary" onclick="testTuitionPage()">Test Tuition Controller Logic</button>
            <div id="tuition-result" class="mt-2"></div>
        </div>
    </div>
</div>

<script>
function loadData() {
    fetch('/api/test-student-8')
        .then(r => r.json())
        .then(data => {
            document.getElementById('primary-class').textContent = data.primary_class_id || 'NULL';
            const pivotHtml = data.pivot_classes.map(c => 
                `<li>Class ${c.id}: ${c.name}</li>`
            ).join('');
            document.getElementById('pivot-list').innerHTML = pivotHtml || '<li>None</li>';
            document.getElementById('total-classes').textContent = data.total_classes;
        });
}

function testProfilePage() {
    fetch('/api/test-profile-page')
        .then(r => r.json())
        .then(data => {
            const html = `<p>Classes shown: <strong>${data.classes_count}</strong></p>
                         <ul>${data.classes.map(c => `<li>ID: ${c.id}, Name: ${c.name}</li>`).join('')}</ul>`;
            document.getElementById('profile-result').innerHTML = html;
        });
}

function testSchedulePage() {
    fetch('/api/test-schedule-page')
        .then(r => r.json())
        .then(data => {
            const html = `<p>Class IDs: <strong>${JSON.stringify(data.class_ids)}</strong></p>
                         <p>Schedules found: <strong>${data.schedules_count}</strong></p>`;
            document.getElementById('schedule-result').innerHTML = html;
        });
}

function testTuitionPage() {
    fetch('/api/test-tuition-page')
        .then(r => r.json())
        .then(data => {
            const html = `<p>Tuitions found: <strong>${data.tuitions_count}</strong></p>
                         <ul>${data.tuitions.map(t => `<li>Class ${t.class_id}: ${t.amount}₫ - ${t.status}</li>`).join('')}</ul>`;
            document.getElementById('tuition-result').innerHTML = html;
        });
}

// Load initial data
loadData();
</script>
@endsection
