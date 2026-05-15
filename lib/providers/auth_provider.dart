import 'package:flutter/foundation.dart';
import '../models/app_user.dart';
import '../models/user_role.dart';
import '../services/auth_service.dart';
import 'chat_provider.dart';
import 'freelancer_provider.dart';
import 'profile_provider.dart';
import 'task_provider.dart';

enum AuthStatus { initial, authenticated, unauthenticated, loading }

class AuthProvider extends ChangeNotifier {
  final AuthService _authService;

  AppUser? _user;
  AuthStatus _status = AuthStatus.initial;
  String? _errorMessage;

  AuthProvider({AuthService? authService})
      : _authService = authService ?? AuthService();

  // ─── Getters ───────────────────────────────────────────────────────────────
  AppUser? get user => _user;
  AuthStatus get status => _status;
  String? get errorMessage => _errorMessage;
  bool get isAuthenticated => _status == AuthStatus.authenticated;
  bool get isLoading => _status == AuthStatus.loading;
  UserRole? get role => _user?.role;

  // ─── Init: try restoring session ───────────────────────────────────────────
  Future<void> init() async {
    _status = AuthStatus.loading;
    notifyListeners();
    try {
      final saved = await _authService.getSavedSession();
      if (saved != null) {
        _user = saved;
        _status = AuthStatus.authenticated;
      } else {
        _status = AuthStatus.unauthenticated;
      }
    } catch (_) {
      _status = AuthStatus.unauthenticated;
    }
    notifyListeners();
  }

  // ─── Login ─────────────────────────────────────────────────────────────────
  Future<bool> login({
    required String identity,
    required String password,
    required UserRole role,
    required bool rememberMe,
  }) async {
    _status = AuthStatus.loading;
    _errorMessage = null;
    notifyListeners();

    try {
      final user = await _authService.login(
        identity: identity,
        password: password,
        role: role,
        rememberMe: rememberMe,
      );
      _user = user;
      _status = AuthStatus.authenticated;
      notifyListeners();
      return true;
    } on AuthException catch (e) {
      _errorMessage = e.message;
      _status = AuthStatus.unauthenticated;
      notifyListeners();
      return false;
    } catch (_) {
      _errorMessage = 'Terjadi kesalahan. Coba lagi.';
      _status = AuthStatus.unauthenticated;
      notifyListeners();
      return false;
    }
  }

  // ─── Register ──────────────────────────────────────────────────────────────
  Future<bool> register({
    required String fullName,
    required String email,
    required String username,
    required String phoneNumber,
    required String password,
    required UserRole role,
    required bool keepSignedIn,
  }) async {
    _status = AuthStatus.loading;
    _errorMessage = null;
    notifyListeners();

    try {
      final user = await _authService.register(
        fullName: fullName,
        email: email,
        username: username,
        phoneNumber: phoneNumber,
        password: password,
        role: role,
        keepSignedIn: keepSignedIn,
      );
      _user = user;
      _status = AuthStatus.authenticated;
      notifyListeners();
      return true;
    } on AuthException catch (e) {
      _errorMessage = e.message;
      _status = AuthStatus.unauthenticated;
      notifyListeners();
      return false;
    } catch (_) {
      _errorMessage = 'Terjadi kesalahan. Coba lagi.';
      _status = AuthStatus.unauthenticated;
      notifyListeners();
      return false;
    }
  }

  // ─── Logout ────────────────────────────────────────────────────────────────
  Future<void> logout({
    TaskProvider? taskProvider,
    FreelancerProvider? freelancerProvider,
    ChatProvider? chatProvider,
    ProfileProvider? profileProvider,
  }) async {
    await _authService.logout();
    _user = null;
    _status = AuthStatus.unauthenticated;
    _errorMessage = null;
    // Reset semua provider agar data user lama tidak bocor
    taskProvider?.reset();
    freelancerProvider?.reset();
    chatProvider?.reset();
    profileProvider?.reset();
    notifyListeners();
  }

  // ─── Forgot Password ────────────────────────────────────────────────────────
  Future<bool> forgotPassword(String email) async {
    _errorMessage = null;
    notifyListeners();
    try {
      await _authService.forgotPassword(email);
      return true;
    } on AuthException catch (e) {
      _errorMessage = e.message;
      notifyListeners();
      return false;
    }
  }

  // ─── Reset Password ─────────────────────────────────────────────────────────
  Future<bool> resetPassword({
    required String token,
    required String email,
    required String password,
  }) async {
    _errorMessage = null;
    notifyListeners();
    try {
      await _authService.resetPassword(
        token: token, email: email, password: password);
      return true;
    } on AuthException catch (e) {
      _errorMessage = e.message;
      notifyListeners();
      return false;
    }
  }

  // ─── Update Profile ─────────────────────────────────────────────────────────
  Future<bool> updateProfile({
    required String fullName,
    required String username,
    required String phoneNumber,
  }) async {
    if (_user == null) return false;
    _errorMessage = null;
    notifyListeners();
    try {
      final updated = await _authService.updateProfile(
        current: _user!,
        fullName: fullName,
        username: username,
        phoneNumber: phoneNumber,
      );
      _user = updated;
      notifyListeners();
      return true;
    } on AuthException catch (e) {
      _errorMessage = e.message;
      notifyListeners();
      return false;
    }
  }

  // ─── Clear error ───────────────────────────────────────────────────────────
  void clearError() {
    _errorMessage = null;
    notifyListeners();
  }
}
