import 'package:flutter/material.dart';
import 'package:flutter/services.dart';

import '../../models/task_models.dart';
import '../../models/workflow_results.dart';
import 'package:provider/provider.dart';
import '../../providers/freelancer_provider.dart';
import '../../utils/task_ui_utils.dart';
import '../../widgets/app_theme.dart';
import '../../widgets/status_badge.dart';
import 'freelancer_upload_result_screen.dart';

class FreelancerWorkScreen extends StatefulWidget {
  const FreelancerWorkScreen({super.key});

  @override
  State<FreelancerWorkScreen> createState() => _FreelancerWorkScreenState();
}

class _FreelancerWorkScreenState extends State<FreelancerWorkScreen> {
  WorkStatus? _selectedStatus;

  @override
  Widget build(BuildContext context) {
    final works = context.watch<FreelancerProvider>().activeWorks;
    final filtered = _selectedStatus == null ? works : works.where((item) => item.status == _selectedStatus).toList();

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
          title: const Text('Active Work', style: TextStyle(color: FPal.ink, fontWeight: FontWeight.w800, fontSize: 18)),
        ),
        body: ListView(
          padding: const EdgeInsets.symmetric(horizontal: 20),
          children: [
            // Filter chips
            SingleChildScrollView(
              scrollDirection: Axis.horizontal,
              child: Row(
                children: [
                  _FilterChip(label: 'All', selected: _selectedStatus == null, onTap: () => setState(() => _selectedStatus = null)),
                  ...WorkStatus.values.map((s) => Padding(
                    padding: const EdgeInsets.only(left: 8),
                    child: _FilterChip(label: workStatusLabel(s), selected: _selectedStatus == s, onTap: () => setState(() => _selectedStatus = s)),
                  )),
                ],
              ),
            ),
            const SizedBox(height: 16),
            ...filtered.map((item) => Padding(
              padding: const EdgeInsets.only(bottom: 12),
              child: _WorkCard(item: item),
            )),
            const SizedBox(height: 40),
          ],
        ),
      ),
    );
  }
}

class _FilterChip extends StatelessWidget {
  final String label;
  final bool selected;
  final VoidCallback onTap;
  const _FilterChip({required this.label, required this.selected, required this.onTap});

  @override
  Widget build(BuildContext context) {
    return GestureDetector(
      onTap: onTap,
      child: Container(
        padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 9),
        decoration: BoxDecoration(
          color: selected ? FPal.primary : FPal.bgCard,
          borderRadius: BorderRadius.circular(20),
          border: Border.all(color: selected ? FPal.primary : const Color(0xFFDDE2EE)),
        ),
        child: Text(label, style: TextStyle(fontSize: 13, fontWeight: FontWeight.w600, color: selected ? Colors.white : FPal.inkSoft)),
      ),
    );
  }
}

class _WorkCard extends StatelessWidget {
  final FreelancerWorkItem item;
  const _WorkCard({required this.item});

  @override
  Widget build(BuildContext context) {
    final statusColor = workStatusColor(item.status);
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: FPal.bgCard,
        borderRadius: BorderRadius.circular(16),
        border: Border(left: BorderSide(color: statusColor, width: 3)),
        boxShadow: [BoxShadow(color: Colors.black.withValues(alpha: 0.06), blurRadius: 12, offset: const Offset(0, 4))],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Expanded(child: Text(item.taskTitle, style: const TextStyle(fontSize: 16, fontWeight: FontWeight.w800, color: FPal.ink))),
              const SizedBox(width: 10),
              Container(
                padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
                decoration: BoxDecoration(color: statusColor.withValues(alpha: 0.12), borderRadius: BorderRadius.circular(8)),
                child: Text(workStatusLabel(item.status), style: TextStyle(fontSize: 11, fontWeight: FontWeight.w700, color: statusColor)),
              ),
            ],
          ),
          const SizedBox(height: 6),
          Text('Client: ${item.clientName}', style: const TextStyle(fontSize: 13, color: FPal.inkMuted)),
          const SizedBox(height: 12),
          Text(item.nextStep, style: const TextStyle(fontSize: 13, color: FPal.inkSoft, height: 1.5)),
          const SizedBox(height: 14),
          Row(
            children: [
              Text(formatRupiah(item.agreedBudget), style: const TextStyle(fontSize: 14, fontWeight: FontWeight.w800, color: FPal.primary)),
              const Spacer(),
              Text('Deadline ${item.deadlineLabel}', style: const TextStyle(fontSize: 12, color: FPal.inkMuted)),
            ],
          ),
          const SizedBox(height: 10),
          ClipRRect(
            borderRadius: BorderRadius.circular(999),
            child: LinearProgressIndicator(
              value: item.progress / 100,
              minHeight: 6,
              backgroundColor: FPal.bgMuted,
              color: statusColor,
            ),
          ),
          const SizedBox(height: 14),
          Align(
            alignment: Alignment.centerRight,
            child: ElevatedButton.icon(
              onPressed: () async {
                final result = await Navigator.push<WorkSubmissionResult>(
                  context,
                  MaterialPageRoute(builder: (_) => FreelancerUploadResultScreen(item: item)),
                );
                if (result != null && context.mounted) {
                  ScaffoldMessenger.of(context).showSnackBar(
                    SnackBar(content: Text('Hasil dikirim. Status: ${taskStatusLabel(result.nextTaskStatus)}')),
                  );
                }
              },
              icon: const Icon(Icons.upload_file_rounded, size: 16),
              label: const Text('Upload Hasil'),
              style: ElevatedButton.styleFrom(
                backgroundColor: FPal.primary,
                foregroundColor: Colors.white,
                minimumSize: const Size(140, 40),
                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                textStyle: const TextStyle(fontSize: 13, fontWeight: FontWeight.w700),
              ),
            ),
          ),
        ],
      ),
    );
  }
}
