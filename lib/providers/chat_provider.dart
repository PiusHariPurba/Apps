import 'package:flutter/foundation.dart';
import '../models/chat_models.dart';
import '../models/user_role.dart';
import '../services/chat_service.dart';
import '../services/api_service.dart';

enum ChatLoadState { initial, loading, loaded, error }

class ChatProvider extends ChangeNotifier {
  final ChatService _svc;

  ChatLoadState _state      = ChatLoadState.initial;
  String?       _error;
  List<ChatRoom> _rooms     = [];
  String?       _myUserId;
  String?       _myRole;

  ChatProvider({ChatService? svc}) : _svc = svc ?? const ChatService();

  // ── Getters ────────────────────────────────────────────────────────────────
  ChatLoadState  get state    => _state;
  bool           get isLoading => _state == ChatLoadState.loading;
  String?        get error    => _error;
  List<ChatRoom> get rooms    => List.from(_rooms);

  int get totalUnread =>
      _rooms.fold(0, (sum, r) => sum + r.unreadCount);

  ChatRoom? getRoomById(String id) {
    try {
      return _rooms.firstWhere((r) => r.id == id);
    } catch (_) {
      return null;
    }
  }

  // ── Load ───────────────────────────────────────────────────────────────────
  Future<void> loadRooms(UserRole role, {required String userId}) async {
    if (_state == ChatLoadState.loaded && _myUserId == userId) return;
    await _fetchRooms(role: role, userId: userId);
  }

  Future<void> refresh(UserRole role, {required String userId}) =>
      _fetchRooms(role: role, userId: userId);

  Future<void> _fetchRooms({
    required UserRole role,
    required String userId,
  }) async {
    _state    = ChatLoadState.loading;
    _myUserId = userId;
    _myRole   = role.name;
    _error    = null;
    notifyListeners();

    try {
      _rooms = await _svc.getRooms(
        myUserId: userId,
        myRole:   role.name,
      );
      _state = ChatLoadState.loaded;
    } on ApiException catch (e) {
      _error = e.message;
      _state = ChatLoadState.error;
    } catch (e) {
      _error = 'Gagal memuat percakapan.';
      _state = ChatLoadState.error;
    }
    notifyListeners();
  }

  // ── Load pesan dalam satu room ─────────────────────────────────────────────
  Future<void> loadMessages(String chatId) async {
    final idx = _rooms.indexWhere((r) => r.id == chatId);
    if (idx == -1 || _myUserId == null) return;

    final room = _rooms[idx];
    final clientId = room.clientId ?? '';

    try {
      final messages = await _svc.getMessages(
        chatId:   chatId,
        myUserId: _myUserId!,
        clientId: clientId,
      );
      _rooms[idx] = room.copyWithMessages(messages);
      notifyListeners();
    } on ApiException catch (_) {
      // Biarkan pesan lama yang ada di room
    }
  }

  // ── Mark room as read ──────────────────────────────────────────────────────
  void markRoomAsRead(String roomId) {
    final idx = _rooms.indexWhere((r) => r.id == roomId);
    if (idx == -1) return;
    final r = _rooms[idx];
    _rooms[idx] = ChatRoom(
      id:                   r.id,
      taskId:               r.taskId,
      taskTitle:            r.taskTitle,
      counterpartName:      r.counterpartName,
      counterpartRoleLabel: r.counterpartRoleLabel,
      counterpartOnline:    r.counterpartOnline,
      lastMessage:          r.lastMessage,
      lastMessageTime:      r.lastMessageTime,
      unreadCount:          0,
      taskStatus:           r.taskStatus,
      messages:             r.messages,
      counterpartAvatar:    r.counterpartAvatar,
      clientId:             r.clientId,
      freelancerId:         r.freelancerId,
    );
    notifyListeners();
  }

  // ── Kirim pesan ────────────────────────────────────────────────────────────
  Future<bool> sendMessage({
    required String roomId,
    required String content,
    required ChatPartyRole senderRole,
  }) async {
    if (_myUserId == null) return false;
    final idx = _rooms.indexWhere((r) => r.id == roomId);
    if (idx == -1) return false;

    final room     = _rooms[idx];
    final clientId = room.clientId ?? '';

    // Optimistic update: tambah pesan sementara
    final now = DateTime.now();
    final tempMsg = ChatMessage(
      id:        'temp-${now.millisecondsSinceEpoch}',
      senderId:  _myUserId,
      sender:    senderRole,
      type:      ChatMessageType.text,
      content:   content,
      timeLabel: '${now.hour.toString().padLeft(2, '0')}:${now.minute.toString().padLeft(2, '0')}',
      status:    ChatStatus.sent,
    );
    _rooms[idx] = room.copyWithMessages([...room.messages, tempMsg]);
    notifyListeners();

    try {
      final sentMsg = await _svc.sendMessage(
        chatId:   roomId,
        myUserId: _myUserId!,
        clientId: clientId,
        body:     content,
      );
      // Ganti pesan temp dengan yang dari server
      final currentMsgs = List<ChatMessage>.from(_rooms[idx].messages);
      final tempIdx = currentMsgs.indexWhere((m) => m.id == tempMsg.id);
      if (tempIdx != -1) currentMsgs[tempIdx] = sentMsg;
      _rooms[idx] = _rooms[idx].copyWithMessages(currentMsgs);
      notifyListeners();
      return true;
    } on ApiException catch (e) {
      // Hapus pesan temp jika gagal
      final currentMsgs = List<ChatMessage>.from(_rooms[idx].messages);
      currentMsgs.removeWhere((m) => m.id == tempMsg.id);
      _rooms[idx] = _rooms[idx].copyWithMessages(currentMsgs);
      _error = e.message;
      notifyListeners();
      return false;
    }
  }

  // ── Buka / buat room baru ─────────────────────────────────────────────────
  Future<ChatRoom?> findOrCreateRoom({
    required String freelancerId,
    String? taskId,
  }) async {
    if (_myUserId == null || _myRole == null) return null;
    try {
      final room = await _svc.findOrCreateRoom(
        myUserId:     _myUserId!,
        myRole:       _myRole!,
        freelancerId: freelancerId,
        taskId:       taskId,
      );
      // Tambahkan ke list jika belum ada
      final exists = _rooms.any((r) => r.id == room.id);
      if (!exists) {
        _rooms = [room, ..._rooms];
        notifyListeners();
      }
      return room;
    } on ApiException catch (e) {
      _error = e.message;
      notifyListeners();
      return null;
    }
  }

  void clearError() {
    _error = null;
    notifyListeners();
  }

  // ── Reset on logout ────────────────────────────────────────────────────────
  void reset() {
    _state    = ChatLoadState.initial;
    _rooms    = [];
    _myUserId = null;
    _myRole   = null;
    _error    = null;
    notifyListeners();
  }
}
