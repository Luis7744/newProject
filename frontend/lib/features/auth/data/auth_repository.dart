import 'package:dio/dio.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import '../../../core/network/api_client.dart';
import '../domain/user_model.dart';

typedef AuthResult = ({UserModel user, String token});

class AuthRepository {
  final Dio _dio;

  AuthRepository(this._dio);

  Future<AuthResult> login(String email, String password) async {
    final response = await _dio.post('/v1/login', data: {
      'email': email,
      'password': password,
    });
    return (
      user: UserModel.fromJson(response.data['user'] as Map<String, dynamic>),
      token: response.data['token'] as String,
    );
  }

  Future<AuthResult> register({
    required String name,
    required String email,
    required String password,
    int weeklyHours = 10,
  }) async {
    final response = await _dio.post('/v1/register', data: {
      'name': name,
      'email': email,
      'password': password,
      'password_confirmation': password,
      'weekly_hours': weeklyHours,
    });
    return (
      user: UserModel.fromJson(response.data['user'] as Map<String, dynamic>),
      token: response.data['token'] as String,
    );
  }

  Future<void> logout() async {
    await _dio.post('/v1/logout');
  }

  Future<UserModel> me() async {
    final response = await _dio.get('/v1/me');
    return UserModel.fromJson(response.data as Map<String, dynamic>);
  }
}

final authRepositoryProvider = Provider<AuthRepository>(
  (ref) => AuthRepository(ref.read(dioProvider)),
);
