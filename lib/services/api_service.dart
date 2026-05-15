import 'dart:convert';
import 'dart:io';
import 'package:http/http.dart' as http;
import 'session_service.dart';

/// Ganti dengan URL backend Laravel kamu.
/// Contoh emulator Android : 'http://10.0.2.2:8000/api'
/// Contoh device fisik      : 'http://192.168.x.x:8000/api'
/// Contoh production        : 'https://api.skillbantuin.com/api'
const String kBaseUrl = 'http://192.168.18.244:8000/api';

class ApiException implements Exception {
  final String message;
  final int? statusCode;
  const ApiException(this.message, {this.statusCode});

  @override
  String toString() => message;
}

class ApiService {
  ApiService({SessionService? sessionService})
      : _session = sessionService ?? SessionService();

  final SessionService _session;

  // ── Token storage (in-memory, juga persist via SessionService) ───────────
  String? _token;

  Future<String?> get token async {
    if (_token != null) return _token;
    final saved = await _session.getSession();
    _token = saved?.token;
    return _token;
  }

  void setToken(String t) => _token = t;
  void clearToken() => _token = null;

  // ── Headers ───────────────────────────────────────────────────────────────
  Future<Map<String, String>> _headers({bool auth = true}) async {
    final headers = <String, String>{
      'Content-Type': 'application/json',
      'Accept': 'application/json',
    };
    if (auth) {
      final t = await token;
      if (t != null) headers['Authorization'] = 'Bearer $t';
    }
    return headers;
  }

  // ── Core request methods ──────────────────────────────────────────────────
  Future<Map<String, dynamic>> get(
    String path, {
    Map<String, String>? query,
    bool auth = true,
  }) async {
    final uri = Uri.parse('$kBaseUrl$path').replace(queryParameters: query);
    try {
      final res = await http
          .get(uri, headers: await _headers(auth: auth))
          .timeout(const Duration(seconds: 20));
      return _parse(res);
    } on SocketException {
      throw const ApiException('Tidak bisa terhubung ke server. Periksa koneksi internet.');
    } on HttpException {
      throw const ApiException('Terjadi masalah jaringan.');
    }
  }

  Future<Map<String, dynamic>> post(
    String path,
    Map<String, dynamic> body, {
    bool auth = true,
  }) async {
    final uri = Uri.parse('$kBaseUrl$path');
    try {
      final res = await http
          .post(uri, headers: await _headers(auth: auth), body: jsonEncode(body))
          .timeout(const Duration(seconds: 20));
      return _parse(res);
    } on SocketException {
      throw const ApiException('Tidak bisa terhubung ke server. Periksa koneksi internet.');
    }
  }

  Future<Map<String, dynamic>> put(
    String path,
    Map<String, dynamic> body, {
    bool auth = true,
  }) async {
    final uri = Uri.parse('$kBaseUrl$path');
    try {
      final res = await http
          .put(uri, headers: await _headers(auth: auth), body: jsonEncode(body))
          .timeout(const Duration(seconds: 20));
      return _parse(res);
    } on SocketException {
      throw const ApiException('Tidak bisa terhubung ke server. Periksa koneksi internet.');
    }
  }

  Future<Map<String, dynamic>> delete(String path, {bool auth = true}) async {
    final uri = Uri.parse('$kBaseUrl$path');
    try {
      final res = await http
          .delete(uri, headers: await _headers(auth: auth))
          .timeout(const Duration(seconds: 20));
      return _parse(res);
    } on SocketException {
      throw const ApiException('Tidak bisa terhubung ke server. Periksa koneksi internet.');
    }
  }

  /// Multipart upload untuk file (avatar, portfolio, hasil kerja)
  Future<Map<String, dynamic>> upload(
    String path,
    File file,
    String type, {
    String? offerId,
  }) async {
    final t = await token;
    final uri = Uri.parse('$kBaseUrl$path');
    final req = http.MultipartRequest('POST', uri);
    req.headers['Accept'] = 'application/json';
    if (t != null) req.headers['Authorization'] = 'Bearer $t';
    req.fields['type'] = type;
    if (offerId != null) req.fields['offer_id'] = offerId;
    req.files.add(await http.MultipartFile.fromPath('file', file.path));

    try {
      final streamed = await req.send().timeout(const Duration(seconds: 60));
      final res = await http.Response.fromStream(streamed);
      return _parse(res);
    } on SocketException {
      throw const ApiException('Gagal upload. Periksa koneksi internet.');
    }
  }

  // ── Response parser ───────────────────────────────────────────────────────
  Map<String, dynamic> _parse(http.Response res) {
    Map<String, dynamic> body;
    try {
      body = jsonDecode(res.body) as Map<String, dynamic>;
    } catch (_) {
      throw ApiException('Respons server tidak valid (${res.statusCode}).',
          statusCode: res.statusCode);
    }

    if (res.statusCode >= 200 && res.statusCode < 300) {
      return body;
    }

    final message = body['message'] as String? ??
        _httpMessage(res.statusCode);
    throw ApiException(message, statusCode: res.statusCode);
  }

  String _httpMessage(int code) {
    return switch (code) {
      400 => 'Permintaan tidak valid.',
      401 => 'Sesi habis. Silakan login ulang.',
      403 => 'Akses ditolak.',
      404 => 'Data tidak ditemukan.',
      422 => 'Data tidak valid. Periksa kembali inputan.',
      429 => 'Terlalu banyak permintaan. Coba lagi nanti.',
      500 => 'Terjadi kesalahan pada server.',
      _ => 'Terjadi kesalahan (HTTP $code).',
    };
  }
}

/// Singleton global — pakai ini di semua service
final apiService = ApiService();
