# LinkorAI Typography System

## Font Family Selection

### Primary Font: Sora
- **Usage:** Headlines, headings, display text
- **Weights:** 400 (Regular), 600 (SemiBold), 700 (Bold), 800 (ExtraBold)
- **Characteristics:** Modern, geometric, tech-forward
- **Fallback:** -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif

### Secondary Font: Inter
- **Usage:** Body text, UI elements, forms, documentation
- **Weights:** 300 (Light), 400 (Regular), 500 (Medium), 600 (SemiBold)
- **Characteristics:** Highly readable, neutral, professional
- **Fallback:** -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif

## Typography Scale

### Display Sizes (Sora)
- **Display XL:** 64px / 72px (800 weight)
- **Display LG:** 48px / 56px (700 weight)
- **Display MD:** 36px / 44px (700 weight)
- **Display SM:** 28px / 36px (600 weight)
- **Display XS:** 24px / 32px (600 weight)

### Heading Sizes (Sora)
- **H1:** 32px / 40px (700 weight)
- **H2:** 28px / 36px (700 weight)
- **H3:** 24px / 32px (600 weight)
- **H4:** 20px / 28px (600 weight)
- **H5:** 18px / 26px (600 weight)
- **H6:** 16px / 24px (600 weight)

### Body Sizes (Inter)
- **Body XL:** 20px / 30px (400 weight)
- **Body LG:** 18px / 28px (400 weight)
- **Body MD:** 16px / 24px (400 weight)
- **Body SM:** 14px / 20px (400 weight)
- **Body XS:** 12px / 18px (400 weight)
- **Caption:** 11px / 16px (400 weight)

## Typography Usage Rules

### Hierarchy System
1. **Primary Headlines:** Sora Bold, Electric Blue or Cloud White
2. **Secondary Headlines:** Sora SemiBold, Slate 100 or Slate 700
3. **Body Text:** Inter Regular, Slate 300 or Cloud White
4. **Supporting Text:** Inter Medium, Slate 400 or Slate 200
5. **Captions:** Inter Light, Slate 500 or Slate 300

### Color Application
- **Dark Theme:**
  - Primary text: Cloud White
  - Secondary text: Slate 100
  - Body text: Slate 300
  - Muted text: Slate 500

- **Light Theme:**
  - Primary text: Slate 800
  - Secondary text: Slate 600
  - Body text: Slate 500
  - Muted text: Slate 400

### Spacing Guidelines
- **Line Height:** 1.25x font size for headings, 1.5x for body text
- **Letter Spacing:** +0.5px for uppercase text, 0 for body text
- **Paragraph Spacing:** 1.5rem between paragraphs
- **Heading Margins:** 2rem above, 1rem below

## Implementation Examples

### CSS Custom Properties
```css
:root {
  /* Sora Font Stack */
  --font-display: 'Sora', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
  
  /* Inter Font Stack */
  --font-body: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
  
  /* Typography Scale */
  --text-display-xl: 4rem/4.5rem Sora, sans-serif;
  --text-display-lg: 3rem/3.5rem Sora, sans-serif;
  --text-display-md: 2.25rem/2.75rem Sora, sans-serif;
  --text-display-sm: 1.75rem/2.25rem Sora, sans-serif;
  --text-display-xs: 1.5rem/2rem Sora, sans-serif;
  
  --text-h1: 2rem/2.5rem Sora, sans-serif;
  --text-h2: 1.75rem/2.25rem Sora, sans-serif;
  --text-h3: 1.5rem/2rem Sora, sans-serif;
  --text-h4: 1.25rem/1.75rem Sora, sans-serif;
  --text-h5: 1.125rem/1.625rem Sora, sans-serif;
  --text-h6: 1rem/1.5rem Sora, sans-serif;
  
  --text-body-xl: 1.25rem/1.875rem Inter, sans-serif;
  --text-body-lg: 1.125rem/1.75rem Inter, sans-serif;
  --text-body-md: 1rem/1.5rem Inter, sans-serif;
  --text-body-sm: 0.875rem/1.25rem Inter, sans-serif;
  --text-body-xs: 0.75rem/1.125rem Inter, sans-serif;
  --text-caption: 0.6875rem/1rem Inter, sans-serif;
}
```

