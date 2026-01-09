class Review {
  final int id;
  final int homestayId;
  final int userId;
  final int bookingId;
  final int rating;
  final String? comment;
  final DateTime createdAt;
  final ReviewUser? user;

  Review({
    required this.id,
    required this.homestayId,
    required this.userId,
    required this.bookingId,
    required this.rating,
    this.comment,
    required this.createdAt,
    this.user,
  });

  factory Review.fromJson(Map<String, dynamic> json) {
    return Review(
      id: json['id'] as int,
      homestayId: json['homestay_id'] as int,
      userId: json['user_id'] as int,
      bookingId: json['booking_id'] as int,
      rating: json['rating'] as int,
      comment: json['comment'] as String?,
      createdAt: DateTime.parse(json['created_at'] as String),
      user: json['user'] != null 
          ? ReviewUser.fromJson(json['user'] as Map<String, dynamic>)
          : null,
    );
  }
}

class ReviewUser {
  final int id;
  final String name;
  final String? avatar;

  ReviewUser({
    required this.id,
    required this.name,
    this.avatar,
  });

  factory ReviewUser.fromJson(Map<String, dynamic> json) {
    return ReviewUser(
      id: json['id'] as int,
      name: json['name'] as String,
      avatar: json['avatar'] as String?,
    );
  }
}
