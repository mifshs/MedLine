@session('success')
    <div id="alert-success" class="flex items-center p-4 mb-4 text-green-800 rounded-lg bg-green-50 border border-green-300" role="alert">
        <div class="ms-3 text-sm font-medium">{{ $value }}</div>
        <button type="button" class="ms-auto -mx-1.5 -my-1.5 bg-green-50 text-green-500 rounded-lg p-1.5 hover:bg-green-200 inline-flex items-center h-8 w-8" data-dismiss-target="#alert-success" aria-label="Close">X</button>
    </div>
@endsession

@session('error')
    <div id="alert-error" class="flex items-center p-4 mb-4 text-red-800 rounded-lg bg-green-50 border border-red-300" role="alert">
        <div class="ms-3 text-sm font-medium">{{ $value }}</div>
        <button type="button" class="ms-auto -mx-1.5 -my-1.5 bg-red-50 text-red-500 rounded-lg p-1.5 hover:bg-red-200 inline-flex items-center h-8 w-8" data-dismiss-target="#alert-error" aria-label="Close">X</button>
    </div>
@endsession

@session('info')
    <div id="alert-info" class="flex items-center p-4 mb-4 text-blue-800 rounded-lg bg-blue-50 border border-blue-300" role="alert">
        <div class="ms-3 text-sm font-medium">{{ $value }}</div>
        <button type="button" class="ms-auto -mx-1.5 -my-1.5 bg-blue-50 text-blue-500 rounded-lg p-1.5 hover:bg-blue-200 inline-flex items-center h-8 w-8" data-dismiss-target="#alert-info" aria-label="Close">X</button>
    </div>
@endsession