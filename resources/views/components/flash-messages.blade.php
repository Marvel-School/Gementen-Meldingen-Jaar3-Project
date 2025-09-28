{{-- Flash Messages Component using Notyf Toasts --}}
<div class="flash-messages-container" style="display: none;">
    @if(session('success'))
        <div 
            data-alert="true"
            data-variant="success"
            data-auto-hide-delay="4000"
        >
            {{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
        <div 
            data-alert="true"
            data-variant="error"
            data-auto-hide-delay="6000"
        >
            {{ session('error') }}
        </div>
    @endif
    
    @if(session('warning'))
        <div 
            data-alert="true"
            data-variant="warning"
            data-auto-hide-delay="5000"
        >
            {{ session('warning') }}
        </div>
    @endif
    
    @if(session('info'))
        <div 
            data-alert="true"
            data-variant="info"
            data-auto-hide-delay="4000"
        >
            {{ session('info') }}
        </div>
    @endif
    
    {{-- Display validation errors if any --}}
    @if($errors->any())
        <div 
            data-alert="true"
            data-variant="error"
            data-auto-hide-delay="8000"
        >
            Er zijn fouten opgetreden:
            @foreach($errors->all() as $error)
                {{ $error }}@if(!$loop->last), @endif
            @endforeach
        </div>
    @endif
</div>