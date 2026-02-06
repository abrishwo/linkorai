# LinkorAI Button Styles and Component System

## Button System

### Primary Buttons
```css
/* Primary Button Styles */
.btn-primary {
  /* Base Styles */
  background: linear-gradient(135deg, #2563EB 0%, #7C3AED 100%);
  color: white;
  border: none;
  padding: 12px 24px;
  border-radius: 12px;
  font-family: 'Sora', sans-serif;
  font-weight: 700;
  font-size: 16px;
  cursor: pointer;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  position: relative;
  overflow: hidden;
  box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

/* Hover Effects */
.btn-primary:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 25px rgba(37, 99, 235, 0.4);
  filter: brightness(1.05);
}

/* Active State */
.btn-primary:active {
  transform: translateY(0) scale(0.98);
  box-shadow: 0 2px 10px rgba(37, 99, 235, 0.3);
}

/* Focus State */
.btn-primary:focus {
  outline: none;
  box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.3), 0 4px 15px rgba(37, 99, 235, 0.3);
}

/* Loading State */
.btn-primary.loading {
  pointer-events: none;
  opacity: 0.8;
}

.btn-primary.loading::after {
  content: '';
  position: absolute;
  top: 50%;
  left: 50%;
  width: 16px;
  height: 16px;
  margin: -8px 0 0 -8px;
  border: 2px solid rgba(255, 255, 255, 0.3);
  border-radius: 50%;
  border-top-color: white;
  animation: spin 1s ease-in-out infinite;
}

/* Size Variants */
.btn-primary.btn-sm {
  padding: 8px 16px;
  font-size: 14px;
  border-radius: 10px;
}

.btn-primary.btn-lg {
  padding: 16px 32px;
  font-size: 18px;
  border-radius: 14px;
}

.btn-primary.btn-xl {
  padding: 20px 40px;
  font-size: 20px;
  border-radius: 16px;
}

/* Icon Variants */
.btn-primary.icon-left {
  display: inline-flex;
  align-items: center;
  gap: 8px;
}

.btn-primary.icon-right {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  flex-direction: row-reverse;
}

/* Ghost Variant */
.btn-primary.ghost {
  background: transparent;
  border: 2px solid #2563EB;
  color: #2563EB;
  box-shadow: none;
}

.btn-primary.ghost:hover {
  background: #2563EB;
  color: white;
  transform: translateY(-2px);
}

/* Outline Variant */
.btn-primary.outline {
  background: transparent;
  border: 2px solid rgba(255, 255, 255, 0.2);
  box-shadow: none;
}

.btn-primary.outline:hover {
  border-color: rgba(255, 255, 255, 0.4);
  background: rgba(255, 255, 255, 0.05);
}
```

### Secondary Buttons
```css
/* Secondary Button Styles */
.btn-secondary {
  /* Base Styles */
  background: transparent;
  color: #F8FAFC;
  border: 1px solid #334155;
  padding: 12px 24px;
  border-radius: 12px;
  font-family: 'Inter', sans-serif;
  font-weight: 600;
  font-size: 16px;
  cursor: pointer;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  position: relative;
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

/* Hover Effects */
.btn-secondary:hover {
  border-color: #2563EB;
  color: #2563EB;
  background: rgba(37, 99, 235, 0.1);
  transform: translateY(-2px);
}

/* Active State */
.btn-secondary:active {
  transform: translateY(0) scale(0.98);
  background: rgba(37, 99, 235, 0.15);
}

/* Focus State */
.btn-secondary:focus {
  outline: none;
  border-color: #2563EB;
  box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2);
}

/* Disabled State */
.btn-secondary:disabled {
  opacity: 0.5;
  cursor: not-allowed;
  transform: none;
}

/* Size Variants */
.btn-secondary.btn-sm {
  padding: 8px 16px;
  font-size: 14px;
  border-radius: 10px;
}

.btn-secondary.btn-lg {
  padding: 16px 32px;
  font-size: 18px;
  border-radius: 14px;
}

/* Ghost Variant */
.btn-secondary.ghost {
  background: transparent;
  border: 1px solid rgba(255, 255, 255, 0.2);
  color: rgba(255, 255, 255, 0.8);
}

.btn-secondary.ghost:hover {
  border-color: rgba(255, 255, 255, 0.4);
  color: white;
  background: rgba(255, 255, 255, 0.05);
}
```

