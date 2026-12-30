import 'dart:async';
import 'dart:convert';

import 'package:flutter/foundation.dart';
import 'package:http/http.dart' as http;

// Address of the PHP API.
// - Browser / desktop / iOS simulator: Apache on the same computer.
// - Android emulator: 10.0.2.2 is the emulator's name for the computer.
// - Real phone or Docker: pass --dart-define=API_BASE_URL=http://...
const String _customUrl = String.fromEnvironment('API_BASE_URL');

String get apiBaseUrl {
  if (_customUrl.isNotEmpty) return _customUrl;
  if (!kIsWeb && defaultTargetPlatform == TargetPlatform.android) {
    return 'http://10.0.2.2/sanad_api';
  }
  return 'http://localhost/sanad_api';
}

class ApiException implements Exception {
  final String message;
  const ApiException(this.message);

  @override
  String toString() => message;
}

class ApiService {
  static const Duration _timeout = Duration(seconds: 10);

  // SELECT
  static Future<List<Map<String, String>>> fetchTransactions() async {
    final body = await _send(
      () => http.get(Uri.parse('$apiBaseUrl/get_transactions.php')),
    );
    return (body['data'] as List)
        .map((row) => Map<String, String>.from(row as Map))
        .toList();
  }

  // INSERT
  static Future<void> createTransaction(Map<String, String> transaction) =>
      _post('create_transaction.php', transaction);

  // UPDATE (status)
  static Future<void> updateStatus(String number, String status) =>
      _post('update_status.php', {'number': number, 'status': status});

  // DELETE
  static Future<void> deleteTransaction(String number) =>
      _post('delete_transaction.php', {'number': number});

  static Future<void> _post(String file, Map<String, String> data) async {
    await _send(
      () => http.post(
        Uri.parse('$apiBaseUrl/$file'),
        headers: {'Content-Type': 'application/json'},
        body: jsonEncode(data),
      ),
    );
  }

  static Future<Map<String, dynamic>> _send(
    Future<http.Response> Function() request,
  ) async {
    final Map<String, dynamic> body;
    try {
      final response = await request().timeout(_timeout);
      body = jsonDecode(utf8.decode(response.bodyBytes))
          as Map<String, dynamic>;
    } catch (_) {
      throw const ApiException('Could not connect to the server.');
    }
    if (body['success'] != true) {
      throw ApiException(body['message']?.toString() ?? 'Request failed.');
    }
    return body;
  }
}
