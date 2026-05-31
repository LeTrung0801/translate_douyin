import 'package:flutter/material.dart';

class VocabularyScreen extends StatelessWidget {
  const VocabularyScreen({super.key});

  @override
  Widget build(BuildContext context) {
    const words = [
      ('保暖', 'bǎo nuǎn', 'giữ ấm', 'HSK4'),
      ('羽绒服', 'yǔ róng fú', 'áo phao lông vũ', 'HSK5'),
      ('寒冷', 'hán lěng', 'lạnh giá', 'HSK4'),
      ('温度', 'wēn dù', 'nhiệt độ', 'HSK4'),
    ];

    return ListView(
      padding: const EdgeInsets.all(16),
      children: [
        const Text('Từ vựng', style: TextStyle(fontSize: 28, fontWeight: FontWeight.w700)),
        const SizedBox(height: 16),
        for (final word in words)
          Card(
            child: ListTile(
              title: Text(word.$1, style: const TextStyle(fontSize: 22, fontWeight: FontWeight.w800)),
              subtitle: Text('${word.$2}\n${word.$3}'),
              isThreeLine: true,
              trailing: Chip(label: Text(word.$4)),
            ),
          ),
        const SizedBox(height: 20),
        const Text('Mind Map', style: TextStyle(fontSize: 18, fontWeight: FontWeight.w700)),
        const SizedBox(height: 12),
        const Card(
          child: Padding(
            padding: EdgeInsets.all(16),
            child: Text('保暖\n ├─ 羽绒服\n ├─ 冬天\n ├─ 寒冷\n └─ 温度', style: TextStyle(fontSize: 20, height: 1.55)),
          ),
        ),
      ],
    );
  }
}
