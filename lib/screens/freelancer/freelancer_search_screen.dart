import 'package:flutter/material.dart';
import 'package:flutter/services.dart';

import '../../ai/ai_service.dart';
import '../../models/task_models.dart';
import 'package:provider/provider.dart';
import '../../providers/freelancer_provider.dart';
import '../../utils/task_ui_utils.dart';
import '../../widgets/app_theme.dart';
import 'freelancer_task_detail_screen.dart';

class FreelancerSearchScreen extends StatefulWidget {
  const FreelancerSearchScreen({super.key});

  @override
  State<FreelancerSearchScreen> createState() => _FreelancerSearchScreenState();
}

class _FreelancerSearchScreenState extends State<FreelancerSearchScreen> {
  final _searchController = TextEditingController();
  String? _selectedCategory;
  bool _useBm25 = false;

  @override
  void dispose() {
    _searchController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    final allTasks = context.watch<FreelancerProvider>().availableTasks;
    final query = _searchController.text.trim();

    // ── BM25 vs simple filter ───────────────────────────────────────────────
    List<AvailableTask> filteredTasks;
    List<double> relevanceScores = [];

    if (_useBm25 && query.isNotEmpty) {
      final results = AIService.instance.searchTasks(allTasks, query);
      filteredTasks = results.map((r) => r.task).toList();
      relevanceScores = results.map((r) => r.score).toList();
      // Apply category filter on top of BM25 results
      if (_selectedCategory != null) {
        final paired = List.generate(filteredTasks.length, (i) => MapEntry(filteredTasks[i], relevanceScores[i]))
            .where((e) => e.key.category == _selectedCategory)
            .toList();
        filteredTasks = paired.map((e) => e.key).toList();
        relevanceScores = paired.map((e) => e.value).toList();
      }
    } else {
      filteredTasks = allTasks.where((task) {
        final matchesSearch = query.isEmpty ||
            task.title.toLowerCase().contains(query.toLowerCase()) ||
            task.category.toLowerCase().contains(query.toLowerCase());
        final matchesCategory = _selectedCategory == null || task.category == _selectedCategory;
        return matchesSearch && matchesCategory;
      }).toList();
      relevanceScores = List.filled(filteredTasks.length, 1.0);
    }

    return AnnotatedRegion<SystemUiOverlayStyle>(
      value: SystemUiOverlayStyle.dark,
      child: Scaffold(
        backgroundColor: FPal.bg,
        appBar: AppBar(
          backgroundColor: FPal.bg,
          elevation: 0,
          leading: IconButton(
            icon: const Icon(Icons.arrow_back_ios_rounded, color: FPal.ink, size: 18),
            onPressed: () => Navigator.pop(context),
          ),
          title: const Text('Find Work', style: TextStyle(color: FPal.ink, fontWeight: FontWeight.w800, fontSize: 18)),
          actions: [
            IconButton(
              icon: const Icon(Icons.tune_rounded, color: FPal.primary),
              onPressed: () => _showFilterSheet(context),
            ),
          ],
        ),
        body: Column(
          children: [
            // ── Search bar + BM25 toggle ──────────────────────────────────
            Padding(
              padding: const EdgeInsets.fromLTRB(20, 0, 20, 4),
              child: Container(
                padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 4),
                decoration: BoxDecoration(
                  color: FPal.bgCard,
                  borderRadius: BorderRadius.circular(14),
                  border: Border.all(color: const Color(0xFFDDE2EE)),
                ),
                child: TextField(
                  controller: _searchController,
                  onChanged: (_) => setState(() {}),
                  decoration: const InputDecoration(
                    hintText: 'Cari tugas berdasarkan judul, kategori...',
                    hintStyle: TextStyle(color: FPal.inkMuted, fontSize: 14),
                    border: InputBorder.none,
                    enabledBorder: InputBorder.none,
                    focusedBorder: InputBorder.none,
                    icon: Icon(Icons.search_rounded, color: FPal.inkMuted, size: 20),
                    contentPadding: EdgeInsets.symmetric(vertical: 14),
                  ),
                ),
              ),
            ),
            // BM25 toggle
            Padding(
              padding: const EdgeInsets.fromLTRB(20, 4, 20, 8),
              child: GestureDetector(
                onTap: () => setState(() => _useBm25 = !_useBm25),
                child: Container(
                  padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
                  decoration: BoxDecoration(
                    color: _useBm25 ? FPal.primary.withValues(alpha: 0.1) : FPal.bgMuted,
                    borderRadius: BorderRadius.circular(10),
                    border: _useBm25 ? Border.all(color: FPal.primary.withValues(alpha: 0.4)) : null,
                  ),
                  child: Row(
                    mainAxisSize: MainAxisSize.min,
                    children: [
                      Icon(
                        Icons.search_rounded,
                        size: 14,
                        color: _useBm25 ? FPal.primary : FPal.inkMuted,
                      ),
                      const SizedBox(width: 6),
                      Text(
                        _useBm25 ? 'Pencarian BM25 Aktif' : 'Gunakan Pencarian BM25 (AI)',
                        style: TextStyle(
                          fontSize: 12,
                          fontWeight: FontWeight.w600,
                          color: _useBm25 ? FPal.primary : FPal.inkMuted,
                        ),
                      ),
                      const SizedBox(width: 4),
                      Icon(
                        _useBm25 ? Icons.toggle_on_rounded : Icons.toggle_off_rounded,
                        color: _useBm25 ? FPal.primary : FPal.inkMuted,
                        size: 20,
                      ),
                    ],
                  ),
                ),
              ),
            ),
            // BM25 info banner
            if (_useBm25 && query.isNotEmpty)
              Padding(
                padding: const EdgeInsets.fromLTRB(20, 0, 20, 8),
                child: Container(
                  padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
                  decoration: BoxDecoration(
                    color: FPal.primary.withValues(alpha: 0.06),
                    borderRadius: BorderRadius.circular(10),
                  ),
                  child: Row(
                    children: [
                      const Icon(Icons.auto_awesome_rounded, size: 13, color: FPal.primary),
                      const SizedBox(width: 6),
                      Text(
                        '${filteredTasks.length} hasil — diranking oleh algoritma BM25',
                        style: const TextStyle(fontSize: 11, color: FPal.primary, fontWeight: FontWeight.w600),
                      ),
                    ],
                  ),
                ),
              ),
            Expanded(
              child: ListView.builder(
                padding: const EdgeInsets.symmetric(horizontal: 20),
                itemCount: filteredTasks.length,
                itemBuilder: (context, i) {
                  final task = filteredTasks[i];
                  final score = relevanceScores.length > i ? relevanceScores[i] : 1.0;
                  return Padding(
                    padding: const EdgeInsets.only(bottom: 12),
                    child: GestureDetector(
                      onTap: () => Navigator.push(context, MaterialPageRoute(builder: (_) => FreelancerTaskDetailScreen(task: task))),
                      child: Container(
                        padding: const EdgeInsets.all(16),
                        decoration: BoxDecoration(
                          color: FPal.bgCard,
                          borderRadius: BorderRadius.circular(16),
                          boxShadow: [BoxShadow(color: Colors.black.withValues(alpha: 0.06), blurRadius: 12, offset: const Offset(0, 4))],
                        ),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Row(
                              children: [
                                Expanded(child: Text(task.title, style: const TextStyle(fontSize: 16, fontWeight: FontWeight.w800, color: FPal.ink))),
                                Container(
                                  padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
                                  decoration: BoxDecoration(color: FPal.primaryLight, borderRadius: BorderRadius.circular(8)),
                                  child: Text(task.category, style: const TextStyle(fontSize: 11, fontWeight: FontWeight.w700, color: FPal.primary)),
                                ),
                              ],
                            ),
                            // BM25 relevance bar
                            if (_useBm25 && query.isNotEmpty) ...[
                              const SizedBox(height: 6),
                              Row(
                                children: [
                                  const Icon(Icons.analytics_rounded, size: 12, color: FPal.primary),
                                  const SizedBox(width: 5),
                                  Text(
                                    'Relevansi BM25: ${(score * 100).round()}%',
                                    style: const TextStyle(fontSize: 11, color: FPal.primary, fontWeight: FontWeight.w600),
                                  ),
                                  const SizedBox(width: 8),
                                  Expanded(
                                    child: ClipRRect(
                                      borderRadius: BorderRadius.circular(4),
                                      child: LinearProgressIndicator(
                                        value: score,
                                        backgroundColor: FPal.bgMuted,
                                        color: FPal.primary,
                                        minHeight: 4,
                                      ),
                                    ),
                                  ),
                                ],
                              ),
                            ],
                            const SizedBox(height: 6),
                            Text(task.description, maxLines: 2, overflow: TextOverflow.ellipsis, style: const TextStyle(fontSize: 13, color: FPal.inkMuted, height: 1.5)),
                            const SizedBox(height: 12),
                            Wrap(
                              spacing: 8, runSpacing: 8,
                              children: [
                                _Chip(icon: Icons.payments_outlined, label: formatRupiah(task.initialBudget)),
                                _Chip(icon: Icons.schedule_rounded, label: task.deadlineLabel),
                                _Chip(icon: Icons.location_on_outlined, label: task.location),
                              ],
                            ),
                            const SizedBox(height: 12),
                            Row(
                              children: [
                                Text('${task.applicantsCount} pelamar • ${task.postedLabel}', style: const TextStyle(fontSize: 12, color: FPal.inkMuted)),
                                const Spacer(),
                                ElevatedButton(
                                  onPressed: () => Navigator.push(context, MaterialPageRoute(builder: (_) => FreelancerTaskDetailScreen(task: task))),
                                  style: ElevatedButton.styleFrom(
                                    backgroundColor: FPal.primary,
                                    foregroundColor: Colors.white,
                                    minimumSize: const Size(80, 36),
                                    padding: const EdgeInsets.symmetric(horizontal: 16),
                                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                                    textStyle: const TextStyle(fontSize: 12, fontWeight: FontWeight.w700),
                                  ),
                                  child: const Text('Detail'),
                                ),
                              ],
                            ),
                          ],
                        ),
                      ),
                    ),
                  );
                },
              ),
            ),
          ],
        ),
      ),
    );
  }

  void _showFilterSheet(BuildContext context) {
    const categories = [
      'Desain Grafis', 'Programming', 'Translate',
      'Data Entry', 'Akademik', 'Editing Video',
    ];
    showModalBottomSheet<void>(
      context: context,
      backgroundColor: FPal.bgCard,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(20))),
      builder: (context) => SafeArea(
        child: Padding(
          padding: const EdgeInsets.all(20),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const Text('Filter Kategori', style: TextStyle(fontSize: 17, fontWeight: FontWeight.w700, color: FPal.ink)),
              const SizedBox(height: 16),
              Wrap(
                spacing: 8, runSpacing: 8,
                children: [
                  _FilterPill('Semua', _selectedCategory == null, () { setState(() => _selectedCategory = null); Navigator.pop(context); }),
                  ...categories.map((cat) => _FilterPill(cat, _selectedCategory == cat, () { setState(() => _selectedCategory = cat); Navigator.pop(context); })),
                ],
              ),
              const SizedBox(height: 8),
            ],
          ),
        ),
      ),
    );
  }
}

class _FilterPill extends StatelessWidget {
  final String label;
  final bool selected;
  final VoidCallback onTap;
  const _FilterPill(this.label, this.selected, this.onTap);

  @override
  Widget build(BuildContext context) {
    return GestureDetector(
      onTap: onTap,
      child: Container(
        padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 9),
        decoration: BoxDecoration(
          color: selected ? FPal.primary : FPal.bgMuted,
          borderRadius: BorderRadius.circular(20),
        ),
        child: Text(label, style: TextStyle(fontSize: 13, fontWeight: FontWeight.w600, color: selected ? Colors.white : FPal.inkSoft)),
      ),
    );
  }
}

class _Chip extends StatelessWidget {
  final IconData icon;
  final String label;
  const _Chip({required this.icon, required this.label});

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
      decoration: BoxDecoration(color: FPal.bgMuted, borderRadius: BorderRadius.circular(8)),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Icon(icon, size: 13, color: FPal.primary),
          const SizedBox(width: 5),
          Text(label, style: const TextStyle(fontSize: 12, fontWeight: FontWeight.w600, color: FPal.inkSoft)),
        ],
      ),
    );
  }
}
