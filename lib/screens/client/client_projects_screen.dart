import 'package:flutter/material.dart';
import 'package:provider/provider.dart';

import '../../providers/providers.dart';
import '../../utils/app_localizations.dart';
import '../../utils/language_notifier.dart';
import '../../utils/task_ui_utils.dart';
import '../../widgets/app_theme.dart';
import '../shared/ai_features_screen.dart';
import 'client_task_detail_screen.dart';
import '../../models/task_models.dart'; // Tambahan untuk TaskStatus

class ClientProjectsScreen extends StatelessWidget {
  const ClientProjectsScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return const _ClientActivityView();
  }
}

class _ClientActivityView extends StatefulWidget {
  const _ClientActivityView();

  @override
  State<_ClientActivityView> createState() => _ClientActivityViewState();
}

class _ClientActivityViewState extends State<_ClientActivityView> {
  @override
  void initState() {
    super.initState();
    // Trigger load if not yet loaded
    WidgetsBinding.instance.addPostFrameCallback((_) {
      context.read<TaskProvider>().loadTasks();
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
    final taskProvider = context.watch<TaskProvider>();
    final isId = LanguageNotifier.instance.isIndonesian;

    return Scaffold(
      backgroundColor: FPal.bg,
      appBar: AppBar(
        backgroundColor: FPal.bg,
        elevation: 0,
        title: Text(
          isId ? 'Riwayat Aktivitas' : 'Activity History',
          style: const TextStyle(color: FPal.ink, fontWeight: FontWeight.w900),
        ),
        actions: [
          IconButton(
            icon: const Icon(Icons.auto_awesome_rounded, color: FPal.primary),
            tooltip: 'Fitur AI',
            onPressed: () => Navigator.push(
              context,
              MaterialPageRoute(builder: (_) => const AIFeaturesScreen()),
            ),
          ),
          IconButton(
            icon: const Icon(Icons.refresh_rounded, color: FPal.inkMuted),
            onPressed: () => context.read<TaskProvider>().refresh(),
          ),
        ],
      ),
      body: taskProvider.isLoading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: () => context.read<TaskProvider>().refresh(),
              child: ListView(
                padding: const EdgeInsets.fromLTRB(20, 8, 20, 24),
                children: [
                  // Stats row
                  Row(
                    children: [
                      _StatBadge(
                        value: '${taskProvider.activeCount}',
                        label: isId ? 'Aktif' : 'Active',
                        color: FPal.primary,
                      ),
                      const SizedBox(width: 10),
                      _StatBadge(
                        value: '${taskProvider.pendingCount}',
                        label: isId ? 'Menunggu' : 'Pending',
                        color: FPal.warning,
                      ),
                      const SizedBox(width: 10),
                      _StatBadge(
                        value: '${taskProvider.completedCount}',
                        label: isId ? 'Selesai' : 'Done',
                        color: FPal.success,
                      ),
                    ],
                  ),
                  const SizedBox(height: 16),

                  // Filter chips
                  SizedBox(
                    height: 36,
                    child: ListView(
                      scrollDirection: Axis.horizontal,
                      children: [
                        _FilterChip(
                          label: isId ? 'Semua' : 'All',
                          active: taskProvider.filterStatus == null,
                          onTap: () => context.read<TaskProvider>().setFilter(null),
                        ),
                        const SizedBox(width: 8),
                        _FilterChip(
                          label: isId ? 'Berjalan' : 'In Progress',
                          active: taskProvider.filterStatus == TaskStatus.onProgress,
                          onTap: () => context
                              .read<TaskProvider>()
                              .setFilter(TaskStatus.onProgress),
                        ),
                        const SizedBox(width: 8),
                        _FilterChip(
                          label: isId ? 'Menunggu' : 'Pending',
                          active: taskProvider.filterStatus ==
                              TaskStatus.waitingOffer,
                          onTap: () => context
                              .read<TaskProvider>()
                              .setFilter(TaskStatus.waitingOffer),
                        ),
                        const SizedBox(width: 8),
                        _FilterChip(
                          label: isId ? 'Selesai' : 'Completed',
                          active: taskProvider.filterStatus == TaskStatus.completed,
                          onTap: () => context
                              .read<TaskProvider>()
                              .setFilter(TaskStatus.completed),
                        ),
                      ],
                    ),
                  ),
                  const SizedBox(height: 16),

                  if (taskProvider.clientTasks.isEmpty)
                    _EmptyState(isIndonesian: isId)
                  else
                    ...taskProvider.clientTasks.map(
                      (task) => Padding(
                        padding: const EdgeInsets.only(bottom: 12),
                        child: _ActivityTaskCard(
                          task: task,
                          isIndonesian: isId,
                          onTap: () => Navigator.push(
                            context,
                            MaterialPageRoute(
                                builder: (_) =>
                                    ClientTaskDetailScreen(task: task)),
                          ),
                        ),
                      ),
                    ),
                ],
              ),
            ),
    );
  }
}

class _StatBadge extends StatelessWidget {
  final String value, label;
  final Color color;
  const _StatBadge(
      {required this.value, required this.label, required this.color});