### Tailwind Configuration
```javascript
module.exports = {
  theme: {
    extend: {
      fontFamily: {
        display: ['Sora', 'system-ui', '-apple-system', 'Segoe UI', 'Roboto', 'sans-serif'],
        body: ['Inter', 'system-ui', '-apple-system', 'Segoe UI', 'Roboto', 'sans-serif'],
      },
      fontSize: {
        'display-xl': ['4rem', { lineHeight: '4.5rem', fontWeight: '800' }],
        'display-lg': ['3rem', { lineHeight: '3.5rem', fontWeight: '700' }],
        'display-md': ['2.25rem', { lineHeight: '2.75rem', fontWeight: '700' }],
        'display-sm': ['1.75rem', { lineHeight: '2.25rem', fontWeight: '600' }],
        'display-xs': ['1.5rem', { lineHeight: '2rem', fontWeight: '600' }],
        
        'h1': ['2rem', { lineHeight: '2.5rem', fontWeight: '700' }],
        'h2': ['1.75rem', { lineHeight: '2.25rem', fontWeight: '700' }],
        'h3': ['1.5rem', { lineHeight: '2rem', fontWeight: '600' }],
        'h4': ['1.25rem', { lineHeight: '1.75rem', fontWeight: '600' }],
        'h5': ['1.125rem', { lineHeight: '1.625rem', fontWeight: '600' }],
        'h6': ['1rem', { lineHeight: '1.5rem', fontWeight: '600' }],
        
        'body-xl': ['1.25rem', { lineHeight: '1.875rem', fontWeight: '400' }],
        'body-lg': ['1.125rem', { lineHeight: '1.75rem', fontWeight: '400' }],
        'body-md': ['1rem', { lineHeight: '1.5rem', fontWeight: '400' }],
        'body-sm': ['0.875rem', { lineHeight: '1.25rem', fontWeight: '400' }],
        'body-xs': ['0.75rem', { lineHeight: '1.125rem', fontWeight: '400' }],
        'caption': ['0.6875rem', { lineHeight: '1rem', fontWeight: '300' }],
      },
    }
  }
}
```

### Flutter Typography
```dart
class LinkorAITypography {
  static const TextStyle displayXL = TextStyle(
    fontFamily: 'Sora',
    fontSize: 64,
    fontWeight: FontWeight.w800,
    height: 1.125,
  );
  
  static const TextStyle displayLG = TextStyle(
    fontFamily: 'Sora',
    fontSize: 48,
    fontWeight: FontWeight.w700,
    height: 1.167,
  );
  
  static const TextStyle h1 = TextStyle(
    fontFamily: 'Sora',
    fontSize: 32,
    fontWeight: FontWeight.w700,
    height: 1.25,
  );
  
  static const TextStyle h2 = TextStyle(
    fontFamily: 'Sora',
    fontSize: 28,
    fontWeight: FontWeight.w700,
    height: 1.286,
  );
  
  static const TextStyle bodyMD = TextStyle(
    fontFamily: 'Inter',
    fontSize: 16,
    fontWeight: FontWeight.w400,
    height: 1.5,
  );
  
  static const TextStyle caption = TextStyle(
    fontFamily: 'Inter',
    fontSize: 11,
    fontWeight: FontWeight.w300,
    height: 1.455,
  );
  
  static TextTheme get darkTheme => TextTheme(
    displayLarge: displayXL.copyWith(color: Colors.white),
    displayMedium: displayLG.copyWith(color: Colors.white),
    headlineLarge: h1.copyWith(color: Colors.white),
    headlineMedium: h2.copyWith(color: Colors.white),
    bodyLarge: bodyMD.copyWith(color: Colors.grey[300]),
    labelSmall: caption.copyWith(color: Colors.grey[500]),
  );
}
```

