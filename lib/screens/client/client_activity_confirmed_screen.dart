import 'package:flutter/material.dart';
import '../../widgets/app_theme.dart';

class ClientActivityConfirmedScreen extends StatelessWidget {
  const ClientActivityConfirmedScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: FPal.bg,
      appBar: AppBar(
        backgroundColor: FPal.bg,
        elevation: 0,
        leading: IconButton(
          icon: const Icon(Icons.close_rounded, color: FPal.ink),
          onPressed: () => Navigator.pop(context),
        ),
        title: const Text(
          'Activity Confirmed',
          style: TextStyle(color: FPal.ink, fontWeight: FontWeight.w800, fontSize: 16),
        ),
        centerTitle: true,
      ),
      body: SafeArea(
        child: ListView(
          padding: const EdgeInsets.fromLTRB(20, 8, 20, 24),
          children: [
            const SizedBox(height: 10),
            Container(
              padding: const EdgeInsets.all(18),
              decoration: BoxDecoration(
                color: FPal.bgCard,
                borderRadius: BorderRadius.circular(18),
                boxShadow: [BoxShadow(color: Colors.black.withValues(alpha: 0.06), blurRadius: 14, offset: const Offset(0, 6))],
              ),
              child: Column(
                children: [
                  Container(
                    width: 74,
                    height: 74,
                    decoration: BoxDecoration(
                      color: FPal.primaryLight,
                      borderRadius: BorderRadius.circular(18),
                    ),
                    child: const Icon(Icons.check_circle_rounded, color: FPal.primary, size: 40),
                  ),
                  const SizedBox(height: 14),
                  const Text(
                    'Activity Confirmed',
                    style: TextStyle(fontSize: 28, fontWeight: FontWeight.w900, color: FPal.ink, letterSpacing: -0.6),
                    textAlign: TextAlign.center,
                  ),
                  const SizedBox(height: 6),
                  const Text(
                    "Your activity was recorded, let's finish them!",
                    style: TextStyle(fontSize: 13, color: FPal.inkMuted, height: 1.5),
                    textAlign: TextAlign.center,
                  ),
                  const SizedBox(height: 18),
                  SizedBox(
                    width: double.infinity,
                    child: ElevatedButton(
                      style: ElevatedButton.styleFrom(
                        backgroundColor: FPal.primary,
                        foregroundColor: Colors.white,
                        minimumSize: const Size(double.infinity, 48),
                        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                        textStyle: const TextStyle(fontWeight: FontWeight.w800),
                      ),
                      onPressed: () => Navigator.pop(context),
                      child: Row(
                        mainAxisAlignment: MainAxisAlignment.center,
                        children: const [
                          Text('View My Jobs'),
                          SizedBox(width: 8),
                          Icon(Icons.arrow_forward_rounded, size: 18),
                        ],
                      ),
                    ),
                  ),
                  const SizedBox(height: 10),
                  SizedBox(
                    width: double.infinity,
                    child: OutlinedButton(
                      style: OutlinedButton.styleFrom(
                        foregroundColor: FPal.primary,
                        side: BorderSide(color: FPal.primary.withValues(alpha: 0.25)),
                        minimumSize: const Size(double.infinity, 48),
                        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                        textStyle: const TextStyle(fontWeight: FontWeight.w800),
                      ),
                      onPressed: () => Navigator.pop(context),
                      child: const Text('Back to Dashboard'),
                    ),
                  ),
                ],
              ),
            ),
            const SizedBox(height: 16),
            const _LogDetailsCard(),
          ],
        ),
      ),
    );
  }
}

class _LogDetailsCard extends StatelessWidget {
  const _LogDetailsCard();

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(18),
      decoration: BoxDecoration(
        color: FPal.bgCard,
        borderRadius: BorderRadius.circular(18),
        boxShadow: [BoxShadow(color: Colors.black.withValues(alpha: 0.06), blurRadius: 14, offset: const Offset(0, 6))],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text('LOG DETAILS', style: TextStyle(fontSize: 11, fontWeight: FontWeight.w800, color: FPal.inkMuted, letterSpacing: 1.1)),
          const SizedBox(height: 10),
          const Text('Structural Inspection', style: TextStyle(fontSize: 18, fontWeight: FontWeight.w900, color: FPal.ink, letterSpacing: -0.4)),
          const SizedBox(height: 4),
          const Text('Confirmed today at 14:30 PM', style: TextStyle(fontSize: 12, color: FPal.inkMuted)),
          const SizedBox(height: 14),
          Row(
            children: [
              Expanded(child: _MiniStat(label: 'Duration', value: '04:20')),
              const SizedBox(width: 12),
              Expanded(child: _MiniStat(label: 'Weekly Total', value: '32.5 Hours')),
            ],
          ),
          const SizedBox(height: 12),
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 12),
            decoration: BoxDecoration(
              color: const Color(0xFF111827),
              borderRadius: BorderRadius.circular(14),
            ),
            child: Row(
              children: const [
                Icon(Icons.sync_rounded, color: Colors.white70, size: 18),
                SizedBox(width: 10),
                Expanded(
                  child: Text('Syncing with Site Manager...', style: TextStyle(color: Colors.white70, fontWeight: FontWeight.w700)),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}

class _MiniStat extends StatelessWidget {
  final String label;
  final String value;

  const _MiniStat({required this.label, required this.value});

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(14),
      decoration: BoxDecoration(
        color: FPal.bgMuted,
        borderRadius: BorderRadius.circular(14),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(label.toUpperCase(), style: const TextStyle(fontSize: 10, fontWeight: FontWeight.w800, color: FPal.inkMuted, letterSpacing: 0.9)),
          const SizedBox(height: 4),
          Text(value, style: const TextStyle(fontSize: 18, fontWeight: FontWeight.w900, color: FPal.primary)),
        ],
      ),
    );
  }
}

