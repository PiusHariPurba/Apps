import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:provider/provider.dart';

import '../../models/task_models.dart';
import '../../providers/providers.dart';
import '../../utils/app_localizations.dart';
import '../../utils/language_notifier.dart';
import '../../widgets/app_theme.dart';
import 'freelancer_search_screen.dart';
import 'freelancer_task_detail_screen.dart';
import '../shared/ai_features_screen.dart';

class FreelancerProjectsScreen extends StatefulWidget {
  const FreelancerProjectsScreen({super.key});

  @override
  State<FreelancerProjectsScreen> createState() =>
      _FreelancerProjectsScreenState();
}

class _FreelancerProjectsScreenState extends State<FreelancerProjectsScreen> {
  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      final userId = context.read<AuthProvider>().user?.id ?? '';
      context.read<FreelancerProvider>().loadData(freelancerId: userId);
    });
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
    final fp = context.watch<FreelancerProvider>();
    final isId = LanguageNotifier.instance.isIndonesian;
    final tasks = fp.availableTasks;
    final applications = fp.applications;

    return AnnotatedRegion<SystemUiOverlayStyle>(
      value: SystemUiOverlayStyle.dark,
      child: Scaffold(
        backgroundColor: FPal.bg,
        body: fp.isLoading
            ? const Center(child: CircularProgressIndicator())
            : RefreshIndicator(
                onRefresh: () {
                  final uid = context.read<AuthProvider>().user?.id ?? '';
                  return context.read<FreelancerProvider>().refresh(freelancerId: uid);
                },
                child: CustomScrollView(
                  slivers: [
                    SliverAppBar(
                      backgroundColor: FPal.bg,
                      elevation: 0,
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
                        IconButton(
                          icon: const Icon(Icons.auto_awesome_rounded,
                              color: FPal.primary),
                          tooltip: 'Fitur AI',
                          onPressed: () => Navigator.push(
                            context,
                            MaterialPageRoute(builder: (_) => const AIFeaturesScreen()),
                          ),
                        ),
                        IconButton(
                          icon: const Icon(Icons.refresh_rounded,
                              color: FPal.inkMuted),
                          onPressed: () =>
                              context.read<FreelancerProvider>().refresh(
                                freelancerId: context.read<AuthProvider>().user?.id ?? ''),
                        ),
                        Padding(
                          padding: const EdgeInsets.only(right: 16),
                          child: CircleAvatar(
                              radius: 18,
                              backgroundColor: FPal.primary,
                              child: const Icon(Icons.person,
                                  color: Colors.white, size: 18)),
                        ),
                      ],
                    ),
                    SliverPadding(
                      padding: const EdgeInsets.symmetric(horizontal: 20),
                      sliver: SliverList(
                        delegate: SliverChildListDelegate([
                          const SizedBox(height: 8),
                          Text(
                            isId ? 'Progres Pekerjaan' : 'Job Progress',
                            style: const TextStyle(
                                fontSize: 28,
                                fontWeight: FontWeight.w800,
                                color: FPal.ink,
                                letterSpacing: -0.5,
                                height: 1.1),
                          ),
                          Text(
                            isId
                                ? 'Status real-time proyek aktif.'
                                : 'Real-time status of active projects.',
                            style: const TextStyle(
                                fontSize: 13, color: FPal.inkMuted, height: 1.5),
                          ),
                          const SizedBox(height: 20),

                          // Stats row
                          Row(
                            children: [
                              _StatBox(
                                  value: '${fp.activeWorksCount}',
                                  label: isId ? 'SITUS AKTIF' : 'ACTIVE SITES'),
                              const SizedBox(width: 14),
                              _StatBox(
                                  value: '${fp.pendingApplicationsCount}',
                                  label: isId
                                      ? 'MENUNGGU KONFIRMASI'
                                      : 'PENDING CONFIRM',
                                  accent: true),
                            ],
                          ),
                          const SizedBox(height: 24),

                          // Applications
                          if (applications.isNotEmpty) ...[
                            Text(
                              isId ? 'Lamaran Saya' : 'My Applications',
                              style: const TextStyle(
                                  fontSize: 17,
                                  fontWeight: FontWeight.w700,
                                  color: FPal.ink),
                            ),
                            const SizedBox(height: 12),
                            ...applications.take(3).map((app) => Padding(
                                  padding: const EdgeInsets.only(bottom: 12),
                                  child: _ApplicationCard(
                                      app: app, isIndonesian: isId),
                                )),
                            const SizedBox(height: 8),
                          ],

                          // Available tasks
                          Text(
                            isId ? 'Lowongan Tersedia' : 'Available Jobs',
                            style: const TextStyle(
                                fontSize: 17,
                                fontWeight: FontWeight.w700,
                                color: FPal.ink),
                          ),
                          const SizedBox(height: 12),
                          ...tasks.take(4).map((task) => Padding(
                                padding: const EdgeInsets.only(bottom: 14),
                                child: _JobProgressCard(
                                  task: task,
                                  isIndonesian: isId,
                                  onTap: () => Navigator.push(
                                      context,
                                      MaterialPageRoute(
                                          builder: (_) =>
                                              FreelancerTaskDetailScreen(
                                                  task: task))),
                                ),
                              )),

                          // Find more CTA
                          GestureDetector(
                            onTap: () => Navigator.push(
                                context,
                                MaterialPageRoute(
                                    builder: (_) =>
                                        const FreelancerSearchScreen())),
                            child: Container(
                              padding: const EdgeInsets.all(20),
                              margin: const EdgeInsets.only(bottom: 20),
                              decoration: BoxDecoration(
                                color: FPal.bgCard,
                                borderRadius: BorderRadius.circular(16),
                                border: Border.all(
                                    color: const Color(0xFFDDE2EE),
                                    style: BorderStyle.solid),
                              ),
                              child: Row(
                                children: [
                                  Expanded(
                                    child: Text(
                                      isId
                                          ? '+ Tambah proyek baru'
                                          : '+ Register a new project',
                                      style: const TextStyle(
                                          fontSize: 15,
                                          fontWeight: FontWeight.w700,
                                          color: FPal.primary),
                                    ),
                                  ),
                                  const Icon(Icons.arrow_forward_rounded,
                                      color: FPal.primary),
                                ],
                              ),
                            ),
                          ),
                        ]),
                      ),
                    ),
                  ],
                ),
              ),
      ),
    );
  }
}