### Accent Buttons
```css
/* Success Button */
.btn-success {
  background: linear-gradient(135deg, #10B981 0%, #065F46 100%);
  border: none;
  color: white;
  box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
}

.btn-success:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
}

/* Warning Button */
.btn-warning {
  background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);
  border: none;
  color: white;
  box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
}

.btn-warning:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 25px rgba(245, 158, 11, 0.4);
}

/* Error Button */
.btn-error {
  background: linear-gradient(135deg, #EF4444 0%, #B91C1C 100%);
  border: none;
  color: white;
  box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
}

.btn-error:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 25px rgba(239, 68, 68, 0.4);
}

/* Info Button */
.btn-info {
  background: linear-gradient(135deg, #06B6D4 0%, #0E7490 100%);
  border: none;
  color: white;
  box-shadow: 0 4px 15px rgba(6, 182, 212, 0.3);
}

.btn-info:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 25px rgba(6, 182, 212, 0.4);
}
```

## Form Components

### Input Fields
```css
/* Base Input Styles */
.input-field {
  width: 100%;
  padding: 12px 16px;
  border-radius: 12px;
  border: 1px solid #334155;
  background: rgba(15, 23, 42, 0.6);
  color: #F8FAFC;
  font-family: 'Inter', sans-serif;
  font-size: 16px;
  transition: all 0.3s ease;
  outline: none;
  box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.05);
}

/* Focus State */
.input-field:focus {
  border-color: #2563EB;
  box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2), inset 0 1px 0 rgba(255, 255, 255, 0.05);
  background: rgba(15, 23, 42, 0.8);
}

/* Error State */
.input-field.error {
  border-color: #EF4444;
  box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.2);
}

/* Success State */
.input-field.success {
  border-color: #10B981;
  box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
}

/* Disabled State */
.input-field:disabled {
  background: #0F172A;
  border-color: #1E293B;
  color: #64748B;
  cursor: not-allowed;
}

/* Input Variants */
.input-field.input-lg {
  padding: 16px 20px;
  font-size: 18px;
  border-radius: 14px;
}

.input-field.input-sm {
  padding: 8px 12px;
  font-size: 14px;
  border-radius: 10px;
}

/* Input Groups */
.input-group {
  position: relative;
  display: flex;
  align-items: center;
}

.input-group .input-field {
  border-top-right-radius: 0;
  border-bottom-right-radius: 0;
  border-right: none;
}

.input-group .input-addon {
  background: rgba(15, 23, 42, 0.6);
  border: 1px solid #334155;
  border-left: none;
  padding: 0 16px;
  border-top-right-radius: 12px;
  border-bottom-right-radius: 12px;
  color: #94A3B8;
  font-family: 'Inter', sans-serif;
  font-size: 16px;
  display: flex;
  align-items: center;
}
```

### Select Dropdowns
```css
/* Select Styles */
.select-field {
  position: relative;
  width: 100%;
}

.select-field select {
  width: 100%;
  padding: 12px 40px 12px 16px;
  border-radius: 12px;
  border: 1px solid #334155;
  background: rgba(15, 23, 42, 0.6);
  color: #F8FAFC;
  font-family: 'Inter', sans-serif;
  font-size: 16px;
  cursor: pointer;
  appearance: none;
  background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%2394a3b8' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
  background-position: right 16px center;
  background-repeat: no-repeat;
  background-size: 16px 16px;
  transition: all 0.3s ease;
}

.select-field select:focus {
  border-color: #2563EB;
  box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2);
  background-color: rgba(15, 23, 42, 0.8);
}

.select-field select:disabled {
  background: #0F172A;
  border-color: #1E293B;
  color: #64748B;
  cursor: not-allowed;
  opacity: 0.5;
}
```

### Textarea
```css
/* Textarea Styles */
.textarea-field {
  width: 100%;
  min-height: 120px;
  padding: 12px 16px;
  border-radius: 12px;
  border: 1px solid #334155;
  background: rgba(15, 23, 42, 0.6);
  color: #F8FAFC;
  font-family: 'Inter', sans-serif;
  font-size: 16px;
  resize: vertical;
  transition: all 0.3s ease;
  outline: none;
  box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.05);
}

.textarea-field:focus {
  border-color: #2563EB;
  box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2), inset 0 1px 0 rgba(255, 255, 255, 0.05);
  background: rgba(15, 23, 42, 0.8);
}

.textarea-field.error {
  border-color: #EF4444;
  box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.2);
}

.textarea-field.success {
  border-color: #10B981;
  box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
}
```

## Card Components