## Web Font Loading

### Google Fonts Implementation
```html
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Sora:wght@400;600;700;800&display=swap" rel="stylesheet">
```

### Local Font Loading
```css
/* Sora Font Faces */
@font-face {
  font-family: 'Sora';
  font-style: normal;
  font-weight: 400;
  font-display: swap;
  src: url('../fonts/Sora-Regular.woff2') format('woff2');
}

@font-face {
  font-family: 'Sora';
  font-style: normal;
  font-weight: 600;
  font-display: swap;
  src: url('../fonts/Sora-SemiBold.woff2') format('woff2');
}

@font-face {
  font-family: 'Sora';
  font-style: normal;
  font-weight: 700;
  font-display: swap;
  src: url('../fonts/Sora-Bold.woff2') format('woff2');
}

@font-face {
  font-family: 'Sora';
  font-style: normal;
  font-weight: 800;
  font-display: swap;
  src: url('../fonts/Sora-ExtraBold.woff2') format('woff2');
}

/* Inter Font Faces */
@font-face {
  font-family: 'Inter';
  font-style: normal;
  font-weight: 300;
  font-display: swap;
  src: url('../fonts/Inter-Light.woff2') format('woff2');
}

@font-face {
  font-family: 'Inter';
  font-style: normal;
  font-weight: 400;
  font-display: swap;
  src: url('../fonts/Inter-Regular.woff2') format('woff2');
}

@font-face {
  font-family: 'Inter';
  font-style: normal;
  font-weight: 500;
  font-display: swap;
  src: url('../fonts/Inter-Medium.woff2') format('woff2');
}

@font-face {
  font-family: 'Inter';
  font-style: normal;
  font-weight: 600;
  font-display: swap;
  src: url('../fonts/Inter-SemiBold.woff2') format('woff2');
}
```

## Typography Best Practices

### Accessibility Guidelines
- **Minimum Font Size:** 16px for body text
- **Maximum Line Length:** 60-80 characters
- **Contrast Ratio:** Minimum 4.5:1 for body text
- **Text Resizing:** Support browser zoom up to 200%

### Performance Optimization
- **Font Loading:** Use `font-display: swap` for faster rendering
- **Font Subsetting:** Include only necessary characters
- **Preload Critical Fonts:** Load display fonts first
- **Compression:** Use WOFF2 format for smaller file sizes

### Responsive Typography
```css
/* Mobile First Approach */
h1 {
  font-size: 2rem;
  line-height: 2.5rem;
}

@media (min-width: 768px) {
  h1 {
    font-size: 2.5rem;
    line-height: 3rem;
  }
}

@media (min-width: 1024px) {
  h1 {
    font-size: 3rem;
    line-height: 3.5rem;
  }
}
```

### Text Styling Examples
```css
/* Hero Headline */
.hero-title {
  font: var(--text-display-lg);
  color: var(--cloud-white);
  letter-spacing: -0.02em;
  max-width: 800px;
}

/* Section Heading */
.section-heading {
  font: var(--text-h2);
  color: var(--slate-100);
  margin-bottom: 1rem;
}

/* Body Copy */
.body-copy {
  font: var(--text-body-md);
  color: var(--slate-300);
  max-width: 700px;
  margin-bottom: 1.5rem;
}

/* Call to Action */
.cta-text {
  font: var(--text-body-sm);
  color: var(--electric-blue);
  text-transform: uppercase;
  letter-spacing: 0.1em;
  font-weight: 600;
}
```

## Typography Testing

### Cross-Browser Testing
- Test font rendering across Chrome, Firefox, Safari, Edge
- Verify fallback fonts display correctly
- Check font loading performance
- Ensure text scaling works properly

### Accessibility Testing
- Use screen readers to test text content
- Verify text resizing doesn't break layout
- Test color contrast ratios
- Ensure proper heading hierarchy

### Performance Testing
- Measure font loading times
- Check cumulative layout shift (CLS)
- Monitor first contentful paint (FCP)
- Verify font file sizes are optimized