# LinkorAI Tailwind CSS Configuration

## Complete Tailwind CSS Setup

This document provides the complete Tailwind CSS configuration for LinkorAI, including custom colors, fonts, components, and utilities that maintain brand consistency across all applications.

## Tailwind Configuration File

### tailwind.config.js
```javascript
/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./index.html",
    "./src/**/*.{js,ts,jsx,tsx,vue}",
    "./app/**/*.{php,blade.php}",
    "./resources/**/*.{js,ts,vue,jsx,tsx}",
    "./linkorai-branding/**/*.{html,md}"
  ],
  theme: {
    extend: {
      colors: {
        // Primary Brand Colors
        'brand': {
          50: '#EFF6FF',
          100: '#DBEAFE',
          200: '#BFDBFE',
          300: '#93C5FD',
          400: '#60A5FA',
          500: '#2563EB', // Electric Blue
          600: '#1D4ED8',
          700: '#1E40AF',
          800: '#1E3A8A',
          900: '#1E3A8A',
        },
        'neural': {
          50: '#F3E8FF',
          100: '#E9D5FF',
          200: '#D8B4FE',
          300: '#C084FC',
          400: '#A855F7',
          500: '#7C3AED', // Neural Purple
          600: '#6B21A8',
          700: '#581C87',
          800: '#4C1D95',
          900: '#3B0764',
        },
        'growth': {
          50: '#ECFDF5',
          100: '#D1FAE5',
          200: '#A7F3D0',
          300: '#6EE7B7',
          400: '#34D399',
          500: '#10B981', // Growth Green
          600: '#059669',
          700: '#047857',
          800: '#065F46',
          900: '#064E3B',
        },
        
        // Extended Brand Palette
        'brand-gradient-start': '#2563EB',
        'brand-gradient-end': '#7C3AED',
        
        // UI Colors
        'ui': {
          50: '#F8FAFC',
          100: '#F1F5F9',
          200: '#E2E8F0',
          300: '#CBD5E1',
          400: '#94A3B8',
          500: '#64748B',
          600: '#475569',
          700: '#334155',
          800: '#1E293B',
          900: '#0F172A',
        },
        
        // Semantic Colors
        'success': {
          50: '#F0FDF4',
          100: '#DCFCE7',
          200: '#BBF7D0',
          300: '#86EFAC',
          400: '#4ADE80',
          500: '#22C55E',
          600: '#16A34A',
          700: '#15803D',
          800: '#166534',
          900: '#14532D',
        },
        'warning': {
          50: '#FFFBEB',
          100: '#FEF3C7',
          200: '#FDE68A',
          300: '#FCD34D',
          400: '#FBBF24',
          500: '#F59E0B',
          600: '#D97706',
          700: '#B45309',
          800: '#92400E',
          900: '#78350F',
        },
        'error': {
          50: '#FEF2F2',
          100: '#FEE2E2',
          200: '#FECACA',
          300: '#FCA5A5',
          400: '#F87171',
          500: '#EF4444',
          600: '#DC2626',
          700: '#B91C1C',
          800: '#991B1B',
          900: '#7F1D1D',
        },
      },
      
      fontFamily: {
        'sora': ['Sora', 'system-ui', 'sans-serif'],
        'inter': ['Inter', 'system-ui', 'sans-serif'],
      },
      
      fontSize: {
        'xs': ['0.75rem', { lineHeight: '1rem' }],
        'sm': ['0.875rem', { lineHeight: '1.25rem' }],
        'base': ['1rem', { lineHeight: '1.5rem' }],
        'lg': ['1.125rem', { lineHeight: '1.75rem' }],
        'xl': ['1.25rem', { lineHeight: '1.75rem' }],
        '2xl': ['1.5rem', { lineHeight: '2rem' }],
        '3xl': ['1.875rem', { lineHeight: '2.25rem' }],
        '4xl': ['2.25rem', { lineHeight: '2.5rem' }],
        '5xl': ['3rem', { lineHeight: '1' }],
        '6xl': ['3.75rem', { lineHeight: '1' }],
        '7xl': ['4.5rem', { lineHeight: '1' }],
        '8xl': ['6rem', { lineHeight: '1' }],
        '9xl': ['8rem', { lineHeight: '1' }],
      },
      
      fontWeight: {
        light: '300',
        normal: '400',
        medium: '500',
        semibold: '600',
        bold: '700',
        extrabold: '800',
        black: '900',
      },
      
      spacing: {
        '18': '4.5rem',
        '88': '22rem',
        '128': '32rem',
        '144': '36rem',
      },
      
      borderRadius: {
        'lg': '0.5rem',
        'xl': '0.75rem',
        '2xl': '1rem',
        '3xl': '1.5rem',
        '4xl': '2rem',
      },
      
      boxShadow: {
        'neural': '0 10px 25px -3px rgba(37, 99, 235, 0.3), 0 4px 6px -2px rgba(37, 99, 235, 0.2)',
        'brand': '0 15px 35px -5px rgba(124, 58, 237, 0.3), 0 8px 10px -6px rgba(124, 58, 237, 0.3)',
        'growth': '0 10px 20px -4px rgba(16, 185, 129, 0.3), 0 4px 6px -2px rgba(16, 185, 129, 0.2)',
        'neural-lg': '0 25px 50px -12px rgba(37, 99, 235, 0.4)',
        'brand-lg': '0 30px 60px -16px rgba(124, 58, 237, 0.4)',
      },
      
      animation: {
        'neural-pulse': 'neuralPulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite',
        'brand-glow': 'brandGlow 3s ease-in-out infinite alternate',
        'data-flow': 'dataFlow 4s linear infinite',
        'float': 'float 6s ease-in-out infinite',
      },
      
      keyframes: {
        neuralPulse: {
          '0%, 100%': { transform: 'scale(1)', opacity: '1' },
          '50%': { transform: 'scale(1.05)', opacity: '0.8' },
        },
        brandGlow: {
          '0%': { boxShadow: '0 0 5px rgba(37, 99, 235, 0.5)' },
          '100%': { boxShadow: '0 0 20px rgba(124, 58, 237, 0.8)' },
        },
        dataFlow: {
          '0%': { transform: 'translateX(-100%)' },
          '100%': { transform: 'translateX(100%)' },
        },
        float: {
          '0%, 100%': { transform: 'translateY(0px)' },
          '50%': { transform: 'translateY(-10px)' },
        },
      },
      
      backdropBlur: {
        xs: '2px',
      },
      
      gradientColorStops: {
        'brand-start': '#2563EB',
        'brand-end': '#7C3AED',
        'neural-start': '#7C3AED',
        'neural-end': '#2563EB',
        'growth-start': '#10B981',
        'growth-end': '#059669',
      },
    },
  },
  plugins: [
    require('@tailwindcss/forms'),
    require('@tailwindcss/typography'),
    require('@tailwindcss/aspect-ratio'),
  ],
}
```

