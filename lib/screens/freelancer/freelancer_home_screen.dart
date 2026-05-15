import 'package:flutter/material.dart';
import 'package:flutter/services.dart';

import '../../models/task_models.dart';
import 'package:provider/provider.dart';
import '../../providers/freelancer_provider.dart';
import '../../utils/app_localizations.dart';
import '../../utils/language_notifier.dart';
import '../../utils/task_ui_utils.dart';
import '../../widgets/app_theme.dart';
import '../../widgets/dashboard_widgets.dart';
import '../../widgets/status_badge.dart';
import 'freelancer_projects_screen.dart';
import 'freelancer_search_screen.dart';
import 'freelancer_task_detail_screen.dart';
import 'freelancer_work_screen.dart';

class FreelancerHomeScreen extends StatefulWidget {
  const FreelancerHomeScreen({super.key});

  @override
  State<FreelancerHomeScreen> createState() => _FreelancerHomeScreenState();
}

class _FreelancerHomeScreenState extends State<FreelancerHomeScreen> {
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
    final flProvider = context.watch<FreelancerProvider>();
    final tasks = flProvider.availableTasks;
    final works = flProvider.activeWorks;

    return AnnotatedRegion<SystemUiOverlayStyle>(
      value: SystemUiOverlayStyle.dark,
      child: Scaffold(
        backgroundColor: FPal.bg,
        body: CustomScrollView(
          slivers: [
            // App Bar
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
              title: Text(
                AppL.tr('app_name'),
                style: const TextStyle(
                  color: FPal.primary,
                  fontWeight: FontWeight.w800,
                  fontSize: 18,
                  letterSpacing: -0.3,
                ),
              ),
              actions: [
                Padding(
                  padding: const EdgeInsets.only(right: 16),
                  child: CircleAvatar(
                    radius: 18,
                    backgroundColor: FPal.primary,
                    child: const Icon(Icons.person, color: Colors.white, size: 18),
                  ),
                ),
              ],
            ),

            SliverPadding(
              padding: const EdgeInsets.symmetric(horizontal: 20),
              sliver: SliverList(
                delegate: SliverChildListDelegate([
                  const SizedBox(height: 8),
                  // Header
                  Text(
                    AppL.tr('labor_management'),
                    style: const TextStyle(
                      fontSize: 11,
                      fontWeight: FontWeight.w700,
                      color: FPal.inkMuted,
                      letterSpacing: 1.2,
                    ),
                  ),
                  const SizedBox(height: 6),
                  Text(
                    AppL.tr('labor_management_title'),
                    style: const TextStyle(
                      fontSize: 28,
                      fontWeight: FontWeight.w800,
                      color: FPal.ink,
                      letterSpacing: -0.5,
                      height: 1.1,
                    ),
                  ),
                  const SizedBox(height: 4),
                  Text(
                    LanguageNotifier.instance.isIndonesian
                        ? 'Atur tugas dan pantau progres lapangan secara real-time\ndi semua sektor.'
                        : 'Organize tasks and monitor real-time site progress\nacross all sectors.',
                    style: const TextStyle(
                      fontSize: 13,
                      color: FPal.inkMuted,
                      height: 1.5,
                    ),
                  ),
                  const SizedBox(height: 24),

                  // Crew Sectors
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Text(
                          LanguageNotifier.instance.isIndonesian
                              ? 'Sektor Kru'
                              : 'Crew Sectors',
                          style: const TextStyle(
                              fontSize: 17,
                              fontWeight: FontWeight.w700,
                              color: FPal.ink)),
                      GestureDetector(
                        onTap: () => Navigator.push(context,
                            MaterialPageRoute(builder: (_) => const FreelancerSearchScreen())),
                        child: Text(AppL.tr('view_all'),
                            style: const TextStyle(
                                fontSize: 13,
                                fontWeight: FontWeight.w600,
                                color: FPal.primary)),
                      ),
                    ],
                  ),
                  const SizedBox(height: 14),

                  // Full-width sector card
                  GestureDetector(
                    onTap: () => Navigator.push(context,
                        MaterialPageRoute(builder: (_) => const FreelancerWorkScreen())),
                    child: Container(
                      padding: const EdgeInsets.all(18),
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
                          Row(
                            children: [
                              Container(
                                width: 42,
                                height: 42,
                                decoration: BoxDecoration(
                                    color: FPal.bgMuted,
                                    borderRadius: BorderRadius.circular(12)),
                                child: const Icon(Icons.handyman_rounded,
                                    color: FPal.ink, size: 20),
                              ),
                              const Spacer(),
                              Container(
                                padding: const EdgeInsets.symmetric(
                                    horizontal: 10, vertical: 5),
                                decoration: BoxDecoration(
                                    color: FPal.highDemandBg,
                                    borderRadius: BorderRadius.circular(20)),
                                child: Text(
                                    LanguageNotifier.instance.isIndonesian
                                        ? 'PERMINTAAN TINGGI'
                                        : 'HIGH DEMAND',
                                    style: const TextStyle(
                                        fontSize: 10,
                                        fontWeight: FontWeight.w700,
                                        color: FPal.highDemand,
                                        letterSpacing: 0.5)),
                              ),
                            ],
                          ),
                          const SizedBox(height: 14),
                          Text(
                              LanguageNotifier.instance.isIndonesian
                                  ? 'Konstruksi'
                                  : 'Construction',
                              style: const TextStyle(
                                  fontSize: 18,
                                  fontWeight: FontWeight.w800,
                                  color: FPal.ink)),
                          const SizedBox(height: 4),
                          Text(
                              '${works.length + 38} ${LanguageNotifier.instance.isIndonesian ? 'Anggota Kru Aktif' : 'Crew Members Active'}',
                              style: const TextStyle(
                                  fontSize: 13, color: FPal.inkMuted)),
                        ],
                      ),
                    ),
                  ),
                  const SizedBox(height: 12),

                  // Two small sector cards
                  Row(
                    children: [
                      Expanded(
                        child: GestureDetector(
                          onTap: () => Navigator.push(context,
                              MaterialPageRoute(
                                  builder: (_) => const FreelancerSearchScreen())),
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
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Container(
                                  width: 40,
                                  height: 40,
                                  decoration: BoxDecoration(
                                      color: FPal.bgMuted,
                                      borderRadius: BorderRadius.circular(10)),
                                  child: const Icon(
                                      Icons.electrical_services_rounded,
                                      color: FPal.ink,
                                      size: 20),
                                ),
                                const SizedBox(height: 14),
                                Text(
                                    LanguageNotifier.instance.isIndonesian
                                        ? 'Elektrikal'
                                        : 'Electrical',
                                    style: const TextStyle(
                                        fontSize: 15,
                                        fontWeight: FontWeight.w800,
                                        color: FPal.ink)),
                                const SizedBox(height: 4),
                                Text(
                                    LanguageNotifier.instance.isIndonesian
                                        ? '12 Tiket Tertunda'
                                        : '12 Pending Tickets',
                                    style: const TextStyle(
                                        fontSize: 12, color: FPal.inkMuted)),
                              ],
                            ),
                          ),
                        ),
                      ),
                      const SizedBox(width: 12),
                      Expanded(
                        child: GestureDetector(
                          onTap: () => Navigator.push(context,
                              MaterialPageRoute(
                                  builder: (_) => const FreelancerProjectsScreen())),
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
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Container(
                                  width: 40,
                                  height: 40,
                                  decoration: BoxDecoration(
                                      color: FPal.bgMuted,
                                      borderRadius: BorderRadius.circular(10)),
                                  child: const Icon(Icons.plumbing_rounded,
                                      color: FPal.ink, size: 20),
                                ),
                                const SizedBox(height: 14),
                                Text(
                                    LanguageNotifier.instance.isIndonesian
                                        ? 'Perpipaan'
                                        : 'Plumbing',
                                    style: const TextStyle(
                                        fontSize: 15,
                                        fontWeight: FontWeight.w800,
                                        color: FPal.ink)),
                                const SizedBox(height: 4),
                                Text(
                                    LanguageNotifier.instance.isIndonesian
                                        ? '8 Situs Berjalan'
                                        : '8 Ongoing Sites',
                                    style: const TextStyle(
                                        fontSize: 12, color: FPal.inkMuted)),
                              ],
                            ),
                          ),
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 28),

