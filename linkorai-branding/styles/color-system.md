# LinkorAI Color System

## Primary Colors

### Electric Blue
- **Hex:** #2563EB
- **RGB:** 37, 99, 235
- **HSL:** 219°, 83%, 53%
- **Usage:** Primary brand color, CTAs, primary buttons, links
- **Psychology:** Trust, intelligence, technology, reliability

### Neural Purple
- **Hex:** #7C3AED
- **RGB:** 124, 58, 237
- **HSL:** 263°, 84%, 58%
- **Usage:** Secondary actions, AI features, premium elements
- **Psychology:** Creativity, innovation, AI, futuristic

### Growth Green
- **Hex:** #10B981
- **RGB:** 16, 185, 129
- **HSL:** 160°, 84%, 40%
- **Usage:** Success states, positive feedback, growth metrics
- **Psychology:** Success, progress, community, health

## Neutral Colors

### Midnight Dark
- **Hex:** #020617
- **RGB:** 2, 6, 23
- **HSL:** 228°, 84%, 5%
- **Usage:** Primary background, dark mode base
- **Psychology:** Sophistication, depth, focus

### Cloud White
- **Hex:** #F8FAFC
- **RGB:** 248, 250, 252
- **HSL:** 210°, 25%, 98%
- **Usage:** Text, cards, light backgrounds
- **Psychology:** Clarity, simplicity, cleanliness

### Additional Neutrals
- **Slate 50:** #F1F5F9 (Borders, dividers)
- **Slate 100:** #E2E8F0 (Secondary backgrounds)
- **Slate 200:** #CBD5E1 (Disabled states)
- **Slate 300:** #94A3B8 (Secondary text)
- **Slate 400:** #64748B (Muted text)
- **Slate 500:** #475569 (Body text)
- **Slate 600:** #334155 (Headers)
- **Slate 700:** #1E293B (Dark text)
- **Slate 800:** #0F172A (Deep dark)
- **Slate 900:** #020617 (Darkest)

## Accent Colors

### Warning Orange
- **Hex:** #F59E0B
- **RGB:** 245, 158, 11
- **HSL:** 34°, 92%, 50%
- **Usage:** Warnings, notifications, attention
- **Psychology:** Caution, energy, visibility

### Error Red
- **Hex:** #EF4444
- **RGB:** 239, 68, 68
- **HSL:** 0°, 84%, 60%
- **Usage:** Errors, destructive actions, alerts
- **Psychology:** Danger, urgency, stop

### Info Cyan
- **Hex:** #06B6D4
- **RGB:** 6, 182, 212
- **HSL:** 188°, 95%, 43%
- **Usage:** Information, help text, notifications
- **Psychology:** Calm, trustworthy, informative

## Color Usage Rules

### Primary Color Application
1. **Brand Elements:** Logo, primary buttons, key CTAs
2. **Interactive States:** Hover, active, focus states
3. **Data Visualization:** Charts, graphs, metrics
4. **Navigation:** Active states, selected items

### Secondary Color Application
1. **Supporting Elements:** Secondary buttons, badges
2. **AI Features:** Neural network visualizations
3. **Premium Content:** Pro features, upgrades
4. **Status Indicators:** Success, warning, info

### Background Color Rules
1. **Dark Mode First:** Midnight Dark as primary background
2. **Layering:** Use neutral hierarchy for depth
3. **Contrast:** Maintain 4.5:1 ratio for accessibility
4. **Glassmorphism:** 80% opacity with blur effects

### Text Color Rules
1. **Primary Text:** Cloud White on dark, Slate 800 on light
2. **Secondary Text:** Slate 300 for muted content
3. **Links:** Electric Blue with hover states
4. **Error Text:** Error Red for validation messages

## Color Combinations

### Primary Brand Palette
```
Background: Midnight Dark (#020617)
Text: Cloud White (#F8FAFC)
Primary: Electric Blue (#2563EB)
Secondary: Neural Purple (#7C3AED)
Accent: Growth Green (#10B981)
```

