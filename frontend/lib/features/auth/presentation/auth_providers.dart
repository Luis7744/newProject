import 'package:flutter_riverpod/flutter_riverpod.dart';

import '../../../core/network/api_client.dart';
import '../data/auth_local_storage.dart';
import '../data/auth_repository.dart';
import '../domain/user_model.dart';

class AuthNotifier extends AsyncNotifier<UserModel?> {
  @override
  Future<UserModel?> build() async {
    final storage = ref.read(authLocalStorageProvider);
    final token = await storage.getToken();
    if (token == null) return null;

    // Inyectar token antes de llamar a la API
    ref.read(authTokenProvider.notifier).setToken(token);

    try {
      return await ref.read(authRepositoryProvider).me();
    } catch (_) {
      await storage.deleteToken();
      ref.read(authTokenProvider.notifier).setToken(null);
      return null;
    }
  }

  Future<void> login(String email, String password) async {
    state = const AsyncValue.loading();
    state = await AsyncValue.guard(() async {
      final result =
          await ref.read(authRepositoryProvider).login(email, password);
      await ref.read(authLocalStorageProvider).saveToken(result.token);
      ref.read(authTokenProvider.notifier).setToken(result.token);
      return result.user;
    });
  }

  Future<void> register({
    required String name,
    required String email,
    required String password,
  }) async {
    state = const AsyncValue.loading();
    state = await AsyncValue.guard(() async {
      final result = await ref.read(authRepositoryProvider).register(
            name: name,
            email: email,
            password: password,
          );
      await ref.read(authLocalStorageProvider).saveToken(result.token);
      ref.read(authTokenProvider.notifier).setToken(result.token);
      return result.user;
    });
  }

  Future<void> logout() async {
    try {
      await ref.read(authRepositoryProvider).logout();
    } finally {
      await ref.read(authLocalStorageProvider).deleteToken();
      ref.read(authTokenProvider.notifier).setToken(null);
      state = const AsyncValue.data(null);
    }
  }
}

final authNotifierProvider =
    AsyncNotifierProvider<AuthNotifier, UserModel?>(AuthNotifier.new);
