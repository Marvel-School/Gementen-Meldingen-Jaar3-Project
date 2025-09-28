<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Button Component Demo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="p-8 bg-background text-foreground">
    <div class="max-w-4xl mx-auto space-y-8">
        <h1 class="text-3xl font-bold mb-8">shadcn/ui Button Component Demo</h1>
        
        <!-- Button Variants -->
        <section>
            <h2 class="text-2xl font-semibold mb-4">Button Variants</h2>
            <div class="flex flex-wrap gap-4">
                <x-ui.button>Default</x-ui.button>
                <x-ui.button variant="destructive">Destructive</x-ui.button>
                <x-ui.button variant="outline">Outline</x-ui.button>
                <x-ui.button variant="secondary">Secondary</x-ui.button>
                <x-ui.button variant="ghost">Ghost</x-ui.button>
                <x-ui.button variant="link">Link</x-ui.button>
            </div>
        </section>

        <!-- Button Sizes -->
        <section>
            <h2 class="text-2xl font-semibold mb-4">Button Sizes</h2>
            <div class="flex flex-wrap items-center gap-4">
                <x-ui.button size="sm">Small</x-ui.button>
                <x-ui.button>Default</x-ui.button>
                <x-ui.button size="lg">Large</x-ui.button>
                <x-ui.button size="icon">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                </x-ui.button>
            </div>
        </section>

        <!-- Button States -->
        <section>
            <h2 class="text-2xl font-semibold mb-4">Button States</h2>
            <div class="flex flex-wrap gap-4">
                <x-ui.button>Normal</x-ui.button>
                <x-ui.button disabled="true">Disabled</x-ui.button>
                <x-ui.button loading="true">Loading</x-ui.button>
            </div>
        </section>

        <!-- Form Example -->
        <section>
            <h2 class="text-2xl font-semibold mb-4">Form Example</h2>
            <form class="space-y-4">
                <div>
                    <label for="email" class="block text-sm font-medium mb-2">Email</label>
                    <input type="email" id="email" class="w-full px-3 py-2 border border-input rounded-md">
                </div>
                <div class="flex gap-2">
                    <x-ui.button type="submit">Submit</x-ui.button>
                    <x-ui.button type="button" variant="outline">Cancel</x-ui.button>
                </div>
            </form>
        </section>

        <!-- JavaScript Enhanced Buttons -->
        <section>
            <h2 class="text-2xl font-semibold mb-4">JavaScript Enhanced Buttons</h2>
            <div class="flex flex-wrap gap-4">
                <button data-button data-variant="default" onclick="alert('Default clicked!')">
                    JS Enhanced Default
                </button>
                <button data-button data-variant="destructive" data-size="lg" onclick="alert('Destructive clicked!')">
                    JS Enhanced Large
                </button>
                <button data-button data-loading="false" id="loading-demo">
                    Toggle Loading
                </button>
            </div>
        </section>
    </div>

    <script type="module">
        import { Button } from '/resources/js/components/ui/button.js';
        
        // Demo for programmatic button creation
        const loadingDemo = document.getElementById('loading-demo');
        let isLoading = false;
        
        loadingDemo.addEventListener('click', () => {
            isLoading = !isLoading;
            loadingDemo.disabled = isLoading;
            
            if (isLoading) {
                loadingDemo.innerHTML = `
                    <svg class="mr-2 h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="m4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Loading...
                `;
                
                setTimeout(() => {
                    isLoading = false;
                    loadingDemo.disabled = false;
                    loadingDemo.innerHTML = 'Toggle Loading';
                }, 2000);
            }
        });
    </script>
</body>
</html>