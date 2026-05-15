import 'package:flutter/material.dart';
import '../../widgets/app_theme.dart';

import '../../ai/ai_service.dart';
import '../../ai/sentiment_analyzer.dart';
import '../../models/task_models.dart';
import '../../models/workflow_results.dart';

class ClientReviewScreen extends StatefulWidget {
  final ClientTask task;

  const ClientReviewScreen({
    super.key,
    required this.task,
  });

  @override
  State<ClientReviewScreen> createState() => _ClientReviewScreenState();
}

class _ClientReviewScreenState extends State<ClientReviewScreen> {
  final _formKey = GlobalKey<FormState>();
  final _commentController = TextEditingController();
  int _rating = 5;
  SentimentResult? _sentimentResult;

  @override
  void dispose() {
    _commentController.dispose();
    super.dispose();
  }

  void _onCommentChanged(String text) {
    if (text.trim().length >= 10) {
      final result = AIService.instance.analyzeSentiment(text);
      setState(() => _sentimentResult = result);
    } else {
      setState(() => _sentimentResult = null);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Review & Rating')),
      body: ListView(
        padding: const EdgeInsets.all(16),
        children: [
          Form(
            key: _formKey,
            child: Container(
              padding: const EdgeInsets.all(20),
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
                  Text('Volunteer: ${widget.task.assignedFreelancer ?? '-'}', style: const TextStyle(color: Pal.inkSoft)),
                  const SizedBox(height: 18),
                  const Text('Beri penilaian untuk hasil pekerjaan', style: TextStyle(fontWeight: FontWeight.w700, color: Pal.ink)),
                  const SizedBox(height: 12),
                  Row(
                    children: List.generate(5, (index) => IconButton(
                      onPressed: () => setState(() => _rating = index + 1),
                      icon: Icon(
                        index < _rating ? Icons.star_rounded : Icons.star_outline_rounded,
                        color: Pal.warning, size: 34,
                      ),
                    )),
                  ),
                  const SizedBox(height: 12),
                  TextFormField(
                    controller: _commentController,
                    maxLines: 5,
                    onChanged: _onCommentChanged,
                    decoration: const InputDecoration(
                      labelText: 'Komentar',
                      hintText: 'Tulis pengalamanmu bekerja dengan volunteer ini...',
                      alignLabelWithHint: true,
                    ),
                    validator: (value) {
                      if (value == null || value.trim().isEmpty) return 'Komentar tidak boleh kosong';
                      if (value.trim().length < 10) return 'Minimal 10 karakter';
                      return null;
                    },
                  ),
                  // ── NLP Sentiment Analysis Panel ─────────────────────────
                  if (_sentimentResult != null) ...[
                    const SizedBox(height: 12),
                    Container(
                      padding: const EdgeInsets.all(12),
                      decoration: BoxDecoration(
                        color: _sentimentResult!.label == SentimentLabel.positive
                            ? const Color(0xFFEAF9F0)
                            : _sentimentResult!.label == SentimentLabel.negative
                                ? const Color(0xFFFFF0F0)
                                : const Color(0xFFF5F4F0),
                        borderRadius: BorderRadius.circular(12),
                        border: Border.all(
                          color: _sentimentResult!.label == SentimentLabel.positive
                              ? const Color(0xFF2ECC71).withValues(alpha: 0.4)
                              : _sentimentResult!.label == SentimentLabel.negative
                                  ? const Color(0xFFE74C3C).withValues(alpha: 0.4)
                                  : const Color(0xFFBBB).withValues(alpha: 0.4),
                        ),
                      ),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Row(
                            children: [
                              const Icon(Icons.translate_rounded, size: 14, color: Pal.inkSoft),
                              const SizedBox(width: 6),
                              const Text('Analisis Sentimen NLP', style: TextStyle(fontSize: 12, fontWeight: FontWeight.w700, color: Pal.ink)),
                              const Spacer(),
                              Text(
                                '${_sentimentResult!.label.emoji} ${_sentimentResult!.label.display}',
                                style: TextStyle(
                                  fontSize: 12,
                                  fontWeight: FontWeight.w700,
                                  color: _sentimentResult!.label == SentimentLabel.positive
                                      ? const Color(0xFF27AE60)
                                      : _sentimentResult!.label == SentimentLabel.negative
                                          ? const Color(0xFFE74C3C)
                                          : Pal.inkSoft,
                                ),
                              ),
                            ],
                          ),
                          const SizedBox(height: 8),
                          ClipRRect(
                            borderRadius: BorderRadius.circular(4),
                            child: LinearProgressIndicator(
                              value: (_sentimentResult!.compoundScore + 1) / 2,
                              backgroundColor: const Color(0xFFE74C3C).withValues(alpha: 0.3),
                              color: _sentimentResult!.label == SentimentLabel.positive
                                  ? const Color(0xFF2ECC71)
                                  : _sentimentResult!.label == SentimentLabel.negative
                                      ? const Color(0xFFE74C3C)
                                      : const Color(0xFFAAA),
                              minHeight: 6,
                            ),
                          ),
                          const SizedBox(height: 6),
                          Text(
                            'Skor Compound: ${_sentimentResult!.compoundScore.toStringAsFixed(3)} | Keyakinan: ${_sentimentResult!.confidencePercent}%',
                            style: const TextStyle(fontSize: 11, color: Pal.inkMuted),
                          ),
                          if (_sentimentResult!.tokenScores.isNotEmpty) ...[
                            const SizedBox(height: 6),
                            Wrap(
                              spacing: 4,
                              runSpacing: 4,
                              children: _sentimentResult!.tokenScores.take(5).map((ts) {
                                final isPos = ts.adjustedScore > 0;
                                return Container(
                                  padding: const EdgeInsets.symmetric(horizontal: 7, vertical: 3),
                                  decoration: BoxDecoration(
                                    color: isPos ? const Color(0xFFEAF9F0) : const Color(0xFFFFF0F0),
                                    borderRadius: BorderRadius.circular(6),
                                    border: Border.all(
                                      color: isPos ? const Color(0xFF2ECC71).withValues(alpha: 0.5) : const Color(0xFFE74C3C).withValues(alpha: 0.5),
                                    ),
                                  ),
                                  child: Text(
                                    '${ts.wasNegated ? "¬" : ""}${ts.token} (${ts.adjustedScore > 0 ? "+" : ""}${ts.adjustedScore.toStringAsFixed(2)})',
                                    style: TextStyle(
                                      fontSize: 10,
                                      color: isPos ? const Color(0xFF27AE60) : const Color(0xFFE74C3C),
                                      fontWeight: FontWeight.w600,
                                    ),
                                  ),
                                );
                              }).toList(),
                            ),
                          ],
                        ],
                      ),
                    ),
                  ],
                  const SizedBox(height: 16),
                  Container(
                    width: double.infinity,
                    padding: const EdgeInsets.all(16),
                    decoration: BoxDecoration(color: Pal.bgMuted, borderRadius: BorderRadius.circular(18)),
                    child: const Text(
                      'Setelah review dikirim, task akan dianggap selesai penuh.',
                      style: TextStyle(color: Pal.inkSoft, height: 1.5),
                    ),
                  ),
                  const SizedBox(height: 20),
                  SizedBox(
                    width: double.infinity,
                    child: ElevatedButton.icon(
                      onPressed: _submitReview,
                      icon: const Icon(Icons.rate_review_rounded, size: 18),
                      label: const Text('Kirim Review'),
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

  void _submitReview() {
    if (!_formKey.currentState!.validate()) return;
    _showSuccessSheet();
  }

  Future<void> _showSuccessSheet() async {
    final sentiment = AIService.instance.analyzeSentiment(_commentController.text.trim());
    final result = ReviewSubmissionResult(
      rating: _rating,
      comment: _commentController.text.trim(),
      finalTaskStatus: TaskStatus.completed,
    );

    await showModalBottomSheet<void>(
      context: context,
      isDismissible: false,
      builder: (context) => SafeArea(
        child: Padding(
          padding: const EdgeInsets.all(20),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const Text('Review Berhasil Dikirim', style: TextStyle(fontSize: 20, fontWeight: FontWeight.w800, color: Pal.ink)),
              const SizedBox(height: 10),
              Text('Penilaian ${result.rating} bintang tersimpan.', style: const TextStyle(color: Pal.inkSoft, height: 1.5)),
              const SizedBox(height: 8),
              // Sentiment summary
              Container(
                padding: const EdgeInsets.all(12),
                decoration: BoxDecoration(color: const Color(0xFFF8F7F4), borderRadius: BorderRadius.circular(10)),
                child: Row(
                  children: [
                    Text(sentiment.label.emoji, style: const TextStyle(fontSize: 20)),
                    const SizedBox(width: 8),
                    Expanded(
                      child: Text(
                        'Sentimen ulasan: ${sentiment.label.display} (skor: ${sentiment.compoundScore.toStringAsFixed(2)})',
                        style: const TextStyle(fontSize: 12, color: Pal.inkSoft),
                      ),
                    ),
                  ],
                ),
              ),
              const SizedBox(height: 18),
              SizedBox(
                width: double.infinity,
                child: ElevatedButton(
                  onPressed: () => Navigator.pop(context),
                  child: const Text('Selesai'),
                ),
              ),
            ],
          ),
        ),
      ),
    );

    if (!mounted) return;
    Navigator.pop(context, result);
  }
}
