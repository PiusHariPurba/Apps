import 'dart:io';
import 'package:flutter/foundation.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../services/api_service.dart';

/// Manages user profile state: avatar, display name, job title.
/// Avatar upload menggunakan real API; display name masih disimpan lokal.
class ProfileProvider extends ChangeNotifier {
  String? _avatarUrl;   // URL dari server (setelah upload)
  String? _avatarPath;  // Path lokal sementara sebelum upload
  String? _displayName;
  String? _jobTitle;
  bool _isUploading = false;
  String? _uploadError;

  static const _keyAvatar      = 'profile_avatar_url';
  static const _keyName        = 'profile_display_name';
  static const _keyTitle       = 'profile_job_title';

  // ── Getters ─────────────────────────────────────────────────────────────
  /// Prioritaskan URL dari server, fallback ke path lokal
  String? get avatarPath    => _avatarUrl ?? _avatarPath;
  String? get avatarUrl     => _avatarUrl;
  String? get displayName   => _displayName;
  String? get jobTitle      => _jobTitle;
  bool    get isUploading   => _isUploading;
  String? get uploadError   => _uploadError;

  // ── Init: load persisted data ────────────────────────────────────────────
  Future<void> init(String userId) async {
    final prefs = await SharedPreferences.getInstance();
    _avatarUrl   = prefs.getString('${userId}_$_keyAvatar');
    _displayName = prefs.getString('${userId}_$_keyName');
    _jobTitle    = prefs.getString('${userId}_$_keyTitle');
    notifyListeners();
  }

  // ── Avatar: upload ke server ─────────────────────────────────────────────
  Future<bool> uploadAvatar(String userId, File file) async {
    _isUploading = true;
    _uploadError = null;
    notifyListeners();

    try {
      final res = await apiService.upload('/upload', file, 'avatar');
      final url = res['data']?['url'] as String?;
      if (url != null) {
        _avatarUrl  = url;
        _avatarPath = null;
        final prefs = await SharedPreferences.getInstance();
        await prefs.setString('${userId}_$_keyAvatar', url);
        _isUploading = false;
        notifyListeners();
        return true;
      }
      throw const ApiException('URL avatar tidak diterima dari server.');
    } on ApiException catch (e) {
      _uploadError = e.message;
      _isUploading = false;
      notifyListeners();
      return false;
    }
  }

  /// Set path lokal untuk preview sebelum upload
  void setAvatarLocalPreview(String path) {
    _avatarPath = path;
    notifyListeners();
  }

  /// Backward-compat: dipakai screen lama yang langsung simpan path lokal
  Future<void> setAvatarPath(String userId, String path) async {
    _avatarPath = path;
    notifyListeners();
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString('${userId}_$_keyAvatar', path);
  }

  Future<void> clearAvatar(String userId) async {
    _avatarUrl  = null;
    _avatarPath = null;
    notifyListeners();
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove('${userId}_$_keyAvatar');
  }

  // ── Display Name ─────────────────────────────────────────────────────────
  Future<void> setDisplayName(String userId, String name) async {
    _displayName = name;
    notifyListeners();
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString('${userId}_$_keyName', name);
  }

  // ── Job Title ────────────────────────────────────────────────────────────
  Future<void> setJobTitle(String userId, String title) async {
    _jobTitle = title;
    notifyListeners();
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString('${userId}_$_keyTitle', title);
  }

  // ── Reset on logout ──────────────────────────────────────────────────────
  void reset() {
    _avatarUrl   = null;
    _avatarPath  = null;
    _displayName = null;
    _jobTitle    = null;
    _isUploading = false;
    _uploadError = null;
    notifyListeners();
  }
}