class _StatBox extends StatelessWidget {
  final String value, label;
  final bool accent;
  const _StatBox(
      {required this.value, required this.label, this.accent = false});

  @override
  Widget build(BuildContext context) {
    return Expanded(
      child: Container(
        padding: const EdgeInsets.all(16),
        decoration: BoxDecoration(
          color: accent ? FPal.primary : FPal.bgCard,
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
            Text(label,
                style: TextStyle(
                    fontSize: 10,
                    fontWeight: FontWeight.w700,
                    color: accent ? Colors.white60 : FPal.inkMuted,
                    letterSpacing: 0.5)),
            const SizedBox(height: 6),
            Text(value,
                style: TextStyle(
                    fontSize: 26,
                    fontWeight: FontWeight.w800,
                    color: accent ? Colors.white : FPal.ink)),
          ],
        ),
      ),
    );
  }
}

class _ApplicationCard extends StatelessWidget {
  final FreelancerApplication app;
  final bool isIndonesian;
  const _ApplicationCard({required this.app, required this.isIndonesian});

  Color get _statusColor {
    switch (app.status) {
      case OfferStatus.accepted:
        return FPal.success;
      case OfferStatus.rejected:
        return FPal.danger;
      case OfferStatus.countered:
        return FPal.warning;
      default:
        return FPal.inkMuted;
    }
  }

  String _statusLabel(bool isId) {
    switch (app.status) {
      case OfferStatus.accepted:
        return isId ? 'Diterima' : 'Accepted';
      case OfferStatus.rejected:
        return isId ? 'Ditolak' : 'Rejected';
      case OfferStatus.countered:
        return isId ? 'Ditawar Balik' : 'Countered';
      default:
        return isId ? 'Menunggu' : 'Pending';
    }
  }

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(14),
      decoration: BoxDecoration(
        color: FPal.bgCard,
        borderRadius: BorderRadius.circular(12),
        border: Border(left: BorderSide(color: _statusColor, width: 3)),
        boxShadow: [
          BoxShadow(
              color: Colors.black.withValues(alpha: 0.05),
              blurRadius: 8,
              offset: const Offset(0, 3))
        ],
      ),
      child: Row(
        children: [
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(app.taskTitle,
                    style: const TextStyle(
                        fontSize: 14,
                        fontWeight: FontWeight.w800,
                        color: FPal.ink)),
                const SizedBox(height: 2),
                Text(
                    'Rp${_formatRupiah(app.offeredBudget)} • ${app.updatedAtLabel}',
                    style: const TextStyle(
                        fontSize: 12, color: FPal.inkMuted)),
              ],
            ),
          ),
          Container(
            padding:
                const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
            decoration: BoxDecoration(
                color: _statusColor.withValues(alpha: 0.12),
                borderRadius: BorderRadius.circular(999)),
            child: Text(
              _statusLabel(isIndonesian),
              style: TextStyle(
                  fontSize: 11,
                  fontWeight: FontWeight.w700,
                  color: _statusColor),
            ),
          ),
        ],
      ),
    );
  }

  String _formatRupiah(int amount) {
    final str = amount.toString();
    final buffer = StringBuffer();
    for (int i = 0; i < str.length; i++) {
      if (i > 0 && (str.length - i) % 3 == 0) buffer.write('.');
      buffer.write(str[i]);
    }
    return buffer.toString();
  }
}

class _JobProgressCard extends StatelessWidget {
  final AvailableTask task;
  final bool isIndonesian;
  final VoidCallback onTap;
  const _JobProgressCard(
      {required this.task, required this.isIndonesian, required this.onTap});

  @override
  Widget build(BuildContext context) {
    return GestureDetector(
      onTap: onTap,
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
        child: Row(
          children: [
            Container(
              width: 44,
              height: 44,
              decoration: BoxDecoration(
                  color: FPal.bgMuted,
                  borderRadius: BorderRadius.circular(12)),
              child: const Icon(Icons.work_outline_rounded,
                  color: FPal.inkMuted, size: 20),
            ),
            const SizedBox(width: 12),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(task.title,
                      style: const TextStyle(
                          fontSize: 14,
                          fontWeight: FontWeight.w800,
                          color: FPal.ink)),
                  const SizedBox(height: 2),
                  Text(
                      '${task.clientName} • ${task.location}',
                      style: const TextStyle(
                          fontSize: 12, color: FPal.inkMuted)),
                  const SizedBox(height: 2),
                  Text(task.budgetRangeLabel,
                      style: const TextStyle(
                          fontSize: 12,
                          fontWeight: FontWeight.w700,
                          color: FPal.primary)),
                ],
              ),
            ),
            Container(
              padding:
                  const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
              decoration: BoxDecoration(
                  color: FPal.successLight,
                  borderRadius: BorderRadius.circular(999)),
              child: Text(
                isIndonesian ? 'BUKA' : 'OPEN',
                style: const TextStyle(
                    fontSize: 10,
                    fontWeight: FontWeight.w700,
                    color: FPal.success,
                    letterSpacing: 0.5),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
