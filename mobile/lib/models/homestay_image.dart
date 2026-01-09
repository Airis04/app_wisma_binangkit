class HomestayImage {
  final int id;
  final int homestayId;
  final String imageUrl;
  final String? caption;
  final int sortOrder;

  HomestayImage({
    required this.id,
    required this.homestayId,
    required this.imageUrl,
    this.caption,
    this.sortOrder = 0,
  });

  factory HomestayImage.fromJson(Map<String, dynamic> json) {
    return HomestayImage(
      id: json['id'] as int,
      homestayId: json['homestay_id'] as int,
      imageUrl: json['image_url'] as String,
      caption: json['caption'] as String?,
      sortOrder: json['sort_order'] as int? ?? 0,
    );
  }
}
