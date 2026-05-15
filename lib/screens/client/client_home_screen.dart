import 'package:flutter/material.dart';

import '../../models/task_models.dart';
import 'package:provider/provider.dart';
import '../../providers/freelancer_provider.dart';
import '../../utils/app_localizations.dart';
import '../../utils/language_notifier.dart';
import '../../widgets/app_theme.dart';
import 'client_search_screen.dart';
import 'client_task_detail_screen.dart';

class ClientHomeScreen extends StatefulWidget {
  const ClientHomeScreen({super.key});

  @override
  State<ClientHomeScreen> createState() => _ClientHomeScreenState();
}

class _ClientHomeScreenState extends State<ClientHomeScreen> {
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
    final tasks = context.watch<FreelancerProvider>().availableTasks;
    final isId = LanguageNotifier.instance.isIndonesian;

    return Scaffold(
      backgroundColor: FPal.bg,
      appBar: AppBar(
        backgroundColor: FPal.bg,
        elevation: 0,
        title: Text(AppL.tr('app_name'),
            style: const TextStyle(
                color: FPal.ink, fontWeight: FontWeight.w900)),
        actions: const [
          Padding(
            padding: EdgeInsets.only(right: 14),
            child: CircleAvatar(
                radius: 16,
                backgroundColor: FPal.primary,
                child: Icon(Icons.person, color: Colors.white, size: 16)),
          ),
        ],
      ),
      body: ListView(
        padding: const EdgeInsets.fromLTRB(20, 6, 20, 24),
        children: [
          Text(AppL.tr('job_feed'),
              style: const TextStyle(
                  fontSize: 28,
                  fontWeight: FontWeight.w900,
                  color: FPal.ink,
                  letterSpacing: -0.6)),
          const SizedBox(height: 12),
          GestureDetector(
            onTap: () => Navigator.push(context,
                MaterialPageRoute(builder: (_) => const ClientSearchScreen())),
            child: Container(
              padding:
                  const EdgeInsets.symmetric(horizontal: 14, vertical: 12),
              decoration: BoxDecoration(
                color: FPal.bgCard,
                borderRadius: BorderRadius.circular(14),
                border: Border.all(color: const Color(0xFFDDE2EE)),
              ),
              child: Row(
                children: [
                  const Icon(Icons.search_rounded,
                      color: FPal.inkMuted, size: 20),
                  const SizedBox(width: 10),
                  Expanded(
                      child: Text(
                          isId ? 'Cari lowongan...' : 'Search jobs...',
                          style: const TextStyle(
                              color: FPal.inkSoft,
                              fontWeight: FontWeight.w800))),
                ],
              ),
            ),
          ),
          const SizedBox(height: 12),
          _FilterRow(
            isIndonesian: isId,
            onTapFilter: () => Navigator.push(context,
                MaterialPageRoute(builder: (_) => const ClientSearchScreen())),
          ),
          const SizedBox(height: 14),
          ...tasks.take(6).map((t) => Padding(
                padding: const EdgeInsets.only(bottom: 12),
                child: _JobCard(
                  title: t.title,
                  company: t.clientName,
                  location: t.location,
                  salary: t.budgetRangeLabel,
                  status: isId ? 'BUKA' : 'OPEN',
                  onTap: () {
                    final ct = ClientTask(
                      id: 'browse-${t.id}',
                      title: t.title,
                      category: t.category,
                      description: t.description,
                      initialBudget: t.initialBudget,
                      deadlineLabel: t.deadlineLabel,
                      createdAtLabel: 'Oct 24, 2023',
                      status: TaskStatus.waitingOffer,
                      paymentStatus: PaymentStatus.unpaid,
                      assistanceType: t.assistanceType,
                      nearestAction: isId
                          ? 'Tinjau dan ambil proyek ini'
                          : 'Review and take this project',
                      progress: 0,
                      offers: const [],
                      location: t.location,
                    );
                    Navigator.push(
                        context,
                        MaterialPageRoute(
                            builder: (_) => ClientTaskDetailScreen(task: ct)));
                  },
                ),
              )),
        ],
      ),
    );
  }
}

