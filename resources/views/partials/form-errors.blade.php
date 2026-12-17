{{-- One place that puts a failed submit on screen. Livewire collects both
     validation failures and addError() messages in the same bag, so any form
     that can fail includes this instead of rendering nothing. --}}
@if ($errors->any())
    <div class="form-errors" role="alert" aria-live="assertive">
        @foreach ($errors->all() as $message)
            <p class="form-errors__item">{{ $message }}</p>
        @endforeach
    </div>
@endif
