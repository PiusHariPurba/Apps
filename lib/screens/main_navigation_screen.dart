import 'package:flutter/material.dart';
import '../models/user_role.dart';
import '../utils/app_localizations.dart';
import '../utils/language_notifier.dart';
import '../widgets/app_theme.dart';
import 'client/client_home_screen.dart';
import 'client/client_projects_screen.dart';
import 'client/client_chat_screen.dart';
import 'client/client_profile_screen.dart';
import 'freelancer/freelancer_home_screen.dart';
import 'freelancer/freelancer_projects_screen.dart';
import 'freelancer/freelancer_chat_screen.dart';
import 'freelancer/freelancer_profile_screen.dart';

class MainNavigationScreen extends StatefulWidget {
  final UserRole userRole;
  const MainNavigationScreen({super.key, required this.userRole});

  @override
  State<MainNavigationScreen> createState() => _MainNavigationScreenState();
}

class _MainNavigationScreenState extends State<MainNavigationScreen>
    with TickerProviderStateMixin {
  int _index = 0;
  late List<Widget> _pages;
  late AnimationController _fadeController;
  late Animation<double> _fadeAnimation;

  @override
  void initState() {
    super.initState();
    _fadeController = AnimationController(
      vsync: this,
      duration: const Duration(milliseconds: 500),
    )..forward();
    _fadeAnimation = CurvedAnimation(
      parent: _fadeController,
      curve: Curves.easeIn,
    );

    if (widget.userRole == UserRole.client) {
      _pages = const [
        ClientHomeScreen(),
        ClientChatScreen(),
        ClientProjectsScreen(),
        ClientProfileScreen(),
      ];
    } else {
      _pages = const [
        FreelancerHomeScreen(),
        FreelancerChatScreen(),
        FreelancerProjectsScreen(),
        FreelancerProfileScreen(),
      ];
    }

    LanguageNotifier.instance.addListener(_onLangChange);
  }

  @override
  void dispose() {
    LanguageNotifier.instance.removeListener(_onLangChange);
    _fadeController.dispose();
    super.dispose();
  }

  void _onLangChange() => setState(() {});

  List<_NavItem> get _navItems {
    if (widget.userRole == UserRole.client) {
      return [
        _NavItem(Icons.feed_rounded, Icons.feed_outlined, AppL.tr('nav_feed')),
        _NavItem(Icons.chat_bubble_rounded, Icons.chat_bubble_outline_rounded, AppL.tr('nav_chat')),
        _NavItem(Icons.history_rounded, Icons.history_rounded, AppL.tr('nav_history')),
        _NavItem(Icons.person_rounded, Icons.person_outline_rounded, AppL.tr('nav_profile')),
      ];
    } else {
      return [
        _NavItem(Icons.work_rounded, Icons.work_outline_rounded, AppL.tr('nav_labor')),
        _NavItem(Icons.chat_bubble_rounded, Icons.chat_bubble_outline_rounded, AppL.tr('nav_chat')),
        _NavItem(Icons.trending_up_rounded, Icons.trending_up_rounded, AppL.tr('nav_progress')),
        _NavItem(Icons.person_rounded, Icons.person_outline_rounded, AppL.tr('nav_profile')),
      ];
    }
  }

  void _onTabTap(int index) {
    if (_index == index) return;
    setState(() => _index = index);
    _fadeController.forward(from: 0);
  }

  @override
  Widget build(BuildContext context) {
    final isFreelancer = widget.userRole == UserRole.freelancer;
    final items = _navItems;

    return Scaffold(
      body: FadeTransition(
        opacity: _fadeAnimation,
        child: IndexedStack(index: _index, children: _pages),
      ),
      bottomNavigationBar: Container(
        decoration: BoxDecoration(
          color: Colors.white,
          border: const Border(top: BorderSide(color: Color(0xFFECEAE6))),
          boxShadow: [
            BoxShadow(
              color: Colors.black.withValues(alpha: 0.06),
              blurRadius: 12,
              offset: const Offset(0, -2),
            )
          ],
        ),
        child: SafeArea(
          top: false,
          child: SizedBox(
            height: 64,
            child: Row(
              children: items.asMap().entries.map((e) {
                final active = e.key == _index;
                final item = e.value;
                return Expanded(
                  child: GestureDetector(
                    onTap: () => _onTabTap(e.key),
                    behavior: HitTestBehavior.opaque,
                    child: isFreelancer
                        ? _ForemanNavItem(item: item, active: active)
                        : _ClientNavItem(item: item, active: active),
                  ),
                );
              }).toList(),
            ),
          ),
        ),
      ),
    );
  }
}

class _ForemanNavItem extends StatelessWidget {
  final _NavItem item;
  final bool active;
  const _ForemanNavItem({required this.item, required this.active});

  @override
  Widget build(BuildContext context) {
    return Column(
      mainAxisAlignment: MainAxisAlignment.center,
      children: [
        if (active)
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 8),
            decoration: BoxDecoration(
              color: FPal.primary,
              borderRadius: BorderRadius.circular(16),
            ),
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                Icon(item.active, size: 20, color: Colors.white),
                const SizedBox(height: 2),
                Text(item.label,
                    style: const TextStyle(
                        fontSize: 10,
                        fontWeight: FontWeight.w700,
                        color: Colors.white)),
              ],
            ),
          )
        else
          Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              Icon(item.inactive, size: 22, color: FPal.inkMuted),
              const SizedBox(height: 2),
              Text(item.label,
                  style: const TextStyle(
                      fontSize: 10,
                      fontWeight: FontWeight.w500,
                      color: FPal.inkMuted)),
            ],
          ),
      ],
    );
  }
}

class _ClientNavItem extends StatelessWidget {
  final _NavItem item;
  final bool active;
  const _ClientNavItem({required this.item, required this.active});

  @override
  Widget build(BuildContext context) {
    return Column(
      mainAxisAlignment: MainAxisAlignment.center,
      children: [
        AnimatedContainer(
          duration: const Duration(milliseconds: 180),
          padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 5),
          decoration: BoxDecoration(
            color: active ? FPal.primaryLight : Colors.transparent,
            borderRadius: BorderRadius.circular(12),
          ),
          child: Icon(
            active ? item.active : item.inactive,
            size: 21,
            color: active ? FPal.primary : FPal.inkMuted,
          ),
        ),
        const SizedBox(height: 2),
        Text(
          item.label,
          style: TextStyle(
            fontSize: 10,
            fontWeight: active ? FontWeight.w800 : FontWeight.w600,
            color: active ? FPal.primary : FPal.inkMuted,
          ),
        ),
      ],
    );
  }
}

class _NavItem {
  final IconData active, inactive;
  final String label;
  const _NavItem(this.active, this.inactive, this.label);
}
