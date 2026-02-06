# LinkorAI Flutter Theme Configuration

## Complete Flutter Theme Setup

This document provides the complete Flutter theme configuration for LinkorAI, including custom colors, typography, components, and utilities that maintain brand consistency across mobile applications.

## Flutter Theme Configuration

### theme.dart
```dart
import 'package:flutter/material.dart';

class LinkorAIAppTheme {
  // Brand Colors
  static const Color brandPrimary = Color(0xFF2563EB); // Electric Blue
  static const Color brandSecondary = Color(0xFF7C3AED); // Neural Purple
  static const Color brandAccent = Color(0xFF10B981); // Growth Green
  static const Color brandText = Color(0xFFF8FAFC);
  static const Color brandBackground = Color(0xFF020617);
  
  // UI Colors
  static const Color ui50 = Color(0xFFF8FAFC);
  static const Color ui100 = Color(0xFFF1F5F9);
  static const Color ui200 = Color(0xFFE2E8F0);
  static const Color ui300 = Color(0xFFCBD5E1);
  static const Color ui400 = Color(0xFF94A3B8);
  static const Color ui500 = Color(0xFF64748B);
  static const Color ui600 = Color(0xFF475569);
  static const Color ui700 = Color(0xFF334155);
  static const Color ui800 = Color(0xFF1E293B);
  static const Color ui900 = Color(0xFF0F172A);
  
  // Semantic Colors
  static const Color success = Color(0xFF10B981);
  static const Color warning = Color(0xFFF59E0B);
  static const Color error = Color(0xFFEF4444);
  static const Color info = Color(0xFF06B6D4);
  
  // Brand Gradients
  static const LinearGradient brandGradient = LinearGradient(
    begin: Alignment.topLeft,
    end: Alignment.bottomRight,
    colors: [brandPrimary, brandSecondary],
  );
  
  static const LinearGradient neuralGradient = LinearGradient(
    begin: Alignment.topRight,
    end: Alignment.bottomLeft,
    colors: [brandSecondary, brandPrimary],
  );
  
  static const LinearGradient growthGradient = LinearGradient(
    begin: Alignment.topCenter,
    end: Alignment.bottomCenter,
    colors: [brandAccent, Color(0xFF059669)],
  );

  // Text Styles
  static const TextStyle soraLight = TextStyle(
    fontFamily: 'Sora',
    fontWeight: FontWeight.w300,
    color: brandText,
  );
  
  static const TextStyle soraRegular = TextStyle(
    fontFamily: 'Sora',
    fontWeight: FontWeight.w400,
    color: brandText,
  );
  
  static const TextStyle soraMedium = TextStyle(
    fontFamily: 'Sora',
    fontWeight: FontWeight.w500,
    color: brandText,
  );
  
  static const TextStyle soraSemiBold = TextStyle(
    fontFamily: 'Sora',
    fontWeight: FontWeight.w600,
    color: brandText,
  );
  
  static const TextStyle soraBold = TextStyle(
    fontFamily: 'Sora',
    fontWeight: FontWeight.w700,
    color: brandText,
  );
  
  static const TextStyle soraExtraBold = TextStyle(
    fontFamily: 'Sora',
    fontWeight: FontWeight.w800,
    color: brandText,
  );
  
  static const TextStyle soraBlack = TextStyle(
    fontFamily: 'Sora',
    fontWeight: FontWeight.w900,
    color: brandText,
  );
  
  static const TextStyle interLight = TextStyle(
    fontFamily: 'Inter',
    fontWeight: FontWeight.w300,
    color: brandText,
  );
  
  static const TextStyle interRegular = TextStyle(
    fontFamily: 'Inter',
    fontWeight: FontWeight.w400,
    color: brandText,
  );
  
  static const TextStyle interMedium = TextStyle(
    fontFamily: 'Inter',
    fontWeight: FontWeight.w500,
    color: brandText,
  );
  
  static const TextStyle interSemiBold = TextStyle(
    fontFamily: 'Inter',
    fontWeight: FontWeight.w600,
    color: brandText,
  );
  
  static const TextStyle interBold = TextStyle(
    fontFamily: 'Inter',
    fontWeight: FontWeight.w700,
    color: brandText,
  );

  // Font Sizes
  static const double fontSizeXs = 12.0;
  static const double fontSizeSm = 14.0;
  static const double fontSizeBase = 16.0;
  static const double fontSizeLg = 18.0;
  static const double fontSizeXl = 20.0;
  static const double fontSize2Xl = 24.0;
  static const double fontSize3Xl = 30.0;
  static const double fontSize4Xl = 36.0;
  static const double fontSize5Xl = 48.0;

  // Spacing
  static const double spacingXs = 4.0;
  static const double spacingSm = 8.0;
  static const double spacingMd = 16.0;
  static const double spacingLg = 24.0;
  static const double spacingXl = 32.0;
  static const double spacing2Xl = 48.0;
  static const double spacing3Xl = 64.0;
  static const double spacing4Xl = 96.0;

  // Border Radius
  static const double radiusSm = 6.0;
  static const double radiusMd = 8.0;
  static const double radiusLg = 12.0;
  static const double radiusXl = 16.0;
  static const double radius2Xl = 24.0;

  // Shadows
  static const List<BoxShadow> brandShadow = [
    BoxShadow(
      color: Color(0x402563EB),
      blurRadius: 10.0,
      offset: Offset(0, 4),
      spreadRadius: -2,
    ),
  ];
  
  static const List<BoxShadow> neuralShadow = [
    BoxShadow(
      color: Color(0x407C3AED),
      blurRadius: 15.0,
      offset: Offset(0, 8),
      spreadRadius: -3,
    ),
  ];
  
  static const List<BoxShadow> growthShadow = [
    BoxShadow(
      color: Color(0x4010B981),
      blurRadius: 8.0,
      offset: Offset(0, 4),
      spreadRadius: -2,
    ),
  ];
  
  static const List<BoxShadow> cardShadow = [
    BoxShadow(
      color: Color(0x1A000000),
      blurRadius: 10.0,
      offset: Offset(0, 4),
      spreadRadius: 0,
    ),
  ];

  // Theme Data
  static ThemeData get lightTheme => ThemeData(
    brightness: Brightness.light,
    primaryColor: brandPrimary,
    colorScheme: ColorScheme.light(
      primary: brandPrimary,
      secondary: brandSecondary,
      surface: ui50,
      background: ui100,
      error: error,
      onPrimary: brandText,
      onSecondary: brandText,
      onSurface: ui900,
      onBackground: ui900,
      onError: brandText,
    ),
    scaffoldBackgroundColor: ui50,
    cardColor: ui50,
    canvasColor: ui50,
    dividerColor: ui300,
    textTheme: TextTheme(
      headline1: soraBlack.copyWith(fontSize: fontSize5Xl, color: ui900),
      headline2: soraExtraBold.copyWith(fontSize: fontSize4Xl, color: ui900),
      headline3: soraBold.copyWith(fontSize: fontSize3Xl, color: ui900),
      headline4: soraBold.copyWith(fontSize: fontSize2Xl, color: ui900),
      headline5: soraBold.copyWith(fontSize: fontSizeXl, color: ui900),
      headline6: soraBold.copyWith(fontSize: fontSizeLg, color: ui900),
      subtitle1: interSemiBold.copyWith(fontSize: fontSizeBase, color: ui700),
      subtitle2: interMedium.copyWith(fontSize: fontSizeSm, color: ui600),
      bodyText1: interRegular.copyWith(fontSize: fontSizeBase, color: ui800),
      bodyText2: interRegular.copyWith(fontSize: fontSizeSm, color: ui700),
      caption: interLight.copyWith(fontSize: fontSizeXs, color: ui600),
      button: interSemiBold.copyWith(fontSize: fontSizeSm, color: brandText),
      overline: interBold.copyWith(fontSize: fontSizeXs, color: ui500),
    ),
    buttonTheme: ButtonThemeData(
      buttonColor: brandPrimary,
      colorScheme: ColorScheme.light(primary: brandPrimary, secondary: brandSecondary),
      textTheme: ButtonTextTheme.normal,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(radiusLg),
      ),
      padding: EdgeInsets.symmetric(
        horizontal: spacingLg,
        vertical: spacingMd,
      ),
    ),
    elevatedButtonTheme: ElevatedButtonThemeData(
      style: ElevatedButton.styleFrom(
        primary: brandPrimary,
        onPrimary: brandText,
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(radiusLg),
        ),
        padding: EdgeInsets.symmetric(
          horizontal: spacingLg,
          vertical: spacingMd,
        ),
        textStyle: interSemiBold.copyWith(fontSize: fontSizeSm),
        elevation: 4,
        shadowColor: brandPrimary.withOpacity(0.3),
      ),
    ),
    outlinedButtonTheme: OutlinedButtonThemeData(
      style: OutlinedButton.styleFrom(
        primary: brandPrimary,
        backgroundColor: Colors.transparent,
        side: BorderSide(color: brandPrimary, width: 2),
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(radiusLg),
        ),
        padding: EdgeInsets.symmetric(
          horizontal: spacingLg,
          vertical: spacingMd,
        ),
        textStyle: interSemiBold.copyWith(fontSize: fontSizeSm),
      ),
    ),
    textButtonTheme: TextButtonThemeData(
      style: TextButton.styleFrom(
        primary: brandPrimary,
        textStyle: interSemiBold.copyWith(fontSize: fontSizeSm),
      ),
    ),
    inputDecorationTheme: InputDecorationTheme(
      filled: true,
      fillColor: ui50,
      border: OutlineInputBorder(
        borderRadius: BorderRadius.circular(radiusMd),
        borderSide: BorderSide(color: ui300, width: 1),
      ),
      enabledBorder: OutlineInputBorder(
        borderRadius: BorderRadius.circular(radiusMd),
        borderSide: BorderSide(color: ui300, width: 1),
      ),
      focusedBorder: OutlineInputBorder(
        borderRadius: BorderRadius.circular(radiusMd),
        borderSide: BorderSide(color: brandPrimary, width: 2),
      ),
      errorBorder: OutlineInputBorder(
        borderRadius: BorderRadius.circular(radiusMd),
        borderSide: BorderSide(color: error, width: 1),
      ),
      focusedErrorBorder: OutlineInputBorder(
        borderRadius: BorderRadius.circular(radiusMd),
        borderSide: BorderSide(color: error, width: 2),
      ),
      labelStyle: interMedium.copyWith(fontSize: fontSizeSm, color: ui600),
      hintStyle: interRegular.copyWith(fontSize: fontSizeSm, color: ui500),
      contentPadding: EdgeInsets.symmetric(
        horizontal: spacingMd,
        vertical: spacingSm,
      ),
    ),
    appBarTheme: AppBarTheme(
      color: ui50,
      elevation: 0,
      brightness: Brightness.light,
      iconTheme: IconThemeData(color: ui900),
      textTheme: TextTheme(
        headline6: soraBold.copyWith(fontSize: fontSizeLg, color: ui900),
      ),
      actionsIconTheme: IconThemeData(color: ui900),
    ),
    bottomNavigationBarTheme: BottomNavigationBarThemeData(
      backgroundColor: ui50,
      selectedItemColor: brandPrimary,
      unselectedItemColor: ui600,
      selectedLabelStyle: interMedium.copyWith(fontSize: fontSizeSm),
      unselectedLabelStyle: interRegular.copyWith(fontSize: fontSizeSm),
      type: BottomNavigationBarType.fixed,
      elevation: 0,
    ),
    cardTheme: CardTheme(
      color: ui50,
      elevation: 0,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(radiusMd),
      ),
      margin: EdgeInsets.all(spacingSm),
      clipBehavior: Clip.antiAlias,
    ),
    dialogTheme: DialogTheme(
      backgroundColor: ui50,
      elevation: 8,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(radiusLg),
      ),
    ),
    chipTheme: ChipThemeData(
      backgroundColor: ui100,
      selectedColor: brandPrimary,
      disabledColor: ui300,
      secondarySelectedColor: brandSecondary,
      padding: EdgeInsets.all(spacingSm),
      labelStyle: interMedium.copyWith(fontSize: fontSizeSm),
      secondaryLabelStyle: interMedium.copyWith(fontSize: fontSizeSm),
      brightness: Brightness.light,
    ),
    snackBarTheme: SnackBarThemeData(
      backgroundColor: ui900,
      actionTextColor: brandPrimary,
      contentTextStyle: interRegular.copyWith(fontSize: fontSizeSm, color: ui100),
      behavior: SnackBarBehavior.floating,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(radiusSm),
      ),
    ),
    tabBarTheme: TabBarTheme(
      labelColor: brandPrimary,
      unselectedLabelColor: ui600,
      labelStyle: interSemiBold.copyWith(fontSize: fontSizeSm),
      unselectedLabelStyle: interRegular.copyWith(fontSize: fontSizeSm),
      indicator: UnderlineTabIndicator(
        borderSide: BorderSide(color: brandPrimary, width: 2),
      ),
      indicatorSize: TabBarIndicatorSize.label,
    ),
    progressIndicatorTheme: ProgressIndicatorThemeData(
      color: brandPrimary,
      linearTrackColor: ui200,
      circularTrackColor: ui200,
    ),
  );

  static ThemeData get darkTheme => ThemeData(
    brightness: Brightness.dark,
    primaryColor: brandPrimary,
    colorScheme: ColorScheme.dark(
      primary: brandPrimary,
      secondary: brandSecondary,
      surface: ui900,
      background: ui800,
      error: error,
      onPrimary: brandText,
      onSecondary: brandText,
      onSurface: ui100,
      onBackground: ui100,
      onError: brandText,
    ),
    scaffoldBackgroundColor: ui900,
    cardColor: ui900,
    canvasColor: ui900,
    dividerColor: ui700,
    textTheme: TextTheme(
      headline1: soraBlack.copyWith(fontSize: fontSize5Xl, color: ui100),
      headline2: soraExtraBold.copyWith(fontSize: fontSize4Xl, color: ui100),
      headline3: soraBold.copyWith(fontSize: fontSize3Xl, color: ui100),
      headline4: soraBold.copyWith(fontSize: fontSize2Xl, color: ui100),
      headline5: soraBold.copyWith(fontSize: fontSizeXl, color: ui100),
      headline6: soraBold.copyWith(fontSize: fontSizeLg, color: ui100),
      subtitle1: interSemiBold.copyWith(fontSize: fontSizeBase, color: ui300),
      subtitle2: interMedium.copyWith(fontSize: fontSizeSm, color: ui400),
      bodyText1: interRegular.copyWith(fontSize: fontSizeBase, color: ui200),
      bodyText2: interRegular.copyWith(fontSize: fontSizeSm, color: ui300),
      caption: interLight.copyWith(fontSize: fontSizeXs, color: ui500),
      button: interSemiBold.copyWith(fontSize: fontSizeSm, color: brandText),
      overline: interBold.copyWith(fontSize: fontSizeXs, color: ui600),
    ),
    buttonTheme: ButtonThemeData(
      buttonColor: brandPrimary,
      colorScheme: ColorScheme.dark(primary: brandPrimary, secondary: brandSecondary),
      textTheme: ButtonTextTheme.normal,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(radiusLg),
      ),
      padding: EdgeInsets.symmetric(
        horizontal: spacingLg,
        vertical: spacingMd,
      ),
    ),
    elevatedButtonTheme: ElevatedButtonThemeData(
      style: ElevatedButton.styleFrom(
        primary: brandPrimary,
        onPrimary: brandText,
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(radiusLg),
        ),
        padding: EdgeInsets.symmetric(
          horizontal: spacingLg,
          vertical: spacingMd,
        ),
        textStyle: interSemiBold.copyWith(fontSize: fontSizeSm),
        elevation: 4,
        shadowColor: brandPrimary.withOpacity(0.3),
      ),
    ),
    outlinedButtonTheme: OutlinedButtonThemeData(
      style: OutlinedButton.styleFrom(
        primary: brandPrimary,
        backgroundColor: Colors.transparent,
        side: BorderSide(color: brandPrimary, width: 2),
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(radiusLg),
        ),
        padding: EdgeInsets.symmetric(
          horizontal: spacingLg,
          vertical: spacingMd,
        ),
        textStyle: interSemiBold.copyWith(fontSize: fontSizeSm),
      ),
    ),
    textButtonTheme: TextButtonThemeData(
      style: TextButton.styleFrom(
        primary: brandPrimary,
        textStyle: interSemiBold.copyWith(fontSize: fontSizeSm),
      ),
    ),
    inputDecorationTheme: InputDecorationTheme(
      filled: true,
      fillColor: ui800,
      border: OutlineInputBorder(
        borderRadius: BorderRadius.circular(radiusMd),
        borderSide: BorderSide(color: ui600, width: 1),
      ),
      enabledBorder: OutlineInputBorder(
        borderRadius: BorderRadius.circular(radiusMd),
        borderSide: BorderSide(color: ui600, width: 1),
      ),
      focusedBorder: OutlineInputBorder(
        borderRadius: BorderRadius.circular(radiusMd),
        borderSide: BorderSide(color: brandPrimary, width: 2),
      ),
      errorBorder: OutlineInputBorder(
        borderRadius: BorderRadius.circular(radiusMd),
        borderSide: BorderSide(color: error, width: 1),
      ),
      focusedErrorBorder: OutlineInputBorder(
        borderRadius: BorderRadius.circular(radiusMd),
        borderSide: BorderSide(color: error, width: 2),
      ),
      labelStyle: interMedium.copyWith(fontSize: fontSizeSm, color: ui400),
      hintStyle: interRegular.copyWith(fontSize: fontSizeSm, color: ui500),
      contentPadding: EdgeInsets.symmetric(
        horizontal: spacingMd,
        vertical: spacingSm,
      ),
    ),
    appBarTheme: AppBarTheme(
      color: ui900,
      elevation: 0,
      brightness: Brightness.dark,
      iconTheme: IconThemeData(color: ui100),
      textTheme: TextTheme(
        headline6: soraBold.copyWith(fontSize: fontSizeLg, color: ui100),
      ),
      actionsIconTheme: IconThemeData(color: ui100),
    ),
    bottomNavigationBarTheme: BottomNavigationBarThemeData(
      backgroundColor: ui900,
      selectedItemColor: brandPrimary,
      unselectedItemColor: ui500,
      selectedLabelStyle: interMedium.copyWith(fontSize: fontSizeSm),
      unselectedLabelStyle: interRegular.copyWith(fontSize: fontSizeSm),
      type: BottomNavigationBarType.fixed,
      elevation: 0,
    ),
    cardTheme: CardTheme(
      color: ui900,
      elevation: 0,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(radiusMd),
      ),
      margin: EdgeInsets.all(spacingSm),
      clipBehavior: Clip.antiAlias,
    ),
    dialogTheme: DialogTheme(
      backgroundColor: ui900,
      elevation: 8,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(radiusLg),
      ),
    ),
    chipTheme: ChipThemeData(
      backgroundColor: ui800,
      selectedColor: brandPrimary,
      disabledColor: ui600,
      secondarySelectedColor: brandSecondary,
      padding: EdgeInsets.all(spacingSm),
      labelStyle: interMedium.copyWith(fontSize: fontSizeSm),
      secondaryLabelStyle: interMedium.copyWith(fontSize: fontSizeSm),
      brightness: Brightness.dark,
    ),
    snackBarTheme: SnackBarThemeData(
      backgroundColor: ui900,
      actionTextColor: brandPrimary,
      contentTextStyle: interRegular.copyWith(fontSize: fontSizeSm, color: ui100),
      behavior: SnackBarBehavior.floating,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(radiusSm),
      ),
    ),
    tabBarTheme: TabBarTheme(
      labelColor: brandPrimary,
      unselectedLabelColor: ui500,
      labelStyle: interSemiBold.copyWith(fontSize: fontSizeSm),
      unselectedLabelStyle: interRegular.copyWith(fontSize: fontSizeSm),
      indicator: UnderlineTabIndicator(
        borderSide: BorderSide(color: brandPrimary, width: 2),
      ),
      indicatorSize: TabBarIndicatorSize.label,
    ),
    progressIndicatorTheme: ProgressIndicatorThemeData(
      color: brandPrimary,
      linearTrackColor: ui700,
      circularTrackColor: ui700,
    ),
  );
}
```

