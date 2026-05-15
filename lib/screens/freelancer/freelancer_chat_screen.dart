import 'package:flutter/material.dart';
import 'package:flutter/services.dart';

import 'package:provider/provider.dart';

import '../../models/chat_models.dart';
import '../../models/user_role.dart';
import '../../providers/providers.dart';
// mock_chat_service replaced by ChatProvider
import '../../widgets/app_theme.dart';
import '../shared/chat_room_screen.dart';

class FreelancerChatScreen extends StatefulWidget {
  const FreelancerChatScreen({super.key});

  @override
  State<FreelancerChatScreen> createState() => _FreelancerChatScreenState();
}

class _FreelancerChatScreenState extends State<FreelancerChatScreen> {
  int _selectedFilter = 0;
  final _filters = ['All Chats', 'Site Leads', 'Vendors'];
  final _searchCtrl = TextEditingController();

  @override
  void dispose() {
    _searchCtrl.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    // Load rooms into provider if not yet loaded
    WidgetsBinding.instance.addPostFrameCallback((_) {
      final userId = context.read<AuthProvider>().user?.id ?? '';
      context.read<ChatProvider>().loadRooms(UserRole.freelancer, userId: userId);
    });
    final rooms = context.watch<ChatProvider>().rooms;

    return AnnotatedRegion<SystemUiOverlayStyle>(
      value: SystemUiOverlayStyle.dark,
      child: Scaffold(
        backgroundColor: FPal.bg,
        body: CustomScrollView(
          slivers: [
            SliverAppBar(
              backgroundColor: FPal.bg,
              elevation: 0,
              pinned: false,
              floating: true,
              leadingWidth: 48,
              leading: Padding(
                padding: const EdgeInsets.only(left: 16),
                child: Icon(Icons.menu, color: FPal.ink, size: 22),
              ),
              title: const Text(
                'SkillBantuin',
                style: TextStyle(color: FPal.primary, fontWeight: FontWeight.w800, fontSize: 18, letterSpacing: -0.3),
              ),
              actions: [
                Padding(
                  padding: const EdgeInsets.only(right: 16),
                  child: CircleAvatar(radius: 18, backgroundColor: FPal.primary, child: const Icon(Icons.person, color: Colors.white, size: 18)),
                ),
              ],
            ),

            SliverPadding(
              padding: const EdgeInsets.symmetric(horizontal: 20),
              sliver: SliverList(
                delegate: SliverChildListDelegate([
                  const SizedBox(height: 8),
                  const Text('COMMUNICATIONS', style: TextStyle(fontSize: 11, fontWeight: FontWeight.w700, color: FPal.inkMuted, letterSpacing: 1.2)),
                  const SizedBox(height: 6),
                  const Text('Team Messages', style: TextStyle(fontSize: 28, fontWeight: FontWeight.w800, color: FPal.ink, letterSpacing: -0.5, height: 1.1)),
                  const SizedBox(height: 20),

                  // Filter chips
                  Row(
                    children: _filters.asMap().entries.map((e) {
                      final selected = e.key == _selectedFilter;
                      return Padding(
                        padding: const EdgeInsets.only(right: 10),
                        child: GestureDetector(
                          onTap: () => setState(() => _selectedFilter = e.key),
                          child: Container(
                            padding: const EdgeInsets.symmetric(horizontal: 18, vertical: 10),
                            decoration: BoxDecoration(
                              color: selected ? FPal.primary : FPal.bgCard,
                              borderRadius: BorderRadius.circular(20),
                              border: selected ? null : Border.all(color: const Color(0xFFDDE2EE)),
                              boxShadow: selected ? [BoxShadow(color: FPal.primary.withValues(alpha: 0.3), blurRadius: 8, offset: const Offset(0, 3))] : null,
                            ),
                            child: Text(e.value, style: TextStyle(fontSize: 13, fontWeight: FontWeight.w600, color: selected ? Colors.white : FPal.inkSoft)),
                          ),
                        ),
                      );
                    }).toList(),
                  ),
                  const SizedBox(height: 20),

                  // Search bar
                  Container(
                    padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 4),
                    decoration: BoxDecoration(
                      color: FPal.bgCard,
                      borderRadius: BorderRadius.circular(14),
                      border: Border.all(color: const Color(0xFFDDE2EE)),
                    ),
                    child: TextField(
                      controller: _searchCtrl,
                      decoration: const InputDecoration(
                        hintText: 'Search conversations...',
                        hintStyle: TextStyle(color: FPal.inkMuted, fontSize: 14),
                        border: InputBorder.none,
                        enabledBorder: InputBorder.none,
                        focusedBorder: InputBorder.none,
                        icon: Icon(Icons.search_rounded, color: FPal.inkMuted, size: 20),
                        contentPadding: EdgeInsets.symmetric(vertical: 12),
                      ),
                    ),
                  ),
                  const SizedBox(height: 16),

                  // Chat list
                  ...rooms.map((room) => Padding(
                    padding: const EdgeInsets.only(bottom: 2),
                    child: _ChatTile(room: room),
                  )),
                  const SizedBox(height: 40),
                ]),
              ),
            ),
          ],
        ),
        floatingActionButton: FloatingActionButton(
          onPressed: () {},
          backgroundColor: FPal.primary,
          child: const Icon(Icons.add_comment_rounded, color: Colors.white),
        ),
      ),
    );
  }
}