### Light Theme Palette
```
Background: Cloud White (#F8FAFC)
Text: Slate 800 (#0F172A)
Primary: Electric Blue (#2563EB)
Secondary: Neural Purple (#7C3AED)
Accent: Growth Green (#10B981)
```

### Data Visualization Palette
```
Series 1: Electric Blue (#2563EB)
Series 2: Neural Purple (#7C3AED)
Series 3: Growth Green (#10B981)
Series 4: Info Cyan (#06B6D4)
Series 5: Warning Orange (#F59E0B)
Series 6: Slate 400 (#64748B)
```

## Accessibility Guidelines

### Contrast Requirements
- **Large Text:** Minimum 3:1 ratio
- **Body Text:** Minimum 4.5:1 ratio
- **UI Elements:** Minimum 3:1 ratio
- **Focus Indicators:** Minimum 3:1 ratio

### Color Blindness Considerations
- Use patterns in addition to colors for charts
- Ensure information isn't conveyed by color alone
- Test with common color blindness simulators
- Provide text alternatives for color-coded information

### Implementation Examples

#### CSS Custom Properties
```css
:root {
  /* Primary Colors */
  --electric-blue-50: #EFF6FF;
  --electric-blue-100: #DBEAFE;
  --electric-blue-500: #2563EB;
  --electric-blue-600: #1D4ED8;
  --electric-blue-700: #1E40AF;
  
  /* Secondary Colors */
  --neural-purple-500: #7C3AED;
  --neural-purple-600: #6B21A8;
  --neural-purple-700: #581C87;
  
  /* Neutrals */
  --midnight-dark: #020617;
  --cloud-white: #F8FAFC;
  --slate-100: #E2E8F0;
  --slate-300: #94A3B8;
  --slate-500: #475569;
  --slate-700: #1E293B;
  
  /* Semantic Colors */
  --growth-green-500: #10B981;
  --warning-orange-500: #F59E0B;
  --error-red-500: #EF4444;
  --info-cyan-500: #06B6D4;
}
```

#### Tailwind Configuration
```javascript
module.exports = {
  theme: {
    extend: {
      colors: {
        'electric-blue': {
          50: '#EFF6FF',
          100: '#DBEAFE',
          500: '#2563EB',
          600: '#1D4ED8',
          700: '#1E40AF',
        },
        'neural-purple': {
          500: '#7C3AED',
          600: '#6B21A8',
          700: '#581C87',
        },
        'midnight-dark': '#020617',
        'cloud-white': '#F8FAFC',
        'growth-green': '#10B981',
      }
    }
  }
}
```

#### Flutter Theme
```dart
class LinkorAITheme {
  static const Color electricBlue = Color(0xFF2563EB);
  static const Color neuralPurple = Color(0xFF7C3AED);
  static const Color growthGreen = Color(0xFF10B981);
  static const Color midnightDark = Color(0xFF020617);
  static const Color cloudWhite = Color(0xFFF8FAFC);
  
  static ThemeData get darkTheme => ThemeData(
    brightness: Brightness.dark,
    primaryColor: electricBlue,
    scaffoldBackgroundColor: midnightDark,
    colorScheme: ColorScheme.dark(
      primary: electricBlue,
      secondary: neuralPurple,
      background: midnightDark,
      surface: cloudWhite,
    ),
  );
}
```

## Color Testing

### Tools for Validation
- **WebAIM Contrast Checker:** Verify contrast ratios
- **Color Oracle:** Simulate color blindness
- **Stark Plugin:** Design tool integration
- **axe DevTools:** Automated accessibility testing

### Testing Checklist
- [ ] All text meets contrast requirements
- [ ] Interactive elements have sufficient contrast
- [ ] Focus indicators are visible
- [ ] Color combinations work for color blindness
- [ ] Dark and light themes are balanced
- [ ] Brand colors maintain consistency across platforms