## Custom Widgets

### brand_button.dart
```dart
import 'package:flutter/material.dart';
import 'theme.dart';

enum BrandButtonVariant {
  primary,
  secondary,
  success,
  warning,
  error,
}

class BrandButton extends StatelessWidget {
  final String text;
  final VoidCallback onPressed;
  final BrandButtonVariant variant;
  final bool isLoading;
  final IconData? icon;
  final double? width;
  final EdgeInsetsGeometry? padding;
  final double? borderRadius;

  const BrandButton({
    Key? key,
    required this.text,
    required this.onPressed,
    this.variant = BrandButtonVariant.primary,
    this.isLoading = false,
    this.icon,
    this.width,
    this.padding,
    this.borderRadius,
  }) : super(key: key);

  @override
  Widget build(BuildContext context) {
    Color buttonColor;
    Color textColor;
    Color borderColor;
    LinearGradient? gradient;

    switch (variant) {
      case BrandButtonVariant.primary:
        gradient = LinkorAIAppTheme.brandGradient;
        textColor = LinkorAIAppTheme.brandText;
        borderColor = Colors.transparent;
        break;
      case BrandButtonVariant.secondary:
        buttonColor = Colors.transparent;
        textColor = LinkorAIAppTheme.brandPrimary;
        borderColor = LinkorAIAppTheme.brandPrimary;
        break;
      case BrandButtonVariant.success:
        gradient = LinkorAIAppTheme.growthGradient;
        textColor = LinkorAIAppTheme.brandText;
        borderColor = Colors.transparent;
        break;
      case BrandButtonVariant.warning:
        buttonColor = LinkorAIAppTheme.warning;
        textColor = LinkorAIAppTheme.brandText;
        borderColor = Colors.transparent;
        break;
      case BrandButtonVariant.error:
        buttonColor = LinkorAIAppTheme.error;
        textColor = LinkorAIAppTheme.brandText;
        borderColor = Colors.transparent;
        break;
    }

    return SizedBox(
      width: width,
      child: ElevatedButton(
        onPressed: isLoading ? null : onPressed,
        style: ElevatedButton.styleFrom(
          primary: gradient != null ? null : buttonColor,
          onPrimary: textColor,
          elevation: 4,
          shadowColor: variant == BrandButtonVariant.primary 
              ? LinkorAIAppTheme.brandPrimary.withOpacity(0.3)
              : variant == BrandButtonVariant.success
                  ? LinkorAIAppTheme.brandAccent.withOpacity(0.3)
                  : Colors.transparent,
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(borderRadius ?? LinkorAIAppTheme.radiusLg),
            side: BorderSide(
              color: borderColor,
              width: variant == BrandButtonVariant.secondary ? 2.0 : 0.0,
            ),
          ),
          padding: padding ?? EdgeInsets.symmetric(
            horizontal: LinkorAIAppTheme.spacingLg,
            vertical: LinkorAIAppTheme.spacingMd,
          ),
          textStyle: LinkorAIAppTheme.interSemiBold.copyWith(
            fontSize: LinkorAIAppTheme.fontSizeSm,
          ),
          side: BorderSide(color: borderColor),
        ),
        child: isLoading
            ? Row(
                mainAxisSize: MainAxisSize.min,
                children: [
                  SizedBox(
                    width: 16,
                    height: 16,
                    child: CircularProgressIndicator(
                      valueColor: AlwaysStoppedAnimation<Color>(
                        variant == BrandButtonVariant.secondary
                            ? LinkorAIAppTheme.brandPrimary
                            : LinkorAIAppTheme.brandText,
                      ),
                      strokeWidth: 2,
                    ),
                  ),
                  SizedBox(width: LinkorAIAppTheme.spacingSm),
                  Text(
                    'Loading...',
                    style: TextStyle(color: textColor),
                  ),
                ],
              )
            : Row(
                mainAxisSize: MainAxisSize.min,
                children: [
                  if (icon != null) ...[
                    Icon(icon, size: 18, color: textColor),
                    SizedBox(width: LinkorAIAppTheme.spacingSm),
                  ],
                  Text(
                    text,
                    style: TextStyle(color: textColor),
                  ),
                ],
              ),
      ),
    );
  }
}
```

