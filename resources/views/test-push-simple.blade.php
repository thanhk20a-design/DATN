<x-layout bodyClass="bg-light">
    <div class="container py-5">
        <h2>@push/@stack Test</h2>
        <p id="test-result">Test pending...</p>
        <div id="test-box" style="border: 2px solid blue; padding: 20px; margin: 20px 0;">
            Test Box (should be RED if CSS works)
        </div>
    </div>
</x-layout>

@push('css')
    <style>
        #test-box {
            background-color: red !important;
            border-color: green !important;
        }
    </style>
@endpush

@push('js')
    <script>
        console.log('✅✅✅ @push(js) WORKS!');
        document.getElementById('test-result').innerText = '✅ @push/@stack working! (see red box)';
    </script>
@endpush
