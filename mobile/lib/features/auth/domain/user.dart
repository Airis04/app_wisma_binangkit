class User {
  final int id;
  final String name;
  final String? nickname;
  final String email;
  final String? phone;
  final String? gender;
  final DateTime? dateOfBirth;
  final String? avatar;
  final DateTime? emailVerifiedAt;
  final DateTime createdAt;
  final DateTime updatedAt;

  User({
    required this.id,
    required this.name,
    this.nickname,
    required this.email,
    this.phone,
    this.gender,
    this.dateOfBirth,
    this.avatar,
    this.emailVerifiedAt,
    required this.createdAt,
    required this.updatedAt,
  });

  factory User.fromJson(Map<String, dynamic> json) {
    // Handle nested 'user' object if present
    final data = json.containsKey('user') && json['user'] is Map
        ? json['user'] as Map<String, dynamic>
        : json;

    return User(
      id: _parseInt(data['id']),
      name: (data['name'] as String?) ?? '',
      nickname: data['nickname'] as String?,
      email: (data['email'] as String?) ?? '',
      phone: data['phone'] as String?,
      gender: data['gender'] as String?,
      dateOfBirth: _parseDateTime(data['date_of_birth']),
      avatar: data['avatar'] as String?,
      emailVerifiedAt: _parseDateTime(data['email_verified_at']),
      createdAt: _parseDateTime(data['created_at']) ?? DateTime.now(),
      updatedAt: _parseDateTime(data['updated_at']) ?? DateTime.now(),
    );
  }

  static int _parseInt(dynamic value) {
    if (value == null) return 0;
    if (value is int) return value;
    if (value is String) return int.tryParse(value) ?? 0;
    return 0;
  }

  static DateTime? _parseDateTime(dynamic value) {
    if (value == null) return null;
    if (value is String && value.isNotEmpty) {
      return DateTime.tryParse(value);
    }
    return null;
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'name': name,
      'nickname': nickname,
      'email': email,
      'phone': phone,
      'gender': gender,
      'date_of_birth': dateOfBirth?.toIso8601String().split('T')[0],
      'avatar': avatar,
      'email_verified_at': emailVerifiedAt?.toIso8601String(),
      'created_at': createdAt.toIso8601String(),
      'updated_at': updatedAt.toIso8601String(),
    };
  }

  User copyWith({
    int? id,
    String? name,
    String? nickname,
    String? email,
    String? phone,
    String? gender,
    DateTime? dateOfBirth,
    String? avatar,
    DateTime? emailVerifiedAt,
    DateTime? createdAt,
    DateTime? updatedAt,
  }) {
    return User(
      id: id ?? this.id,
      name: name ?? this.name,
      nickname: nickname ?? this.nickname,
      email: email ?? this.email,
      phone: phone ?? this.phone,
      gender: gender ?? this.gender,
      dateOfBirth: dateOfBirth ?? this.dateOfBirth,
      avatar: avatar ?? this.avatar,
      emailVerifiedAt: emailVerifiedAt ?? this.emailVerifiedAt,
      createdAt: createdAt ?? this.createdAt,
      updatedAt: updatedAt ?? this.updatedAt,
    );
  }
}