## Custom CSS Variables

### src/styles/variables.css
```css
:root {
  /* Brand Colors */
  --color-brand-primary: #2563EB;
  --color-brand-secondary: #7C3AED;
  --color-brand-accent: #10B981;
  --color-brand-text: #F8FAFC;
  --color-brand-bg: #020617;
  
  /* UI Colors */
  --color-ui-50: #F8FAFC;
  --color-ui-100: #F1F5F9;
  --color-ui-200: #E2E8F0;
  --color-ui-300: #CBD5E1;
  --color-ui-400: #94A3B8;
  --color-ui-500: #64748B;
  --color-ui-600: #475569;
  --color-ui-700: #334155;
  --color-ui-800: #1E293B;
  --color-ui-900: #0F172A;
  
  /* Semantic Colors */
  --color-success: #10B981;
  --color-warning: #F59E0B;
  --color-error: #EF4444;
  --color-info: #06B6D4;
  
  /* Typography */
  --font-family-primary: 'Sora', system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, Noto Sans, sans-serif;
  --font-family-secondary: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, Noto Sans, sans-serif;
  
  --font-size-xs: 0.75rem;
  --font-size-sm: 0.875rem;
  --font-size-base: 1rem;
  --font-size-lg: 1.125rem;
  --font-size-xl: 1.25rem;
  --font-size-2xl: 1.5rem;
  --font-size-3xl: 1.875rem;
  --font-size-4xl: 2.25rem;
  --font-size-5xl: 3rem;
  
  --font-weight-light: 300;
  --font-weight-normal: 400;
  --font-weight-medium: 500;
  --font-weight-semibold: 600;
  --font-weight-bold: 700;
  
  /* Spacing */
  --spacing-xs: 0.25rem;
  --spacing-sm: 0.5rem;
  --spacing-md: 1rem;
  --spacing-lg: 1.5rem;
  --spacing-xl: 2rem;
  --spacing-2xl: 3rem;
  --spacing-3xl: 4rem;
  --spacing-4xl: 6rem;
  
  /* Border Radius */
  --radius-sm: 0.375rem;
  --radius-md: 0.5rem;
  --radius-lg: 0.75rem;
  --radius-xl: 1rem;
  --radius-2xl: 1.5rem;
  
  /* Shadows */
  --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
  --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
  --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
  --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
  
  /* Brand-specific Shadows */
  --shadow-brand: 0 10px 25px -5px rgba(37, 99, 235, 0.3), 0 4px 6px -2px rgba(37, 99, 235, 0.2);
  --shadow-neural: 0 15px 35px -5px rgba(124, 58, 237, 0.3), 0 8px 10px -6px rgba(124, 58, 237, 0.3);
  --shadow-growth: 0 8px 20px -4px rgba(16, 185, 129, 0.3), 0 4px 6px -2px rgba(16, 185, 129, 0.2);
  
  /* Transitions */
  --transition-fast: 150ms ease-in-out;
  --transition-normal: 300ms ease-in-out;
  --transition-slow: 500ms ease-in-out;
  
  /* Z-Index */
  --z-dropdown: 1000;
  --z-modal: 1050;
  --z-popover: 1060;
  --z-tooltip: 1070;
  --z-sticky: 1080;
  --z-navbar: 1090;
}

/* Dark theme overrides */
@media (prefers-color-scheme: dark) {
  :root {
    --color-brand-bg: #020617;
    --color-ui-50: #0F172A;
    --color-ui-100: #111827;
    --color-ui-200: #1F2937;
    --color-ui-300: #374151;
    --color-ui-400: #6B7280;
    --color-ui-500: #9CA3AF;
    --color-ui-600: #D1D5DB;
    --color-ui-700: #E5E7EB;
    --color-ui-800: #F3F4F6;
    --color-ui-900: #F9FAFB;
  }
}
```

