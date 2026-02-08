<x-layout bodyClass="bg-light">
    <div class="container py-5">
        <h2>Test @push/@stack Directives</h2>
        <p>Current time: <span id="test-time">loading...</span></p>
        <div id="test-box" style="width: 200px; height: 200px; border: 2px solid blue;">
            Test Box (should turn red if CSS loads)
        </div>
    </div>
</x-layout>

@push('css')
    <style>
        #test-box {
            background-color: red !important;
        }
    </style>
@endpush

@push('js')
    <script>
        console.log('✅ @push(js) is working! This script loaded.');
        document.getElementById('test-time').innerText = new Date().toLocaleTimeString();
    </script>
@endpush
