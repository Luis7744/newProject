class UserModel {
  final int id;
  final String name;
  final String email;
  final String? avatarUrl;
  final int weeklyHours;
  final String? examDate;
  final int lives;
  final int xp;

  const UserModel({
    required this.id,
    required this.name,
    required this.email,
    this.avatarUrl,
    required this.weeklyHours,
    this.examDate,
    required this.lives,
    required this.xp,
  });

  factory UserModel.fromJson(Map<String, dynamic> json) => UserModel(
        id: json['id'] as int,
        name: json['name'] as String,
        email: json['email'] as String,
        avatarUrl: json['avatar_url'] as String?,
        weeklyHours: json['weekly_hours'] as int? ?? 10,
        examDate: json['exam_date'] as String?,
        lives: json['lives'] as int? ?? 3,
        xp: json['xp'] as int? ?? 0,
      );
}
