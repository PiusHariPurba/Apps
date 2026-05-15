import 'package:flutter/material.dart';
import '../../widgets/app_theme.dart';

import '../../ai/ai_service.dart';
import '../../models/task_models.dart';
import '../../models/user_role.dart';
import '../../models/workflow_results.dart';
import 'package:provider/provider.dart';
import '../../providers/chat_provider.dart';
import '../../utils/task_ui_utils.dart';
import '../../widgets/status_badge.dart';
import '../client/client_payment_screen.dart';
import '../shared/chat_room_screen.dart';

class ClientOffersScreen extends StatefulWidget {
  final ClientTask task;

  const ClientOffersScreen({
    super.key,
    required this.task,
  });

  @override
  State<ClientOffersScreen> createState() => _ClientOffersScreenState();
}

class _ClientOffersScreenState extends State<ClientOffersScreen> {
  late List<ExpertRecommendation> _aiRankings;

  @override
  void initState() {
    super.initState();
    _aiRankings = AIService.instance.rankOffers(widget.task.offers, widget.task);
  }

  ExpertRecommendation? _getRanking(VolunteerOffer offer) {
    try {
      return _aiRankings.firstWhere((r) => r.offer.id == offer.id);
    } catch (_) {
      return null;
    }
  }

  @override
  Widget build(BuildContext context) {
    final sortedOffers = List<VolunteerOffer>.from(widget.task.offers)
      ..sort((a, b) {
        final ra = _getRanking(a)?.score ?? 0;
        final rb = _getRanking(b)?.score ?? 0;
        return rb.compareTo(ra);
      });

    return Scaffold(
      appBar: AppBar(
        title: const Text('Daftar Penawaran'),
      ),
      body: ListView(
        padding: const EdgeInsets.all(16),
        children: [
          _TaskSummaryCard(task: widget.task),
          const SizedBox(height: 8),
          if (sortedOffers.isNotEmpty)
            Container(
              margin: const EdgeInsets.only(bottom: 12),
              padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 10),
              decoration: BoxDecoration(
                color: Pal.accent.withValues(alpha: 0.08),
                borderRadius: BorderRadius.circular(12),
                border: Border.all(color: Pal.accent.withValues(alpha: 0.25)),
              ),
              child: const Row(
                children: [
                  Icon(Icons.auto_awesome_rounded, size: 16, color: Pal.accent),
                  SizedBox(width: 8),
                  Expanded(
                    child: Text(
                      'Diurutkan oleh Skor AI — Sistem Pakar + Fuzzy Logic + Concept Learning',
                      style: TextStyle(fontSize: 11, color: Pal.accent, fontWeight: FontWeight.w600),
                    ),
                  ),
                ],
              ),
            ),
          ...sortedOffers.asMap().entries.map(
            (entry) => Padding(
              padding: const EdgeInsets.only(bottom: 12),
              child: _OfferCard(
                task: widget.task,
                offer: entry.value,
                aiRanking: _getRanking(entry.value),
                rank: entry.key + 1,
              ),
            ),
          ),
          if (widget.task.offers.isEmpty)
            const _InfoPanel(
              title: 'Belum ada penawaran',
              subtitle: 'Begitu volunteer mengajukan offer, daftar ini akan terisi otomatis.',
            ),
        ],
      ),
    );
  }
}

class _TaskSummaryCard extends StatelessWidget {
  final ClientTask task;
  const _TaskSummaryCard({required this.task});

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(18),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(16),
        boxShadow: [
          BoxShadow(
            color: const Color(0xFF1A1918).withValues(alpha: 0.04),
            blurRadius: 18,
            offset: const Offset(0, 8),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(
            task.title,
            style: const TextStyle(
              fontSize: 18,
              fontWeight: FontWeight.w800,
              color: Pal.ink,
            ),
          ),
          const SizedBox(height: 10),
          Wrap(
            spacing: 8,
            runSpacing: 8,
            children: [
              StatusBadge(
                label: taskStatusLabel(task.status),
                color: taskStatusColor(task.status),
              ),
              _MiniInfoChip(icon: Icons.sell_outlined, label: task.category),
              _MiniInfoChip(
                icon: Icons.wallet_outlined,
                label: formatRupiah(task.agreedBudget ?? task.initialBudget),
              ),
            ],
          ),
        ],
      ),
    );
  }
}

class _OfferCard extends StatelessWidget {
  final ClientTask task;
  final VolunteerOffer offer;
  final ExpertRecommendation? aiRanking;
  final int rank;

  const _OfferCard({
    required this.task,
    required this.offer,
    this.aiRanking,
    this.rank = 0,
  });