### brand_card.dart
```dart
import 'package:flutter/material.dart';
import 'theme.dart';

class BrandCard extends StatelessWidget {
  final Widget child;
  final EdgeInsetsGeometry? padding;
  final BorderRadius? borderRadius;
  final List<BoxShadow>? boxShadow;
  final Color? color;
  final Gradient? gradient;
  final VoidCallback? onTap;
  final bool elevation;

  const BrandCard({
    Key? key,
    required this.child,
    this.padding,
    this.borderRadius,
    this.boxShadow,
    this.color,
    this.gradient,
    this.onTap,
    this.elevation = true,
  }) : super(key: key);

  @override
  Widget build(BuildContext context) {
    final card = Card(
      color: color ?? Theme.of(context).cardColor,
      shape: RoundedRectangleBorder(
        borderRadius: borderRadius ?? BorderRadius.circular(LinkorAIAppTheme.radiusMd),
      ),
      elevation: elevation ? 1 : 0,
      shadowColor: boxShadow != null ? null : Colors.black.withOpacity(0.1),
      child: Container(
        padding: padding ?? EdgeInsets.all(LinkorAIAppTheme.spacingMd),
        decoration: BoxDecoration(
          gradient: gradient,
          borderRadius: borderRadius ?? BorderRadius.circular(LinkorAIAppTheme.radiusMd),
        ),
        child: child,
      ),
    );

    if (onTap != null) {
      return InkWell(
        onTap: onTap,
        borderRadius: borderRadius ?? BorderRadius.circular(LinkorAIAppTheme.radiusMd),
        child: card,
      );
    }

    return card;
  }
}
```

