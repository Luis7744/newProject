import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';

class AuthLocalStorage {
  static const _tokenKey = 'auth_token';
  final FlutterSecureStorage _storage;

  AuthLocalStorage() : _storage = const FlutterSecureStorage();

  Future<void> saveToken(String token) =>
      _storage.write(key: _tokenKey, value: token);

  Future<String?> getToken() => _storage.read(key: _tokenKey);

  Future<void> deleteToken() => _storage.delete(key: _tokenKey);
}

final authLocalStorageProvider = Provider<AuthLocalStorage>(
  (_) => AuthLocalStorage(),
);
