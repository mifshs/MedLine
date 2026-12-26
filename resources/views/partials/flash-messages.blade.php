@session('success')
    <flux:callout variant="success" icon="check-circle" :text="$value" class="mb-4" />
@endsession

@session('error')
    <flux:callout variant="danger" icon="exclamation-triangle" :text="$value" class="mb-4" />
@endsession

@session('info')
    <flux:callout color="blue" icon="information-circle" :text="$value" class="mb-4" />
@endsession