## Custom Components

### src/styles/components.css
```css
/* Brand Buttons */
.btn-brand {
  @apply bg-gradient-to-r from-brand-500 to-neural-500 text-white font-semibold py-2 px-4 rounded-lg shadow-brand hover:shadow-brand-lg transition-all duration-300 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2;
}

.btn-brand-secondary {
  @apply bg-transparent border-2 border-brand-500 text-brand-500 hover:bg-brand-500 hover:text-white transition-all duration-300;
}

.btn-growth {
  @apply bg-gradient-to-r from-growth-500 to-growth-600 text-white font-semibold py-2 px-4 rounded-lg shadow-growth hover:shadow-xl transition-all duration-300;
}

/* Brand Cards */
.card-brand {
  @apply bg-gradient-to-br from-ui-900 to-ui-800 border border-ui-700 rounded-xl p-6 shadow-lg backdrop-blur-sm;
}

.card-brand-hover {
  @apply hover:border-brand-500 hover:shadow-brand transition-all duration-300;
}

/* Brand Inputs */
.input-brand {
  @apply w-full px-3 py-2 bg-ui-800 border border-ui-700 rounded-lg text-ui-100 placeholder-ui-400 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition-colors duration-300;
}

/* Brand Typography */
.text-brand-gradient {
  @apply bg-gradient-to-r from-brand-500 via-neural-500 to-brand-600 bg-clip-text text-transparent;
}

.text-neural-gradient {
  @apply bg-gradient-to-r from-neural-500 to-brand-500 bg-clip-text text-transparent;
}

/* Brand Animations */
.animate-neural-pulse {
  animation: neuralPulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

.animate-brand-glow {
  animation: brandGlow 3s ease-in-out infinite alternate;
}

.animate-data-flow {
  animation: dataFlow 4s linear infinite;
}

/* Brand Patterns */
.pattern-neural {
  background-image: 
    radial-gradient(circle at 10% 10%, rgba(124, 58, 237, 0.1) 1px, transparent 1px),
    radial-gradient(circle at 30% 30%, rgba(37, 99, 235, 0.1) 1px, transparent 1px),
    linear-gradient(45deg, transparent 48%, rgba(37, 99, 235, 0.05) 48%, rgba(37, 99, 235, 0.05) 52%, transparent 52%);
  background-size: 50px 50px, 75px 75px, 50px 50px;
  background-blend-mode: multiply;
}

/* Brand Layout */
.layout-brand {
  @apply min-h-screen bg-gradient-to-br from-ui-900 via-ui-800 to-ui-900;
}

.container-brand {
  @apply max-w-7xl mx-auto px-4 sm:px-6 lg:px-8;
}

/* Brand Navigation */
.nav-brand {
  @apply bg-gradient-to-r from-ui-900/80 to-ui-800/80 backdrop-blur-md border-b border-ui-700 sticky top-0 z-50;
}

.nav-brand-item {
  @apply text-ui-300 hover:text-ui-100 hover:border-brand-500 transition-colors duration-300 border-b-2 border-transparent;
}

.nav-brand-item.active {
  @apply text-brand-500 border-brand-500;
}

/* Brand Forms */
.form-brand {
  @apply space-y-4;
}

.form-group-brand {
  @apply space-y-2;
}

.label-brand {
  @apply text-sm font-medium text-ui-300;
}

.error-brand {
  @apply text-sm text-error-500 mt-1;
}

.success-brand {
  @apply text-sm text-success-500 mt-1;
}

/* Brand Loading States */
.loading-brand::after {
  content: '';
  @apply w-4 h-4 border-2 border-brand-500 border-t-transparent rounded-full animate-spin;
}

/* Brand Badges */
.badge-brand {
  @apply inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-brand-100 text-brand-800;
}

.badge-neural {
  @apply inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-neural-100 text-neural-800;
}

.badge-growth {
  @apply inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-growth-100 text-growth-800;
}

/* Brand Modal */
.modal-overlay-brand {
  @apply fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 z-50;
}

.modal-content-brand {
  @apply bg-gradient-to-br from-ui-900 to-ui-800 border border-ui-700 rounded-xl shadow-2xl max-w-md w-full;
}

/* Brand Toasts */
.toast-brand {
  @apply fixed top-4 right-4 bg-ui-900 border border-ui-700 text-ui-100 px-4 py-3 rounded-lg shadow-lg z-50;
}

.toast-success {
  @apply border-success-500 bg-success-500/10 text-success-400;
}

.toast-error {
  @apply border-error-500 bg-error-500/10 text-error-400;
}

.toast-warning {
  @apply border-warning-500 bg-warning-500/10 text-warning-400;
}

/* Brand Skeleton */
.skeleton-brand {
  @apply animate-pulse bg-gradient-to-r from-ui-800 to-ui-700 rounded;
}

/* Brand Divider */
.divider-brand {
  @apply w-full h-px bg-gradient-to-r from-transparent via-brand-500 to-transparent opacity-30;
}
```