### brand_input.dart
```dart
import 'package:flutter/material.dart';
import 'theme.dart';

class BrandInput extends StatelessWidget {
  final String? label;
  final String? hintText;
  final TextEditingController? controller;
  final TextInputType? keyboardType;
  final TextInputAction? textInputAction;
  final bool obscureText;
  final bool enabled;
  final String? Function(String?)? validator;
  final void Function(String)? onChanged;
  final void Function()? onEditingComplete;
  final IconData? prefixIcon;
  final IconData? suffixIcon;
  final void Function()? onSuffixIconPressed;
  final int? maxLines;
  final int? maxLength;
  final bool isRequired;

  const BrandInput({
    Key? key,
    this.label,
    this.hintText,
    this.controller,
    this.keyboardType,
    this.textInputAction,
    this.obscureText = false,
    this.enabled = true,
    this.validator,
    this.onChanged,
    this.onEditingComplete,
    this.prefixIcon,
    this.suffixIcon,
    this.onSuffixIconPressed,
    this.maxLines = 1,
    this.maxLength,
    this.isRequired = false,
  }) : super(key: key);

  @override
  Widget build(BuildContext context) {
    return TextFormField(
      controller: controller,
      keyboardType: keyboardType,
      textInputAction: textInputAction,
      obscureText: obscureText,
      enabled: enabled,
      validator: validator,
      onChanged: onChanged,
      onEditingComplete: onEditingComplete,
      maxLines: maxLines,
      maxLength: maxLength,
      style: LinkorAIAppTheme.interRegular.copyWith(
        fontSize: LinkorAIAppTheme.fontSizeBase,
        color: Theme.of(context).textTheme.bodyText1?.color,
      ),
      decoration: InputDecoration(
        labelText: label,
        hintText: hintText,
        labelStyle: LinkorAIAppTheme.interMedium.copyWith(
          fontSize: LinkorAIAppTheme.fontSizeSm,
          color: Theme.of(context).textTheme.subtitle2?.color,
        ),
        hintStyle: LinkorAIAppTheme.interRegular.copyWith(
          fontSize: LinkorAIAppTheme.fontSizeSm,
          color: Theme.of(context).textTheme.caption?.color,
        ),
        prefixIcon: prefixIcon != null
            ? Icon(prefixIcon, color: Theme.of(context).iconTheme.color)
            : null,
        suffixIcon: suffixIcon != null
            ? IconButton(
                icon: Icon(suffixIcon, color: Theme.of(context).iconTheme.color),
                onPressed: onSuffixIconPressed,
              )
            : null,
        border: OutlineInputBorder(
          borderRadius: BorderRadius.circular(LinkorAIAppTheme.radiusMd),
          borderSide: BorderSide(
            color: Theme.of(context).dividerColor,
            width: 1,
          ),
        ),
        enabledBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(LinkorAIAppTheme.radiusMd),
          borderSide: BorderSide(
            color: Theme.of(context).dividerColor,
            width: 1,
          ),
        ),
        focusedBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(LinkorAIAppTheme.radiusMd),
          borderSide: BorderSide(
            color: LinkorAIAppTheme.brandPrimary,
            width: 2,
          ),
        ),
        errorBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(LinkorAIAppTheme.radiusMd),
          borderSide: BorderSide(
            color: LinkorAIAppTheme.error,
            width: 1,
          ),
        ),
        focusedErrorBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(LinkorAIAppTheme.radiusMd),
          borderSide: BorderSide(
            color: LinkorAIAppTheme.error,
            width: 2,
          ),
        ),
        contentPadding: EdgeInsets.symmetric(
          horizontal: LinkorAIAppTheme.spacingMd,
          vertical: LinkorAIAppTheme.spacingSm,
        ),
        counterText: maxLength != null
            ? '${controller?.text.length ?? 0}/$maxLength'
            : null,
      ),
    );
  }
}
```