                  // Active Jobs
                  Text(
                      LanguageNotifier.instance.isIndonesian
                          ? 'Pekerjaan Aktif'
                          : 'Active Jobs',
                      style: const TextStyle(
                          fontSize: 17,
                          fontWeight: FontWeight.w700,
                          color: FPal.ink)),
                  const SizedBox(height: 14),

                  ...tasks.take(2).map((task) => Padding(
                        padding: const EdgeInsets.only(bottom: 12),
                        child: _ActiveJobCard(
                            task: task,
                            onTap: () => Navigator.push(
                                context,
                                MaterialPageRoute(
                                    builder: (_) =>
                                        FreelancerTaskDetailScreen(task: task)))),
                      )),

                  const SizedBox(height: 24),

                  // CTA Card
                  Container(
                    padding: const EdgeInsets.all(24),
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
                      children: [
                        Text(
                            LanguageNotifier.instance.isIndonesian
                                ? 'Butuh menambah tenaga kerja?'
                                : 'Need to scale your workforce?',
                            style: const TextStyle(
                                fontSize: 17,
                                fontWeight: FontWeight.w800,
                                color: FPal.ink),
                            textAlign: TextAlign.center),
                        const SizedBox(height: 8),
                        Text(
                            LanguageNotifier.instance.isIndonesian
                                ? 'Akses kumpulan sub-kontraktor bersertifikat untuk pengerahan darurat di lapangan.'
                                : 'Access our premium pool of certified sub-contractors for emergency site deployments.',
                            style: const TextStyle(
                                fontSize: 13, color: FPal.inkMuted, height: 1.5),
                            textAlign: TextAlign.center),
                        const SizedBox(height: 18),
                        GestureDetector(
                          onTap: () => Navigator.push(context,
                              MaterialPageRoute(
                                  builder: (_) => const FreelancerSearchScreen())),
                          child: Container(
                            padding: const EdgeInsets.symmetric(vertical: 14),
                            decoration: BoxDecoration(
                              border: Border.all(color: FPal.primary, width: 1.5),
                              borderRadius: BorderRadius.circular(12),
                            ),
                            child: Center(
                              child: Text(
                                  LanguageNotifier.instance.isIndonesian
                                      ? 'Minta Pengerahan'
                                      : 'Request Dispatch',
                                  style: const TextStyle(
                                      fontSize: 14,
                                      fontWeight: FontWeight.w700,
                                      color: FPal.primary)),
                            ),
                          ),
                        ),
                      ],
                    ),
                  ),
                  const SizedBox(height: 40),
                ]),
              ),
            ),
          ],
        ),
        floatingActionButton: FloatingActionButton(
          onPressed: () => Navigator.push(context,
              MaterialPageRoute(builder: (_) => const FreelancerSearchScreen())),
          backgroundColor: FPal.primary,
          child: const Icon(Icons.add, color: Colors.white),
        ),
      ),
    );
  }
}

