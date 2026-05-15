import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:flutter/services.dart';

import '../../providers/providers.dart';
import '../../utils/app_localizations.dart';
import '../../utils/language_notifier.dart';
import '../../widgets/app_theme.dart';
import '../../widgets/language_selector_card.dart';
import 'freelancer_earnings_screen.dart';
import '../role_selection_screen.dart';

class FreelancerProfileScreen extends StatefulWidget {
  const FreelancerProfileScreen({super.key});

  @override
  State<FreelancerProfileScreen> createState() => _FreelancerProfileScreenState();
}

class _FreelancerProfileScreenState extends State<FreelancerProfileScreen> {
  @override
  void initState() {
    super.initState();
    LanguageNotifier.instance.addListener(_onLangChange);
  }

  @override
  void dispose() {
    LanguageNotifier.instance.removeListener(_onLangChange);
    super.dispose();
  }

  void _onLangChange() => setState(() {});

  @override
  Widget build(BuildContext context) {
    return AnnotatedRegion<SystemUiOverlayStyle>(
      value: SystemUiOverlayStyle.dark,
      child: Scaffold(
        backgroundColor: FPal.bg,
        body: CustomScrollView(
          slivers: [
            SliverAppBar(
              backgroundColor: FPal.bg,
              elevation: 0,
              pinned: false,
              floating: true,
              leadingWidth: 48,
              leading: Padding(
                padding: const EdgeInsets.only(left: 16),
                child: Icon(Icons.menu, color: FPal.ink, size: 22),
              ),
              title: Text(AppL.tr('app_name'),
                  style: const TextStyle(
                      color: FPal.primary,
                      fontWeight: FontWeight.w800,
                      fontSize: 18,
                      letterSpacing: -0.3)),
              actions: [
                Padding(
                  padding: const EdgeInsets.only(right: 60),
                  child: Icon(Icons.settings_outlined, color: FPal.inkMuted, size: 22),
                ),
                Padding(
                  padding: const EdgeInsets.only(right: 16),
                  child: CircleAvatar(
                      radius: 18,
                      backgroundColor: FPal.ink,
                      child: const Icon(Icons.person, color: Colors.white, size: 18)),
                ),
              ],
            ),

            SliverPadding(
              padding: const EdgeInsets.symmetric(horizontal: 20),
              sliver: SliverList(
                delegate: SliverChildListDelegate([
                  const SizedBox(height: 16),

                  // Profile photo & name
                  Center(
                    child: Stack(
                      alignment: Alignment.bottomRight,
                      children: [
                        Container(
                          width: 100,
                          height: 100,
                          decoration: BoxDecoration(
                            color: FPal.ink,
                            borderRadius: BorderRadius.circular(22),
                          ),
                          child: const Icon(Icons.person_rounded, size: 50, color: Colors.white),
                        ),
                        Container(
                          width: 28,
                          height: 28,
                          decoration: BoxDecoration(
                              color: FPal.success,
                              shape: BoxShape.circle,
                              border: Border.all(color: Colors.white, width: 2)),
                          child: const Icon(Icons.verified_rounded, size: 14, color: Colors.white),
                        ),
                      ],
                    ),
                  ),
                  const SizedBox(height: 14),
                  Center(
                      child: Text(
                          context.watch<ProfileProvider>().displayName ??
                          context.watch<AuthProvider>().user?.fullName ??
                          'Ahmad Rizki',
                          style: const TextStyle(
                              fontSize: 22,
                              fontWeight: FontWeight.w800,
                              color: FPal.ink))),
                  const SizedBox(height: 4),
                  Center(
                      child: Text(AppL.tr('senior_site_supervisor'),
                          style: const TextStyle(
                              fontSize: 11,
                              fontWeight: FontWeight.w700,
                              color: FPal.inkMuted,
                              letterSpacing: 0.8))),
                  const SizedBox(height: 10),

                  // Stars
                  Row(
                    mainAxisAlignment: MainAxisAlignment.center,
                    children: [
                      ...List.generate(
                          4, (_) => const Icon(Icons.star_rounded, size: 18, color: FPal.warning)),
                      const Icon(Icons.star_half_rounded, size: 18, color: FPal.warning),
                      const SizedBox(width: 6),
                      Text('4.8 (124 ${AppL.tr('reviews')})',
                          style: const TextStyle(
                              fontSize: 13,
                              color: FPal.inkMuted,
                              fontWeight: FontWeight.w500)),
                    ],
                  ),
                  const SizedBox(height: 24),

                  // Stats row
                  Row(
                    children: [
                      Expanded(
                        child: Container(
                          padding: const EdgeInsets.all(16),
                          decoration: BoxDecoration(
                            color: FPal.bgCard,
                            borderRadius: BorderRadius.circular(14),
                            boxShadow: [
                              BoxShadow(
                                  color: Colors.black.withValues(alpha: 0.06),
                                  blurRadius: 10,
                                  offset: const Offset(0, 3))
                            ],
                          ),
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(AppL.tr('active_hours'),
                                  style: const TextStyle(
                                      fontSize: 10,
                                      fontWeight: FontWeight.w700,
                                      color: FPal.inkMuted,
                                      letterSpacing: 0.5)),
                              const SizedBox(height: 6),
                              const Row(
                                crossAxisAlignment: CrossAxisAlignment.baseline,
                                textBaseline: TextBaseline.alphabetic,
                                children: [
                                  Text('2,480',
                                      style: TextStyle(
                                          fontSize: 26,
                                          fontWeight: FontWeight.w800,
                                          color: FPal.ink)),
                                  SizedBox(width: 4),
                                  Text('+12%',
                                      style: TextStyle(
                                          fontSize: 12,
                                          fontWeight: FontWeight.w700,
                                          color: FPal.success)),
                                ],
                              ),
                            ],
                          ),
                        ),
                      ),
                      const SizedBox(width: 14),
                      Expanded(
                        child: Container(
                          padding: const EdgeInsets.all(16),
                          decoration: BoxDecoration(
                            color: FPal.primary,
                            borderRadius: BorderRadius.circular(14),
                            boxShadow: [
                              BoxShadow(
                                  color: FPal.primary.withValues(alpha: 0.3),
                                  blurRadius: 10,
                                  offset: const Offset(0, 3))
                            ],
                          ),
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(AppL.tr('reliability'),
                                  style: const TextStyle(
                                      fontSize: 10,
                                      fontWeight: FontWeight.w700,
                                      color: Colors.white60,
                                      letterSpacing: 0.5)),
                              const SizedBox(height: 6),
                              const Text('99.2%',
                                  style: TextStyle(
                                      fontSize: 26,
                                      fontWeight: FontWeight.w800,
                                      color: Colors.white)),
                            ],
                          ),
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 24),

                  // Core Expertise
                  Row(
                    children: [
                      Text(AppL.tr('core_expertise'),
                          style: const TextStyle(
                              fontSize: 17,
                              fontWeight: FontWeight.w700,
                              color: FPal.ink)),
                      const Spacer(),
                      GestureDetector(
                        onTap: () {},
                        child: Text(AppL.tr('manage'),
                            style: const TextStyle(
                                fontSize: 13,
                                fontWeight: FontWeight.w700,
                                color: FPal.primary)),
                      ),
                    ],
                  ),
                  const SizedBox(height: 14),
                  Wrap(
                    spacing: 8,
                    runSpacing: 8,
                    children: [
                      _ExpertiseChip(
                          icon: Icons.architecture_rounded,
                          label: AppL.tr('structural_steel')),
                      _ExpertiseChip(
                          icon: Icons.model_training_rounded,
                          label: AppL.tr('bim_coordination')),
                      _ExpertiseChip(
                          icon: Icons.security_rounded,
                          label: AppL.tr('osha_30')),
                      _ExpertiseChip(
                          icon: Icons.groups_rounded,
                          label: AppL.tr('team_leadership')),
                      _ExpertiseChip(
                          icon: Icons.assignment_rounded,
                          label: AppL.tr('site_reporting')),
                    ],
                  ),
                  const SizedBox(height: 24),

                  // Completed Jobs
                  Row(
                    children: [
                      Text(AppL.tr('completed_jobs'),
                          style: const TextStyle(
                              fontSize: 17,
                              fontWeight: FontWeight.w700,
                              color: FPal.ink)),
                      const Spacer(),
                      Text(AppL.tr('last_12_months'),
                          style: const TextStyle(
                              fontSize: 12,
                              color: FPal.inkMuted,
                              fontWeight: FontWeight.w500)),
                    ],
                  ),
                  const SizedBox(height: 14),
                  _CompletedJobCard(
                    title: 'Skyline Residency Phase II',
                    role: AppL.tr('lead_site_supervisor'),
                    duration: '14 ${AppL.tr('months')}',
                    status: AppL.tr('on_time'),
                    statusColor: FPal.success,
                    avatarCount: 12,
                  ),
                  const SizedBox(height: 10),
                  _CompletedJobCard(
                    title: 'Central Transit Terminal',
                    role: AppL.tr('structural_foreman'),
                    duration: '8 ${AppL.tr('months')}',
                    status: AppL.tr('done'),
                    statusColor: FPal.success,
                    avatarCount: 4,
                  ),
                  const SizedBox(height: 24),

                  // ── Language Selector ──────────────────────────────
                  const LanguageSelectorCard(),
                  const SizedBox(height: 20),

                  // Action buttons
                  Row(
                    children: [
                      Expanded(
                        child: ElevatedButton.icon(
                          onPressed: () {},
                          icon: const Icon(Icons.share_rounded, size: 18),
                          label: Text(AppL.tr('share_profile')),
                          style: ElevatedButton.styleFrom(
                            backgroundColor: FPal.primary,
                            foregroundColor: Colors.white,
                            minimumSize: const Size(double.infinity, 50),
                            shape: RoundedRectangleBorder(
                                borderRadius: BorderRadius.circular(12)),
                            textStyle: const TextStyle(
                                fontSize: 14, fontWeight: FontWeight.w700),
                          ),
                        ),
                      ),
                      const SizedBox(width: 12),
                      Expanded(
                        child: OutlinedButton.icon(
                          onPressed: () => Navigator.push(
                              context,
                              MaterialPageRoute(
                                  builder: (_) => const FreelancerEarningsScreen())),
                          icon: const Icon(Icons.download_rounded, size: 18),
                          label: Text(AppL.tr('export_cv')),
                          style: OutlinedButton.styleFrom(
                            foregroundColor: FPal.primary,
                            side: const BorderSide(color: FPal.primary, width: 1.5),
                            minimumSize: const Size(double.infinity, 50),
                            shape: RoundedRectangleBorder(
                                borderRadius: BorderRadius.circular(12)),
                            textStyle: const TextStyle(
                                fontSize: 14, fontWeight: FontWeight.w700),
                          ),
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 16),
                  OutlinedButton(
                    onPressed: () => _handleLogout(context),
                    style: OutlinedButton.styleFrom(
                      foregroundColor: FPal.danger,
                      side: const BorderSide(color: FPal.danger),
                      minimumSize: const Size(double.infinity, 50),
                      shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(12)),
                    ),
                    child: Text(AppL.tr('logout'),
                        style: const TextStyle(fontWeight: FontWeight.w700)),
                  ),
                  const SizedBox(height: 40),
                ]),
              ),
            ),
          ],
        ),
      ),
    );
  }

  static Future<void> _handleLogout(BuildContext context) async {
    await context.read<AuthProvider>().logout();
    context.read<TaskProvider>().reset();
    context.read<FreelancerProvider>().reset();
    context.read<ChatProvider>().reset();
    context.read<ProfileProvider>().reset();
    if (!context.mounted) return;
    Navigator.of(context).pushAndRemoveUntil(
      MaterialPageRoute(builder: (_) => const RoleSelectionScreen()),
      (route) => false,
    );
  }
}

class _ExpertiseChip extends StatelessWidget {
  final IconData icon;
  final String label;
  const _ExpertiseChip({required this.icon, required this.label});

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
      decoration: BoxDecoration(
        color: FPal.bgCard,
        borderRadius: BorderRadius.circular(10),
        border: Border.all(color: const Color(0xFFDDE2EE)),
        boxShadow: [
          BoxShadow(
              color: Colors.black.withValues(alpha: 0.04),
              blurRadius: 6,
              offset: const Offset(0, 2))
        ],
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Icon(icon, size: 14, color: FPal.primary),
          const SizedBox(width: 6),
          Text(label,
              style: const TextStyle(
                  fontSize: 13,
                  fontWeight: FontWeight.w600,
                  color: FPal.inkSoft)),
        ],
      ),
    );
  }
}

