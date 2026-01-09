import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../data/booking_service.dart';
import '../../domain/booking.dart';

// Booking state
class BookingState {
  final List<Booking> bookings;
  final Booking? currentBooking;
  final bool isLoading;
  final String? error;
  final Map<String, dynamic>? paymentInfo;

  BookingState({
    this.bookings = const [],
    this.currentBooking,
    this.isLoading = false,
    this.error,
    this.paymentInfo,
  });

  BookingState copyWith({
    List<Booking>? bookings,
    Booking? currentBooking,
    bool? isLoading,
    String? error,
    Map<String, dynamic>? paymentInfo,
  }) {
    return BookingState(
      bookings: bookings ?? this.bookings,
      currentBooking: currentBooking ?? this.currentBooking,
      isLoading: isLoading ?? this.isLoading,
      error: error,
      paymentInfo: paymentInfo ?? this.paymentInfo,
    );
  }
}

// Booking notifier
class BookingNotifier extends StateNotifier<BookingState> {
  BookingNotifier() : super(BookingState());

  Future<Booking?> createBooking({
    required int homestayId,
    required DateTime checkIn,
    required DateTime checkOut,
    required int guests,
  }) async {
    state = state.copyWith(isLoading: true, error: null);

    final result = await BookingService.createBooking(
      homestayId: homestayId,
      checkIn: checkIn,
      checkOut: checkOut,
      guests: guests,
    );

    if (result['success']) {
      final booking = result['booking'] as Booking;
      state = state.copyWith(
        isLoading: false,
        currentBooking: booking,
        paymentInfo: result['payment'],
        bookings: [booking, ...state.bookings],
      );
      return booking;
    }

    state = state.copyWith(
      isLoading: false,
      error: result['message'] ?? 'Failed to create booking',
    );
    return null;
  }

  Future<void> loadBookings() async {
    state = state.copyWith(isLoading: true, error: null);

    final result = await BookingService.getBookings();

    if (result['success']) {
      state = state.copyWith(
        isLoading: false,
        bookings: result['bookings'],
      );
    } else {
      state = state.copyWith(
        isLoading: false,
        error: result['message'],
      );
    }
  }

  Future<Booking?> loadBooking(int id) async {
    state = state.copyWith(isLoading: true, error: null);

    final result = await BookingService.getBooking(id);

    if (result['success']) {
      final booking = result['booking'] as Booking;
      state = state.copyWith(
        isLoading: false,
        currentBooking: booking,
        paymentInfo: result['payment'],
      );
      return booking;
    }

    state = state.copyWith(
      isLoading: false,
      error: result['message'],
    );
    return null;
  }

  Future<bool> cancelBooking(int id) async {
    state = state.copyWith(isLoading: true, error: null);

    final result = await BookingService.cancelBooking(id);

    if (result['success']) {
      state = state.copyWith(
        isLoading: false,
        bookings: state.bookings.map((b) {
          if (b.id == id) {
            return Booking(
              id: b.id,
              userId: b.userId,
              homestayId: b.homestayId,
              checkIn: b.checkIn,
              checkOut: b.checkOut,
              guests: b.guests,
              totalPrice: b.totalPrice,
              status: 'cancelled',
              paymentId: b.paymentId,
              paymentUrl: b.paymentUrl,
              paymentToken: b.paymentToken,
              paidAt: b.paidAt,
              createdAt: b.createdAt,
              updatedAt: DateTime.now(),
              homestay: b.homestay,
            );
          }
          return b;
        }).toList(),
      );
      return true;
    }

    state = state.copyWith(
      isLoading: false,
      error: result['message'],
    );
    return false;
  }

  void clearError() {
    state = state.copyWith(error: null);
  }
}

// Providers
final bookingProvider = StateNotifierProvider<BookingNotifier, BookingState>((ref) {
  return BookingNotifier();
});

final bookingsListProvider = Provider<List<Booking>>((ref) {
  return ref.watch(bookingProvider).bookings;
});

final currentBookingProvider = Provider<Booking?>((ref) {
  return ref.watch(bookingProvider).currentBooking;
});
