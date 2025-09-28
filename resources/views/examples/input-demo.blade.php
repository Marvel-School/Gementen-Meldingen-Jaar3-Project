@extends('layouts.app')

@section('title', 'Input Component Demo')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900 sm:text-4xl">
                Input Component Demo
            </h1>
            <p class="mt-4 text-lg text-gray-600">
                Demonstration of the shadcn/ui Input component with various configurations and validation states.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Basic Inputs -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Basic Inputs</h2>
                
                <div class="space-y-4">
                    <!-- Text Input -->
                    <x-ui.input 
                        type="text"
                        label="Full Name"
                        placeholder="Enter your full name"
                        description="This will be displayed on your profile"
                        required
                    />
                    
                    <!-- Email Input -->
                    <x-ui.input 
                        type="email"
                        label="Email Address"
                        placeholder="you@example.com"
                        required
                    />
                    
                    <!-- Password Input -->
                    <x-ui.input 
                        type="password"
                        label="Password"
                        placeholder="Enter a secure password"
                        description="Must be at least 8 characters long"
                        required
                    />
                    
                    <!-- Number Input -->
                    <x-ui.input 
                        type="number"
                        label="Age"
                        placeholder="25"
                        min="18"
                        max="120"
                    />
                    
                    <!-- Phone Input -->
                    <x-ui.input 
                        type="tel"
                        label="Phone Number"
                        placeholder="(555) 123-4567"
                        description="Include area code"
                    />
                </div>
            </div>

            <!-- Validation States -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Validation States</h2>
                
                <div class="space-y-4">
                    <!-- Input with Error -->
                    <x-ui.input 
                        type="email"
                        label="Email with Error"
                        value="invalid-email"
                        error="Please enter a valid email address"
                    />
                    
                    <!-- Required Field -->
                    <x-ui.input 
                        type="text"
                        label="Required Field"
                        placeholder="This field is required"
                        required
                    />
                    
                    <!-- Disabled Input -->
                    <x-ui.input 
                        type="text"
                        label="Disabled Input"
                        value="This field is disabled"
                        disabled
                    />
                    
                    <!-- Readonly Input -->
                    <x-ui.input 
                        type="text"
                        label="Readonly Input"
                        value="This field is readonly"
                        readonly
                    />
                    
                    <!-- Input with Length Constraints -->
                    <x-ui.input 
                        type="text"
                        label="Username"
                        placeholder="3-20 characters"
                        description="Must be between 3 and 20 characters"
                        minlength="3"
                        maxlength="20"
                        required
                    />
                </div>
            </div>

            <!-- Form Integration -->
            <div class="bg-white rounded-lg shadow-sm p-6 lg:col-span-2">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Form Integration</h2>
                
                <form action="#" method="POST" class="space-y-6">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <x-ui.input 
                            type="text"
                            name="first_name"
                            label="First Name"
                            placeholder="John"
                            required
                        />
                        
                        <x-ui.input 
                            type="text"
                            name="last_name"
                            label="Last Name"
                            placeholder="Doe"
                            required
                        />
                    </div>
                    
                    <x-ui.input 
                        type="email"
                        name="email"
                        label="Email Address"
                        placeholder="john.doe@example.com"
                        description="We'll never share your email with anyone else"
                        required
                    />
                    
                    <x-ui.input 
                        type="tel"
                        name="phone"
                        label="Phone Number"
                        placeholder="+1 (555) 123-4567"
                    />
                    
                    <x-ui.input 
                        type="text"
                        name="company"
                        label="Company"
                        placeholder="Acme Corporation"
                    />
                    
                    <div class="flex justify-end">
                        <x-ui.button type="submit">
                            Submit Form
                        </x-ui.button>
                    </div>
                </form>
            </div>

            <!-- JavaScript Enhancement Demo -->
            <div class="bg-white rounded-lg shadow-sm p-6 lg:col-span-2">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">JavaScript Enhancement</h2>
                <p class="text-gray-600 mb-4">
                    These inputs demonstrate enhanced JavaScript functionality including real-time validation and custom callbacks.
                </p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <input 
                            data-input
                            type="email"
                            data-label="Enhanced Email"
                            data-description="Real-time validation"
                            placeholder="test@example.com"
                            class="w-full"
                        />
                    </div>
                    
                    <div>
                        <input 
                            data-input
                            type="text"
                            data-label="Character Counter"
                            data-description="Watch the character count"
                            maxlength="50"
                            placeholder="Type something..."
                            class="w-full"
                        />
                    </div>
                </div>
                
                <div class="mt-6">
                    <button id="validate-all" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                        Validate All Fields
                    </button>
                    <button id="clear-all" class="ml-2 bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700">
                        Clear All Fields
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="module">
    import { Input } from '/resources/js/components/ui/input.js';
    
    // Create programmatic inputs
    const programmaticContainer = document.createElement('div');
    programmaticContainer.className = 'bg-white rounded-lg shadow-sm p-6 mt-8';
    programmaticContainer.innerHTML = '<h2 class="text-xl font-semibold text-gray-900 mb-4">Programmatically Created Inputs</h2>';
    
    // Create inputs with JavaScript
    const emailInput = new Input({
        type: 'email',
        label: 'Programmatic Email',
        placeholder: 'created@withjs.com',
        description: 'This input was created with JavaScript',
        required: true,
        onChange: (value) => console.log('Email changed:', value),
        onValidate: (state) => console.log('Email validation:', state)
    });
    
    const passwordInput = new Input({
        type: 'password',
        label: 'Programmatic Password',
        placeholder: 'Enter password',
        minlength: 8,
        required: true,
        onInput: (value) => {
            const strength = value.length < 8 ? 'Weak' : value.length < 12 ? 'Medium' : 'Strong';
            console.log('Password strength:', strength);
        }
    });
    
    programmaticContainer.appendChild(emailInput.container);
    programmaticContainer.appendChild(passwordInput.container);
    
    document.querySelector('.max-w-4xl').appendChild(programmaticContainer);
    
    // Add event listeners for demo buttons
    document.getElementById('validate-all')?.addEventListener('click', () => {
        const inputs = document.querySelectorAll('input');
        inputs.forEach(input => {
            if (input.checkValidity) {
                input.checkValidity();
            }
        });
    });
    
    document.getElementById('clear-all')?.addEventListener('click', () => {
        const inputs = document.querySelectorAll('input');
        inputs.forEach(input => {
            input.value = '';
        });
    });
</script>
@endsection