class _ChatTile extends StatelessWidget {
  final ChatRoom room;
  const _ChatTile({required this.room});

  @override
  Widget build(BuildContext context) {
    return GestureDetector(
      onTap: () => Navigator.push(context, MaterialPageRoute(builder: (_) => ChatRoomScreen(room: room, currentRole: UserRole.freelancer))),
      child: Container(
        padding: const EdgeInsets.symmetric(horizontal: 4, vertical: 14),
        decoration: const BoxDecoration(
          border: Border(bottom: BorderSide(color: Color(0xFFEEF0F7))),
        ),
        child: Row(
          children: [
            // Left accent bar
            if (room.unreadCount > 0)
              Container(width: 3, height: 52, decoration: BoxDecoration(color: FPal.primary, borderRadius: BorderRadius.circular(2)))
            else
              const SizedBox(width: 3),
            const SizedBox(width: 12),

            // Avatar
            Stack(
              children: [
                Container(
                  width: 52, height: 52,
                  decoration: BoxDecoration(
                    color: FPal.bgMuted,
                    borderRadius: BorderRadius.circular(14),
                    image: null,
                  ),
                  child: const Icon(Icons.person_rounded, color: FPal.inkMuted, size: 26),
                ),
                if (room.counterpartOnline)
                  Positioned(
                    right: 2, bottom: 2,
                    child: Container(
                      width: 12, height: 12,
                      decoration: BoxDecoration(
                        color: FPal.success,
                        shape: BoxShape.circle,
                        border: Border.all(color: Colors.white, width: 2),
                      ),
                    ),
                  ),
              ],
            ),
            const SizedBox(width: 14),

            // Content
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    children: [
                      Expanded(
                        child: Text(room.counterpartName, style: const TextStyle(fontSize: 15, fontWeight: FontWeight.w700, color: FPal.ink)),
                      ),
                      Text(room.lastMessageTime, style: TextStyle(fontSize: 12, color: room.unreadCount > 0 ? FPal.primary : FPal.inkMuted, fontWeight: room.unreadCount > 0 ? FontWeight.w700 : FontWeight.w400)),
                      if (room.unreadCount > 0) ...[
                        const SizedBox(width: 8),
                        Container(
                          width: 22, height: 22,
                          decoration: BoxDecoration(color: FPal.primary, shape: BoxShape.circle),
                          child: Center(child: Text(room.unreadCount.toString(), style: const TextStyle(fontSize: 11, fontWeight: FontWeight.w700, color: Colors.white))),
                        ),
                      ],
                    ],
                  ),
                  const SizedBox(height: 4),
                  Text(room.lastMessage, maxLines: 1, overflow: TextOverflow.ellipsis, style: const TextStyle(fontSize: 13, color: FPal.inkMuted, height: 1.4)),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }
}
