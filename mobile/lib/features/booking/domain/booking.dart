class Booking {
  final int id;
  final int userId;
  final int homestayId;
  final DateTime checkIn;
  final DateTime checkOut;
  final int guests;
  final double totalPrice;
  final String status;
  final String? paymentId;
  final String? paymentUrl;
  final String? paymentToken;
  final DateTime? paidAt;
  final DateTime createdAt;
  final DateTime updatedAt;
  final HomestayBasic? homestay;

  Booking({
    required this.id,
    required this.userId,
    required this.homestayId,
    required this.checkIn,
    required this.checkOut,
    required this.guests,
    required this.totalPrice,
    required this.status,
    this.paymentId,
    this.paymentUrl,
    this.paymentToken,
    this.paidAt,
    required this.createdAt,
    required this.updatedAt,
    this.homestay,
  });

  factory Booking.fromJson(Map<String, dynamic> json) {
    return Booking(
      id: json['id'] as int,
      userId: json['user_id'] as int,
      homestayId: json['homestay_id'] as int,
      checkIn: DateTime.parse(json['check_in'] as String),
      checkOut: DateTime.parse(json['check_out'] as String),
      guests: json['guests'] as int,
      totalPrice: double.parse(json['total_price'].toString()),
      status: json['status'] as String,
      paymentId: json['payment_id'] as String?,
      paymentUrl: json['payment_url'] as String?,
      paymentToken: json['payment_token'] as String?,
      paidAt: json['paid_at'] != null ? DateTime.parse(json['paid_at']) : null,
      createdAt: DateTime.parse(json['created_at'] as String),
      updatedAt: DateTime.parse(json['updated_at'] as String),
      homestay: json['homestay'] != null 
          ? HomestayBasic.fromJson(json['homestay']) 
          : null,
    );
  }

  int get nights => checkOut.difference(checkIn).inDays;
  
  bool get isPending => status == 'pending';
  bool get isPaid => status == 'paid';
  bool get isCancelled => status == 'cancelled';
}

class HomestayBasic {
  final int id;
  final String name;
  final String location;
  final double pricePerNight;
  final String? image;

  HomestayBasic({
    required this.id,
    required this.name,
    required this.location,
    required this.pricePerNight,
    this.image,
  });

  factory HomestayBasic.fromJson(Map<String, dynamic> json) {
    return HomestayBasic(
      id: json['id'] as int,
      name: json['name'] as String,
      location: json['location'] as String,
      pricePerNight: double.parse(json['price_per_night'].toString()),
      image: json['image'] as String?,
    );
  }
}