  @override
  Widget build(BuildContext context) {
    final aiScore = aiRanking != null ? (aiRanking!.score * 100).round() : null;
    final isTopPick = rank == 1 && aiScore != null && aiScore >= 40;

    final fuzzy = AIService.instance.evaluateSuitability(
      taskBudget: task.initialBudget,
      offeredBudget: offer.offeredBudget,
      rating: offer.rating,
      completedTasks: offer.completedTasks,
    );

    final concept = AIService.instance.classifySkillRelevance(
      taskCategory: task.category,
      freelancerSkill: offer.freelancerSkill,
      taskBudget: task.initialBudget,
      offeredBudget: offer.offeredBudget,
      completedTasks: offer.completedTasks,
      rating: offer.rating,
      isRemote: task.assistanceType == AssistanceType.online,
    );

    return Container(
      padding: const EdgeInsets.all(18),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(16),
        border: isTopPick
            ? Border.all(color: Pal.accent.withValues(alpha: 0.45), width: 1.5)
            : null,
        boxShadow: [
          BoxShadow(
            color: const Color(0xFF1A1918).withValues(alpha: 0.04),
            blurRadius: 18,
            offset: const Offset(0, 8),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          if (isTopPick)
            Container(
              margin: const EdgeInsets.only(bottom: 10),
              padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
              decoration: BoxDecoration(
                color: Pal.accent,
                borderRadius: BorderRadius.circular(20),
              ),
              child: const Row(
                mainAxisSize: MainAxisSize.min,
                children: [
                  Icon(Icons.auto_awesome_rounded, size: 12, color: Colors.white),
                  SizedBox(width: 4),
                  Text('Pilihan AI Terbaik', style: TextStyle(color: Colors.white, fontSize: 11, fontWeight: FontWeight.w700)),
                ],
              ),
            ),
          Row(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Container(
                width: 50,
                height: 50,
                decoration: BoxDecoration(
                  color: Pal.accent.withValues(alpha: 0.1),
                  borderRadius: BorderRadius.circular(16),
                ),
                child: const Icon(Icons.person_rounded, color: Pal.accent),
              ),
              const SizedBox(width: 12),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      offer.freelancerName,
                      style: const TextStyle(fontSize: 16, fontWeight: FontWeight.w800, color: Pal.ink),
                    ),
                    const SizedBox(height: 4),
                    Text(offer.freelancerSkill, style: const TextStyle(color: Pal.inkSoft, fontWeight: FontWeight.w600)),
                  ],
                ),
              ),
              StatusBadge(label: offerStatusLabel(offer.status), color: offerStatusColor(offer.status)),
            ],
          ),
          // ── AI Score Panel ─────────────────────────────────────────────────
          if (aiScore != null) ...[
            const SizedBox(height: 12),
            Container(
              padding: const EdgeInsets.all(12),
              decoration: BoxDecoration(
                color: const Color(0xFFF8F7F4),
                borderRadius: BorderRadius.circular(12),
              ),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    children: [
                      const Icon(Icons.psychology_rounded, size: 14, color: Pal.accent),
                      const SizedBox(width: 6),
                      Text(
                        'Skor AI Sistem Pakar: $aiScore/100',
                        style: const TextStyle(fontSize: 12, fontWeight: FontWeight.w700, color: Pal.ink),
                      ),
                      const Spacer(),
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
                        decoration: BoxDecoration(
                          color: aiScore >= 60
                              ? const Color(0xFF2ECC71).withValues(alpha: 0.15)
                              : aiScore >= 40
                                  ? const Color(0xFFF39C12).withValues(alpha: 0.15)
                                  : const Color(0xFFE74C3C).withValues(alpha: 0.15),
                          borderRadius: BorderRadius.circular(8),
                        ),
                        child: Text(
                          aiRanking!.verdict,
                          style: TextStyle(
                            fontSize: 10,
                            fontWeight: FontWeight.w700,
                            color: aiScore >= 60
                                ? const Color(0xFF27AE60)
                                : aiScore >= 40
                                    ? const Color(0xFFE67E22)
                                    : const Color(0xFFE74C3C),
                          ),
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 8),
                  ClipRRect(
                    borderRadius: BorderRadius.circular(4),
                    child: LinearProgressIndicator(
                      value: aiScore / 100.0,
                      backgroundColor: const Color(0xFFE8E6E0),
                      color: aiScore >= 60 ? const Color(0xFF2ECC71) : aiScore >= 40 ? const Color(0xFFF39C12) : const Color(0xFFE74C3C),
                      minHeight: 6,
                    ),
                  ),
                  const SizedBox(height: 8),
                  // Fuzzy row
                  Row(
                    children: [
                      const Icon(Icons.blur_on_rounded, size: 13, color: Color(0xFF9B59B6)),
                      const SizedBox(width: 5),
                      Text(
                        'Fuzzy Logic: ${fuzzy.scoreInt}/100 — ${fuzzy.label}',
                        style: const TextStyle(fontSize: 11, color: Pal.inkSoft, fontWeight: FontWeight.w500),
                      ),
                    ],
                  ),
                  const SizedBox(height: 4),
                  // Concept Learning row
                  Row(
                    children: [
                      const Icon(Icons.school_rounded, size: 13, color: Color(0xFF2980B9)),
                      const SizedBox(width: 5),
                      Text(
                        'Concept Learn: ${concept.label} (${concept.confidencePercent}%)',
                        style: const TextStyle(fontSize: 11, color: Pal.inkSoft, fontWeight: FontWeight.w500),
                      ),
                    ],
                  ),
                  if (aiRanking!.firedRules.isNotEmpty) ...[
                    const SizedBox(height: 6),
                    Text(
                      'Alasan: ${aiRanking!.firedRules.take(2).map((r) => r.description).join(' • ')}',
                      style: const TextStyle(fontSize: 10, color: Pal.inkMuted, height: 1.4),
                      maxLines: 2,
                      overflow: TextOverflow.ellipsis,
                    ),
                  ],
                ],
              ),
            ),
          ],
          const SizedBox(height: 14),
          Wrap(
            spacing: 8,
            runSpacing: 8,
            children: [
              _MiniInfoChip(icon: Icons.star_rounded, label: '${offer.rating} (${offer.completedTasks} tugas)'),
              _MiniInfoChip(icon: Icons.payments_outlined, label: formatRupiah(offer.offeredBudget)),
              _MiniInfoChip(icon: Icons.schedule_outlined, label: offer.proposedDeadline),
            ],
          ),
          const SizedBox(height: 14),
          Text(offer.message, style: const TextStyle(color: Pal.inkSoft, height: 1.5)),
          const SizedBox(height: 16),
          Wrap(
            spacing: 8,
            runSpacing: 8,
            children: [
              OutlinedButton.icon(
                onPressed: () {
                  // Buka chat room via ChatProvider (real API)
                  final chatProvider = context.read<ChatProvider>();
                  final existingRoom = chatProvider.rooms
                      .where((r) => r.taskId == task.id)
                      .toList();
                  if (existingRoom.isNotEmpty) {
                    Navigator.push(
                      context,
                      MaterialPageRoute(
                        builder: (_) => ChatRoomScreen(
                            room: existingRoom.first,
                            currentRole: UserRole.client),
                      ),
                    );
                  } else {
                    // Buat room baru lewat provider
                    final freelancerId = offer.freelancerId ?? '';
                    chatProvider
                        .findOrCreateRoom(
                            freelancerId: freelancerId, taskId: task.id)
                        .then((room) {
                      if (room != null && context.mounted) {
                        Navigator.push(
                          context,
                          MaterialPageRoute(
                            builder: (_) => ChatRoomScreen(
                                room: room, currentRole: UserRole.client),
                          ),
                        );
                      }
                    });
                  }
                },
                icon: const Icon(Icons.chat_bubble_outline_rounded, size: 18),
                label: const Text('Chat'),
              ),
              ElevatedButton.icon(
                onPressed: offer.status == OfferStatus.rejected
                    ? null
                    : () async {
                        final result = await Navigator.push<PaymentSubmissionResult>(
                          context,
                          MaterialPageRoute(
                            builder: (_) => ClientPaymentScreen(task: task, selectedOffer: offer),
                          ),
                        );
                        if (result != null && context.mounted) {
                          ScaffoldMessenger.of(context).showSnackBar(
                            SnackBar(
                              content: Text(
                                'Offer ${offer.freelancerName} diteruskan ke pembayaran. Status: ${taskStatusLabel(result.nextTaskStatus)}.',
                              ),
                            ),
                          );
                        }
                      },
                icon: const Icon(Icons.check_circle_outline_rounded, size: 18),
                label: const Text('Terima'),
              ),
              OutlinedButton(
                onPressed: () => _showMessage(context, 'Penawaran ${offer.freelancerName} ditolak (demo).'),
                child: const Text('Tolak'),
              ),
              TextButton(
                onPressed: () => _showMessage(context, 'Flow tawar balik akan dipusatkan di chat.'),
                child: const Text('Tawar Balik'),
              ),
            ],
          ),
        ],
      ),
    );
  }

  void _showMessage(BuildContext context, String message) {
    ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(message)));
  }
}

// ── Mini widgets ─────────────────────────────────────────────────────────────

class _MiniInfoChip extends StatelessWidget {
  final IconData icon;
  final String label;
  const _MiniInfoChip({required this.icon, required this.label});

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 10),
      decoration: BoxDecoration(color: Pal.bgMuted, borderRadius: BorderRadius.circular(14)),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Icon(icon, size: 16, color: Pal.accent),
          const SizedBox(width: 8),
          Text(label, style: const TextStyle(color: Pal.inkSoft, fontWeight: FontWeight.w600)),
        ],
      ),
    );
  }
}

class _InfoPanel extends StatelessWidget {
  final String title;
  final String subtitle;
  const _InfoPanel({required this.title, required this.subtitle});

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(18),
      decoration: BoxDecoration(color: Colors.white, borderRadius: BorderRadius.circular(16)),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(title, style: const TextStyle(fontWeight: FontWeight.w800, fontSize: 16)),
          const SizedBox(height: 8),
          Text(subtitle, style: const TextStyle(color: Pal.inkSoft, height: 1.5)),
        ],
      ),
    );
  }
}