## Usage Examples

### React/Vue Component Example
```jsx
// React Component Example
import React from 'react';

const BrandButton = ({ children, variant = 'primary', ...props }) => {
  const baseClasses = 'font-semibold rounded-lg transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-offset-2';
  
  const variants = {
    primary: 'bg-gradient-to-r from-brand-500 to-neural-500 text-white shadow-brand hover:shadow-brand-lg hover:scale-105 focus:ring-brand-500',
    secondary: 'bg-transparent border-2 border-brand-500 text-brand-500 hover:bg-brand-500 hover:text-white',
    success: 'bg-gradient-to-r from-growth-500 to-growth-600 text-white shadow-growth hover:shadow-xl',
  };
  
  return (
    <button className={`${baseClasses} ${variants[variant]} ${props.className || ''}`} {...props}>
      {children}
    </button>
  );
};

export default BrandButton;
```

### HTML Example
```html
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>LinkorAI - Brand Example</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    :root {
      --color-brand-primary: #2563EB;
      --color-brand-secondary: #7C3AED;
      --color-brand-accent: #10B981;
      --color-brand-text: #F8FAFC;
      --color-brand-bg: #020617;
    }
    
    @keyframes neuralPulse {
      0%, 100% { transform: scale(1); opacity: 1; }
      50% { transform: scale(1.05); opacity: 0.8; }
    }
    
    .animate-neural-pulse {
      animation: neuralPulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
  </style>
</head>
<body class="bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 min-h-screen">
  <div class="max-w-4xl mx-auto px-4 py-8">
    <div class="text-center mb-8">
      <h1 class="text-4xl font-bold text-white mb-2">LinkorAI Brand System</h1>
      <p class="text-gray-400">Powered by Tailwind CSS</p>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
      <div class="bg-gradient-to-br from-gray-900 to-gray-800 border border-gray-700 rounded-xl p-6 shadow-lg">
        <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-500 rounded-lg mb-4 animate-neural-pulse"></div>
        <h3 class="text-white font-semibold mb-2">AI Integration</h3>
        <p class="text-gray-400 text-sm">Smart tools for modern creators</p>
      </div>
      
      <div class="bg-gradient-to-br from-gray-900 to-gray-800 border border-gray-700 rounded-xl p-6 shadow-lg">
        <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-blue-500 rounded-lg mb-4 animate-neural-pulse"></div>
        <h3 class="text-white font-semibold mb-2">Social Media</h3>
        <p class="text-gray-400 text-sm">Connect with your audience</p>
      </div>
      
      <div class="bg-gradient-to-br from-gray-900 to-gray-800 border border-gray-700 rounded-xl p-6 shadow-lg">
        <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-blue-500 rounded-lg mb-4 animate-neural-pulse"></div>
        <h3 class="text-white font-semibold mb-2">Growth Analytics</h3>
        <p class="text-gray-400 text-sm">Track your success</p>
      </div>
    </div>
    
    <div class="flex justify-center space-x-4">
      <button class="bg-gradient-to-r from-blue-500 to-purple-500 text-white font-semibold py-3 px-6 rounded-lg shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300">
        Get Started
      </button>
      <button class="border-2 border-blue-500 text-blue-500 hover:bg-blue-500 hover:text-white font-semibold py-3 px-6 rounded-lg transition-all duration-300">
        Learn More
      </button>
    </div>
  </div>
</body>
</html>
```

This comprehensive Tailwind CSS configuration provides LinkorAI with a complete design system that maintains brand consistency while offering flexibility for different applications and use cases.