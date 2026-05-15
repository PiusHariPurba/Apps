import '../models/chat_models.dart';
import 'api_service.dart';

/// Menggantikan MockChatService sepenuhnya.
class ChatService {
  const ChatService();

  // ── Ambil semua chat room milik user ──────────────────────────────────────
  Future<List<ChatRoom>> getRooms({
    required String myUserId,
    required String myRole,
  }) async {
    final res  = await apiService.get('/chats');
    final list = (res['data'] as List<dynamic>?) ?? [];
    return list
        .map((j) => ChatRoom.fromApiJson(
              j as Map<String, dynamic>,
              myUserId: myUserId,
              myRole:   myRole,
            ))
        .toList();
  }

  // ── Buka / buat chat room ─────────────────────────────────────────────────
  Future<ChatRoom> findOrCreateRoom({
    required String myUserId,
    required String myRole,
    required String freelancerId,
    String? taskId,
  }) async {
    final body = <String, dynamic>{
      'freelancer_id': freelancerId,
      if (taskId != null) 'task_id': taskId,
    };
    final res = await apiService.post('/chats', body);
    return ChatRoom.fromApiJson(
      res['data'] as Map<String, dynamic>,
      myUserId: myUserId,
      myRole:   myRole,
    );
  }

  // ── Ambil pesan dalam sebuah room ─────────────────────────────────────────
  Future<List<ChatMessage>> getMessages({
    required String chatId,
    required String myUserId,
    required String clientId,
    int page = 1,
  }) async {
    final res  = await apiService.get(
      '/chats/$chatId/messages',
      query: {'per_page': '50', 'page': page.toString()},
    );
    final list = (res['data']?['data'] as List<dynamic>?) ?? [];
    // API mengembalikan latest first → reverse supaya urutan kronologis
    return list.reversed
        .map((j) => ChatMessage.fromApiJson(
              j as Map<String, dynamic>,
              myUserId: myUserId,
              clientId: clientId,
            ))
        .toList();
  }

  // ── Kirim pesan teks ──────────────────────────────────────────────────────
  Future<ChatMessage> sendMessage({
    required String chatId,
    required String myUserId,
    required String clientId,
    required String body,
  }) async {
    final res = await apiService.post('/chats/$chatId/messages', {
      'body': body,
      'type': 'text',
    });
    return ChatMessage.fromApiJson(
      res['data'] as Map<String, dynamic>,
      myUserId: myUserId,
      clientId: clientId,
    );
  }

  // ── Kirim pesan dengan attachment ─────────────────────────────────────────
  Future<ChatMessage> sendFileMessage({
    required String chatId,
    required String myUserId,
    required String clientId,
    required String attachmentUrl,
    String? caption,
  }) async {
    final res = await apiService.post('/chats/$chatId/messages', {
      'body':       caption,
      'attachment': attachmentUrl,
      'type':       'file',
    });
    return ChatMessage.fromApiJson(
      res['data'] as Map<String, dynamic>,
      myUserId: myUserId,
      clientId: clientId,
    );
  }
}
