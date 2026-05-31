import 'package:flutter/material.dart';

class ProfileScreen extends StatelessWidget {
  const ProfileScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return ListView(
      padding: const EdgeInsets.all(16),
      children: const [
        Text('Hồ sơ', style: TextStyle(fontSize: 28, fontWeight: FontWeight.w700)),
        SizedBox(height: 16),
        ListTile(
          leading: CircleAvatar(child: Icon(Icons.person_outline)),
          title: Text('Người học tiếng Trung'),
          subtitle: Text('Gói Free · Asia/Ho_Chi_Minh'),
        ),
        Divider(),
        ListTile(
          leading: Icon(Icons.language_outlined),
          title: Text('Ngôn ngữ dịch'),
          subtitle: Text('Tiếng Việt'),
        ),
        ListTile(
          leading: Icon(Icons.workspace_premium_outlined),
          title: Text('Subscription'),
          subtitle: Text('Chuẩn bị cho Sprint 6'),
        ),
      ],
    );
  }
}
