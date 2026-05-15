import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../providers/providers.dart';
import '../../utils/app_localizations.dart';
import '../../utils/language_notifier.dart';
import '../../widgets/app_theme.dart';
import '../../widgets/language_selector_card.dart';
import '../role_selection_screen.dart';

class ClientProfileScreen extends StatefulWidget {
  const ClientProfileScreen({super.key});

  @override
  State<ClientProfileScreen> createState() => _ClientProfileScreenState();
}

class _ClientProfileScreenState extends State<ClientProfileScreen> {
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
    return Scaffold(
      backgroundColor: FPal.bg,
      appBar: AppBar(
        backgroundColor: FPal.bg,
        elevation: 0,
        title: Text(AppL.tr('profile'),
            style: const TextStyle(
                color: FPal.ink, fontWeight: FontWeight.w900)),
        actions: [
          IconButton(
              icon: const Icon(Icons.edit_outlined, color: FPal.ink),
              onPressed: () {})
        ],
      ),
      body: ListView(
        padding: const EdgeInsets.fromLTRB(20, 8, 20, 24),
        children: [
          _buildProfileHeader(),
          const SizedBox(height: 18),

          // Company Details
          _ProfileCard(
            title: AppL.tr('company_details'),
            rows: [
              _ProfileRowData(label: AppL.tr('industry'), value: 'Technology'),
              _ProfileRowData(label: AppL.tr('location'), value: 'Jakarta, Indonesia'),
              _ProfileRowData(label: AppL.tr('joined'), value: 'Januari 2024'),
              _ProfileRowData(
                  label: AppL.tr('total_projects'),
                  value: '12 ${AppL.tr('projects')}'),
            ],
          ),
          const SizedBox(height: 12),

          // Payment Methods
          _ProfileCard(
            title: AppL.tr('payment_methods'),
            rows: [
              _ProfileRowData(label: AppL.tr('card'), value: 'Visa •••• 4242'),
              _ProfileRowData(label: AppL.tr('bank'), value: 'BCA - 1234567890'),
            ],
          ),
          const SizedBox(height: 12),

          // Settings
          _ProfileCard(
            title: AppL.tr('settings'),
            rows: [
              _ProfileRowData(
                  label: AppL.tr('email'), value: AppL.tr('verified')),
              _ProfileRowData(
                  label: AppL.tr('phone'), value: AppL.tr('verified')),
              _ProfileRowData(
                  label: AppL.tr('notifications'), value: AppL.tr('enabled')),
              _ProfileRowData(
                  label: AppL.tr('security'), value: AppL.tr('2fa_active')),
            ],
          ),
          const SizedBox(height: 18),

          // ── Language Selector ──────────────────────────────
          const LanguageSelectorCard(),
          const SizedBox(height: 18),

          // Logout
          OutlinedButton.icon(
            onPressed: () => _handleLogout(context),
            style: OutlinedButton.styleFrom(
              foregroundColor: FPal.danger,
              side: const BorderSide(color: Color(0xFFFECACA)),
              minimumSize: const Size(double.infinity, 50),
              shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(12)),
              textStyle: const TextStyle(fontWeight: FontWeight.w800),
            ),
            icon: const Icon(Icons.logout_rounded, size: 18),
            label: Text(AppL.tr('logout')),
          ),
          const SizedBox(height: 24),
        ],
      ),
    );
  }

  Widget _buildProfileHeader() {
    return Center(
      child: Column(
        children: [
          Container(
            width: 100,
            height: 100,
            decoration: const BoxDecoration(
              color: FPal.primaryLight,
              shape: BoxShape.circle,
            ),
            child: const Icon(Icons.business, size: 50, color: FPal.primary),
          ),
          const SizedBox(height: 12),
          Text(
            context.watch<AuthProvider>().user?.fullName ?? 'Executive Curator',
            style: TextStyle(
                fontSize: 20,
                fontWeight: FontWeight.w900,
                color: FPal.ink),
          ),
          const SizedBox(height: 4),
          Text(
            context.watch<AuthProvider>().user?.email ?? 'executive@skillbantuin.com',
            style: TextStyle(color: FPal.inkMuted, fontWeight: FontWeight.w700),
          ),
        ],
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

class _ProfileCard extends StatelessWidget {
  final String title;
  final List<_ProfileRowData> rows;
  const _ProfileCard({required this.title, required this.rows});

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: FPal.bgCard,
        borderRadius: BorderRadius.circular(16),
        boxShadow: [
          BoxShadow(
              color: Colors.black.withValues(alpha: 0.06),
              blurRadius: 12,
              offset: const Offset(0, 4))
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(title,
              style: const TextStyle(
                  fontSize: 14,
                  fontWeight: FontWeight.w900,
                  color: FPal.ink)),
          const SizedBox(height: 10),
          ...rows.asMap().entries.map((entry) {
            final row = entry.value;
            final isLast = entry.key == rows.length - 1;
            return Padding(
              padding: EdgeInsets.only(bottom: isLast ? 0 : 10),
              child: Row(
                children: [
                  Expanded(
                      child: Text(row.label,
                          style: const TextStyle(
                              color: FPal.inkMuted,
                              fontWeight: FontWeight.w700))),
                  Text(row.value,
                      style: const TextStyle(
                          color: FPal.ink, fontWeight: FontWeight.w800)),
                ],
              ),
            );
          }),
        ],
      ),
    );
  }
}

class _ProfileRowData {
  final String label;
  final String value;
  const _ProfileRowData({required this.label, required this.value});
}
