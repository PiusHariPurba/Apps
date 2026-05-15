import 'package:flutter/material.dart';
import '../../widgets/app_theme.dart';

import '../../models/task_models.dart';
import 'package:provider/provider.dart';
import '../../providers/providers.dart';
import '../../utils/task_ui_utils.dart';
import 'client_activity_confirmed_screen.dart';

class ClientTaskDetailScreen extends StatefulWidget {
  final ClientTask task;

  const ClientTaskDetailScreen({
    super.key,
    required this.task,
  });

  @override
  State<ClientTaskDetailScreen> createState() => _ClientTaskDetailScreenState();
}

class _ClientTaskDetailScreenState extends State<ClientTaskDetailScreen> {
  bool _isBookmarked = false;

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: FPal.bg,
      body: Stack(
        children: [
          ListView(
            padding: const EdgeInsets.only(bottom: 110),
            children: [
              _HeroHeader(title: widget.task.title),
              Padding(
                padding: const EdgeInsets.fromLTRB(20, 16, 20, 24),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      children: [
                        _Badge(label: 'ACTIVE PROJECT', bg: FPal.success.withValues(alpha: 0.16), fg: FPal.success),
                        const Spacer(),
                        _GhostIconButton(
                          icon: _isBookmarked ? Icons.bookmark_rounded : Icons.bookmark_border_rounded,
                          onTap: _toggleBookmark,
                        ),
                      ],
                    ),
                    const SizedBox(height: 10),
                    Text(
                      widget.task.title,
                      style: const TextStyle(fontSize: 28, fontWeight: FontWeight.w900, color: FPal.ink, letterSpacing: -0.6, height: 1.1),
                    ),
                    const SizedBox(height: 14),
                    Container(
                      padding: const EdgeInsets.all(16),
                      decoration: BoxDecoration(
                        color: FPal.bgCard,
                        borderRadius: BorderRadius.circular(18),
                        boxShadow: [BoxShadow(color: Colors.black.withValues(alpha: 0.06), blurRadius: 14, offset: const Offset(0, 6))],
                      ),
                      child: Column(
                        children: [
                          _MetricRow(
                            leftLabel: 'Total Project Pay',
                            leftValue: formatRupiah(widget.task.agreedBudget ?? widget.task.initialBudget),
                            rightLabel: 'Estimated Duration',
                            rightValue: widget.task.deadlineLabel,
                          ),
                          const SizedBox(height: 12),
                          _KeyValue(icon: Icons.location_on_outlined, label: 'Location', value: widget.task.location ?? 'Remote'),
                          const SizedBox(height: 8),
                          _KeyValue(icon: Icons.calendar_month_outlined, label: 'Start Date', value: widget.task.createdAtLabel),
                        ],
                      ),
                    ),
                    const SizedBox(height: 18),
                    const Text('Project Description', style: TextStyle(fontSize: 14, fontWeight: FontWeight.w900, color: FPal.ink)),
                    const SizedBox(height: 8),
                    Text(widget.task.description, style: const TextStyle(fontSize: 13, color: FPal.inkSoft, height: 1.6)),
                    const SizedBox(height: 16),
                    Wrap(
                      spacing: 8,
                      runSpacing: 8,
                      children: const [
                        _Tag(label: 'Fast-paced'),
                        _Tag(label: 'Structural Focus'),
                        _Tag(label: 'Outdoor/Active'),
                        _Tag(label: 'Collaborative'),
                      ],
                    ),
                    const SizedBox(height: 18),
                    const Text('Core Requirements', style: TextStyle(fontSize: 14, fontWeight: FontWeight.w900, color: FPal.ink)),
                    const SizedBox(height: 10),
                    const _Requirement(text: 'OSHA-30 Certified (Required)'),
                    const _Requirement(text: '5+ years on-site experience'),
                    const _Requirement(text: 'Advanced Steelwork Proficiency'),
                    const _Requirement(text: 'Personal Protective Equipment'),
                    const SizedBox(height: 22),
                    SizedBox(
                      width: double.infinity,
                      child: OutlinedButton.icon(
                        style: OutlinedButton.styleFrom(
                          foregroundColor: FPal.primary,
                          side: BorderSide(color: FPal.primary.withValues(alpha: 0.25)),
                          minimumSize: const Size(double.infinity, 50),
                          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                          textStyle: const TextStyle(fontWeight: FontWeight.w800),
                        ),
                        icon: const Icon(Icons.my_location_rounded, size: 18),
                        label: const Text('View Precise Location'),
                        onPressed: () => _showPreciseLocation(context),
                      ),
                    ),
                  ],
                ),
              ),
            ],
          ),
          Positioned(
            left: 0,
            right: 0,
            bottom: 0,
            child: Container(
              decoration: BoxDecoration(
                color: FPal.bgCard,
                border: const Border(top: BorderSide(color: Color(0xFFECEAE6))),
                boxShadow: [BoxShadow(color: Colors.black.withValues(alpha: 0.06), blurRadius: 14, offset: const Offset(0, -4))],
              ),
              child: SafeArea(
                top: false,
                child: Padding(
                  padding: const EdgeInsets.fromLTRB(20, 14, 20, 14),
                  child: SizedBox(
                    height: 50,
                    width: double.infinity,
                    child: ElevatedButton(
                      style: ElevatedButton.styleFrom(
                        backgroundColor: FPal.primary,
                        foregroundColor: Colors.white,
                        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                        textStyle: const TextStyle(fontWeight: FontWeight.w900),
                      ),
                      onPressed: () => _showTakeJobConfirm(context),
                      child: const Text('Take This One!'),
                    ),
                  ),
                ),
              ),
            ),
          ),
        ],
      ),
    );
  }

  void _toggleBookmark() {
    setState(() => _isBookmarked = !_isBookmarked);
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(
        content: Text(_isBookmarked ? 'Added to list' : 'Removed from list'),
        duration: const Duration(milliseconds: 1200),
      ),
    );
  }

  void _showPreciseLocation(BuildContext context) {
    final location = widget.task.location ?? 'Remote';
    final coordinates = _mockCoordinates(widget.task.id);
    showModalBottomSheet<void>(
      context: context,
      backgroundColor: Colors.transparent,
      builder: (_) => Padding(
        padding: const EdgeInsets.fromLTRB(14, 0, 14, 14),
        child: Container(
          padding: const EdgeInsets.all(18),
          decoration: BoxDecoration(
            color: FPal.bgCard,
            borderRadius: BorderRadius.circular(20),
            boxShadow: [BoxShadow(color: Colors.black.withValues(alpha: 0.12), blurRadius: 24, offset: const Offset(0, 10))],
          ),
          child: SafeArea(
            top: false,
            child: Column(
              mainAxisSize: MainAxisSize.min,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text('Precise Location', style: TextStyle(fontSize: 17, fontWeight: FontWeight.w900, color: FPal.ink)),
                const SizedBox(height: 10),
                Container(
                  height: 160,
                  width: double.infinity,
                  decoration: BoxDecoration(
                    gradient: const LinearGradient(colors: [Color(0xFF0A1A6E), Color(0xFF1B3AE8)]),
                    borderRadius: BorderRadius.circular(16),
                  ),
                  child: const Center(
                    child: Icon(Icons.map_rounded, color: Colors.white, size: 38),
                  ),
                ),
                const SizedBox(height: 12),
                Text(location, style: const TextStyle(fontSize: 14, fontWeight: FontWeight.w800, color: FPal.ink)),
                const SizedBox(height: 4),
                Text('Coordinates: $coordinates', style: const TextStyle(fontSize: 12.5, color: FPal.inkMuted)),
                const SizedBox(height: 14),
                SizedBox(
                  width: double.infinity,
                  child: ElevatedButton.icon(
                    style: ElevatedButton.styleFrom(
                      backgroundColor: FPal.primary,
                      foregroundColor: Colors.white,
                      minimumSize: const Size(double.infinity, 46),
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                    ),
                    onPressed: () {
                      Navigator.pop(context);
                      ScaffoldMessenger.of(context).showSnackBar(
                        const SnackBar(content: Text('Open Maps belum diaktifkan di demo ini.')),
                      );
                    },
                    icon: const Icon(Icons.navigation_rounded, size: 18),
                    label: const Text('Open in Maps'),
                  ),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }

  String _mockCoordinates(String seed) {
    final hash = seed.hashCode.abs();
    final lat = -6.0 - (hash % 1000) / 1000;
    final lng = 106.0 + (hash % 1000) / 1000;
    return '${lat.toStringAsFixed(4)}, ${lng.toStringAsFixed(4)}';
  }

  void _showTakeJobConfirm(BuildContext context) {
    showModalBottomSheet<void>(
      context: context,
      backgroundColor: Colors.transparent,
      isScrollControlled: true,
      builder: (_) => Padding(
        padding: const EdgeInsets.fromLTRB(14, 0, 14, 14),
        child: Container(
          padding: const EdgeInsets.fromLTRB(18, 18, 18, 14),
          decoration: BoxDecoration(
            color: FPal.bgCard,
            borderRadius: BorderRadius.circular(20),
            boxShadow: [BoxShadow(color: Colors.black.withValues(alpha: 0.12), blurRadius: 24, offset: const Offset(0, 12))],
          ),
          child: SafeArea(
            top: false,
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                Container(
                  width: 56,
                  height: 56,
                  decoration: BoxDecoration(color: FPal.primaryLight, borderRadius: BorderRadius.circular(16)),
                  child: const Icon(Icons.checklist_rounded, color: FPal.primary, size: 26),
                ),
                const SizedBox(height: 12),
                const Text(
                  'Konfirmasi Pengambilan\nPekerjaan',
                  style: TextStyle(fontSize: 18, fontWeight: FontWeight.w900, color: FPal.ink, height: 1.2),
                  textAlign: TextAlign.center,
                ),
                const SizedBox(height: 10),
                Container(
                  width: double.infinity,
                  padding: const EdgeInsets.all(14),
                  decoration: BoxDecoration(
                    color: FPal.bgMuted,
                    borderRadius: BorderRadius.circular(16),
                  ),
                  child: Text(
                    'Anda akan mengambil proyek\n${widget.task.title}\ndengan bayaran ${formatRupiah(widget.task.agreedBudget ?? widget.task.initialBudget)} untuk estimasi durasi ${widget.task.deadlineLabel}.',
                    style: const TextStyle(fontSize: 12.5, color: FPal.inkSoft, height: 1.55),
                    textAlign: TextAlign.center,
                  ),
                ),
                const SizedBox(height: 14),
                SizedBox(
                  width: double.infinity,
                  child: ElevatedButton(
                    style: ElevatedButton.styleFrom(
                      backgroundColor: FPal.primary,
                      foregroundColor: Colors.white,
                      minimumSize: const Size(double.infinity, 48),
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                      textStyle: const TextStyle(fontWeight: FontWeight.w900),
                    ),
                    onPressed: () {
                      Navigator.pop(context);
                      Navigator.push(context, MaterialPageRoute(builder: (_) => const ClientActivityConfirmedScreen()));
                    },
                    child: const Text('Ya, saya yakin'),
                  ),
                ),
                const SizedBox(height: 8),
                TextButton(
                  onPressed: () => Navigator.pop(context),
                  child: const Text('Sebentar, saya baca ulang', style: TextStyle(color: FPal.inkMuted, fontWeight: FontWeight.w800)),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }
}

class _HeroHeader extends StatelessWidget {
  final String title;
  const _HeroHeader({required this.title});

  @override
  Widget build(BuildContext context) {
    return Container(
      height: 240,
      decoration: const BoxDecoration(
        gradient: LinearGradient(
          begin: Alignment.topLeft,
          end: Alignment.bottomRight,
          colors: [Color(0xFF0A1A6E), Color(0xFF1B3AE8), Color(0xFF3B5AF0)],
          stops: [0.0, 0.6, 1.0],
        ),
      ),
      child: SafeArea(
        bottom: false,
        child: Padding(
          padding: const EdgeInsets.fromLTRB(12, 10, 12, 0),
          child: Align(
            alignment: Alignment.topLeft,
            child: IconButton(
              icon: const Icon(Icons.arrow_back_ios_rounded, color: Colors.white, size: 18),
              onPressed: () => Navigator.pop(context),
            ),
          ),
        ),
      ),
    );
  }
}

class _MetricRow extends StatelessWidget {
  final String leftLabel;
  final String leftValue;
  final String rightLabel;
  final String rightValue;

  const _MetricRow({
    required this.leftLabel,
    required this.leftValue,
    required this.rightLabel,
    required this.rightValue,
  });

  @override
  Widget build(BuildContext context) {
    return Row(
      children: [
        Expanded(
          child: _MetricBlock(label: leftLabel, value: leftValue),
        ),
        const SizedBox(width: 12),
        Expanded(
          child: _MetricBlock(label: rightLabel, value: rightValue),
        ),
      ],
    );
  }
}

class _MetricBlock extends StatelessWidget {
  final String label;
  final String value;
  const _MetricBlock({required this.label, required this.value});

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(12),
      decoration: BoxDecoration(
        color: FPal.bgMuted,
        borderRadius: BorderRadius.circular(14),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(label, style: const TextStyle(fontSize: 11, fontWeight: FontWeight.w800, color: FPal.inkMuted)),
          const SizedBox(height: 6),
          Text(value, style: const TextStyle(fontSize: 16, fontWeight: FontWeight.w900, color: FPal.ink)),
        ],
      ),
    );
  }
}

class _KeyValue extends StatelessWidget {
  final IconData icon;
  final String label;
  final String value;

  const _KeyValue({required this.icon, required this.label, required this.value});

  @override
  Widget build(BuildContext context) {
    return Row(
      children: [
        Icon(icon, size: 18, color: FPal.inkMuted),
        const SizedBox(width: 8),
        Text('$label  ', style: const TextStyle(fontSize: 12, fontWeight: FontWeight.w800, color: FPal.inkMuted)),
        Expanded(child: Text(value, style: const TextStyle(fontSize: 12.5, fontWeight: FontWeight.w900, color: FPal.ink))),
      ],
    );
  }
}

class _Badge extends StatelessWidget {
  final String label;
  final Color bg;
  final Color fg;
  const _Badge({required this.label, required this.bg, required this.fg});

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
      decoration: BoxDecoration(color: bg, borderRadius: BorderRadius.circular(999)),
      child: Text(label, style: TextStyle(fontSize: 10, fontWeight: FontWeight.w900, letterSpacing: 0.7, color: fg)),
    );
  }
}

class _Tag extends StatelessWidget {
  final String label;
  const _Tag({required this.label});

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
      decoration: BoxDecoration(
        color: FPal.bgMuted,
        borderRadius: BorderRadius.circular(999),
      ),
      child: Text(label, style: const TextStyle(fontSize: 12, fontWeight: FontWeight.w800, color: FPal.inkSoft)),
    );
  }
}

class _Requirement extends StatelessWidget {
  final String text;
  const _Requirement({required this.text});

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 10),
      child: Row(
        children: [
          Container(
            width: 24,
            height: 24,
            decoration: BoxDecoration(color: FPal.successLight, borderRadius: BorderRadius.circular(8)),
            child: const Icon(Icons.check_rounded, size: 16, color: FPal.success),
          ),
          const SizedBox(width: 10),
          Expanded(
            child: Text(text, style: const TextStyle(fontSize: 13, fontWeight: FontWeight.w800, color: FPal.inkSoft)),
          ),
        ],
      ),
    );
  }
}

class _GhostIconButton extends StatelessWidget {
  final IconData icon;
  final VoidCallback onTap;
  const _GhostIconButton({required this.icon, required this.onTap});

  @override
  Widget build(BuildContext context) {
    return InkWell(
      onTap: onTap,
      borderRadius: BorderRadius.circular(12),
      child: Container(
        width: 38,
        height: 38,
        decoration: BoxDecoration(
          color: FPal.bgMuted,
          borderRadius: BorderRadius.circular(12),
        ),
        child: Icon(icon, size: 20, color: FPal.inkSoft),
      ),
    );
  }
}
