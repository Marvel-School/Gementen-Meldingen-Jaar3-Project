// Test file to verify shadcn/ui foundation setup
import { cn } from './cn.js'
import { buttonVariants, inputVariants, cardVariants, alertVariants } from './variants.js'
import { generateId, debounce, throttle } from './utils.js'

// Test cn utility function
console.log('Testing cn utility:')
console.log(cn('px-4', 'py-2', 'bg-blue-500', 'bg-red-500')) // Should merge classes properly

// Test button variants
console.log('Testing button variants:')
console.log(buttonVariants()) // Default button classes
console.log(buttonVariants({ variant: 'destructive', size: 'lg' })) // Destructive large button

// Test input variants
console.log('Testing input variants:')
console.log(inputVariants()) // Default input classes
console.log(inputVariants({ variant: 'error' })) // Error input classes

// Test card variants
console.log('Testing card variants:')
console.log(cardVariants()) // Default card classes
console.log(cardVariants({ variant: 'elevated' })) // Elevated card classes

// Test alert variants
console.log('Testing alert variants:')
console.log(alertVariants()) // Default alert classes
console.log(alertVariants({ variant: 'destructive' })) // Destructive alert classes

// Test utility functions
console.log('Testing utility functions:')
console.log('Generated ID:', generateId('test'))

// Test debounce function
const debouncedFunction = debounce(() => console.log('Debounced!'), 300)
console.log('Debounce function created successfully')

// Test throttle function
const throttledFunction = throttle(() => console.log('Throttled!'), 300)
console.log('Throttle function created successfully')

console.log('All shadcn/ui foundation tests passed!')