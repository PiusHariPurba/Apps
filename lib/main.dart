import 'package:flutter/material.dart';
import 'package:provider/provider.dart';

import 'providers/providers.dart';
import 'screens/splash_screen.dart';
import 'utils/language_notifier.dart';
import 'widgets/app_theme.dart';
import 'widgets/language_builder.dart';

void main() async {
  WidgetsFlutterBinding.ensureInitialized();
  await LanguageNotifier.instance.init();
  runApp(const SkillBantuinApp());
}

class SkillBantuinApp extends StatelessWidget {
  const SkillBantuinApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MultiProvider(
      providers: [
        // Auth — must be first so other providers can read it
        ChangeNotifierProvider(create: (_) => AuthProvider()..init()),

        // Profile — lazy, inited after login
        ChangeNotifierProvider(create: (_) => ProfileProvider()),

        // Task — client role
        ChangeNotifierProvider(create: (_) => TaskProvider()),

        // Freelancer data
        ChangeNotifierProvider(create: (_) => FreelancerProvider()),

        // Chat — role-aware
        ChangeNotifierProvider(create: (_) => ChatProvider()),
      ],
      child: LanguageBuilder(
        builder: (context, lang) => MaterialApp(
          title: 'SkillBantuin',
          theme: buildAppTheme(),
          home: const SplashScreen(),
          debugShowCheckedModeBanner: false,
        ),
      ),
    );
  }
}
