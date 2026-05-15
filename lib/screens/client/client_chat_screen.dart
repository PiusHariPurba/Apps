import 'dart:async';
import 'dart:math' as math;
import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../providers/providers.dart';
import '../../models/user_role.dart';
import '../../widgets/app_theme.dart';
import '../../models/chat_models.dart';
import '../../models/user_role.dart';
import '../../utils/task_ui_utils.dart';
import '../shared/chat_room_screen.dart';

class ClientChatScreen extends StatelessWidget {
  const ClientChatScreen({super.key});

  @override
  Widget build(BuildContext context) {
    // Trigger load
    WidgetsBinding.instance.addPostFrameCallback((_) {
      final userId = context.read<AuthProvider>().user?.id ?? '';
      context.read<ChatProvider>().loadRooms(UserRole.client, userId: userId);
    });
    final rooms = context.watch<ChatProvider>().rooms;

    return Scaffold(
      backgroundColor: FPal.bg,
      appBar: AppBar(
        backgroundColor: FPal.bg,
        elevation: 0,
        title: const Text(
          'Chat',
          style: TextStyle(
            color: FPal.ink,
            fontWeight: FontWeight.w900,
            fontSize: 20,
            letterSpacing: -0.3,
          ),
        ),
        actions: [
          // ── QRIS Payment Button ─────────────────────────────────────────
          Padding(
            padding: const EdgeInsets.only(right: 14),
            child: _QrisPaymentButton(),
          ),
        ],
      ),
      body: rooms.isEmpty
          ? _buildEmpty()
          : ListView(
              padding: const EdgeInsets.fromLTRB(20, 8, 20, 24),
              children: rooms
                  .map(
                    (room) => Padding(
                      padding: const EdgeInsets.only(bottom: 12),
                      child: _ChatRoomTile(
                        room: room,
                        currentRole: UserRole.client,
                      ),
                    ),
                  )
                  .toList(),
            ),
    );
  }

  Widget _buildEmpty() {
    return Center(
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          Container(
            width: 72, height: 72,
            decoration: BoxDecoration(
              color: FPal.primaryLight,
              borderRadius: BorderRadius.circular(20),
            ),
            child: const Icon(Icons.chat_bubble_outline_rounded, color: FPal.primary, size: 32),
          ),
          const SizedBox(height: 16),
          const Text('Belum ada percakapan',
            style: TextStyle(fontSize: 16, fontWeight: FontWeight.w700, color: FPal.ink)),
          const SizedBox(height: 6),
          Text('Mulai proyek untuk terhubung\ndengan freelancer',
            textAlign: TextAlign.center,
            style: TextStyle(fontSize: 13, color: FPal.inkMuted, height: 1.5)),
        ],
      ),
    );
  }
}

// ─── QRIS Payment Button in AppBar (logo QRIS di pojok kanan atas) ──────────
class _QrisPaymentButton extends StatelessWidget {
  @override
  Widget build(BuildContext context) {
    return GestureDetector(
      onTap: () => _showQrisSheet(context),
      child: Container(
        padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
        decoration: BoxDecoration(
          color: Colors.white,
          borderRadius: BorderRadius.circular(12),
          border: Border.all(color: const Color(0xFFDDE2EE), width: 1.5),
          boxShadow: [
            BoxShadow(
              color: Colors.black.withValues(alpha: 0.08),
              blurRadius: 10,
              offset: const Offset(0, 2),
            ),
          ],
        ),
        child: Image.asset(
          'assets/images/qris_logo.png',
          height: 24,
          fit: BoxFit.fitHeight,
          errorBuilder: (_, __, ___) => const Text(
            'QRIS',
            style: TextStyle(
              fontSize: 13,
              fontWeight: FontWeight.w900,
              color: Color(0xFF003F80),
              letterSpacing: 1.5,
            ),
          ),
        ),
      ),
    );
  }

