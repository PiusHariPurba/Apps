import 'package:flutter/material.dart';
import 'package:flutter/services.dart';

import '../../models/task_models.dart';
import 'package:provider/provider.dart';
import '../../providers/freelancer_provider.dart';
import '../../utils/task_ui_utils.dart';
import '../../widgets/app_theme.dart';
import '../../widgets/status_badge.dart';

class FreelancerEarningsScreen extends StatelessWidget {
  const FreelancerEarningsScreen({super.key});

  @override
  Widget build(BuildContext context) {
    final flProvider = context.watch<FreelancerProvider>();
    final transactions = flProvider.earnings;
    final total    = flProvider.totalEarnings + flProvider.pendingEarnings;
    final verified = flProvider.totalEarnings;
    final pending  = flProvider.pendingEarnings;

    return AnnotatedRegion<SystemUiOverlayStyle>(
      value: SystemUiOverlayStyle.light,
      child: Scaffold(
        backgroundColor: FPal.bg,
        appBar: AppBar(
          backgroundColor: FPal.bg,
          elevation: 0,
          leading: IconButton(
            icon: const Icon(Icons.arrow_back_ios_rounded, color: FPal.ink, size: 18),
            onPressed: () => Navigator.pop(context),
          ),
          title: const Text('Earnings', style: TextStyle(color: FPal.ink, fontWeight: FontWeight.w800, fontSize: 18)),
        ),
        body: ListView(
          padding: const EdgeInsets.symmetric(horizontal: 20),
          children: [
            // Summary card
            Container(
              padding: const EdgeInsets.all(22),
              decoration: BoxDecoration(
                gradient: FPal.statsGradient,
                borderRadius: BorderRadius.circular(20),
              ),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const Text('Total Earnings', style: TextStyle(color: Colors.white60, fontSize: 13, fontWeight: FontWeight.w600, letterSpacing: 0.3)),
                  const SizedBox(height: 8),
                  Text(formatRupiah(total), style: const TextStyle(fontSize: 28, fontWeight: FontWeight.w800, color: Colors.white)),
                  const SizedBox(height: 16),
                  Row(
                    children: [
                      Expanded(child: _EarningPill(label: 'Verified', value: formatRupiah(verified), color: FPal.success)),
                      const SizedBox(width: 10),
                      Expanded(child: _EarningPill(label: 'Pending', value: formatRupiah(pending), color: FPal.warning)),
                    ],
                  ),
                ],
              ),
            ),
            const SizedBox(height: 20),
            const Text('Transaction History', style: TextStyle(fontSize: 17, fontWeight: FontWeight.w700, color: FPal.ink)),
            const SizedBox(height: 14),
            ...transactions.map((item) => Padding(
              padding: const EdgeInsets.only(bottom: 10),
              child: Container(
                padding: const EdgeInsets.all(16),
                decoration: BoxDecoration(
                  color: FPal.bgCard,
                  borderRadius: BorderRadius.circular(14),
                  boxShadow: [BoxShadow(color: Colors.black.withValues(alpha: 0.05), blurRadius: 10, offset: const Offset(0, 3))],
                ),
                child: Row(
                  children: [
                    Container(
                      width: 44, height: 44,
                      decoration: BoxDecoration(color: FPal.primaryLight, borderRadius: BorderRadius.circular(12)),
                      child: const Icon(Icons.payments_rounded, color: FPal.primary, size: 22),
                    ),
                    const SizedBox(width: 14),
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(item.title, style: const TextStyle(fontSize: 14, fontWeight: FontWeight.w700, color: FPal.ink)),
                          Text(item.dateLabel, style: const TextStyle(fontSize: 12, color: FPal.inkMuted)),
                        ],
                      ),
                    ),
                    Column(
                      crossAxisAlignment: CrossAxisAlignment.end,
                      children: [
                        Text(formatRupiah(item.amount), style: const TextStyle(fontSize: 14, fontWeight: FontWeight.w800, color: FPal.primary)),
                        const SizedBox(height: 4),
                        StatusBadge(label: paymentStatusLabel(item.status), color: paymentStatusColor(item.status)),
                      ],
                    ),
                  ],
                ),
              ),
            )),
            const SizedBox(height: 40),
          ],
        ),
      ),
    );
  }
}

class _EarningPill extends StatelessWidget {
  final String label, value;
  final Color color;
  const _EarningPill({required this.label, required this.value, required this.color});

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 10),
      decoration: BoxDecoration(color: Colors.white.withValues(alpha: 0.1), borderRadius: BorderRadius.circular(10)),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(label, style: const TextStyle(fontSize: 11, color: Colors.white60, fontWeight: FontWeight.w600)),
          const SizedBox(height: 2),
          Text(value, style: TextStyle(fontSize: 13, fontWeight: FontWeight.w800, color: color)),
        ],
      ),
    );
  }
}
