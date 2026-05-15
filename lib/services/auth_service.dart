import '../models/app_user.dart';
import '../models/user_role.dart';
import 'api_service.dart';
import 'session_service.dart';

class AuthException implements Exception {
  final String message;
  const AuthException(this.message);
  @override
  String toString() => message;
}

class AuthService {
  AuthService({SessionService? sessionService})
      : _session = sessionService ?? SessionService();

  final SessionService _session;

  // ── Login ──────────────────────────────────────────────────────────────────
  Future<AppUser> login({
    required String identity,
    required String password,
    required UserRole role,
    required bool rememberMe,
  }) async {
    try {
      final res = await apiService.post(
        '/login',
        {
          'identity': identity.trim(),
          'password': password,
          'role': role.name,
        },
        auth: false,
      );

      final token = res['token'] as String? ?? '';
      final userData = res['user'] as Map<String, dynamic>? ?? {};
      final user = AppUser.fromApiJson(userData, token: token);

      // Simpan token ke ApiService (in-memory)
      apiService.setToken(token);

      if (rememberMe) {
        await _session.saveSession(user);
      }

      return user;
    } on ApiException catch (e) {
      throw AuthException(e.message);
    } catch (e) {
      throw AuthException('Terjadi kesalahan. Pastikan server berjalan dan coba lagi.');
    }
  }

  // ── Register ───────────────────────────────────────────────────────────────
  Future<AppUser> register({
    required String fullName,
    required String email,
    required String username,
    required String phoneNumber,
    required String password,
    required UserRole role,
    required bool keepSignedIn,
  }) async {
    try {
      final res = await apiService.post(
        '/register',
        {
          'name': fullName.trim(),
          'email': email.trim(),
          'username': username.trim(),
          'phone_number': phoneNumber.trim(),
          'password': password,
          'password_confirmation': password,
          'role': role.name,
        },
        auth: false,
      );

      final token = res['token'] as String? ?? '';
      final userData = res['user'] as Map<String, dynamic>? ?? {};
      final user = AppUser.fromApiJson(userData, token: token);

      apiService.setToken(token);

      if (keepSignedIn) {
        await _session.saveSession(user);
      }

      return user;
    } on ApiException catch (e) {
      throw AuthException(e.message);
    } catch (e) {
      throw AuthException('Registrasi gagal. Coba lagi.');
    }
  }

  // ── Restore session ────────────────────────────────────────────────────────
  Future<AppUser?> getSavedSession() async {
    final user = await _session.getSession();
    if (user != null) {
      apiService.setToken(user.token);
    }
    return user;
  }

  // ── Logout ─────────────────────────────────────────────────────────────────
  Future<void> logout() async {
    try {
      await apiService.post('/logout', {});
    } catch (_) {
      // Abaikan error saat logout — tetap clear session lokal
    }
    apiService.clearToken();
    await _session.clearSession();
  }

  // ── Forgot password ────────────────────────────────────────────────────────
  Future<void> forgotPassword(String email) async {
    try {
      await apiService.post(
        '/forgot-password',
        {'email': email.trim()},
        auth: false,
      );
    } on ApiException catch (e) {
      throw AuthException(e.message);
    }
  }

  // ── Reset password ─────────────────────────────────────────────────────────
  Future<void> resetPassword({
    required String token,
    required String email,
    required String password,
  }) async {
    try {
      await apiService.post(
        '/reset-password',
        {
          'token': token,
          'email': email,
          'password': password,
          'password_confirmation': password,
        },
        auth: false,
      );
    } on ApiException catch (e) {
      throw AuthException(e.message);
    }
  }

  // ── Update profil user ─────────────────────────────────────────────────────
  Future<AppUser> updateProfile({
    required AppUser current,
    required String fullName,
    required String username,
    required String phoneNumber,
  }) async {
    try {
      final res = await apiService.put('/user', {
        'name': fullName.trim(),
        'username': username.trim(),
        'phone_number': phoneNumber.trim(),
      });
      final userData = res['user'] as Map<String, dynamic>? ?? {};
      final updated = AppUser.fromApiJson(userData, token: current.token);
      await _session.saveSession(updated);
      return updated;
    } on ApiException catch (e) {
      throw AuthException(e.message);
    }
  }
}