  void _showQrisSheet(BuildContext context) {
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.transparent,
      barrierColor: Colors.black.withValues(alpha: 0.6),
      builder: (_) => const _QrisPaymentSheet(),
    );
  }
}

// ─── QRIS Payment Bottom Sheet with 3-min Timer ───────────────────────────────
class _QrisPaymentSheet extends StatefulWidget {
  const _QrisPaymentSheet();

  @override
  State<_QrisPaymentSheet> createState() => _QrisPaymentSheetState();
}

class _QrisPaymentSheetState extends State<_QrisPaymentSheet>
    with SingleTickerProviderStateMixin {
  static const int _totalSeconds = 3 * 60; // 3 minutes
  int _remaining = _totalSeconds;
  Timer? _timer;
  bool _expired = false;
  late AnimationController _pulseCtrl;

  @override
  void initState() {
    super.initState();
    _pulseCtrl = AnimationController(
      vsync: this,
      duration: const Duration(seconds: 2),
    )..repeat(reverse: true);
    _startTimer();
  }

  void _startTimer() {
    _timer = Timer.periodic(const Duration(seconds: 1), (t) {
      if (!mounted) { t.cancel(); return; }
      setState(() {
        if (_remaining > 0) {
          _remaining--;
        } else {
          _expired = true;
          t.cancel();
        }
      });
    });
  }

  void _resetTimer() {
    _timer?.cancel();
    setState(() {
      _remaining = _totalSeconds;
      _expired = false;
    });
    _startTimer();
  }

  @override
  void dispose() {
    _timer?.cancel();
    _pulseCtrl.dispose();
    super.dispose();
  }

  String get _timeLabel {
    final m = _remaining ~/ 60;
    final s = _remaining % 60;
    return '${m.toString().padLeft(2, '0')}:${s.toString().padLeft(2, '0')}';
  }

  double get _progress => _remaining / _totalSeconds;

  Color get _timerColor {
    if (_remaining > 60) return const Color(0xFF22C55E);
    if (_remaining > 20) return const Color(0xFFF59E0B);
    return const Color(0xFFEF4444);
  }

  @override
  Widget build(BuildContext context) {
    return DraggableScrollableSheet(
      initialChildSize: 0.88,
      maxChildSize: 0.95,
      minChildSize: 0.6,
      builder: (_, ctrl) => Container(
        decoration: const BoxDecoration(
          color: Colors.white,
          borderRadius: BorderRadius.vertical(top: Radius.circular(28)),
        ),
        child: Column(
          children: [
            // Handle
            const SizedBox(height: 12),
            Center(
              child: Container(
                width: 40, height: 4,
                decoration: BoxDecoration(
                  color: const Color(0xFFE2E8F0),
                  borderRadius: BorderRadius.circular(99),
                ),
              ),
            ),
            const SizedBox(height: 16),
            // Header
            _buildHeader(),
            const Divider(height: 1, color: Color(0xFFF0F2F8)),
            // Content
            Expanded(
              child: ListView(
                controller: ctrl,
                padding: const EdgeInsets.symmetric(horizontal: 24),
                children: [
                  const SizedBox(height: 20),
                  _buildTimerSection(),
                  const SizedBox(height: 24),
                  _buildQrisCode(),
                  const SizedBox(height: 20),
                  _buildInstructions(),
                  const SizedBox(height: 24),
                  _buildFooterButtons(),
                  const SizedBox(height: 24),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildHeader() {
    return Padding(
      padding: const EdgeInsets.fromLTRB(24, 0, 16, 16),
      child: Row(
        children: [
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
            decoration: BoxDecoration(
              color: FPal.primaryLight,
              borderRadius: BorderRadius.circular(10),
            ),
            child: const Icon(Icons.qr_code_2_rounded, color: FPal.primary, size: 22),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text(
                  'Pembayaran QRIS',
                  style: TextStyle(
                    fontSize: 17,
                    fontWeight: FontWeight.w800,
                    color: FPal.ink,
                    letterSpacing: -0.2,
                  ),
                ),
                Text(
                  'Scan QR Code untuk membayar',
                  style: TextStyle(fontSize: 12, color: FPal.inkMuted),
                ),
              ],
            ),
          ),
          IconButton(
            icon: const Icon(Icons.close_rounded, color: FPal.inkMuted),
            onPressed: () => Navigator.pop(context),
          ),
        ],
      ),
    );
  }

  Widget _buildTimerSection() {
    return Container(
      padding: const EdgeInsets.all(20),
      decoration: BoxDecoration(
        color: _expired
            ? const Color(0xFFFEE2E2)
            : _timerColor.withValues(alpha: 0.08),
        borderRadius: BorderRadius.circular(20),
        border: Border.all(
          color: _expired
              ? const Color(0xFFEF4444).withValues(alpha: 0.3)
              : _timerColor.withValues(alpha: 0.2),
        ),
      ),
      child: Row(
        children: [
          // Circular timer
          SizedBox(
            width: 64, height: 64,
            child: Stack(
              alignment: Alignment.center,
              children: [
                SizedBox(
                  width: 64, height: 64,
                  child: CircularProgressIndicator(
                    value: _progress,
                    strokeWidth: 5,
                    backgroundColor: _timerColor.withValues(alpha: 0.15),
                    valueColor: AlwaysStoppedAnimation<Color>(_timerColor),
                  ),
                ),
                AnimatedBuilder(
                  animation: _pulseCtrl,
                  builder: (_, __) => Icon(
                    _expired ? Icons.timer_off_rounded : Icons.timer_rounded,
                    size: 24,
                    color: _timerColor.withValues(
                      alpha: _expired ? 1.0 : (0.7 + _pulseCtrl.value * 0.3),
                    ),
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(width: 16),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  _expired ? 'Waktu Habis!' : 'Sisa Waktu',
                  style: TextStyle(
                    fontSize: 12,
                    fontWeight: FontWeight.w600,
                    color: _timerColor,
                    letterSpacing: 0.3,
                  ),
                ),
                const SizedBox(height: 4),
                Text(
                  _expired ? '00:00' : _timeLabel,
                  style: TextStyle(
                    fontSize: 32,
                    fontWeight: FontWeight.w900,
                    color: _timerColor,
                    letterSpacing: -1,
                    height: 1.0,
                    fontFeatures: const [FontFeature.tabularFigures()],
                  ),
                ),
                const SizedBox(height: 4),
                Text(
                  _expired
                      ? 'Kode QR sudah tidak valid'
                      : 'QR berlaku selama 3 menit',
                  style: TextStyle(
                    fontSize: 11,
                    color: _timerColor.withValues(alpha: 0.7),
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildQrisCode() {
    return Column(
      children: [
        // QRIS Logo
        Container(
          width: double.infinity,
          padding: const EdgeInsets.symmetric(vertical: 14, horizontal: 20),
          decoration: BoxDecoration(
            color: Colors.white,
            borderRadius: const BorderRadius.vertical(top: Radius.circular(20)),
            border: Border.all(color: const Color(0xFFE8ECF4)),
            boxShadow: [
              BoxShadow(
                color: Colors.black.withValues(alpha: 0.04),
                blurRadius: 12,
                offset: const Offset(0, 2),
              ),
            ],
          ),
          child: Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              // QRIS branding text
              Row(
                children: [
                  Container(
                    width: 32, height: 32,
                    decoration: BoxDecoration(
                      color: const Color(0xFF003F80),
                      borderRadius: BorderRadius.circular(8),
                    ),
                    child: const Center(
                      child: Text(
                        'Q',
                        style: TextStyle(
                          color: Colors.white,
                          fontSize: 16,
                          fontWeight: FontWeight.w900,
                        ),
                      ),
                    ),
                  ),
                  const SizedBox(width: 8),
                  Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: const [
                      Text('QRIS', style: TextStyle(fontSize: 16, fontWeight: FontWeight.w900, color: Color(0xFF003F80), letterSpacing: 2)),
                      Text('SkillBantuin', style: TextStyle(fontSize: 10, color: Color(0xFF64748B), fontWeight: FontWeight.w600)),
                    ],
                  ),
                ],
              ),
              // Try to load logo, fall back to text
              Image.asset(
                'assets/images/qris_logo.png',
                height: 32,
                errorBuilder: (_, __, ___) => const SizedBox.shrink(),
              ),
            ],
          ),
        ),
        // QR Code
        AnimatedOpacity(
          opacity: _expired ? 0.3 : 1.0,
          duration: const Duration(milliseconds: 300),
          child: Container(
            decoration: BoxDecoration(
              color: Colors.white,
              border: Border.all(color: const Color(0xFFE8ECF4)),
              boxShadow: [
                BoxShadow(
                  color: Colors.black.withValues(alpha: 0.06),
                  blurRadius: 20,
                  offset: const Offset(0, 4),
                ),
              ],
            ),
            padding: const EdgeInsets.all(20),
            child: Stack(
              alignment: Alignment.center,
              children: [
                Image.asset(
                  'assets/images/qris_code.png',
                  width: double.infinity,
                  fit: BoxFit.fitWidth,
                  errorBuilder: (_, __, ___) => _buildFallbackQR(),
                ),
                if (_expired)
                  Container(
                    width: double.infinity,
                    color: Colors.white.withValues(alpha: 0.7),
                    padding: const EdgeInsets.symmetric(vertical: 40),
                    child: Column(
                      children: const [
                        Icon(Icons.timer_off_rounded, size: 48, color: Color(0xFFEF4444)),
                        SizedBox(height: 12),
                        Text('QR Code Kadaluarsa', style: TextStyle(fontSize: 16, fontWeight: FontWeight.w800, color: Color(0xFFEF4444))),
                        SizedBox(height: 4),
                        Text('Harap refresh untuk kode baru', style: TextStyle(fontSize: 13, color: Color(0xFF64748B))),
                      ],
                    ),
                  ),
              ],
            ),
          ),
        ),
        // Bottom bar
        Container(
          padding: const EdgeInsets.symmetric(vertical: 14, horizontal: 20),
          decoration: BoxDecoration(
            gradient: LinearGradient(
              colors: [
                FPal.primary.withValues(alpha: 0.08),
                FPal.primary.withValues(alpha: 0.04),
              ],
            ),
            borderRadius: const BorderRadius.vertical(bottom: Radius.circular(20)),
            border: Border.all(color: const Color(0xFFE8ECF4)),
          ),
          child: Column(
            children: [
              Text(
                'ID Transaksi: SKB-${DateTime.now().millisecondsSinceEpoch.toString().substring(7)}',
                style: const TextStyle(fontSize: 11, color: FPal.inkMuted, letterSpacing: 0.5, fontWeight: FontWeight.w600),
              ),
              const SizedBox(height: 6),
              Row(
                mainAxisAlignment: MainAxisAlignment.center,
                children: const [
                  Icon(Icons.lock_rounded, size: 11, color: FPal.inkMuted),
                  SizedBox(width: 4),
                  Text(
                    'Transaksi aman & terenkripsi',
                    style: TextStyle(fontSize: 11, color: FPal.inkMuted, fontWeight: FontWeight.w600),
                  ),
                ],
              ),
            ],
          ),
        ),
      ],
    );
  }

  Widget _buildFallbackQR() {
    // Minimal QR-like fallback drawn with CustomPaint
    return SizedBox(
      width: 240, height: 240,
      child: CustomPaint(painter: _FallbackQRPainter()),
    );
  }

  Widget _buildInstructions() {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: FPal.primaryLight,
        borderRadius: BorderRadius.circular(16),
        border: Border.all(color: FPal.primary.withValues(alpha: 0.15)),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text(
            'Cara Pembayaran',
            style: TextStyle(fontSize: 13, fontWeight: FontWeight.w800, color: FPal.ink),
          ),
          const SizedBox(height: 10),
          ...[
            ('1', 'Buka aplikasi m-banking atau e-wallet Anda'),
            ('2', 'Pilih menu Scan QR atau QRIS'),
            ('3', 'Scan kode di atas sebelum waktu habis'),
            ('4', 'Konfirmasi nominal dan selesaikan pembayaran'),
          ].map((e) => Padding(
            padding: const EdgeInsets.only(bottom: 8),
            child: Row(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Container(
                  width: 20, height: 20,
                  decoration: BoxDecoration(
                    color: FPal.primary,
                    borderRadius: BorderRadius.circular(6),
                  ),
                  child: Center(
                    child: Text(e.$1, style: const TextStyle(fontSize: 10, fontWeight: FontWeight.w800, color: Colors.white)),
                  ),
                ),
                const SizedBox(width: 10),
                Expanded(
                  child: Text(
                    e.$2,
                    style: const TextStyle(fontSize: 12, color: FPal.inkSoft, height: 1.4),
                  ),
                ),
              ],
            ),
          )),
        ],
      ),
    );
  }

  Widget _buildFooterButtons() {
    return Column(
      children: [
        if (_expired)
          SizedBox(
            width: double.infinity,
            height: 52,
            child: ElevatedButton.icon(
              onPressed: _resetTimer,
              icon: const Icon(Icons.refresh_rounded, size: 18),
              label: const Text('Refresh Kode QR'),
              style: ElevatedButton.styleFrom(
                backgroundColor: FPal.primary,
                foregroundColor: Colors.white,
                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
                textStyle: const TextStyle(fontSize: 15, fontWeight: FontWeight.w700),
              ),
            ),
          )
        else
          SizedBox(
            width: double.infinity,
            height: 52,
            child: ElevatedButton.icon(
              onPressed: () => Navigator.pop(context),
              icon: const Icon(Icons.check_circle_rounded, size: 18),
              label: const Text('Sudah Membayar'),
              style: ElevatedButton.styleFrom(
                backgroundColor: FPal.primary,
                foregroundColor: Colors.white,
                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
                textStyle: const TextStyle(fontSize: 15, fontWeight: FontWeight.w700),
              ),
            ),
          ),
        const SizedBox(height: 10),
        SizedBox(
          width: double.infinity,
          height: 48,
          child: OutlinedButton(
            onPressed: () => Navigator.pop(context),
            style: OutlinedButton.styleFrom(
              foregroundColor: FPal.inkSoft,
              side: const BorderSide(color: Color(0xFFE2E8F0)),
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
            ),
            child: const Text('Batal', style: TextStyle(fontSize: 14, fontWeight: FontWeight.w600)),
          ),
        ),
      ],
    );
  }
}

// ─── Fallback QR Painter ──────────────────────────────────────────────────────
class _FallbackQRPainter extends CustomPainter {
  @override
  void paint(Canvas canvas, Size size) {
    final paint = Paint()
      ..color = const Color(0xFF0D1B2A)
      ..style = PaintingStyle.fill;
    final rng = math.Random(42);
    final cellSize = size.width / 21;

    // Draw a simple QR-like pattern
    for (int row = 0; row < 21; row++) {
      for (int col = 0; col < 21; col++) {
        // Always draw finder patterns
        final isFinderTL = row < 7 && col < 7;
        final isFinderTR = row < 7 && col > 13;
        final isFinderBL = row > 13 && col < 7;
        final inFinderBorder = (isFinderTL || isFinderTR || isFinderBL);
        bool filled;
        if (inFinderBorder) {
          final r = row % 7;
          final c = col % 7;
          filled = r == 0 || r == 6 || c == 0 || c == 6 || (r >= 2 && r <= 4 && c >= 2 && c <= 4);
        } else {
          filled = rng.nextBool();
        }
        if (filled) {
          canvas.drawRect(
            Rect.fromLTWH(col * cellSize + 1, row * cellSize + 1, cellSize - 2, cellSize - 2),
            paint,
          );
        }
      }
    }
  }

  @override
  bool shouldRepaint(covariant CustomPainter oldDelegate) => false;
}

// ─── Chat Room Tile ───────────────────────────────────────────────────────────
class _ChatRoomTile extends StatelessWidget {
  final ChatRoom room;
  final UserRole currentRole;

  const _ChatRoomTile({required this.room, required this.currentRole});

  @override
  Widget build(BuildContext context) {
    return InkWell(
      onTap: () => Navigator.push(
        context,
        MaterialPageRoute(
          builder: (_) => ChatRoomScreen(room: room, currentRole: currentRole),
        ),
      ),
      borderRadius: BorderRadius.circular(18),
      child: Container(
        padding: const EdgeInsets.all(16),
        decoration: BoxDecoration(
          color: FPal.bgCard,
          borderRadius: BorderRadius.circular(18),
          border: Border.all(color: const Color(0xFFE8ECF4)),
          boxShadow: [
            BoxShadow(
              color: Colors.black.withValues(alpha: 0.05),
              blurRadius: 16,
              offset: const Offset(0, 4),
            ),
          ],
        ),
        child: Row(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Stack(
              children: [
                Container(
                  width: 52, height: 52,
                  decoration: BoxDecoration(
                    gradient: LinearGradient(
                      colors: [FPal.primary.withValues(alpha: 0.2), FPal.primary.withValues(alpha: 0.1)],
                      begin: Alignment.topLeft,
                      end: Alignment.bottomRight,
                    ),
                    borderRadius: BorderRadius.circular(16),
                  ),
                  child: const Icon(Icons.person_rounded, color: FPal.primary, size: 24),
                ),
                if (room.counterpartOnline)
                  Positioned(
                    right: 0, bottom: 0,
                    child: Container(
                      width: 13, height: 13,
                      decoration: BoxDecoration(
                        color: FPal.success,
                        shape: BoxShape.circle,
                        border: Border.all(color: Colors.white, width: 2),
                      ),
                    ),
                  ),
              ],
            ),
            const SizedBox(width: 12),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    children: [
                      Expanded(
                        child: Text(
                          room.counterpartName,
                          style: const TextStyle(
                            fontWeight: FontWeight.w800,
                            color: FPal.ink,
                            fontSize: 14,
                          ),
                        ),
                      ),
                      Text(
                        room.lastMessageTime,
                        style: const TextStyle(fontSize: 11, color: FPal.inkMuted),
                      ),
                    ],
                  ),
                  const SizedBox(height: 3),
                  Text(
                    room.taskTitle,
                    style: const TextStyle(
                      color: FPal.primary,
                      fontWeight: FontWeight.w600,
                      fontSize: 12,
                    ),
                  ),
                  const SizedBox(height: 6),
                  Text(
                    room.lastMessage,
                    maxLines: 1,
                    overflow: TextOverflow.ellipsis,
                    style: const TextStyle(color: FPal.inkSoft, fontSize: 13),
                  ),
                  const SizedBox(height: 10),
                  Row(
                    children: [
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 9, vertical: 4),
                        decoration: BoxDecoration(
                          color: taskStatusColor(room.taskStatus).withValues(alpha: 0.12),
                          borderRadius: BorderRadius.circular(99),
                        ),
                        child: Text(
                          taskStatusLabel(room.taskStatus),
                          style: TextStyle(
                            color: taskStatusColor(room.taskStatus),
                            fontSize: 10,
                            fontWeight: FontWeight.w800,
                          ),
                        ),
                      ),
                      const Spacer(),
                      if (room.unreadCount > 0)
                        Container(
                          padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                          decoration: BoxDecoration(
                            color: FPal.primary,
                            borderRadius: BorderRadius.circular(99),
                          ),
                          child: Text(
                            room.unreadCount.toString(),
                            style: const TextStyle(
                              color: Colors.white,
                              fontSize: 11,
                              fontWeight: FontWeight.w800,
                            ),
                          ),
                        ),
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
