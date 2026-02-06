# LinkorAI Logo System

## Primary Logo

### Text Logo (Horizontal)
```
LINKORAI
AI that connects & amplifies
```

**Typography:**
- Font: Sora Bold, 48px
- Letter spacing: 2px
- Color: Electric Blue (#2563EB) or Cloud White (#F8FAFC) on dark backgrounds
- Tagline: Sora Regular, 14px, Neural Purple (#7C3AED)

**Usage:**
- Primary brand representation
- Website headers
- Marketing materials
- Presentations

### Icon Logo
```
[Neural Network Node Icon]
```

**Design Elements:**
- Three interconnected nodes forming an abstract "L" shape
- Central node larger, representing the AI brain
- Connection lines with subtle gradient from Electric Blue to Neural Purple
- Negative space creates a subtle "link" symbol
- Rounded corners, 8px radius

**Dimensions:**
- Square format: 512x512px
- Aspect ratio: 1:1
- Minimum size: 24x24px

### Combination Mark
```
[Icon] LINKORAI
AI that connects & amplifies
```

**Layout:**
- Icon left, text right
- Equal vertical alignment
- 16px spacing between icon and text
- Responsive stacking for mobile

## Secondary Logos

### Stacked Version
```
[Icon]
LINKORAI
AI that connects & amplifies
```

**Usage:**
- Mobile applications
- Social media profiles
- Limited horizontal space

### Wordmark Only
```
LINKORAI
```

**Typography:**
- Sora Bold, 64px
- All caps
- Electric Blue gradient to Neural Purple

**Usage:**
- Large format applications
- Merchandise
- Signage

### Icon Only
```
[Neural Network Node Icon]
```

**Usage:**
- App icons
- Favicon
- Social media
- Watermarks

## Logo Variations

### Color Variations
1. **Primary:** Electric Blue (#2563EB)
2. **Secondary:** Neural Purple (#7C3AED)
3. **Monochrome:** Pure White (#FFFFFF)
4. **Inverted:** Midnight Dark (#020617) for light backgrounds

### Background Adaptations
- **Dark backgrounds:** Primary colors
- **Light backgrounds:** Inverted or monochrome
- **Colored backgrounds:** White version with 20% opacity shadow

## Logo Clear Space and Sizing

### Clear Space Rules
- Minimum clear space: Equal to icon height
- No elements should touch the logo
- Maintain breathing room for visual impact

### Minimum Sizes
- Digital: 24x24px
- Print: 12mm x 12mm
- App icon: 1024x1024px (source file)

### Prohibited Usage
- Do not stretch or distort
- Do not change colors
- Do not add effects (drop shadows, outlines)
- Do not rotate or flip
- Do not combine with other logos
- Do not place on busy backgrounds

## Logo Files

### Required Formats
- **SVG:** Vector format for scalability
- **PNG:** Raster format with transparency
- **AI:** Adobe Illustrator source file
- **EPS:** Print-ready vector format
- **Favicon:** 32x32px PNG

### Color Variations Files
- `linkorai-logo-primary.svg`
- `linkorai-logo-secondary.svg`
- `linkorai-logo-white.svg`
- `linkorai-logo-inverted.svg`
- `linkorai-icon-primary.svg`
- `linkorai-icon-white.svg`

## Logo Animation Guidelines

### Loading Animation
- Nodes pulse in sequence
- Connection lines draw themselves
- 1.5 second duration
- Smooth easing

### Hover Effects
- Subtle scale transform (1.05x)
- Color shift towards Growth Green
- 300ms transition

### Brand Reveal
- Nodes appear one by one
- Connections form between them
- Text fades in after icon completion
- 2 second total duration

## Implementation Notes

### Web Usage
```css
.logo {
  width: 160px;
  height: auto;
  fill: var(--electric-blue);
  transition: transform 0.3s ease;
}

.logo:hover {
  transform: scale(1.05);
  fill: var(--growth-green);
}
```

### Mobile Usage
```swift
// iOS
let logo = UIImage(named: "linkorai-logo")
logoImageView.image = logo

// Android
val logo = ContextCompat.getDrawable(context, R.drawable.linkorai_logo)
logoImageView.setImageDrawable(logo)
```

### Print Usage
- Use vector formats for crisp reproduction
- Maintain minimum size requirements
- Consider paper texture and ink coverage
- Test color accuracy with print proofs