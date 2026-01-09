import 'package:flutter/material.dart';

class HomestayDetail {
  final int id;
  final int homestayId;
  final String key;
  final String value;
  final String? icon;

  HomestayDetail({
    required this.id,
    required this.homestayId,
    required this.key,
    required this.value,
    this.icon,
  });

  factory HomestayDetail.fromJson(Map<String, dynamic> json) {
    return HomestayDetail(
      id: json['id'] as int,
      homestayId: json['homestay_id'] as int,
      key: json['key'] as String,
      value: json['value'] as String,
      icon: json['icon'] as String?,
    );
  }

  /// Get display label for this detail key
  String get displayLabel {
    final labelMap = {
      'type': 'Type',
      'bedrooms': 'Bedrooms',
      'bathrooms': 'Bathrooms',
      'sqft': 'Sqft',
      'max_guests': 'Max Guests',
      'floors': 'Floors',
    };
    return labelMap[key] ?? key;
  }

  /// Get the IconData for this detail's icon name
  IconData get iconData {
    final iconMap = {
      'hotel': Icons.hotel,
      'bed': Icons.bed,
      'bathtub': Icons.bathtub,
      'square_foot': Icons.square_foot,
      'group': Icons.group,
      'stairs': Icons.stairs,
    };
    return iconMap[icon] ?? Icons.info;
  }
}