## Usage Examples

### main.dart
```dart
import 'package:flutter/material.dart';
import 'theme.dart';
import 'brand_button.dart';
import 'brand_card.dart';
import 'brand_input.dart';

void main() {
  runApp(const LinkorAIApp());
}

class LinkorAIApp extends StatelessWidget {
  const LinkorAIApp({Key? key}) : super(key: key);

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'LinkorAI',
      theme: LinkorAIAppTheme.lightTheme,
      darkTheme: LinkorAIAppTheme.darkTheme,
      themeMode: ThemeMode.system,
      home: const HomePage(),
      debugShowCheckedModeBanner: false,
    );
  }
}

class HomePage extends StatelessWidget {
  const HomePage({Key? key}) : super(key: key);

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('LinkorAI Brand System'),
        backgroundColor: Theme.of(context).scaffoldBackgroundColor,
        elevation: 0,
      ),
      body: Container(
        decoration: BoxDecoration(
          gradient: LinkorAIAppTheme.brandGradient,
        ),
        child: Center(
          child: BrandCard(
            borderRadius: BorderRadius.circular(LinkorAIAppTheme.radiusXl),
            gradient: LinearGradient(
              begin: Alignment.topLeft,
              end: Alignment.bottomRight,
              colors: [
                Colors.white.withOpacity(0.1),
                Colors.white.withOpacity(0.05),
              ],
            ),
            padding: EdgeInsets.all(LinkorAIAppTheme.spacingXl),
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                Text(
                  'Welcome to LinkorAI',
                  style: LinkorAIAppTheme.soraBold.copyWith(
                    fontSize: LinkorAIAppTheme.fontSize3Xl,
                    foreground: Paint()..shader = LinkorAIAppTheme.brandGradient.createShader(
                      Rect.fromLTWH(0, 0, 300, 100),
                    ),
                  ),
                ),
                SizedBox(height: LinkorAIAppTheme.spacingLg),
                BrandInput(
                  label: 'Email Address',
                  hintText: 'Enter your email',
                  prefixIcon: Icons.email,
                  keyboardType: TextInputType.emailAddress,
                  textInputAction: TextInputAction.done,
                ),
                SizedBox(height: LinkorAIAppTheme.spacingMd),
                BrandInput(
                  label: 'Password',
                  hintText: 'Enter your password',
                  prefixIcon: Icons.lock,
                  suffixIcon: Icons.visibility,
                  obscureText: true,
                  onSuffixIconPressed: () {
                    // Toggle password visibility
                  },
                ),
                SizedBox(height: LinkorAIAppTheme.spacingXl),
                BrandButton(
                  text: 'Sign In',
                  onPressed: () {
                    // Handle sign in
                  },
                  variant: BrandButtonVariant.primary,
                  width: double.infinity,
                ),
                SizedBox(height: LinkorAIAppTheme.spacingSm),
                BrandButton(
                  text: 'Create Account',
                  onPressed: () {
                    // Handle sign up
                  },
                  variant: BrandButtonVariant.secondary,
                  width: double.infinity,
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }
}
```

This comprehensive Flutter theme configuration provides LinkorAI with a complete mobile design system that maintains brand consistency while offering flexibility for different components and use cases.