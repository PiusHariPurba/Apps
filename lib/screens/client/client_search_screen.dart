import 'package:flutter/material.dart';

import '../../models/task_models.dart';
import 'package:provider/provider.dart';
import '../../providers/freelancer_provider.dart';
import '../../widgets/app_theme.dart';
import 'client_task_detail_screen.dart';

class ClientSearchScreen extends StatefulWidget {
  const ClientSearchScreen({super.key});

  @override
  State<ClientSearchScreen> createState() => _ClientSearchScreenState();
}

class _ClientSearchScreenState extends State<ClientSearchScreen> {

  final _searchController = TextEditingController(text: 'Solo');

  String _selectedPill = 'All Roles';

  @override
  void dispose() {
    _searchController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    final tasks = context.watch<FreelancerProvider>().availableTasks;
    final query = _searchController.text.trim().toLowerCase();
    final filtered = tasks.where((t) {
      final matchesText = query.isEmpty ||
          t.title.toLowerCase().contains(query) ||
          t.category.toLowerCase().contains(query) ||
          t.clientName.toLowerCase().contains(query);
      return matchesText;
    }).toList();

    return Scaffold(
      backgroundColor: FPal.bg,
      appBar: AppBar(
        backgroundColor: FPal.bg,
        elevation: 0,
        title: const Text('Search', style: TextStyle(color: FPal.ink, fontWeight: FontWeight.w900)),
      ),
      body: Column(
        children: [
          Padding(
            padding: const EdgeInsets.fromLTRB(20, 8, 20, 12),
            child: Container(
              padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 12),
              decoration: BoxDecoration(
                color: FPal.bgCard,
                borderRadius: BorderRadius.circular(14),
                border: Border.all(color: const Color(0xFFDDE2EE)),
              ),
              child: TextField(
                controller: _searchController,
                onChanged: (_) => setState(() {}),
                decoration: const InputDecoration(
                  border: InputBorder.none,
                  enabledBorder: InputBorder.none,
                  focusedBorder: InputBorder.none,
                  icon: Icon(Icons.search_rounded, color: FPal.inkMuted),
                  hintText: 'Search',
                  hintStyle: TextStyle(color: FPal.inkMuted, fontWeight: FontWeight.w700),
                ),
              ),
            ),
          ),
          SingleChildScrollView(
            scrollDirection: Axis.horizontal,
            padding: const EdgeInsets.symmetric(horizontal: 20),
            child: Row(
              children: [
                _Pill(label: 'All Roles', active: _selectedPill == 'All Roles', onTap: () => setState(() => _selectedPill = 'All Roles')),
                const SizedBox(width: 8),
                _Pill(label: 'Remote', active: _selectedPill == 'Remote', onTap: () => setState(() => _selectedPill = 'Remote')),
                const SizedBox(width: 8),
                _Pill(label: 'Full-time', active: _selectedPill == 'Full-time', onTap: () => setState(() => _selectedPill = 'Full-time')),
                const SizedBox(width: 8),
                _Pill(label: 'Internship', active: _selectedPill == 'Internship', onTap: () => setState(() => _selectedPill = 'Internship')),
              ],
            ),
          ),
          const SizedBox(height: 8),
          Expanded(
            child: filtered.isEmpty
                ? const Center(
                    child: Text(
                      'Hasil tidak ditemukan. Cobalah\ncari dengan kata kunci lain',
                      textAlign: TextAlign.center,
                      style: TextStyle(color: FPal.inkMuted, fontWeight: FontWeight.w700, height: 1.5),
                    ),
                  )
                : ListView.builder(
                    padding: const EdgeInsets.fromLTRB(20, 14, 20, 24),
                    itemCount: filtered.length,
                    itemBuilder: (context, i) {
                      final t = filtered[i];
                      return Padding(
                        padding: const EdgeInsets.only(bottom: 12),
                        child: _JobCard(
                          title: t.title,
                          company: t.clientName,
                          location: t.location,
                          salary: t.budgetRangeLabel,
                          onTap: () {
                            final ct = ClientTask(
                              id: 'search-${t.id}',
                              title: t.title,
                              category: t.category,
                              description: t.description,
                              initialBudget: t.initialBudget,
                              deadlineLabel: t.deadlineLabel,
                              createdAtLabel: 'Oct 24, 2023',
                              status: TaskStatus.waitingOffer,
                              paymentStatus: PaymentStatus.unpaid,
                              assistanceType: t.assistanceType,
                              nearestAction: 'Review and take this project',
                              progress: 0,
                              offers: const [],
                              location: t.location,
                            );
                            Navigator.push(context, MaterialPageRoute(builder: (_) => ClientTaskDetailScreen(task: ct)));
                          },
                        ),
                      );
                    },
                  ),
          ),
        ],
      ),
    );
  }
}

class _Pill extends StatelessWidget {
  final String label;
  final bool active;
  final VoidCallback onTap;
  const _Pill({required this.label, required this.active, required this.onTap});

  @override
  Widget build(BuildContext context) {
    return GestureDetector(
      onTap: onTap,
      child: Container(
        padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 9),
        decoration: BoxDecoration(
          color: active ? FPal.primary : FPal.bgCard,
          borderRadius: BorderRadius.circular(999),
          border: Border.all(color: active ? FPal.primary : const Color(0xFFDDE2EE)),
        ),
        child: Text(
          label,
          style: TextStyle(fontSize: 12.5, fontWeight: FontWeight.w800, color: active ? Colors.white : FPal.inkSoft),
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
  final VoidCallback onTap;

  const _JobCard({
    required this.title,
    required this.company,
    required this.location,
    required this.salary,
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
          boxShadow: [BoxShadow(color: Colors.black.withValues(alpha: 0.06), blurRadius: 12, offset: const Offset(0, 4))],
        ),
        child: Row(
          children: [
            Container(
              width: 46,
              height: 46,
              decoration: BoxDecoration(color: FPal.bgMuted, borderRadius: BorderRadius.circular(14)),
              child: const Icon(Icons.apartment_rounded, color: FPal.inkMuted),
            ),
            const SizedBox(width: 12),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(title, style: const TextStyle(fontSize: 14.5, fontWeight: FontWeight.w900, color: FPal.ink)),
                  const SizedBox(height: 4),
                  Text(company, style: const TextStyle(fontSize: 12.5, fontWeight: FontWeight.w800, color: FPal.inkSoft)),
                  const SizedBox(height: 10),
                  Row(
                    children: [
                      const Icon(Icons.location_on_outlined, size: 14, color: FPal.inkMuted),
                      const SizedBox(width: 4),
                      Expanded(child: Text(location, style: const TextStyle(fontSize: 12, color: FPal.inkMuted, fontWeight: FontWeight.w700))),
                      const Icon(Icons.payments_outlined, size: 14, color: FPal.inkMuted),
                      const SizedBox(width: 4),
                      Text(salary, style: const TextStyle(fontSize: 12, color: FPal.inkMuted, fontWeight: FontWeight.w700)),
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