class _FilterRow extends StatelessWidget {
  final VoidCallback onTapFilter;
  final bool isIndonesian;
  const _FilterRow({required this.onTapFilter, required this.isIndonesian});

  @override
  Widget build(BuildContext context) {
    return Row(
      children: [
        _Pill(
            label: isIndonesian ? 'Semua' : 'All Roles',
            active: true,
            onTap: onTapFilter),
        const SizedBox(width: 8),
        _Pill(
            label: isIndonesian ? 'Jarak Jauh' : 'Remote',
            active: false,
            onTap: onTapFilter),
        const SizedBox(width: 8),
        _Pill(
            label: isIndonesian ? 'Penuh Waktu' : 'Full-time',
            active: false,
            onTap: onTapFilter),
        const SizedBox(width: 8),
        _Pill(
            label: isIndonesian ? 'Magang' : 'Internship',
            active: false,
            onTap: onTapFilter),
      ],
    );
  }
}

class _Pill extends StatelessWidget {
  final String label;
  final bool active;
  final VoidCallback onTap;
  const _Pill(
      {required this.label, required this.active, required this.onTap});

  @override
  Widget build(BuildContext context) {
    return GestureDetector(
      onTap: onTap,
      child: Container(
        padding:
            const EdgeInsets.symmetric(horizontal: 14, vertical: 9),
        decoration: BoxDecoration(
          color: active ? FPal.primary : FPal.bgCard,
          borderRadius: BorderRadius.circular(999),
          border: Border.all(
              color: active ? FPal.primary : const Color(0xFFDDE2EE)),
        ),
        child: Text(
          label,
          style: TextStyle(
              fontSize: 12.5,
              fontWeight: FontWeight.w800,
              color: active ? Colors.white : FPal.inkSoft),
        ),
      ),
    );
  }
}

class _JobCard extends StatelessWidget {
  final String title;
  final String company;
  final String location;
  final String salary;
  final String status;
  final VoidCallback onTap;

  const _JobCard({
    required this.title,
    required this.company,
    required this.location,
    required this.salary,
    required this.status,
    required this.onTap,
  });

  @override
  Widget build(BuildContext context) {
    return InkWell(
      onTap: onTap,
      borderRadius: BorderRadius.circular(16),
      child: Container(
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
        child: Row(
          children: [
            Container(
              width: 46,
              height: 46,
              decoration: BoxDecoration(
                  color: FPal.bgMuted,
                  borderRadius: BorderRadius.circular(14)),
              child:
                  const Icon(Icons.apartment_rounded, color: FPal.inkMuted),
            ),
            const SizedBox(width: 12),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    children: [
                      Expanded(
                          child: Text(title,
                              style: const TextStyle(
                                  fontSize: 14.5,
                                  fontWeight: FontWeight.w900,
                                  color: FPal.ink))),
                      Container(
                        padding: const EdgeInsets.symmetric(
                            horizontal: 10, vertical: 6),
                        decoration: BoxDecoration(
                            color: FPal.successLight,
                            borderRadius: BorderRadius.circular(999)),
                        child: Text(status,
                            style: const TextStyle(
                                fontSize: 10,
                                fontWeight: FontWeight.w900,
                                color: FPal.success,
                                letterSpacing: 0.8)),
                      ),
                    ],
                  ),
                  const SizedBox(height: 4),
                  Text(company,
                      style: const TextStyle(
                          fontSize: 12.5,
                          fontWeight: FontWeight.w800,
                          color: FPal.inkSoft)),
                  const SizedBox(height: 10),
                  Row(
                    children: [
                      const Icon(Icons.location_on_outlined,
                          size: 14, color: FPal.inkMuted),
                      const SizedBox(width: 4),
                      Expanded(
                          child: Text(location,
                              style: const TextStyle(
                                  fontSize: 12,
                                  color: FPal.inkMuted,
                                  fontWeight: FontWeight.w700))),
                      const Icon(Icons.payments_outlined,
                          size: 14, color: FPal.inkMuted),
                      const SizedBox(width: 4),
                      Text(salary,
                          style: const TextStyle(
                              fontSize: 12,
                              color: FPal.inkMuted,
                              fontWeight: FontWeight.w700)),
                    ],
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }
}
