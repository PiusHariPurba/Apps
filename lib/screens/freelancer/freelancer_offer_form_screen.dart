import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../ai/ai_service.dart';
import '../../models/task_models.dart';
import '../../providers/auth_provider.dart';
import '../../providers/freelancer_provider.dart';
import '../../utils/task_ui_utils.dart';
import '../../widgets/app_theme.dart';

class FreelancerOfferFormScreen extends StatefulWidget {
  final AvailableTask task;

  const FreelancerOfferFormScreen({
    super.key,
    required this.task,
  });

  @override
  State<FreelancerOfferFormScreen> createState() =>
      _FreelancerOfferFormScreenState();
}

class _FreelancerOfferFormScreenState
    extends State<FreelancerOfferFormScreen> {
  final _formKey          = GlobalKey<FormState>();
  final _budgetController = TextEditingController();
  final _deadlineController = TextEditingController(text: '7');
  final _messageController  = TextEditingController();

  GAResult? _gaResult;
  bool _gaLoading  = false;
  bool _submitting = false;

  @override
  void initState() {
    super.initState();
    _budgetController.text = widget.task.initialBudget.toString();
  }

  @override
  void dispose() {
    _budgetController.dispose();
    _deadlineController.dispose();
    _messageController.dispose();
    super.dispose();
  }

  // ── GA Optimizer ──────────────────────────────────────────────────────────
  Future<void> _runGAOptimizer() async {
    setState(() => _gaLoading = true);
    await Future.delayed(const Duration(milliseconds: 600));
    final result = AIService.instance.optimizeOffer(
      clientBudget:       widget.task.initialBudget,
      clientDeadlineDays: 30,
      freelancerRating:   4.5,
      completedTasks:     10,
    );
    setState(() {
      _gaResult  = result;
      _gaLoading = false;
    });
  }

  void _applyGARecommendation() {
    if (_gaResult == null) return;
    setState(() {
      _budgetController.text   = _gaResult!.recommendedBudget.toString();
      _deadlineController.text =
          _gaResult!.deadlineLabel.replaceAll(RegExp(r'[^0-9]'), '');
    });
  }

  // ── Submit ke API ─────────────────────────────────────────────────────────
  Future<void> _submitOffer() async {
    if (!_formKey.currentState!.validate()) return;

    final budget   = int.tryParse(_budgetController.text.trim());
    final duration = int.tryParse(_deadlineController.text.trim());
    final message  = _messageController.text.trim();

    if (budget == null || budget <= 0) {
      _showError('Masukkan harga penawaran yang valid.');
      return;
    }
    if (duration == null || duration <= 0) {
      _showError('Masukkan durasi dalam hari (angka saja).');
      return;
    }

    setState(() => _submitting = true);

    final flProvider = context.read<FreelancerProvider>();
    final authProvider = context.read<AuthProvider>();

    final success = await flProvider.submitApplication(
      taskId:        widget.task.id,
      taskTitle:     widget.task.title,
      category:      widget.task.category,
      offeredBudget: budget,
      durationDays:  duration,
      coverLetter:   message,
    );

    if (!mounted) return;
    setState(() => _submitting = false);

    if (success) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text('✅ Penawaran berhasil dikirim! Client akan segera meninjau.'),
          backgroundColor: Pal.accent,
        ),
      );
      Navigator.pop(context, true); // kirim true supaya caller tahu berhasil
    } else {
      _showError(flProvider.error ?? 'Gagal mengirim penawaran. Coba lagi.');
    }
  }

  void _showError(String msg) {
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(content: Text(msg), backgroundColor: Colors.red.shade700),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Ajukan Penawaran')),
      body: ListView(
        padding: const EdgeInsets.all(16),
        children: [
          // ── Task summary ─────────────────────────────────────────────────
          Container(
            padding: const EdgeInsets.all(18),
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.circular(16),
              boxShadow: [BoxShadow(color: const Color(0xFF1A1918).withValues(alpha: 0.04), blurRadius: 18, offset: const Offset(0, 8))],
            ),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(widget.task.title, style: const TextStyle(fontSize: 18, fontWeight: FontWeight.w800, color: Pal.ink)),
                const SizedBox(height: 8),
                Text('${widget.task.clientName} • ${formatRupiah(widget.task.initialBudget)}', style: const TextStyle(color: Pal.inkSoft)),
              ],
            ),
          ),
          const SizedBox(height: 12),

          // ── GA Optimizer Card ─────────────────────────────────────────────
          Container(
            padding: const EdgeInsets.all(16),
            decoration: BoxDecoration(
              color: const Color(0xFFF0F7FF),
              borderRadius: BorderRadius.circular(16),
              border: Border.all(color: const Color(0xFF2980B9).withValues(alpha: 0.3)),
            ),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Row(children: [
                  Icon(Icons.biotech_rounded, size: 16, color: Color(0xFF2980B9)),
                  SizedBox(width: 8),
                  Text('Optimasi AI (Algoritma Genetika)',
                      style: TextStyle(fontSize: 13, fontWeight: FontWeight.w700, color: Color(0xFF2980B9))),
                ]),
                const SizedBox(height: 6),
                const Text(
                  'AI mencari kombinasi budget & deadline optimal untuk memaksimalkan peluang diterima.',
                  style: TextStyle(fontSize: 12, color: Pal.inkSoft, height: 1.4),
                ),
                const SizedBox(height: 12),
                if (_gaLoading)
                  const Center(child: Padding(
                    padding: EdgeInsets.symmetric(vertical: 8),
                    child: Row(mainAxisSize: MainAxisSize.min, children: [
                      SizedBox(width: 16, height: 16, child: CircularProgressIndicator(strokeWidth: 2, color: Color(0xFF2980B9))),
                      SizedBox(width: 8),
                      Text('Menjalankan GA...', style: TextStyle(fontSize: 12, color: Pal.inkSoft)),
                    ]),
                  ))
                else if (_gaResult != null) ...[
                  Container(
                    padding: const EdgeInsets.all(12),
                    decoration: BoxDecoration(color: Colors.white, borderRadius: BorderRadius.circular(10)),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Row(children: [
                          Expanded(child: _GaMetricTile(label: 'Budget Optimal', value: formatRupiah(_gaResult!.recommendedBudget), icon: Icons.payments_outlined)),
                          const SizedBox(width: 8),
                          Expanded(child: _GaMetricTile(label: 'Deadline', value: _gaResult!.deadlineLabel, icon: Icons.schedule_rounded)),
                        ]),
                        const SizedBox(height: 10),
                        Row(children: [
                          Text('Fitness: ${_gaResult!.fitnessPercent}%  ', style: const TextStyle(fontSize: 12, fontWeight: FontWeight.w700, color: Color(0xFF2980B9))),
                          Expanded(child: ClipRRect(
                            borderRadius: BorderRadius.circular(4),
                            child: LinearProgressIndicator(value: _gaResult!.fitnessScore, backgroundColor: const Color(0xFFDEEDFF), color: const Color(0xFF2980B9), minHeight: 5),
                          )),
                        ]),
                        const SizedBox(height: 8),
                        Text(_gaResult!.explanation, style: const TextStyle(fontSize: 11, color: Pal.inkSoft, height: 1.4)),
                      ],
                    ),
                  ),
                  const SizedBox(height: 10),
                  SizedBox(
                    width: double.infinity,
                    child: OutlinedButton.icon(
                      onPressed: _applyGARecommendation,
                      icon: const Icon(Icons.auto_fix_high_rounded, size: 16),
                      label: const Text('Terapkan ke Form', style: TextStyle(fontSize: 13)),
                      style: OutlinedButton.styleFrom(foregroundColor: const Color(0xFF2980B9)),
                    ),
                  ),
                ] else
                  SizedBox(
                    width: double.infinity,
                    child: ElevatedButton.icon(
                      onPressed: _runGAOptimizer,
                      icon: const Icon(Icons.play_arrow_rounded, size: 18),
                      label: const Text('Jalankan Optimasi AI'),
                      style: ElevatedButton.styleFrom(backgroundColor: const Color(0xFF2980B9), foregroundColor: Colors.white),
                    ),
                  ),
              ],
            ),
          ),
          const SizedBox(height: 16),

          // ── Offer Form ────────────────────────────────────────────────────
          Container(
            padding: const EdgeInsets.all(20),
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.circular(16),
              boxShadow: [BoxShadow(color: const Color(0xFF1A1918).withValues(alpha: 0.04), blurRadius: 18, offset: const Offset(0, 8))],
            ),
            child: Form(
              key: _formKey,
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const Text('Form Penawaran', style: TextStyle(fontSize: 18, fontWeight: FontWeight.w800, color: Pal.ink)),
                  const SizedBox(height: 16),
                  TextFormField(
                    controller: _budgetController,
                    keyboardType: TextInputType.number,
                    decoration: const InputDecoration(labelText: 'Harga penawaran (Rp)', prefixText: 'Rp '),
                    validator: (v) {
                      if (v == null || v.trim().isEmpty) return 'Wajib diisi';
                      if (int.tryParse(v.trim()) == null) return 'Masukkan angka saja';
                      if (int.parse(v.trim()) < 1000) return 'Minimal Rp 1.000';
                      return null;
                    },
                  ),
                  const SizedBox(height: 16),
                  TextFormField(
                    controller: _deadlineController,
                    keyboardType: TextInputType.number,
                    decoration: const InputDecoration(labelText: 'Durasi pengerjaan (hari)', suffixText: 'hari', hintText: 'cth: 7'),
                    validator: (v) {
                      if (v == null || v.trim().isEmpty) return 'Wajib diisi';
                      if (int.tryParse(v.trim()) == null) return 'Masukkan angka hari';
                      return null;
                    },
                  ),
                  const SizedBox(height: 16),
                  TextFormField(
                    controller: _messageController,
                    minLines: 4, maxLines: 6,
                    decoration: const InputDecoration(
                      labelText: 'Cover letter / pesan',
                      hintText: 'Tulis keunggulanmu dan rencana pengerjaan...',
                      alignLabelWithHint: true,
                    ),
                    validator: (v) {
                      if (v == null || v.trim().isEmpty) return 'Wajib diisi';
                      if (v.trim().length < 20) return 'Minimal 20 karakter';
                      return null;
                    },
                  ),
                  const SizedBox(height: 22),
                  SizedBox(
                    width: double.infinity,
                    child: ElevatedButton.icon(
                      onPressed: _submitting ? null : _submitOffer,
                      icon: _submitting
                          ? const SizedBox(width: 16, height: 16, child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white))
                          : const Icon(Icons.send_rounded, size: 18),
                      label: Text(_submitting ? 'Mengirim...' : 'Kirim Penawaran'),
                    ),
                  ),
                ],
              ),
            ),
          ),
        ],
      ),
    );
  }
}

class _GaMetricTile extends StatelessWidget {
  final String label, value;
  final IconData icon;
  const _GaMetricTile({required this.label, required this.value, required this.icon});

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(10),
      decoration: BoxDecoration(color: const Color(0xFFF0F7FF), borderRadius: BorderRadius.circular(8)),
      child: Row(children: [
        Icon(icon, size: 14, color: const Color(0xFF2980B9)),
        const SizedBox(width: 6),
        Expanded(child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(label, style: const TextStyle(fontSize: 10, color: Pal.inkMuted)),
            Text(value, style: const TextStyle(fontSize: 13, fontWeight: FontWeight.w700, color: Pal.ink)),
          ],
        )),
      ]),
    );
  }
}