### Basic Cards
```css
/* Card Styles */
.card {
  background: rgba(15, 23, 42, 0.6);
  border: 1px solid #334155;
  border-radius: 16px;
  padding: 24px;
  transition: all 0.3s ease;
  backdrop-filter: blur(10px);
  position: relative;
  overflow: hidden;
}

/* Card Variants */
.card.elevated {
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
  border-color: rgba(255, 255, 255, 0.05);
}

.card.glass {
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(20px);
}

.card.primary {
  border-color: rgba(37, 99, 235, 0.3);
  background: rgba(37, 99, 235, 0.05);
}

.card.success {
  border-color: rgba(16, 185, 129, 0.3);
  background: rgba(16, 185, 129, 0.05);
}

.card.warning {
  border-color: rgba(245, 158, 11, 0.3);
  background: rgba(245, 158, 11, 0.05);
}

.card.error {
  border-color: rgba(239, 68, 68, 0.3);
  background: rgba(239, 68, 68, 0.05);
}

/* Card Hover Effects */
.card:hover {
  transform: translateY(-2px);
  border-color: rgba(255, 255, 255, 0.1);
  box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25);
}

/* Card Header */
.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 16px;
  padding-bottom: 16px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.05);
}

.card-title {
  font-family: 'Sora', sans-serif;
  font-size: 20px;
  font-weight: 700;
  color: #F8FAFC;
  margin: 0;
}

.card-subtitle {
  font-family: 'Inter', sans-serif;
  font-size: 14px;
  color: #94A3B8;
  margin: 0;
  margin-top: 4px;
}

/* Card Body */
.card-body {
  color: #E2E8F0;
  line-height: 1.6;
}

/* Card Footer */
.card-footer {
  margin-top: 16px;
  padding-top: 16px;
  border-top: 1px solid rgba(255, 255, 255, 0.05);
  display: flex;
  justify-content: space-between;
  align-items: center;
}
```

## Modal Components

### Modal Dialog
```css
/* Modal Styles */
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(2, 6, 23, 0.8);
  backdrop-filter: blur(8px);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
  opacity: 0;
  visibility: hidden;
  transition: all 0.3s ease;
}

.modal-overlay.open {
  opacity: 1;
  visibility: visible;
}

.modal-content {
  background: linear-gradient(180deg, rgba(15, 23, 42, 0.9), rgba(2, 6, 23, 0.95));
  border: 1px solid #334155;
  border-radius: 16px;
  width: 90%;
  max-width: 500px;
  max-height: 90vh;
  overflow: hidden;
  transform: translateY(20px);
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
  position: relative;
}

.modal-overlay.open .modal-content {
  transform: translateY(0);
}

/* Modal Header */
.modal-header {
  padding: 24px 24px 16px 24px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.05);
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.modal-title {
  font-family: 'Sora', sans-serif;
  font-size: 24px;
  font-weight: 700;
  color: #F8FAFC;
  margin: 0;
}

.modal-close {
  background: transparent;
  border: none;
  color: #94A3B8;
  font-size: 24px;
  cursor: pointer;
  padding: 4px;
  border-radius: 8px;
  transition: all 0.3s ease;
}

.modal-close:hover {
  background: rgba(255, 255, 255, 0.05);
  color: #F8FAFC;
}

/* Modal Body */
.modal-body {
  padding: 16px 24px 24px 24px;
  color: #E2E8F0;
  line-height: 1.6;
  overflow-y: auto;
}

/* Modal Footer */
.modal-footer {
  padding: 16px 24px 24px 24px;
  border-top: 1px solid rgba(255, 255, 255, 0.05);
  display: flex;
  justify-content: flex-end;
  gap: 12px;
}

/* Modal Sizes */
.modal-sm .modal-content {
  max-width: 400px;
}

.modal-lg .modal-content {
  max-width: 800px;
}

.modal-xl .modal-content {
  max-width: 1200px;
}
```

## Navigation Components