class _CompletedJobCard extends StatelessWidget {
  final String title, role, duration, status;
  final Color statusColor;
  final int avatarCount;
  const _CompletedJobCard(
      {required this.title,
      required this.role,
      required this.duration,
      required this.status,
      required this.statusColor,
      required this.avatarCount});

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: FPal.bgCard,
        borderRadius: BorderRadius.circular(14),
        border: Border(left: BorderSide(color: FPal.success, width: 3)),
        boxShadow: [
          BoxShadow(
              color: Colors.black.withValues(alpha: 0.05),
              blurRadius: 10,
              offset: const Offset(0, 3))
        ],
      ),
      child: Row(
        children: [
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(title,
                    style: const TextStyle(
                        fontSize: 15,
                        fontWeight: FontWeight.w700,
                        color: FPal.ink)),
                const SizedBox(height: 2),
                Text('$role • $duration',
                    style: const TextStyle(fontSize: 12, color: FPal.inkMuted)),
                const SizedBox(height: 10),
                Row(
                  children: [
                    SizedBox(
                      width: 50,
                      height: 22,
                      child: Stack(
                        children: [
                          for (int i = 0; i < 3; i++)
                            Positioned(
                              left: i * 14.0,
                              child: Container(
                                width: 22,
                                height: 22,
                                decoration: BoxDecoration(
                                  color: [FPal.primary, FPal.success, FPal.warning][i],
                                  shape: BoxShape.circle,
                                  border: Border.all(color: Colors.white, width: 1.5),
                                ),
                                child: const Icon(Icons.person_rounded,
                                    size: 12, color: Colors.white),
                              ),
                            ),
                        ],
                      ),
                    ),
                    Text('+$avatarCount',
                        style: const TextStyle(
                            fontSize: 11,
                            color: FPal.inkMuted,
                            fontWeight: FontWeight.w600)),
                    const SizedBox(width: 10),
                    Icon(Icons.check_circle_rounded, size: 14, color: statusColor),
                    const SizedBox(width: 4),
                    Text(status,
                        style: TextStyle(
                            fontSize: 12,
                            fontWeight: FontWeight.w700,
                            color: statusColor)),
                  ],
                ),
              ],
            ),
          ),
          const Icon(Icons.arrow_forward_ios_rounded, size: 14, color: FPal.inkMuted),
        ],
      ),
    );
  }
}
