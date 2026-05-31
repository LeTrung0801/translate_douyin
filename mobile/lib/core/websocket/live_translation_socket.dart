class LiveTranslationSocket {
  LiveTranslationSocket({required this.sessionId});

  final int sessionId;

  Stream<Map<String, String>> translations() async* {
    yield {
      'zh': '这个衣服特别保暖',
      'vi': 'Chiếc áo này giữ ấm rất tốt',
    };
  }
}
