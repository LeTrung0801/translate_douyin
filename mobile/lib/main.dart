import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';

import 'features/flashcard/flashcard_screen.dart';
import 'features/live/live_subtitle_screen.dart';
import 'features/profile/profile_screen.dart';
import 'features/vocabulary/vocabulary_screen.dart';

void main() {
  runApp(const ProviderScope(child: DouyinLearningApp()));
}

class DouyinLearningApp extends StatelessWidget {
  const DouyinLearningApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp.router(
      title: 'Douyin AI Learning',
      theme: ThemeData(
        colorScheme: ColorScheme.fromSeed(seedColor: const Color(0xFF0F766E)),
        useMaterial3: true,
      ),
      routerConfig: _router,
    );
  }
}

final _router = GoRouter(
  initialLocation: '/',
  routes: [
    ShellRoute(
      builder: (context, state, child) => AppShell(child: child),
      routes: [
        GoRoute(path: '/', builder: (context, state) => const DashboardScreen()),
        GoRoute(path: '/live', builder: (context, state) => const LiveSubtitleScreen()),
        GoRoute(path: '/vocabulary', builder: (context, state) => const VocabularyScreen()),
        GoRoute(path: '/flashcards', builder: (context, state) => const FlashcardScreen()),
        GoRoute(path: '/profile', builder: (context, state) => const ProfileScreen()),
      ],
    ),
  ],
);

class AppShell extends StatelessWidget {
  const AppShell({required this.child, super.key});

  final Widget child;

  @override
  Widget build(BuildContext context) {
    final location = GoRouterState.of(context).uri.path;
    final index = switch (location) {
      '/live' => 1,
      '/vocabulary' => 2,
      '/flashcards' => 3,
      '/profile' => 4,
      _ => 0,
    };

    return Scaffold(
      body: SafeArea(child: child),
      bottomNavigationBar: NavigationBar(
        selectedIndex: index,
        onDestinationSelected: (value) {
          final route = ['/', '/live', '/vocabulary', '/flashcards', '/profile'][value];
          context.go(route);
        },
        destinations: const [
          NavigationDestination(icon: Icon(Icons.dashboard_outlined), label: 'Tổng quan'),
          NavigationDestination(icon: Icon(Icons.subtitles_outlined), label: 'Live'),
          NavigationDestination(icon: Icon(Icons.school_outlined), label: 'Từ vựng'),
          NavigationDestination(icon: Icon(Icons.style_outlined), label: 'Thẻ'),
          NavigationDestination(icon: Icon(Icons.person_outline), label: 'Hồ sơ'),
        ],
      ),
    );
  }
}

class DashboardScreen extends StatelessWidget {
  const DashboardScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return ListView(
      padding: const EdgeInsets.all(16),
      children: const [
        Text('Hôm nay học', style: TextStyle(fontSize: 28, fontWeight: FontWeight.w700)),
        SizedBox(height: 16),
        _MetricGrid(),
        SizedBox(height: 24),
        Text('Phiên gần nhất', style: TextStyle(fontSize: 18, fontWeight: FontWeight.w700)),
        SizedBox(height: 12),
        _SessionPreview(),
      ],
    );
  }
}

class _MetricGrid extends StatelessWidget {
  const _MetricGrid();

  @override
  Widget build(BuildContext context) {
    final items = [
      ('120', 'câu'),
      ('35', 'từ mới'),
      ('+12', 'HSK3'),
      ('+8', 'HSK4'),
    ];

    return GridView.builder(
      itemCount: items.length,
      shrinkWrap: true,
      physics: const NeverScrollableScrollPhysics(),
      gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
        crossAxisCount: 2,
        childAspectRatio: 1.9,
        crossAxisSpacing: 12,
        mainAxisSpacing: 12,
      ),
      itemBuilder: (context, index) {
        final item = items[index];
        return Card(
          child: Padding(
            padding: const EdgeInsets.all(16),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                Text(item.$1, style: const TextStyle(fontSize: 28, fontWeight: FontWeight.w800)),
                Text(item.$2),
              ],
            ),
          ),
        );
      },
    );
  }
}

class _SessionPreview extends StatelessWidget {
  const _SessionPreview();

  @override
  Widget build(BuildContext context) {
    return Card(
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('Douyin Live - Thời trang mùa đông'),
            const SizedBox(height: 12),
            const Text('这个衣服特别保暖', style: TextStyle(fontSize: 22, fontWeight: FontWeight.w700)),
            const Text('Chiếc áo này giữ ấm rất tốt.'),
            const SizedBox(height: 16),
            FilledButton.icon(
              onPressed: () => context.go('/live'),
              icon: const Icon(Icons.mic_outlined),
              label: const Text('Mở Live Subtitle'),
            ),
          ],
        ),
      ),
    );
  }
}
