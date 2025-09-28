import { clsx } from "clsx";
import { twMerge } from "tailwind-merge";

/**
 * Utility function for merging Tailwind CSS classes with proper conflict resolution
 * Combines clsx for conditional classes and tailwind-merge for Tailwind-specific merging
 * 
 * @param {...(string|object|array)} inputs - Class names, objects, or arrays to merge
 * @returns {string} Merged class string
 */
export function cn(...inputs) {
  return twMerge(clsx(inputs));
}