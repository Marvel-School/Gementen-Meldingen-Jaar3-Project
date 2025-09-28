@extends('layouts.app')

@section('title', 'Input Component Laravel Integration Demo')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900 sm:text-4xl">
                Input Component Laravel Integration
            </h1>
            <p class="mt-4 text-lg text-gray-600">
                Demonstration of shadcn/ui Input component integrated with Laravel validation.
            </p>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Contact Form</h2>
            
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-md">
                    <div class="flex">
                        <svg class="w-5 h-5 text-green-400 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <p class="text-green-700">{{ session('success') }}</p>
                    </div>
                </div>
            @endif
            
            <form action="{{ route('input-demo.submit') }}" method="POST" class="space-y-6">
                @csrf
                
                <!-- Name Input using shadcn/ui component -->
                <x-ui.input 
                    type="text"
                    name="name"
                    label="Full Name"
                    placeholder="Enter your full name"
                    description="This will be used to address you in our response"
                    :value="old('name')"
                    :error="$errors->first('name')"
                    required
                />
                
                <!-- Email Input using shadcn/ui component -->
                <x-ui.input 
                    type="email"
                    name="email"
                    label="Email Address"
                    placeholder="you@example.com"
                    description="We'll never share your email with anyone else"
                    :value="old('email')"
                    :error="$errors->first('email')"
                    required
                />
                
                <!-- Phone Input using shadcn/ui component -->
                <x-ui.input 
                    type="tel"
                    name="phone"
                    label="Phone Number"
                    placeholder="+31 6 12345678"
                    description="Include country code (optional)"
                    :value="old('phone')"
                    :error="$errors->first('phone')"
                />
                
                <!-- Age Input using shadcn/ui component -->
                <x-ui.input 
                    type="number"
                    name="age"
                    label="Age"
                    placeholder="25"
                    description="Must be 18 or older"
                    min="18"
                    max="120"
                    :value="old('age')"
                    :error="$errors->first('age')"
                />
                
                <!-- Message Textarea (traditional for comparison) -->
                <div class="space-y-2">
                    <label for="message" class="text-sm font-medium leading-none">
                        Message <span class="text-destructive ml-1">*</span>
                    </label>
                    <textarea 
                        id="message" 
                        name="message" 
                        rows="4" 
                        maxlength="500"
                        class="flex min-h-[80px] w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 @error('message') border-destructive focus-visible:ring-destructive @enderror"
                        placeholder="Tell us what you think about the shadcn/ui Input component..."
                        required>{{ old('message') }}</textarea>
                    @error('message')
                        <p class="text-sm text-destructive">{{ $message }}</p>
                    @enderror
                    <p class="text-sm text-muted-foreground">Maximum 500 characters</p>
                </div>
                
                <div class="flex justify-end space-x-4">
                    <x-ui.button variant="outline" type="button" onclick="window.history.back()">
                        Cancel
                    </x-ui.button>
                    <x-ui.button type="submit">
                        Submit Form
                    </x-ui.button>
                </div>
            </form>
        </div>

        <!-- Enhanced Input Demo -->
        <div class="bg-white rounded-lg shadow-sm p-6 mt-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Enhanced Input Demo</h2>
            <p class="text-gray-600 mb-4">
                These inputs demonstrate JavaScript enhancement with real-time validation.
            </p>
            
            <div class="space-y-4">
                <input 
                    data-input
                    type="email"
                    data-label="Enhanced Email"
                    data-description="Real-time email validation"
                    placeholder="test@example.com"
                    class="w-full"
                />
                
                <input 
                    data-input
                    type="tel"
                    data-label="Enhanced Phone"
                    data-description="Real-time phone validation"
                    placeholder="+31 6 12345678"
                    class="w-full"
                />
                
                <input 
                    data-input
                    type="number"
                    data-label="Enhanced Number"
                    data-description="Number between 1 and 100"
                    min="1"
                    max="100"
                    placeholder="50"
                    class="w-full"
                />
            </div>
        </div>
    </div>
</div>

<script type="module">
    // Demonstrate programmatic usage
    import { Input } from '/resources/js/components/ui/input.js';
    
    // Create a programmatic input
    const programmaticInput = new Input({
        type: 'text',
        label: 'Programmatically Created Input',
        placeholder: 'This was created with JavaScript',
        description: 'Demonstrates the JavaScript API',
        required: true,
        onChange: (value) => console.log('Value changed:', value),
        onValidate: (state) => console.log('Validation state:', state)
    });
    
    // Add it to the enhanced demo section
    const enhancedDemo = document.querySelector('.bg-white.rounded-lg.shadow-sm.p-6.mt-8 .space-y-4');
    if (enhancedDemo) {
        enhancedDemo.appendChild(programmaticInput.container);
    }
</script>
@endsection