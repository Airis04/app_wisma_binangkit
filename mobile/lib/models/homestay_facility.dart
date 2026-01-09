import 'package:flutter/material.dart';

class HomestayFacility {
  final int id;
  final int homestayId;
  final String name;
  final String? icon;

  HomestayFacility({
    required this.id,
    required this.homestayId,
    required this.name,
    this.icon,
  });

  factory HomestayFacility.fromJson(Map<String, dynamic> json) {
    return HomestayFacility(
      id: json['id'] as int,
      homestayId: json['homestay_id'] as int,
      name: json['name'] as String,
      icon: json['icon'] as String?,
    );
  }

  /// Get the IconData for this facility's icon name
  IconData get iconData {
    final iconMap = {
      'pool': Icons.pool,
      'wifi': Icons.wifi,
      'restaurant': Icons.restaurant,
      'local_parking': Icons.local_parking,
      'meeting_room': Icons.meeting_room,
      'elevator': Icons.elevator,
      'fitness_center': Icons.fitness_center,
      'access_time': Icons.access_time,
      'ac_unit': Icons.ac_unit,
      'hot_tub': Icons.hot_tub,
      'spa': Icons.spa,
      'local_laundry_service': Icons.local_laundry_service,
      'room_service': Icons.room_service,
      'beach_access': Icons.beach_access,
    };
    return iconMap[icon] ?? Icons.check_circle;
  }
}
