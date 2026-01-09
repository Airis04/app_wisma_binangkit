import '../../../services/api_service.dart';
import '../domain/booking.dart';

class BookingService {
  // Create booking
  static Future<Map<String, dynamic>> createBooking({
    required int homestayId,
    required DateTime checkIn,
    required DateTime checkOut,
    required int guests,
  }) async {
    final response = await ApiService.post('/bookings', {
      'homestay_id': homestayId,
      'check_in': checkIn.toIso8601String().split('T')[0],
      'check_out': checkOut.toIso8601String().split('T')[0],
      'guests': guests,
    }, withAuth: true);

    if (response['success']) {
      final data = response['data'];
      return {
        'success': true,
        'booking': Booking.fromJson(data['booking']),
        'payment': data['payment'],
      };
    }

    return response;
  }

  // Get user's bookings
  static Future<Map<String, dynamic>> getBookings({int page = 1}) async {
    final response = await ApiService.get('/bookings?page=$page', withAuth: true);

    if (response['success']) {
      final data = response['data'];
      final List<Booking> bookings = (data['data'] as List)
          .map((json) => Booking.fromJson(json))
          .toList();

      return {
        'success': true,
        'bookings': bookings,
        'currentPage': data['current_page'],
        'lastPage': data['last_page'],
      };
    }

    return response;
  }

  // Get booking detail
  static Future<Map<String, dynamic>> getBooking(int id) async {
    final response = await ApiService.get('/bookings/$id', withAuth: true);

    if (response['success']) {
      final data = response['data'];
      return {
        'success': true,
        'booking': Booking.fromJson(data['booking']),
        'payment': data['payment'],
      };
    }

    return response;
  }

  // Cancel booking
  static Future<Map<String, dynamic>> cancelBooking(int id) async {
    final response = await ApiService.post('/bookings/$id/cancel', {}, withAuth: true);
    return response;
  }

  // Get payment config
  static Future<Map<String, dynamic>> getPaymentConfig() async {
    final response = await ApiService.get('/payment/config', withAuth: true);
    return response;
  }
}
