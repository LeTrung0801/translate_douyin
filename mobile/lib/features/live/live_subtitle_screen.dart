import 'package:flutter/material.dart';

class LiveSubtitleScreen extends StatelessWidget {
  const LiveSubtitleScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return ListView(
      padding: const EdgeInsets.all(16),
      children: [
        Row(
          children: [
            const Expanded(
              child: Text('Live Subtitle', style: TextStyle(fontSize: 28, fontWeight: FontWeight.w700)),
            ),
            FilledButton.icon(
              onPressed: () {},
              icon: const Icon(Icons.mic),
              label: const Text('Bắt đầu'),
            ),
          ],
        ),
        const SizedBox(height: 20),
        const _SubtitleCard(
          zh: '这个衣服特别保暖',
          vi: 'Chiếc áo này giữ ấm rất tốt',
          confidence: '96%',
        ),
        const _SubtitleCard(
          zh: '冬天穿很合适',
          vi: 'Mặc vào mùa đông rất phù hợp',
          confidence: '93%',
        ),
        const SizedBox(height: 20),
        const Text('Từ vựng được phát hiện', style: TextStyle(fontSize: 18, fontWeight: FontWeight.w700)),
        const SizedBox(height: 12),
        Wrap(
          spacing: 8,
          runSpacing: 8,
          children: const [
            Chip(label: Text('保暖 · HSK4')),
            Chip(label: Text('冬天 · HSK2')),
            Chip(label: Text('合适 · HSK4')),
          ],
        ),
      ],
    );
  }
}

class _SubtitleCard extends StatelessWidget {
  const _SubtitleCard({
    required this.zh,
    required this.vi,
    required this.confidence,
  });

  final String zh;
  final String vi;
  final String confidence;

  @override
  Widget build(BuildContext context) {
    return Card(
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(zh, style: const TextStyle(fontSize: 24, fontWeight: FontWeight.w800)),
            const SizedBox(height: 8),
            Text(vi, style: const TextStyle(fontSize: 17)),
            const SizedBox(height: 12),
            Text('Độ tin cậy $confidence', style: Theme.of(context).textTheme.bodySmall),
          ],
        ),
      ),
    );
  }
}