class _ActiveJobCard extends StatelessWidget {
  final AvailableTask task;
  final VoidCallback onTap;

  const _ActiveJobCard({required this.task, required this.onTap});

  @override
  Widget build(BuildContext context) {
    return GestureDetector(
      onTap: onTap,
      child: Container(
        padding: const EdgeInsets.all(16),
        decoration: BoxDecoration(
          color: FPal.bgCard,
          borderRadius: BorderRadius.circular(16),
          border: Border(left: BorderSide(color: FPal.primary, width: 3)),
          boxShadow: [
            BoxShadow(
                color: Colors.black.withValues(alpha: 0.05),
                blurRadius: 12,
                offset: const Offset(0, 4))
          ],
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
                'PROJECT #${task.id.substring(0, 4).toUpperCase()}',
                style: const TextStyle(
                    fontSize: 10,
                    fontWeight: FontWeight.w700,
                    color: FPal.inkMuted,
                    letterSpacing: 0.8)),
            const SizedBox(height: 4),
            Text(task.title,
                style: const TextStyle(
                    fontSize: 16, fontWeight: FontWeight.w800, color: FPal.ink)),
            const SizedBox(height: 10),
            Row(
              children: [
                const Icon(Icons.location_on_outlined,
                    size: 13, color: FPal.inkMuted),
                const SizedBox(width: 4),
                Text(task.location,
                    style: const TextStyle(fontSize: 12, color: FPal.inkMuted)),
                const SizedBox(width: 16),
                const Icon(Icons.person_outline_rounded,
                    size: 13, color: FPal.inkMuted),
                const SizedBox(width: 4),
                Text(task.clientName,
                    style: const TextStyle(fontSize: 12, color: FPal.inkMuted)),
              ],
            ),
            const SizedBox(height: 14),
            ElevatedButton(
              onPressed: onTap,
              style: ElevatedButton.styleFrom(
                backgroundColor: FPal.primary,
                foregroundColor: Colors.white,
                minimumSize: const Size(120, 40),
                padding: const EdgeInsets.symmetric(horizontal: 20),
                shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(10)),
                textStyle: const TextStyle(
                    fontSize: 13, fontWeight: FontWeight.w700),
              ),
              child: Text(LanguageNotifier.instance.isIndonesian
                  ? 'Lihat Log'
                  : 'View Logs'),
            ),
          ],
        ),
      ),
    );
  }
}
