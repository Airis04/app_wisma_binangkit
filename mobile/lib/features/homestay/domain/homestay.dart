class Homestay {
  final int id;
  final String name;
  final String location;
  final String? description;
  final double pricePerNight;
  final double rating;
  final int reviewCount;
  final String? image;
  final String category;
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
    required this.category,
    required this.isFeatured,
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
      image: json['image'] as String?,
      category: json['category'] as String,
      isFeatured: json['is_featured'] == true || json['is_featured'] == 1,
      isBookmarked: json['is_bookmarked'] == true,
      createdAt: DateTime.parse(json['created_at'] as String),
      updatedAt: DateTime.parse(json['updated_at'] as String),
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'name': name,
      'location': location,
      'description': description,
      'price_per_night': pricePerNight,
      'rating': rating,
      'review_count': reviewCount,
      'image': image,
      'category': category,
      'is_featured': isFeatured,
      'is_bookmarked': isBookmarked,
      'created_at': createdAt.toIso8601String(),
      'updated_at': updatedAt.toIso8601String(),
    };
  }

  Homestay copyWith({
    int? id,
    String? name,
    String? location,
    String? description,
    double? pricePerNight,
    double? rating,
    int? reviewCount,
    String? image,
    String? category,
    bool? isFeatured,
    bool? isBookmarked,
    DateTime? createdAt,
    DateTime? updatedAt,
  }) {
    return Homestay(
      id: id ?? this.id,
      name: name ?? this.name,
      location: location ?? this.location,
      description: description ?? this.description,
      pricePerNight: pricePerNight ?? this.pricePerNight,
      rating: rating ?? this.rating,
      reviewCount: reviewCount ?? this.reviewCount,
      image: image ?? this.image,
      category: category ?? this.category,
      isFeatured: isFeatured ?? this.isFeatured,
      isBookmarked: isBookmarked ?? this.isBookmarked,
      createdAt: createdAt ?? this.createdAt,
      updatedAt: updatedAt ?? this.updatedAt,
    );
  }
}