### Navigation Bar
```css
/* Navigation Styles */
.navbar {
  background: rgba(2, 6, 23, 0.8);
  border-bottom: 1px solid #0F172A;
  padding: 16px 24px;
  position: sticky;
  top: 0;
  z-index: 100;
  backdrop-filter: blur(10px);
}

.navbar-content {
  display: flex;
  justify-content: space-between;
  align-items: center;
  max-width: 1200px;
  margin: 0 auto;
}

/* Logo */
.navbar-logo {
  display: flex;
  align-items: center;
  gap: 12px;
  text-decoration: none;
}

.navbar-logo img {
  width: 32px;
  height: 32px;
}

.navbar-logo-text {
  font-family: 'Sora', sans-serif;
  font-weight: 800;
  font-size: 20px;
  color: #F8FAFC;
  text-transform: uppercase;
  letter-spacing: 1px;
}

/* Navigation Links */
.navbar-nav {
  display: flex;
  gap: 8px;
  align-items: center;
}

.navbar-link {
  color: #94A3B8;
  text-decoration: none;
  padding: 8px 16px;
  border-radius: 8px;
  font-family: 'Inter', sans-serif;
  font-weight: 500;
  transition: all 0.3s ease;
  position: relative;
}

.navbar-link:hover {
  color: #F8FAFC;
  background: rgba(255, 255, 255, 0.05);
}

.navbar-link.active {
  color: #2563EB;
  background: rgba(37, 99, 235, 0.1);
}

.navbar-link.active::after {
  content: '';
  position: absolute;
  bottom: -4px;
  left: 50%;
  transform: translateX(-50%);
  width: 60%;
  height: 2px;
  background: #2563EB;
  border-radius: 1px;
}

/* Navigation Actions */
.navbar-actions {
  display: flex;
  gap: 8px;
  align-items: center;
}

/* Mobile Navigation */
.navbar-toggle {
  display: none;
  background: transparent;
  border: none;
  color: #94A3B8;
  font-size: 24px;
  cursor: pointer;
  padding: 8px;
  border-radius: 8px;
}

.navbar-toggle:hover {
  background: rgba(255, 255, 255, 0.05);
  color: #F8FAFC;
}

@media (max-width: 768px) {
  .navbar-nav {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: rgba(2, 6, 23, 0.95);
    border-top: 1px solid #0F172A;
    flex-direction: column;
    padding: 16px;
    gap: 8px;
    backdrop-filter: blur(10px);
  }
  
  .navbar-nav.active {
    display: flex;
  }
  
  .navbar-toggle {
    display: block;
  }
}
```

## Utility Classes

### Spacing and Layout
```css
/* Spacing Utilities */
.spacing-xs { padding: 8px; }
.spacing-sm { padding: 16px; }
.spacing-md { padding: 24px; }
.spacing-lg { padding: 32px; }
.spacing-xl { padding: 48px; }
.spacing-xxl { padding: 64px; }

/* Margin Utilities */
.m-xs { margin: 8px; }
.m-sm { margin: 16px; }
.m-md { margin: 24px; }
.m-lg { margin: 32px; }
.m-xl { margin: 48px; }

/* Flexbox Utilities */
.flex { display: flex; }
.flex-column { flex-direction: column; }
.flex-wrap { flex-wrap: wrap; }
.justify-center { justify-content: center; }
.justify-between { justify-content: space-between; }
.align-center { align-items: center; }
.align-stretch { align-items: stretch; }

/* Grid Utilities */
.grid { display: grid; }
.grid-cols-2 { grid-template-columns: repeat(2, 1fr); }
.grid-cols-3 { grid-template-columns: repeat(3, 1fr); }
.grid-cols-4 { grid-template-columns: repeat(4, 1fr); }
.gap-sm { gap: 16px; }
.gap-md { gap: 24px; }
.gap-lg { gap: 32px; }

/* Text Utilities */
.text-center { text-align: center; }
.text-right { text-align: right; }
.text-justify { text-align: justify; }
.uppercase { text-transform: uppercase; }
.capitalize { text-transform: capitalize; }
.lowercase { text-transform: lowercase; }

/* Animation Utilities */
.fade-in { animation: fadeIn 0.5s ease-in; }
.slide-up { animation: slideUp 0.5s ease-out; }
.pulse { animation: pulse 2s infinite; }
.bounce { animation: bounce 1s infinite; }

@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

@keyframes slideUp {
  from { transform: translateY(20px); opacity: 0; }
  to { transform: translateY(0); opacity: 1; }
}

@keyframes pulse {
  0% { transform: scale(1); }
  50% { transform: scale(1.05); }
  100% { transform: scale(1); }
}

@keyframes bounce {
  0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
  40% { transform: translateY(-10px); }
  60% { transform: translateY(-5px); }
}

/* Responsive Utilities */
@media (max-width: 768px) {
  .hidden-mobile { display: none !important; }
  .block-mobile { display: block !important; }
  .flex-mobile { display: flex !important; }
}

@media (min-width: 769px) {
  .hidden-desktop { display: none !important; }
  .block-desktop { display: block !important; }
  .flex-desktop { display: flex !important; }
}
```

This comprehensive component system provides a solid foundation for LinkorAI's UI development, ensuring consistency, accessibility, and a premium user experience across all touchpoints.