const $ = (id) => document.getElementById(id);

const state = {
  sessionId: null,
};

function baseUrl() {
  return $('baseUrl').value.replace(/\/$/, '');
}

function setLog(data) {
  $('responseLog').textContent = JSON.stringify(data, null, 2);
}

function setStatus(text, type) {
  const el = $('serverStatus');
  el.textContent = text;
  el.className = `status-pill ${type || ''}`.trim();
}

async function request(path, options = {}) {
  const response = await fetch(`${baseUrl()}${path}`, {
    headers: {
      Accept: 'application/json',
      'Content-Type': 'application/json',
      ...(options.headers || {}),
    },
    ...options,
  });
  const text = await response.text();
  const data = text ? JSON.parse(text) : {};
  setLog({ http_status: response.status, ...data });
  return data;
}

function renderVocabulary(items) {
  const list = $('vocabularyList');
  list.innerHTML = '';

  const normalized = Array.isArray(items)
    ? items
    : items?.data || items?.data?.data || [];

  if (!normalized.length) {
    list.innerHTML = '<div class="word-card"><div>Chưa có dữ liệu từ vựng.</div></div>';
    return;
  }

  normalized.forEach((item) => {
    const card = document.createElement('div');
    card.className = 'word-card';
    card.innerHTML = `
      <div>
        <div class="word">${item.word || '-'}</div>
        <div>${item.pinyin || ''}</div>
        <div class="meaning">${item.meaning || ''}</div>
      </div>
      <div class="hsk">HSK${item.hsk_level || '-'}</div>
    `;
    list.appendChild(card);
  });
}

$('checkServerBtn').addEventListener('click', async () => {
  try {
    const response = await fetch(baseUrl().replace(/\/api$/, '/'));
    setStatus(response.ok ? 'Online' : 'Có phản hồi', response.ok ? 'ok' : '');
    setLog({ http_status: response.status, message: 'Backend responded' });
  } catch (error) {
    setStatus('Offline', 'error');
    setLog({ error: error.message });
  }
});

$('startLiveBtn').addEventListener('click', async () => {
  try {
    const data = await request('/live/start', {
      method: 'POST',
      body: JSON.stringify({
        title: $('liveTitle').value,
        source_type: $('sourceType').value,
      }),
    });
    state.sessionId = data?.data?.session_id;
    if (state.sessionId) {
      $('sessionId').value = state.sessionId;
    }
  } catch (error) {
    setLog({ error: error.message });
  }
});

$('sendAudioBtn').addEventListener('click', async () => {
  try {
    const sessionId = Number($('sessionId').value || state.sessionId);
    const data = await request('/live/audio', {
      method: 'POST',
      body: JSON.stringify({
        session_id: sessionId,
        audio_base64: btoa('fake pcm audio chunk for tester'),
      }),
    });
    $('zhText').textContent = '这个衣服特别保暖';
    $('viText').textContent = 'Chiếc áo này giữ ấm rất tốt.';
    return data;
  } catch (error) {
    setLog({ error: error.message });
  }
});

$('stopLiveBtn').addEventListener('click', async () => {
  try {
    await request('/live/stop', {
      method: 'POST',
      body: JSON.stringify({
        session_id: Number($('sessionId').value || state.sessionId),
      }),
    });
  } catch (error) {
    setLog({ error: error.message });
  }
});

$('loadVocabularyBtn').addEventListener('click', async () => {
  try {
    const keyword = encodeURIComponent($('keyword').value);
    const data = await request(`/vocabulary/list${keyword ? `?keyword=${keyword}` : ''}`);
    renderVocabulary(data?.data);
  } catch (error) {
    setLog({ error: error.message });
  }
});

$('storeVocabularyBtn').addEventListener('click', async () => {
  try {
    const data = await request('/vocabulary/store', {
      method: 'POST',
      body: JSON.stringify({
        word: '保暖',
        pinyin: 'bǎo nuǎn',
        meaning: 'giữ ấm',
        hsk_level: 4,
        frequency: 1,
      }),
    });
    renderVocabulary([data?.data]);
  } catch (error) {
    setLog({ error: error.message });
  }
});

$('storeFlashcardBtn').addEventListener('click', async () => {
  try {
    await request('/flashcard/store', {
      method: 'POST',
      body: JSON.stringify({
        word: '保暖',
        meaning: 'giữ ấm',
        example: '这个衣服特别保暖',
      }),
    });
  } catch (error) {
    setLog({ error: error.message });
  }
});

$('clearLogBtn').addEventListener('click', () => setLog({}));
$('clearVocabBtn').addEventListener('click', () => renderVocabulary([]));

renderVocabulary([
  { word: '保暖', pinyin: 'bǎo nuǎn', meaning: 'giữ ấm', hsk_level: 4 },
  { word: '羽绒服', pinyin: 'yǔ róng fú', meaning: 'áo phao lông vũ', hsk_level: 5 },
]);
