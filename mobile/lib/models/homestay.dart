class Homestay {
  final int id;
  final String name;
  final String location;
  final String? description;
  final double pricePerNight;
  final double rating;
  final int reviewCount;
  final String? image;
  final String? category;
  final bool isFeatured;
  final bool isBookmarked;
  final DateTime createdAt;
  final DateTime updatedAt;

  Homestay({
    required this.id,
    required this.name,
    required this.location,
    this.description,
    required this.pricePerNight,
    required this.rating,
    required this.reviewCount,
    this.image,
    this.category,
    this.isFeatured = false,
    this.isBookmarked = false,
    required this.createdAt,
    required this.updatedAt,
  });

  factory Homestay.fromJson(Map<String, dynamic> json) {
    return Homestay(
      id: json['id'] as int,
      name: json['name'] as String,
      location: json['location'] as String,
      description: json['description'] as String?,
      pricePerNight: double.parse(json['price_per_night'].toString()),
      rating: double.parse(json['rating'].toString()),
      reviewCount: json['review_count'] as int,
      // Use image_url (full URL) if available, otherwise fallback to image
      image: json['image_url'] as String? ?? json['image'] as String?,
      category: json['category'] as String?,
      isFeatured: json['is_featured'] as bool? ?? false,
      isBookmarked: json['is_bookmarked'] as bool? ?? false,
      createdAt: DateTime.parse(json['created_at'] as String),
      updatedAt: DateTime.parse(json['updated_at'] as String),
    );
  }

  Homestay copyWith({
    bool? isBookmarked,
  }) {
    return Homestay(
      id: id,
      name: name,
      location: location,
      description: description,
      pricePerNight: pricePerNight,
      rating: rating,
      reviewCount: reviewCount,
      image: image,
      category: category,
      isFeatured: isFeatured,
      isBookmarked: isBookmarked ?? this.isBookmarked,
      createdAt: createdAt,
      updatedAt: updatedAt,
    );
  }
}