  @override
  Widget build(BuildContext context) {
    return Expanded(
      child: Container(
        padding: const EdgeInsets.symmetric(vertical: 12),
        decoration: BoxDecoration(
          color: color.withValues(alpha: 0.1),
          borderRadius: BorderRadius.circular(12),
          border: Border.all(color: color.withValues(alpha: 0.2)),
        ),
        child: Column(
          children: [
            Text(value,
                style: TextStyle(
                    fontSize: 22,
                    fontWeight: FontWeight.w900,
                    color: color)),
            const SizedBox(height: 2),
            Text(label,
                style: const TextStyle(
                    fontSize: 11,
                    fontWeight: FontWeight.w700,
                    color: FPal.inkMuted)),
          ],
        ),
      ),
    );
  }
}

class _FilterChip extends StatelessWidget {
  final String label;
  final bool active;
  final VoidCallback onTap;
  const _FilterChip(
      {required this.label, required this.active, required this.onTap});

  @override
  Widget build(BuildContext context) {
    return GestureDetector(
      onTap: onTap,
      child: Container(
        padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
        decoration: BoxDecoration(
          color: active ? FPal.primary : FPal.bgCard,
          borderRadius: BorderRadius.circular(999),
          border:
              Border.all(color: active ? FPal.primary : const Color(0xFFDDE2EE)),
        ),
        child: Text(
          label,
          style: TextStyle(
              fontSize: 13,
              fontWeight: FontWeight.w700,
              color: active ? Colors.white : FPal.inkSoft),
        ),
      ),
    );
  }
}

class _ActivityTaskCard extends StatelessWidget {
  final dynamic task;
  final bool isIndonesian;
  final VoidCallback onTap;
  const _ActivityTaskCard(
      {required this.task, required this.isIndonesian, required this.onTap});

  @override
  Widget build(BuildContext context) {
    final color = taskStatusColor(task.status);
    return GestureDetector(
      onTap: onTap,
      child: Container(
        padding: const EdgeInsets.all(16),
        decoration: BoxDecoration(
          color: FPal.bgCard,
          borderRadius: BorderRadius.circular(14),
          border: Border(left: BorderSide(color: color, width: 3)),
          boxShadow: [
            BoxShadow(
                color: Colors.black.withValues(alpha: 0.05),
                blurRadius: 10,
                offset: const Offset(0, 3))
          ],
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                Expanded(
                    child: Text(task.title,
                        style: const TextStyle(
                            fontSize: 15,
                            fontWeight: FontWeight.w800,
                            color: FPal.ink))),
                Container(
                  padding:
                      const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
                  decoration: BoxDecoration(
                      color: color.withValues(alpha: 0.1),
                      borderRadius: BorderRadius.circular(999)),
                  child: Text(
                    taskStatusLabel(task.status, isIndonesian: isIndonesian),
                    style: TextStyle(
                        fontSize: 11,
                        fontWeight: FontWeight.w700,
                        color: color),
                  ),
                ),
              ],
            ),
            const SizedBox(height: 6),
            Text(task.category,
                style: const TextStyle(
                    fontSize: 12,
                    color: FPal.inkMuted,
                    fontWeight: FontWeight.w600)),
            const SizedBox(height: 10),
            Row(
              children: [
                const Icon(Icons.calendar_today_outlined,
                    size: 13, color: FPal.inkMuted),
                const SizedBox(width: 4),
                Text(
                    '${isIndonesian ? 'Tenggat' : 'Due'}: ${task.deadlineLabel}',
                    style: const TextStyle(
                        fontSize: 12, color: FPal.inkMuted)),
                const Spacer(),
                const Icon(Icons.arrow_forward_ios_rounded,
                    size: 12, color: FPal.inkMuted),
              ],
            ),
          ],
        ),
      ),
    );
  }
}

class _EmptyState extends StatelessWidget {
  final bool isIndonesian;
  const _EmptyState({required this.isIndonesian});

  @override
  Widget build(BuildContext context) {
    return Column(
      children: [
        const SizedBox(height: 60),
        const Icon(Icons.inbox_rounded, size: 64, color: FPal.inkMuted),
        const SizedBox(height: 16),
        Text(
          isIndonesian ? 'Belum ada proyek' : 'No projects yet',
          style: const TextStyle(
              fontSize: 16, fontWeight: FontWeight.w700, color: FPal.inkSoft),
        ),
      ],
    );
  }
}
