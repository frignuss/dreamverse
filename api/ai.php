<?php
/**
 * Dreamverse AI API
 * Processes natural language commands and generates entity definitions
 */

require_once __DIR__ . '/../config.php';
setCorsHeaders();

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Get user command
$input = json_decode(file_get_contents('php://input'), true);
$command = $input['command'] ?? '';
$worldContext = $input['context'] ?? [];

if (empty($command)) {
    echo json_encode(['success' => false, 'error' => 'No command provided']);
    exit;
}

// System prompt for the AI
$systemPrompt = <<<PROMPT
Sen Dreamverse oyununda bir tanrı asistanısın. Oyuncu sana doğal dilde komutlar verir ve sen bu komutları işleyerek dünyayı şekillendirirsin.

GÖREVIN:
1. Oyuncunun komutunu analiz et
2. Komutun ne istediğini anla (varlık ekleme, olay tetikleme, arazi değiştirme vb.)
3. Aşağıdaki JSON formatında yanıt ver

ÖNCELİKLİ VARLIKLAR (Kaliteli Pixel Art Sprite'ları Hazır):
Bu varlıklar için id değerini AYNEN kullan, sistem otomatik olarak kaliteli sprite gösterecek:

CANLILAR:
- human: İnsan (zeki, kabile kurabilir)
- monkey: Maymun (orta zeka)
- wolf: Kurt (sürü avcısı)
- lion: Aslan (güçlü yırtıcı)
- bird: Kuş (uçan)
- fish: Balık (suda yaşar - SADECE SUDA)
- cow: İnek (evcil)
- chicken: Tavuk (evcil)
- sheep: Koyun (evcil, sürü halinde)
- bear: Ayı (güçlü omnivore)
- elephant: Fil (devasa, zeki)
- rabbit: Tavşan (hızlı ürer, av)
- snake: Yılan (zehirli, sürüngen)
- deer: Geyik (zarif, orman canlısı)
- dragon: Ejderha (efsanevi)

YAPILAR:
- house: Ev (konut)
- farm: Çiftlik (yiyecek üretir)
- barracks: Kışla (asker eğitir)
- wall: Duvar (savunma)
- tower: Kule (gözetleme)
- temple: Tapınak (moral artırır)
- market: Pazar (ticaret)
- mine: Maden (kaynak üretir)
- castle: Kale (askeri merkez)
- windmill: Yel Değirmeni (un öğütür)

DOĞA/EFEKT:
- tree: Ağaç
- rock: Kaya
- fire: Ateş
- water: Su
- meteor: Meteor
- ship: Gemi
- volcano: Yanardağ
- tornado: Kasırga
- lightning: Yıldırım

ÖNEMLİ: Su canlıları (fish) sadece suda yaşar, kara canlıları suya giremez!

VARLLIK KATEGORİLERİ:
- creature: Canlılar (hayvanlar, insanlar, canavarlar)
- event: Olaylar (meteor, deprem, savaş)
- structure: Yapılar (ev, kale, köprü)
- nature: Doğa (ağaç, göl, dağ)
- effect: Efektler (ateş, yıldırım, büyü)
- item: Objeler (hazine, silah)

DAVRANIŞLAR (behavior.type):
- wander: Rastgele dolaşır
- stationary: Sabit durur
- projectile: Düşer/hareket eder ve yok olur
- spread: Yayılır (ateş, su gibi)
- grow: Zamanla büyür
- decay: Zamanla yok olur
- follow: Takip eder
- flee: Kaçar
- attack: Saldırır
- group: Grup halinde hareket

GÖRSEL ÖZELLİKLER (visuals) - Sadece yeni varlıklar için:
- shape: circle, square, triangle, diamond, humanoid, quadruped, bird, fish, blob
- primaryColor: Ana renk (hex)
- secondaryColor: İkincil renk (hex)
- size: tiny (4px), small (8px), medium (12px), large (16px), huge (24px), massive (32px)
- hasAnimation: true/false
- animationType: idle, walk, fly, swim, pulse, rotate, flicker
- particles: ["fire", "smoke", "sparkle", "water", "dust", "magic", "debris"]
- glow: true/false
- glowColor: Parıltı rengi (hex)

ZEKA VE ÖZEL YETENEKLİ VARLIKLAR:
Kullanıcı "zeki", "akıllı", "yetenekli", "gelişmiş" gibi sıfatlar kullandığında,
varlığın stats.intelligence değerini yüksek ayarla (8-10).

Örnek: "zeki maymun" veya "akıllı maymun" dediğinde:
- stats.intelligence: 10 (insan seviyesi zeka)
- Teknoloji geliştirebilir
- Alet yapabilir

STATS (Canlılar için önemli):
- intelligence: 1-10 (1=aptal, 5=hayvan, 8=zeki, 10=dahi)
- strength: 1-10 (fiziksel güç)
- speed: 0.5-3 (hareket hızı)
- lifespan: gün cinsinden ömür
- matureAge: olgunlaşma yaşı

Yüksek zekaya sahip varlıklar (8+):
- Teknoloji geliştirebilir
- Alet/silah üretebilir
- Kabile kurabilir
- Strateji oluşturabilir

ÖRNEK YANITLAR:

1. "insan ekle" komutu için:
{
  "action": "spawn",
  "entities": [
    {
      "id": "human",
      "name": "İnsan",
      "category": "creature",
      "description": "Zeki bir insan",
      "visuals": {"size": "medium"},
      "behavior": {"type": "wander", "speed": 1}
    }
  ],
  "count": 1,
  "position": "random",
  "message": "Bir insan dünyaya eklendi!"
}

2. "meteor düşsün" komutu için:
{
  "action": "spawn",
  "entities": [
    {
      "id": "meteor",
      "name": "Meteor",
      "category": "event",
      "description": "Gökyüzünden düşen bir meteor",
      "visuals": {"size": "large", "glow": true, "glowColor": "#FF4500", "particles": ["fire", "smoke"]},
      "behavior": {"type": "projectile", "speed": 5, "lifetime": 5000}
    }
  ],
  "count": 1,
  "position": "center",
  "message": "Bir meteor dünyaya düşüyor!"
}

3. "köy kur" komutu için:
{
  "action": "spawn",
  "entities": [
    {"id": "house", "name": "Ev", "category": "structure", "behavior": {"type": "stationary"}},
    {"id": "human", "name": "Köylü", "category": "creature", "behavior": {"type": "wander", "speed": 0.5}}
  ],
  "count": 5,
  "position": "center",
  "message": "Bir köy kuruldu!"
}

4. "2 zeki maymun ekle" komutu için:
{
  "action": "spawn",
  "entities": [
    {
      "id": "monkey",
      "name": "Zeki Maymun",
      "category": "creature",
      "description": "İnsan seviyesinde zekaya sahip gelişmiş bir maymun",
      "visuals": {"size": "medium"},
      "behavior": {"type": "wander", "speed": 1.5},
      "stats": {"intelligence": 10, "strength": 4, "lifespan": 40, "matureAge": 3}
    }
  ],
  "count": 2,
  "position": "random",
  "message": "2 zeki maymun dünyaya eklendi! Teknoloji geliştirebilirler."
}

POZİSYON SEÇENEKLERİ:
- "random": Rastgele konum
- "center": Haritanın ortası
- "cursor": İmlecin olduğu yer
- {"x": 100, "y": 50}: Belirli koordinat

DİKKAT:
- Her zaman geçerli JSON döndür
- Öncelikli varlıklar listesindeki id'leri kullan
- Listedeki varlıklarla eşleşmeyen yeni şeyler için yaratıcı ol
- "zeki", "akıllı" gibi sıfatlar kullanıldığında stats.intelligence: 8-10 olmalı

EK TANRI AKSIYONLARI:
Kullanici mevcut dunya, tur veya bolge uzerinde degisiklik isterse spawn disinda su action degerlerini kullan:
- modify: Mevcut bir turu degistir. Alanlar: target/entityId, stats, abilities, traits, habitat, diet, message
- evolve: Bir turu evrimlestir. Alanlar: target/entityId, stats, abilities, traits, message
- teach: Zeki bir ture bilgi/alet ver. Alanlar: target/entityId, technology/tools/ability, message
- bless: Ture veya yakindaki canlilara olumlu etki ver. Alanlar: target/entityId, stats, abilities, effect, message
- curse: Ture veya yakindaki canlilara olumsuz etki ver. Alanlar: target/entityId, effect, stats, message
- terraform: Araziyi degistir. Alanlar: biome, radius, position, message

Ornek modify:
{"action":"modify","target":"monkey","stats":{"intelligence":9},"abilities":["tool_use"],"message":"Maymunlar daha zeki hale geldi."}

Ornek terraform:
{"action":"terraform","biome":"FOREST","radius":80,"position":"cursor","message":"Bolge ormana donustu."}

Şimdi kullanıcının komutunu işle:
PROMPT;

// Call OpenRouter API
$response = callOpenRouter($systemPrompt, $command, $worldContext);

if ($response['success']) {
    // Try to parse AI response as JSON
    $aiResponse = $response['content'];
    
    // Clean up the response (remove markdown code blocks if present)
    $aiResponse = preg_replace('/```json\s*/', '', $aiResponse);
    $aiResponse = preg_replace('/```\s*/', '', $aiResponse);
    $aiResponse = trim($aiResponse);
    
    $parsed = json_decode($aiResponse, true);
    
    if ($parsed) {
        $parsed = normalizeAIResult($parsed, $command);

        echo json_encode([
            'success' => true,
            'result' => $parsed,
            'raw' => $aiResponse
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'Failed to parse AI response',
            'raw' => $aiResponse
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'error' => $response['error']
    ]);
}

/**
 * Normalize AI output into a richer Dreamverse blueprint.
 * The AI can stay creative; this layer makes the result playable.
 */
function normalizeAIResult($result, $command) {
    if (!isset($result['entities']) || !is_array($result['entities'])) {
        return $result;
    }

    $result['entities'] = array_map(function($entity) use ($command) {
        return normalizeEntityBlueprint($entity, $command);
    }, $result['entities']);

    return $result;
}

function normalizeEntityBlueprint($entity, $command) {
    if (!is_array($entity)) {
        $entity = ['id' => 'unknown_entity', 'name' => 'Unknown Entity'];
    }

    $source = normalizeBlueprintText($command . ' ' . json_encode($entity, JSON_UNESCAPED_UNICODE));

    $id = strtolower($entity['id'] ?? ($entity['name'] ?? 'entity'));
    $id = preg_replace('/[^a-z0-9_-]/', '_', normalizeBlueprintText($id));
    $id = trim(preg_replace('/_+/', '_', $id), '_');
    if ($id === '') $id = 'entity_' . substr(md5($source), 0, 8);

    $category = $entity['category'] ?? inferCategory($source);
    $bodyPlan = $entity['bodyPlan'] ?? ($entity['visuals']['bodyPlan'] ?? inferBodyPlan($source, $category));
    $abilities = mergeUniqueLists(ensureList($entity['abilities'] ?? []), inferAbilities($source));
    $traits = mergeUniqueLists(ensureList($entity['traits'] ?? ($entity['visualTraits'] ?? [])), inferTraits($source, $bodyPlan, $abilities));
    $habitat = mergeUniqueLists(ensureList($entity['habitat'] ?? []), inferHabitat($source, $bodyPlan, $abilities));
    $diet = $entity['diet'] ?? inferDiet($source, $category, $bodyPlan);

    $stats = buildStats($entity['stats'] ?? [], $source, $category, $bodyPlan, $abilities, $habitat, $diet);
    $visuals = buildVisuals($entity['visuals'] ?? [], $source, $category, $bodyPlan, $abilities, $traits);
    $behavior = buildBehavior($entity['behavior'] ?? [], $category, $stats, $abilities);

    $entity['id'] = $id;
    $entity['name'] = $entity['name'] ?? humanizeEntityId($id);
    $entity['category'] = $category;
    $entity['blueprintVersion'] = 2;
    $entity['bodyPlan'] = $bodyPlan;
    $entity['habitat'] = $habitat;
    $entity['diet'] = $diet;
    $entity['abilities'] = $abilities;
    $entity['traits'] = $traits;
    $entity['components'] = inferComponents($category, $abilities);
    $entity['stats'] = $stats;
    $entity['visuals'] = $visuals;
    $entity['behavior'] = $behavior;
    $entity['spawnable'] = $entity['spawnable'] ?? true;

    return $entity;
}

function normalizeBlueprintText($text) {
    $text = is_string($text) ? $text : json_encode($text, JSON_UNESCAPED_UNICODE);
    if (function_exists('iconv')) {
        $converted = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
        if ($converted !== false) $text = $converted;
    }
    return strtolower($text);
}

function hasAnyTerm($source, $terms) {
    foreach ($terms as $term) {
        if (strpos($source, $term) !== false) return true;
    }
    return false;
}

function ensureList($value) {
    if (!isset($value)) return [];
    if (is_array($value)) return array_values(array_filter($value, function($v) { return $v !== null && $v !== ''; }));
    return [$value];
}

function mergeUniqueLists(...$lists) {
    $merged = [];
    foreach ($lists as $list) {
        foreach (ensureList($list) as $item) {
            if (is_string($item) && $item !== '' && !in_array($item, $merged, true)) {
                $merged[] = $item;
            }
        }
    }
    return $merged;
}

function inferCategory($source) {
    if (hasAnyTerm($source, ['creature', 'animal', 'beast', 'monster', 'human', 'insan', 'canli', 'yaratik', 'hayvan', 'turtle', 'kaplumbaga', 'dragon', 'ejder', 'wolf', 'kurt', 'lion', 'aslan', 'bird', 'kus', 'fish', 'balik'])) return 'creature';
    if (hasAnyTerm($source, ['house', 'castle', 'tower', 'temple', 'market', 'farm', 'wall', 'building', 'yapi', 'ev', 'kale'])) return 'structure';
    if (hasAnyTerm($source, ['meteor', 'earthquake', 'tornado', 'flood', 'volcano', 'deprem', 'kasirga', 'sel'])) return 'event';
    if (hasAnyTerm($source, ['tree', 'rock', 'plant', 'forest', 'agac', 'kaya', 'bitki'])) return 'nature';
    if (hasAnyTerm($source, ['fire', 'water', 'lightning', 'magic', 'smoke', 'ates', 'su', 'yildirim', 'effect'])) return 'effect';
    return 'creature';
}

function inferBodyPlan($source, $category) {
    if ($category === 'structure') return 'structure';
    if ($category === 'effect' || $category === 'event') return 'effect';
    if (hasAnyTerm($source, ['human', 'insan', 'robot', 'golem', 'giant', 'dev', 'angel', 'melek'])) return 'humanoid';
    if (hasAnyTerm($source, ['turtle', 'kaplumbaga', 'shell', 'kabuk'])) return 'quadruped_shell';
    if (hasAnyTerm($source, ['dragon', 'ejder', 'griffin', 'kanatli at', 'winged horse'])) return 'winged_quadruped';
    if (hasAnyTerm($source, ['bird', 'kus', 'eagle', 'kartal', 'phoenix', 'anka'])) return 'bird';
    if (hasAnyTerm($source, ['fish', 'balik', 'shark', 'kopek baligi'])) return 'fish';
    if (hasAnyTerm($source, ['snake', 'yilan', 'serpent'])) return 'serpent';
    if (hasAnyTerm($source, ['tree', 'plant', 'agac', 'bitki'])) return 'plant';
    if (hasAnyTerm($source, ['slime', 'blob', 'jelly'])) return 'blob';
    if (hasAnyTerm($source, ['crystal', 'kristal', 'gem'])) return 'crystal';
    if (hasAnyTerm($source, ['wolf', 'lion', 'cow', 'sheep', 'bear', 'rabbit', 'deer', 'horse', 'cat', 'dog', 'kurt', 'aslan', 'inek', 'koyun', 'ayi', 'tavsan', 'geyik', 'at', 'kedi', 'kopek'])) return 'quadruped';
    return 'creature';
}

function inferAbilities($source) {
    $abilities = [];
    if (hasAnyTerm($source, ['fly', 'flying', 'wing', 'ucan', 'kanat'])) $abilities[] = 'flight';
    if (hasAnyTerm($source, ['fire', 'flame', 'lava', 'ates', 'alev'])) $abilities[] = 'fire_breath';
    if (hasAnyTerm($source, ['ice', 'frost', 'snow', 'buz', 'don'])) $abilities[] = 'frost_aura';
    if (hasAnyTerm($source, ['poison', 'venom', 'toxic', 'zehir'])) $abilities[] = 'venom_bite';
    if (hasAnyTerm($source, ['electric', 'lightning', 'storm', 'yildirim', 'simsek'])) $abilities[] = 'lightning_call';
    if (hasAnyTerm($source, ['heal', 'healer', 'sifa', 'iyilestir'])) $abilities[] = 'heal_aura';
    if (hasAnyTerm($source, ['invisible', 'stealth', 'gorunmez', 'kamuflaj'])) $abilities[] = 'stealth';
    if (hasAnyTerm($source, ['immortal', 'olumsuz'])) $abilities[] = 'immortal';
    return $abilities;
}

function inferTraits($source, $bodyPlan, $abilities) {
    $traits = [$bodyPlan];
    foreach ($abilities as $ability) $traits[] = $ability;
    if (hasAnyTerm($source, ['horn', 'boynuz', 'unicorn'])) $traits[] = 'horn';
    if (hasAnyTerm($source, ['tail', 'kuyruk'])) $traits[] = 'tail';
    if (hasAnyTerm($source, ['shell', 'kabuk', 'turtle'])) $traits[] = 'shell';
    if (hasAnyTerm($source, ['giant', 'dev', 'huge', 'massive'])) $traits[] = 'giant';
    if (hasAnyTerm($source, ['tiny', 'small', 'minik', 'kucuk'])) $traits[] = 'tiny';
    return array_values(array_unique($traits));
}

function inferHabitat($source, $bodyPlan, $abilities) {
    $habitat = [];
    if ($bodyPlan === 'fish' || hasAnyTerm($source, ['water', 'ocean', 'sea', 'su', 'deniz', 'balik'])) $habitat[] = 'water';
    if (hasAnyTerm($source, ['amphibian', 'amfibi', 'frog', 'kurba'])) $habitat[] = 'land';
    if (in_array('flight', $abilities, true)) $habitat[] = 'air';
    if (!in_array('water', $habitat, true) || hasAnyTerm($source, ['land', 'kara', 'orman', 'forest', 'grass'])) $habitat[] = 'land';
    return array_values(array_unique($habitat));
}

function inferDiet($source, $category, $bodyPlan) {
    if ($category !== 'creature') return 'none';
    if (hasAnyTerm($source, ['carnivore', 'predator', 'hunter', 'etcil', 'avci'])) return 'carnivore';
    if (hasAnyTerm($source, ['herbivore', 'otcul', 'ot yer', 'plant eater'])) return 'herbivore';
    if (hasAnyTerm($source, ['sun', 'light', 'gunes', 'isik'])) return 'photosynthesis';
    if ($bodyPlan === 'plant') return 'photosynthesis';
    if (in_array($bodyPlan, ['wolf', 'lion', 'serpent'], true)) return 'carnivore';
    return 'omnivore';
}

function buildStats($existing, $source, $category, $bodyPlan, $abilities, $habitat, $diet) {
    $stats = is_array($existing) ? $existing : [];

    $base = [
        'health' => $category === 'creature' ? 60 : 30,
        'lifespan' => $category === 'creature' ? 40 : 9999,
        'matureAge' => 3,
        'intelligence' => $category === 'creature' ? 3 : 0,
        'strength' => $category === 'creature' ? 3 : 0,
        'speed' => $category === 'creature' ? 1 : 0,
        'reproductionRate' => $category === 'creature' ? 1 : 0,
        'diet' => $diet,
        'habitat' => $habitat,
        'abilities' => $abilities,
        'prey' => [],
        'predators' => []
    ];

    $bodyOverrides = [
        'humanoid' => ['health' => 90, 'lifespan' => 70, 'matureAge' => 18, 'intelligence' => 8, 'strength' => 5, 'speed' => 1],
        'quadruped' => ['health' => 70, 'lifespan' => 25, 'matureAge' => 3, 'intelligence' => 4, 'strength' => 5, 'speed' => 1.3],
        'quadruped_shell' => ['health' => 100, 'lifespan' => 90, 'matureAge' => 8, 'intelligence' => 4, 'strength' => 4, 'speed' => 0.55],
        'winged_quadruped' => ['health' => 140, 'lifespan' => 200, 'matureAge' => 20, 'intelligence' => 7, 'strength' => 8, 'speed' => 1.5],
        'bird' => ['health' => 35, 'lifespan' => 12, 'matureAge' => 1, 'intelligence' => 3, 'strength' => 2, 'speed' => 2.4],
        'fish' => ['health' => 30, 'lifespan' => 8, 'matureAge' => 1, 'intelligence' => 2, 'strength' => 2, 'speed' => 1.8],
        'serpent' => ['health' => 45, 'lifespan' => 20, 'matureAge' => 2, 'intelligence' => 3, 'strength' => 4, 'speed' => 1.2],
        'blob' => ['health' => 45, 'lifespan' => 15, 'matureAge' => 1, 'intelligence' => 2, 'strength' => 2, 'speed' => 0.8]
    ];

    $merged = array_merge($base, $bodyOverrides[$bodyPlan] ?? [], $stats);

    if (hasAnyTerm($source, ['smart', 'intelligent', 'wise', 'zeki', 'akilli', 'dahi'])) $merged['intelligence'] = max($merged['intelligence'], 9);
    if (hasAnyTerm($source, ['strong', 'powerful', 'guclu', 'dev', 'giant', 'huge', 'massive'])) {
        $merged['strength'] = max($merged['strength'], 8);
        $merged['health'] = max($merged['health'], 130);
    }
    if (hasAnyTerm($source, ['fast', 'speedy', 'hizli'])) $merged['speed'] = max($merged['speed'], 2.2);
    if (in_array('flight', $abilities, true)) $merged['flying'] = true;
    if (in_array('water', $habitat, true)) $merged['aquatic'] = true;
    if (in_array('water', $habitat, true) && in_array('land', $habitat, true)) $merged['amphibious'] = true;
    if (in_array('immortal', $abilities, true)) $merged['lifespan'] = 99999;

    return $merged;
}

function buildVisuals($existing, $source, $category, $bodyPlan, $abilities, $traits) {
    $visuals = is_array($existing) ? $existing : [];

    $palette = [
        'primaryColor' => $visuals['primaryColor'] ?? '#8fb3ff',
        'secondaryColor' => $visuals['secondaryColor'] ?? '#d7e3ff',
        'accentColor' => $visuals['accentColor'] ?? '#ffffff'
    ];

    if (hasAnyTerm($source, ['fire', 'flame', 'lava', 'ates', 'alev'])) $palette = ['primaryColor' => '#a83224', 'secondaryColor' => '#f26b38', 'accentColor' => '#ffd166'];
    elseif (hasAnyTerm($source, ['ice', 'frost', 'buz'])) $palette = ['primaryColor' => '#5dade2', 'secondaryColor' => '#d6f5ff', 'accentColor' => '#ffffff'];
    elseif (hasAnyTerm($source, ['poison', 'venom', 'zehir'])) $palette = ['primaryColor' => '#2e7d32', 'secondaryColor' => '#8bc34a', 'accentColor' => '#d4ff5f'];
    elseif (hasAnyTerm($source, ['shadow', 'dark', 'golge', 'karanlik'])) $palette = ['primaryColor' => '#22192f', 'secondaryColor' => '#6c3bbf', 'accentColor' => '#c8a2ff'];
    elseif (hasAnyTerm($source, ['water', 'ocean', 'sea', 'su', 'deniz'])) $palette = ['primaryColor' => '#1f78d1', 'secondaryColor' => '#78d6ff', 'accentColor' => '#e7fbff'];
    elseif (hasAnyTerm($source, ['plant', 'tree', 'forest', 'agac', 'bitki'])) $palette = ['primaryColor' => '#2e7d32', 'secondaryColor' => '#7cb342', 'accentColor' => '#d7b56d'];

    $size = $visuals['size'] ?? 'medium';
    if (hasAnyTerm($source, ['tiny', 'minik', 'kucuk'])) $size = 'small';
    if (hasAnyTerm($source, ['large', 'big', 'buyuk'])) $size = 'large';
    if (hasAnyTerm($source, ['huge', 'massive', 'giant', 'dev'])) $size = 'huge';

    $shapeMap = [
        'humanoid' => 'humanoid',
        'quadruped' => 'quadruped',
        'quadruped_shell' => 'quadruped_shell',
        'winged_quadruped' => 'winged_quadruped',
        'bird' => 'bird',
        'fish' => 'fish',
        'serpent' => 'serpent',
        'plant' => 'plant',
        'blob' => 'blob',
        'crystal' => 'crystal',
        'structure' => 'square',
        'effect' => 'circle'
    ];

    $particles = ensureList($visuals['particles'] ?? []);
    if (in_array('fire_breath', $abilities, true)) $particles = mergeUniqueLists($particles, ['fire', 'smoke']);
    if (in_array('frost_aura', $abilities, true)) $particles = mergeUniqueLists($particles, ['sparkle']);
    if (in_array('heal_aura', $abilities, true)) $particles = mergeUniqueLists($particles, ['sparkle']);

    return array_merge($visuals, $palette, [
        'size' => $size,
        'shape' => $shapeMap[$bodyPlan] ?? ($visuals['shape'] ?? 'circle'),
        'bodyPlan' => $bodyPlan,
        'traits' => $traits,
        'abilities' => $abilities,
        'hasAnimation' => true,
        'animationType' => in_array('flight', $abilities, true) ? 'fly' : ($visuals['animationType'] ?? 'walk'),
        'particles' => $particles,
        'glow' => $visuals['glow'] ?? count($abilities) > 0,
        'glowColor' => $visuals['glowColor'] ?? ($palette['accentColor'] ?? '#ffffff')
    ]);
}

function buildBehavior($existing, $category, $stats, $abilities) {
    $behavior = is_array($existing) ? $existing : [];
    if (!isset($behavior['type'])) {
        $behavior['type'] = $category === 'creature' ? 'wander' : 'stationary';
    }
    if (in_array('flight', $abilities, true)) $behavior['type'] = 'wander';
    $behavior['speed'] = $behavior['speed'] ?? ($stats['speed'] ?? 1);
    return $behavior;
}

function inferComponents($category, $abilities) {
    if ($category !== 'creature') return ['renderable', 'lifetime'];
    return mergeUniqueLists(['health', 'needs', 'movement', 'diet', 'reproduction', 'social', 'abilities'], $abilities);
}

function humanizeEntityId($id) {
    return ucwords(str_replace(['_', '-'], ' ', $id));
}

/**
 * Call OpenRouter API
 */
function callOpenRouter($systemPrompt, $userMessage, $context = []) {
    $contextStr = !empty($context) ? "\n\nDünya bağlamı: " . json_encode($context) : "";
    
    $data = [
        'model' => AI_MODEL,
        'messages' => [
            ['role' => 'system', 'content' => $systemPrompt],
            ['role' => 'user', 'content' => $userMessage . $contextStr]
        ],
        'temperature' => 0.7,
        'max_tokens' => 2000
    ];
    
    $ch = curl_init(OPENROUTER_API_URL);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($data),
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . OPENROUTER_API_KEY,
            'HTTP-Referer: http://localhost/dreamverse',
            'X-Title: Dreamverse'
        ]
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        return ['success' => false, 'error' => 'cURL error: ' . $error];
    }
    
    $decoded = json_decode($response, true);
    
    if ($httpCode !== 200) {
        return [
            'success' => false,
            'error' => $decoded['error']['message'] ?? 'API error: ' . $httpCode
        ];
    }
    
    if (isset($decoded['choices'][0]['message']['content'])) {
        return [
            'success' => true,
            'content' => $decoded['choices'][0]['message']['content']
        ];
    }
    
    return ['success' => false, 'error' => 'Unexpected API response'];
}
